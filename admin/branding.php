<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/admin_roles.php';
require_once __DIR__ . '/../includes/site_branding.php';

if (!isSuperAdmin($conn, (int) ($_SESSION['admin_id'] ?? 0))) {
    http_response_code(403);
    exit('Super admin access is required to manage site branding.');
}
$_SESSION['admin_is_super_admin'] = true;

if (empty($_SESSION['branding_csrf'])) {
    $_SESSION['branding_csrf'] = bin2hex(random_bytes(32));
}

$settings = loadSiteBranding($conn);
$error = '';
$notice = $_SESSION['branding_notice'] ?? '';
unset($_SESSION['branding_notice']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (!is_string($csrfToken) || !hash_equals($_SESSION['branding_csrf'], $csrfToken)) {
        $error = 'Your session expired. Reload the page and try again.';
    } elseif (($_POST['action'] ?? '') === 'restore_colors') {
        $defaultColors = getDefaultSiteBrandingColors();
        $stmt = $conn->prepare('UPDATE site_settings SET primary_color = ?, button_color = ?, body_bg_color = ?, body_text_color = ?, header_bg_color = ?, header_text_color = ?, footer_bg_color = ?, footer_text_color = ? WHERE id = 1');
        $stmt->bind_param(
            'ssssssss',
            $defaultColors['primary_color'],
            $defaultColors['button_color'],
            $defaultColors['body_bg_color'],
            $defaultColors['body_text_color'],
            $defaultColors['header_bg_color'],
            $defaultColors['header_text_color'],
            $defaultColors['footer_bg_color'],
            $defaultColors['footer_text_color']
        );
        if ($stmt->execute()) {
            $stmt->close();
            $_SESSION['branding_notice'] = 'Default colors restored.';
            header('Location: branding.php');
            exit;
        }
        $stmt->close();
        $error = 'Could not restore the default colors. Please try again.';
    } else {
        $siteNameInput = $_POST['site_name'] ?? '';
        $buttonColorInput = $_POST['button_color'] ?? '';
        $bodyBgColorInput = $_POST['body_bg_color'] ?? '';
        $bodyTextColorInput = $_POST['body_text_color'] ?? '';
        $headerBgColorInput = $_POST['header_bg_color'] ?? '';
        $headerTextColorInput = $_POST['header_text_color'] ?? '';
        $footerBgColorInput = $_POST['footer_bg_color'] ?? '';
        $footerTextColorInput = $_POST['footer_text_color'] ?? '';
        $siteName = is_string($siteNameInput) ? trim($siteNameInput) : '';
        $buttonColor = is_string($buttonColorInput) ? $buttonColorInput : '';
        $bodyBgColor = is_string($bodyBgColorInput) ? $bodyBgColorInput : '';
        $bodyTextColor = is_string($bodyTextColorInput) ? $bodyTextColorInput : '';
        $headerBgColor = is_string($headerBgColorInput) ? $headerBgColorInput : '';
        $headerTextColor = is_string($headerTextColorInput) ? $headerTextColorInput : '';
        $footerBgColor = is_string($footerBgColorInput) ? $footerBgColorInput : '';
        $footerTextColor = is_string($footerTextColorInput) ? $footerTextColorInput : '';
        $removeLogo = isset($_POST['remove_logo']);
        $logoUploadPath = null;
        $logoMime = '';

        if ($siteName === '' || mb_strlen($siteName) > 120) {
            $error = 'Enter a site name of 1 to 120 characters.';
        } elseif (!preg_match('/^#[0-9a-fA-F]{6}$/', $buttonColor)
            || !preg_match('/^#[0-9a-fA-F]{6}$/', $bodyBgColor)
            || !preg_match('/^#[0-9a-fA-F]{6}$/', $bodyTextColor)
            || !preg_match('/^#[0-9a-fA-F]{6}$/', $headerBgColor)
            || !preg_match('/^#[0-9a-fA-F]{6}$/', $headerTextColor)
            || !preg_match('/^#[0-9a-fA-F]{6}$/', $footerBgColor)
            || !preg_match('/^#[0-9a-fA-F]{6}$/', $footerTextColor)) {
            $error = 'Choose valid colors for all seven color settings.';
        }

        if (!$error && !$removeLogo && isset($_FILES['logo']) && $_FILES['logo']['error'] !== UPLOAD_ERR_NO_FILE) {
            $logo = $_FILES['logo'];
            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
            ];
            if ($logo['error'] !== UPLOAD_ERR_OK || $logo['size'] > 20 * 1024 * 1024) {
                $error = 'Upload a PNG, JPG, or WebP logo no larger than 20 MB.';
            } else {
                $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($logo['tmp_name']);
                if (!isset($allowedTypes[$mimeType])) {
                    $error = 'Upload a PNG, JPG, or WebP logo no larger than 20 MB.';
                } else {
                    $logoDirectory = __DIR__ . '/../assets/images/gallery/branding';
                    if (!is_dir($logoDirectory) && !mkdir($logoDirectory, 0755, true) && !is_dir($logoDirectory)) {
                        $error = 'The logo upload directory could not be created.';
                    } else {
                        $logoFilename = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mimeType];
                        $logoUploadPath = 'assets/images/gallery/branding/' . $logoFilename;
                        if (!move_uploaded_file($logo['tmp_name'], $logoDirectory . '/' . $logoFilename)) {
                            error_log('Could not move uploaded site logo into the branding image directory.');
                            $logoUploadPath = null;
                            $error = 'The uploaded logo could not be saved. Please try again.';
                        } else {
                            $logoMime = $mimeType;
                        }
                    }
                }
            }
        }

        if (!$error) {
            $stmt = $conn->prepare("UPDATE site_settings SET site_name = ?, button_color = ?, body_bg_color = ?, body_text_color = ?, header_bg_color = ?, header_text_color = ?, footer_bg_color = ?, footer_text_color = ? WHERE id = 1");
            $stmt->bind_param(
                'ssssssss',
                $siteName,
                $buttonColor,
                $bodyBgColor,
                $bodyTextColor,
                $headerBgColor,
                $headerTextColor,
                $footerBgColor,
                $footerTextColor
            );
            $stmt->execute();
            $stmt->close();

            if ($removeLogo) {
                $oldLogoPath = (string) ($settings['logo_path'] ?? '');
                if ($conn->query("UPDATE site_settings SET logo_path = NULL, logo_data = NULL, logo_mime = NULL WHERE id = 1")) {
                    removeManagedSiteLogo($oldLogoPath);
                } else {
                    $error = 'Could not remove the site logo. Please try again.';
                }
            } elseif ($logoUploadPath !== null) {
                $stmt = null;
                try {
                    $stmt = $conn->prepare("UPDATE site_settings SET logo_path = ?, logo_data = NULL, logo_mime = ? WHERE id = 1");
                    $stmt->bind_param('ss', $logoUploadPath, $logoMime);
                    $stmt->execute();
                } catch (mysqli_sql_exception $exception) {
                    error_log('Could not save the site logo: ' . $exception->getMessage());
                    $error = 'Could not save the logo. Please try again.';
                    $newLogoAbsolutePath = __DIR__ . '/../' . $logoUploadPath;
                    if (is_file($newLogoAbsolutePath) && !unlink($newLogoAbsolutePath)) {
                        error_log('Could not remove an unsaved site logo: ' . $newLogoAbsolutePath);
                    }
                } finally {
                    if ($stmt instanceof mysqli_stmt) {
                        $stmt->close();
                    }
                }
                if (!$error) {
                    removeManagedSiteLogo((string) ($settings['logo_path'] ?? ''));
                }
            }

            if (!$error) {
                $_SESSION['branding_notice'] = 'Site branding saved.';
                header('Location: branding.php');
                exit;
            }
        }
    }
}
$postedSiteName = $_POST['site_name'] ?? null;
$displaySiteName = is_string($postedSiteName) ? $postedSiteName : $settings['site_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Branding - Eyoba Admin</title>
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
                    <button id="toggleSidebar" class="hidden text-gray-400 hover:text-white focus:outline-none md:block" aria-label="Toggle sidebar">
                        <i class="fas fa-bars text-xl" aria-hidden="true"></i>
                    </button>
                    <button id="mobileToggle" class="text-gray-400 hover:text-white focus:outline-none md:hidden" aria-label="Open sidebar">
                        <i class="fas fa-bars text-xl" aria-hidden="true"></i>
                    </button>
                    <h1 class="text-xl font-bold">Site Branding</h1>
                </div>
                <a href="../index.php" target="_blank" class="rounded-lg border border-slate-700 px-4 py-2 text-sm text-slate-300 hover:bg-slate-800">
                    <i class="fas fa-external-link-alt mr-2" aria-hidden="true"></i>View site
                </a>
            </header>
            <main class="min-w-0 flex-1 overflow-y-auto bg-slate-900 p-6 pb-24">
                <div class="mx-auto max-w-4xl">

                <?php if ($notice): ?>
                    <div class="mb-5 rounded-lg border border-green-500/30 bg-green-500/10 p-4 text-sm text-green-300" role="status"><?php echo htmlspecialchars($notice); ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="mb-5 rounded-lg border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-300" role="alert"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="post" enctype="multipart/form-data" class="space-y-8" autocomplete="off">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['branding_csrf']); ?>">

                    <section class="border-b border-slate-700 pb-8">
                        <h2 class="text-lg font-semibold">Identity</h2>
                        <p class="mt-1 text-sm text-slate-400">Shown in the website navigation, browser title, and footer.</p>
                        <label for="site_name" class="mt-5 block text-sm font-medium text-slate-200">Site name</label>
                        <input id="site_name" name="site_name" type="text" maxlength="120" required
                               value="<?php echo htmlspecialchars($displaySiteName, ENT_QUOTES, 'UTF-8'); ?>"
                               class="mt-2 w-full max-w-xl rounded-md border border-slate-600 bg-slate-950 px-3 py-2.5 text-white focus:border-amber-500 focus:outline-none">

                        <div class="mt-6 flex flex-wrap items-center gap-5">
                            <?php if (!empty($settings['logo_path']) || !empty($settings['logo_mime'])): ?>
                                <img src="<?php echo !empty($settings['logo_path']) ? '../' . htmlspecialchars($settings['logo_path'], ENT_QUOTES, 'UTF-8') : '../site_logo.php'; ?>" alt="Current site logo" class="h-16 w-16 rounded-lg border border-slate-700 bg-slate-800 object-contain p-1">
                            <?php else: ?>
                                <div class="flex h-16 w-16 items-center justify-center rounded-lg border border-slate-700 bg-slate-800 text-2xl text-amber-500"><i class="fas fa-cut" aria-hidden="true"></i></div>
                            <?php endif; ?>
                            <div>
                                <label for="logo" class="block text-sm font-medium text-slate-200">Logo image</label>
                                <input id="logo" name="logo" type="file" accept="image/png,image/jpeg,image/webp"
                                       class="mt-2 block max-w-full text-sm text-slate-400 file:mr-3 file:rounded-md file:border-0 file:bg-slate-700 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-slate-600">
                                <p class="mt-1 text-xs text-slate-500">PNG, JPG, or WebP. Maximum 20 MB.</p>
                                <?php if (!empty($settings['logo_path']) || !empty($settings['logo_mime'])): ?>
                                    <label class="mt-3 flex items-center gap-2 text-sm text-slate-400"><input type="checkbox" name="remove_logo" value="1" class="accent-amber-500"> Use the default icon instead</label>
                                <?php endif; ?>
                            </div>
                        </div>
                    </section>

                    <section class="border-b border-slate-700 pb-8">
                        <h2 class="text-lg font-semibold">Colors</h2>
                        <p class="mt-1 text-sm text-slate-400">Set button and hover colors, body colors, and header and footer colors.</p>
                        <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                            <?php foreach ([
                                'button_color' => 'Buttons and hover color',
                                'body_bg_color' => 'Body background color',
                                'body_text_color' => 'Body text color',
                                'header_bg_color' => 'Header background',
                                'header_text_color' => 'Header text color',
                                'footer_bg_color' => 'Footer background',
                                'footer_text_color' => 'Footer text color',
                            ] as $field => $label): ?>
                                <?php
                                $postedColor = $_POST[$field] ?? null;
                                $displayColor = is_string($postedColor) && preg_match('/^#[0-9a-fA-F]{6}$/', $postedColor)
                                    ? $postedColor
                                    : $settings[$field];
                                ?>
                                <label class="block text-sm font-medium text-slate-200" for="<?php echo $field; ?>">
                                    <?php echo $label; ?>
                                    <span class="mt-2 flex items-center gap-3 rounded-md border border-slate-700 bg-slate-950 p-2">
                                        <input id="<?php echo $field; ?>" name="<?php echo $field; ?>" type="color" value="<?php echo htmlspecialchars($displayColor, ENT_QUOTES, 'UTF-8'); ?>" class="h-9 w-12 cursor-pointer border-0 bg-transparent p-0">
                                        <span class="font-mono text-xs text-slate-400"><?php echo htmlspecialchars($displayColor, ENT_QUOTES, 'UTF-8'); ?></span>
                                    </span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </section>

                    <div class="flex justify-end">
                        <button type="submit" name="action" value="restore_colors" formnovalidate
                                onclick="return confirm('Are you sure you want to restore the default colors? This will replace your current custom colors.')"
                                class="mr-auto rounded-md border border-slate-600 px-5 py-2.5 font-semibold text-slate-200 hover:bg-slate-800">
                            <i class="fas fa-rotate-left mr-2" aria-hidden="true"></i>Restore default colors
                        </button>
                        <button type="submit" class="rounded-md bg-amber-500 px-5 py-2.5 font-semibold text-slate-950 hover:bg-amber-400">
                            <i class="fas fa-save mr-2" aria-hidden="true"></i>Save branding
                        </button>
                    </div>
                </form>
                </div>
            </main>
        </div>
    </div>
</body>
</html>