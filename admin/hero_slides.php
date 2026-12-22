<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/admin_roles.php';
require_once __DIR__ . '/../includes/hero_slides.php';

$heroImageDirectory = __DIR__ . '/../assets/images/hero-slides/';
$newImagePath = null;

if (!isSuperAdmin($conn, (int) ($_SESSION['admin_id'] ?? 0))) {
    http_response_code(403);
    exit('Super admin access is required to manage homepage slides.');
}
$_SESSION['admin_is_super_admin'] = true;
ensureHeroSlidesStorage($conn);

if (empty($_SESSION['hero_slides_csrf'])) {
    $_SESSION['hero_slides_csrf'] = bin2hex(random_bytes(32));
}

$error = '';
$notice = $_SESSION['hero_slides_notice'] ?? '';
unset($_SESSION['hero_slides_notice']);
$editingId = 0;
$formSlide = ['title' => '', 'description' => '', 'sort_order' => 0, 'is_active' => true];

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['edit'])) {
    $requestedEditId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);
    if ($requestedEditId && $requestedEditId > 0) {
        $stmt = $conn->prepare('SELECT title, description, sort_order, is_active FROM hero_slides WHERE id = ?');
        $stmt->bind_param('i', $requestedEditId);
        $stmt->execute();
        $existingSlide = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($existingSlide) {
            $editingId = $requestedEditId;
            $formSlide = [
                'title' => (string) ($existingSlide['title'] ?? ''),
                'description' => (string) ($existingSlide['description'] ?? ''),
                'sort_order' => (int) $existingSlide['sort_order'],
                'is_active' => (bool) $existingSlide['is_active'],
            ];
        } else {
            $error = 'This slide no longer exists.';
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (!is_string($csrfToken) || !hash_equals($_SESSION['hero_slides_csrf'], $csrfToken)) {
        $error = 'Your session expired. Reload the page and try again.';
    } else {
        $action = $_POST['action'] ?? 'save';
        $slideId = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

        if ($action === 'delete') {
            if (!$slideId || $slideId < 1) {
                $error = 'The slide ID is invalid.';
            } else {
                $stmt = $conn->prepare('SELECT image_path FROM hero_slides WHERE id = ?');
                $stmt->bind_param('i', $slideId);
                $stmt->execute();
                $imageRow = $stmt->get_result()->fetch_assoc();
                $previousImagePath = $imageRow['image_path'] ?? null;
                $stmt->close();

                $stmt = $conn->prepare('DELETE FROM hero_slides WHERE id = ?');
                $stmt->bind_param('i', $slideId);
                $stmt->execute();
                $deleted = $stmt->affected_rows > 0;
                $stmt->close();
                if (!$deleted) {
                    $error = 'This slide no longer exists.';
                } else {
                    removeManagedHeroSlideImage(is_string($previousImagePath) ? $previousImagePath : null, $heroImageDirectory);
                    $_SESSION['hero_slides_notice'] = 'Slide deleted.';
                    header('Location: hero_slides.php');
                    exit;
                }
            }
        } elseif ($action === 'save') {
            $editingId = $slideId && $slideId > 0 ? $slideId : 0;
            $titleInput = $_POST['title'] ?? '';
            $descriptionInput = $_POST['description'] ?? '';
            $orderInput = filter_var($_POST['sort_order'] ?? '0', FILTER_VALIDATE_INT);
            $title = is_string($titleInput) ? trim($titleInput) : '';
            $description = is_string($descriptionInput) ? trim($descriptionInput) : '';
            $sortOrder = $orderInput === false ? 0 : max(0, min(9999, $orderInput));
            $isActive = isset($_POST['is_active']) ? 1 : 0;
            $formSlide = ['title' => $title, 'description' => $description, 'sort_order' => $sortOrder, 'is_active' => (bool) $isActive];

            if (mb_strlen($title) > 180) {
                $error = 'The slide title must be 180 characters or fewer.';
            } elseif (mb_strlen($description) > 2000) {
                $error = 'The slide description must be 2,000 characters or fewer.';
            } elseif ($sortOrder !== $orderInput) {
                $error = 'Choose a display order between 0 and 9999.';
            }

            $imageFileName = null;
            $imageMime = '';
            if (!$error && isset($_FILES['slide_image']) && $_FILES['slide_image']['error'] !== UPLOAD_ERR_NO_FILE) {
                $upload = $_FILES['slide_image'];
                $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp'];
                if ($upload['error'] !== UPLOAD_ERR_OK) {
                    $error = 'The image upload did not complete.';
                } elseif ($upload['size'] > 20 * 1024 * 1024) {
                    $error = 'Choose an image smaller than 20 MB.';
                } else {
                    $imageMime = (new finfo(FILEINFO_MIME_TYPE))->file($upload['tmp_name']);
                    if (!in_array($imageMime, $allowedMimeTypes, true)) {
                        $error = 'Use a JPEG, PNG, or WebP image.';
                    } else {
                        $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
                        $imageFileName = bin2hex(random_bytes(16)) . '.' . $extensions[$imageMime];
                    }
                }
            }

            if (!$error && !$editingId && $imageFileName === null) {
                $error = 'Choose an image for the new slide.';
            }

            if (!$error && $imageFileName !== null) {
                if (!is_dir($heroImageDirectory) && !mkdir($heroImageDirectory, 0755, true) && !is_dir($heroImageDirectory)) {
                    throw new RuntimeException('The hero slide image directory could not be created.');
                }
                $newImagePath = $heroImageDirectory . $imageFileName;
                if (!move_uploaded_file($upload['tmp_name'], $newImagePath)) {
                    $newImagePath = null;
                    $error = 'The uploaded image could not be saved.';
                }
            }

            if (!$error && $editingId) {
                $previousImagePath = null;
                if ($imageFileName !== null) {
                    $stmt = $conn->prepare('SELECT image_path FROM hero_slides WHERE id = ?');
                    $stmt->bind_param('i', $editingId);
                    $stmt->execute();
                    $previousImageRow = $stmt->get_result()->fetch_assoc();
                    $previousImagePath = $previousImageRow['image_path'] ?? null;
                    $stmt->close();

                    $stmt = $conn->prepare('UPDATE hero_slides SET title = ?, description = ?, image_data = NULL, image_path = ?, image_mime = ?, sort_order = ?, is_active = ? WHERE id = ?');
                    $stmt->bind_param('ssssiii', $title, $description, $imageFileName, $imageMime, $sortOrder, $isActive, $editingId);
                } else {
                    $stmt = $conn->prepare('UPDATE hero_slides SET title = ?, description = ?, sort_order = ?, is_active = ? WHERE id = ?');
                    $stmt->bind_param('ssiii', $title, $description, $sortOrder, $isActive, $editingId);
                }
                $stmt->execute();
                $exists = $stmt->affected_rows > 0;
                $stmt->close();
                if (!$exists) {
                    $stmt = $conn->prepare('SELECT id FROM hero_slides WHERE id = ?');
                    $stmt->bind_param('i', $editingId);
                    $stmt->execute();
                    $exists = $stmt->get_result()->num_rows > 0;
                    $stmt->close();
                }
                if (!$exists) {
                    $error = 'This slide no longer exists. Reload the page and try again.';
                } elseif ($imageFileName !== null) {
                    removeManagedHeroSlideImage(is_string($previousImagePath) ? $previousImagePath : null, $heroImageDirectory);
                }
            } elseif (!$error) {
                $stmt = $conn->prepare('INSERT INTO hero_slides (title, description, image_data, image_path, image_mime, sort_order, is_active) VALUES (?, ?, NULL, ?, ?, ?, ?)');
                $stmt->bind_param('ssssii', $title, $description, $imageFileName, $imageMime, $sortOrder, $isActive);
                $stmt->execute();
                $stmt->close();
            }

            if (!$error) {
                $newImagePath = null;
                $_SESSION['hero_slides_notice'] = $editingId ? 'Slide updated.' : 'Slide added.';
                header('Location: hero_slides.php');
                exit;
            } elseif ($newImagePath !== null && is_file($newImagePath) && !unlink($newImagePath)) {
                error_log('[hero_slides] Could not remove failed-upload image: ' . basename($newImagePath));
            }
        } else {
            $error = 'Unknown slide action.';
        }
    }
}

$slides = getHeroSlides($conn, false);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage Slider - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="dashboard-container bg-slate-950 text-white">
    <div class="admin-wrapper flex h-screen overflow-hidden">
        <?php include 'sidebar.php'; ?>
        <div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-black/50 backdrop-blur-sm md:hidden"></div>
        <div class="flex h-full min-w-0 flex-1 flex-col overflow-hidden">
            <header class="z-30 flex h-20 items-center justify-between border-b border-slate-700 bg-slate-900/50 px-6 backdrop-blur-md">
                <div class="flex items-center space-x-4">
                    <button id="toggleSidebar" class="hidden text-gray-400 hover:text-white focus:outline-none md:block" aria-label="Toggle sidebar"><i class="fas fa-bars text-xl" aria-hidden="true"></i></button>
                    <button id="mobileToggle" class="text-gray-400 hover:text-white focus:outline-none md:hidden" aria-label="Open sidebar"><i class="fas fa-bars text-xl" aria-hidden="true"></i></button>
                    <h1 class="text-xl font-bold">Homepage Slider</h1>
                </div>
                <a href="../index.php" target="_blank" class="rounded-lg border border-slate-700 px-4 py-2 text-sm text-slate-300 hover:bg-slate-800"><i class="fas fa-external-link-alt mr-2" aria-hidden="true"></i>View site</a>
            </header>
            <main class="min-w-0 flex-1 overflow-y-auto bg-slate-900 p-6 pb-24">
                <div class="mx-auto max-w-6xl space-y-8">
                    <?php if ($notice): ?><div class="rounded-lg border border-green-500/30 bg-green-500/10 p-4 text-sm text-green-300" role="status"><?php echo htmlspecialchars($notice); ?></div><?php endif; ?>
                    <?php if ($error): ?><div class="rounded-lg border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-300" role="alert"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

                    <section class="border-b border-slate-700 pb-8">
                        <div class="mb-5">
                            <h2 class="text-lg font-semibold"><?php echo $editingId ? 'Edit slide' : 'Add a slide'; ?></h2>
                            <p class="mt-1 text-sm text-slate-400">Images are required. Title and description are optional. Slides rotate on the homepage in display-order sequence.</p>
                        </div>
                        <form method="post" enctype="multipart/form-data" class="grid gap-5 lg:grid-cols-2">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['hero_slides_csrf'], ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="hidden" name="action" value="save">
                            <input type="hidden" name="id" value="<?php echo (int) $editingId; ?>">
                            <label class="block text-sm font-medium text-slate-200">Image <?php echo $editingId ? '(choose only to replace)' : '*'; ?>
                                <input name="slide_image" type="file" accept="image/jpeg,image/png,image/webp" <?php echo $editingId ? '' : 'required'; ?> class="mt-2 block w-full rounded-md border border-slate-600 bg-slate-950 px-3 py-2 text-sm text-slate-300 file:mr-3 file:rounded-md file:border-0 file:bg-slate-700 file:px-3 file:py-2 file:text-white">
                                <span class="mt-1 block text-xs text-slate-500">JPEG, PNG, or WebP. Maximum 20 MB.</span>
                            </label>
                            <label class="block text-sm font-medium text-slate-200">Title (optional)
                                <input name="title" type="text" maxlength="180" value="<?php echo htmlspecialchars($formSlide['title'], ENT_QUOTES, 'UTF-8'); ?>" class="mt-2 w-full rounded-md border border-slate-600 bg-slate-950 px-3 py-2.5 text-white focus:border-amber-500 focus:outline-none">
                            </label>
                            <label class="block text-sm font-medium text-slate-200 lg:col-span-2">Description (optional)
                                <textarea name="description" rows="3" maxlength="2000" class="mt-2 w-full rounded-md border border-slate-600 bg-slate-950 px-3 py-2.5 text-white focus:border-amber-500 focus:outline-none"><?php echo htmlspecialchars($formSlide['description'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                            </label>
                            <label class="block text-sm font-medium text-slate-200">Display order
                                <input name="sort_order" type="number" min="0" max="9999" value="<?php echo (int) $formSlide['sort_order']; ?>" class="mt-2 w-full rounded-md border border-slate-600 bg-slate-950 px-3 py-2.5 text-white focus:border-amber-500 focus:outline-none">
                            </label>
                            <label class="flex items-center gap-3 self-end pb-3 text-sm text-slate-200">
                                <input name="is_active" type="checkbox" value="1" <?php echo $formSlide['is_active'] ? 'checked' : ''; ?> class="h-4 w-4 accent-amber-500">
                                Show on homepage
                            </label>
                            <div class="flex justify-end gap-3 lg:col-span-2">
                                <?php if ($editingId): ?><a href="hero_slides.php" class="rounded-md px-4 py-2 text-sm text-slate-300 hover:bg-slate-800">Cancel edit</a><?php endif; ?>
                                <button type="submit" class="rounded-md bg-amber-500 px-5 py-2.5 font-semibold text-slate-950 hover:bg-amber-400"><i class="fas fa-save mr-2" aria-hidden="true"></i><?php echo $editingId ? 'Update slide' : 'Add slide'; ?></button>
                            </div>
                        </form>
                    </section>

                    <section>
                        <div class="mb-4 flex items-center justify-between">
                            <h2 class="text-lg font-semibold">Slides <span class="ml-2 text-sm font-normal text-slate-500"><?php echo count($slides); ?></span></h2>
                        </div>
                        <?php if (!$slides): ?>
                            <p class="rounded-lg border border-slate-700 bg-slate-950/50 p-6 text-sm text-slate-400">No slides yet. Add the first image above.</p>
                        <?php else: ?>
                            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                                <?php foreach ($slides as $slide): ?>
                                    <article class="overflow-hidden rounded-lg border border-slate-700 bg-slate-950/60">
                                        <img src="../<?php echo htmlspecialchars($slide['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($slide['title'], ENT_QUOTES, 'UTF-8'); ?>" class="aspect-[16/9] w-full bg-slate-800 object-cover">
                                        <div class="space-y-3 p-4">
                                            <div class="flex items-start justify-between gap-3">
                                                <div class="min-w-0">
                                                    <h3 class="truncate font-semibold"><?php echo htmlspecialchars($slide['title'] ?: 'Untitled slide', ENT_QUOTES, 'UTF-8'); ?></h3>
                                                    <p class="mt-1 line-clamp-2 text-sm text-slate-400"><?php echo htmlspecialchars($slide['description'], ENT_QUOTES, 'UTF-8'); ?></p>
                                                </div>
                                                <span class="rounded px-2 py-1 text-xs <?php echo $slide['is_active'] ? 'bg-green-500/10 text-green-400' : 'bg-slate-700 text-slate-400'; ?>"><?php echo $slide['is_active'] ? 'Active' : 'Hidden'; ?></span>
                                            </div>
                                            <div class="flex items-center justify-between border-t border-slate-800 pt-3">
                                                <span class="text-xs text-slate-500">Order <?php echo (int) $slide['sort_order']; ?></span>
                                                <div class="flex gap-2">
                                                    <a href="hero_slides.php?edit=<?php echo (int) $slide['id']; ?>" class="flex h-9 w-9 items-center justify-center rounded-md text-slate-300 hover:bg-slate-800" aria-label="Edit slide" title="Edit"><i class="fas fa-pen" aria-hidden="true"></i></a>
                                                    <form method="post" onsubmit="return confirm('Delete this slide?')">
                                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['hero_slides_csrf'], ENT_QUOTES, 'UTF-8'); ?>">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?php echo (int) $slide['id']; ?>">
                                                        <button type="submit" class="flex h-9 w-9 items-center justify-center rounded-md text-red-400 hover:bg-red-500/10" aria-label="Delete slide" title="Delete"><i class="fas fa-trash" aria-hidden="true"></i></button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </article>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </section>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
