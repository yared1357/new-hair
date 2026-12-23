<?php
session_start();

if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/admin_roles.php';
ensureSuperAdminRole($conn);

$adminId = (int) ($_SESSION['admin_id'] ?? 0);
if (!isSuperAdmin($conn, $adminId)) {
    http_response_code(403);
    exit('Super admin access is required.');
}

if (empty($_SESSION['admin_csrf'])) {
    $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
}
if (!isset($_SESSION['admin_flash'])) {
    $_SESSION['admin_flash'] = '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = (string) ($_POST['csrf'] ?? '');
    if (!hash_equals($_SESSION['admin_csrf'], $csrf)) {
        http_response_code(400);
        exit('Invalid request token. Reload the page and try again.');
    }

    $action = (string) ($_POST['action'] ?? '');
    $targetId = filter_var($_POST['admin_id'] ?? null, FILTER_VALIDATE_INT);

    if ($action === 'create') {
        $name = trim((string) ($_POST['full_name'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $temporaryPassword = trim((string) ($_POST['temporary_password'] ?? ''));
        if ($name === '' || mb_strlen($name) > 100 || !preg_match('/^[0-9+().\-\s]{4,30}$/', $phone) || strlen($temporaryPassword) < 4) {
            $_SESSION['admin_flash'] = 'Enter a name, valid phone number, and temporary password with at least 4 characters.';
        } else {
            $check = $conn->prepare('SELECT id FROM admin_users WHERE username = ?');
            $check->bind_param('s', $phone);
            $check->execute();
            $exists = $check->get_result()->num_rows > 0;
            $check->close();
            if ($exists) {
                $_SESSION['admin_flash'] = 'An admin already uses that phone number.';
            } else {
                $passwordHash = password_hash($temporaryPassword, PASSWORD_DEFAULT);
                $insert = $conn->prepare('INSERT INTO admin_users (username, password_hash, full_name, is_super_admin, is_active, must_change_password) VALUES (?, ?, ?, 0, 1, 1)');
                $insert->bind_param('sss', $phone, $passwordHash, $name);
                if ($insert->execute()) {
                    $_SESSION['admin_flash'] = 'Admin created. Share the phone number and temporary password securely; the new admin must change it at first login.';
                } else {
                    $_SESSION['admin_flash'] = 'Could not create the admin account.';
                }
                $insert->close();
            }
        }
    } elseif (in_array($action, ['enable', 'disable'], true) && $targetId && $targetId !== $adminId) {
        $active = $action === 'enable' ? 1 : 0;
        $update = $conn->prepare('UPDATE admin_users SET is_active = ? WHERE id = ? AND is_super_admin = 0');
        $update->bind_param('ii', $active, $targetId);
        $update->execute();
        $_SESSION['admin_flash'] = $update->affected_rows > 0
            ? ($active ? 'Admin account enabled.' : 'Admin account disabled.')
            : 'No regular admin account was changed.';
        $update->close();
    } elseif ($action === 'generate_reset' && $targetId && $targetId !== $adminId) {
        $target = $conn->prepare('SELECT username, full_name FROM admin_users WHERE id = ? AND is_super_admin = 0 AND is_active = 1');
        $target->bind_param('i', $targetId);
        $target->execute();
        $resetAdmin = $target->get_result()->fetch_assoc();
        $target->close();

        if (!$resetAdmin) {
            $_SESSION['admin_flash'] = 'Only enabled regular admin accounts can receive a reset code.';
        } else {
            $resetCode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $resetCodeHash = password_hash($resetCode, PASSWORD_DEFAULT);
            $expiresAt = (new DateTimeImmutable('+24 hours'))->format('Y-m-d H:i:s');
            $saveCode = $conn->prepare('UPDATE admin_users SET reset_code_hash = ?, reset_code_expires_at = ?, reset_attempts = 0 WHERE id = ? AND is_super_admin = 0 AND is_active = 1');
            $saveCode->bind_param('ssi', $resetCodeHash, $expiresAt, $targetId);
            $saveCode->execute();
            if ($saveCode->affected_rows > 0) {
                $_SESSION['generated_reset'] = [
                    'name' => (string) $resetAdmin['full_name'],
                    'phone' => (string) $resetAdmin['username'],
                    'code' => $resetCode,
                    'expires_at' => $expiresAt,
                ];
            } else {
                $_SESSION['admin_flash'] = 'Could not generate a reset code.';
            }
            $saveCode->close();
        }
    } elseif ($action === 'delete' && $targetId && $targetId !== $adminId) {
        $delete = $conn->prepare('DELETE FROM admin_users WHERE id = ? AND is_super_admin = 0');
        $delete->bind_param('i', $targetId);
        $delete->execute();
        $_SESSION['admin_flash'] = $delete->affected_rows > 0 ? 'Admin account deleted.' : 'No regular admin account was deleted.';
        $delete->close();
    }

    header('Location: admins.php');
    exit;
}

$flash = (string) ($_SESSION['admin_flash'] ?? '');
unset($_SESSION['admin_flash']);
$generatedReset = $_SESSION['generated_reset'] ?? null;
unset($_SESSION['generated_reset']);
$search = trim((string) ($_GET['search'] ?? ''));
$statusFilter = (string) ($_GET['status'] ?? 'all');
$query = 'SELECT id, username, full_name, is_super_admin, is_active, must_change_password, created_at, last_login FROM admin_users WHERE (full_name LIKE ? OR username LIKE ?)';
$searchLike = '%' . $search . '%';
if ($statusFilter === 'enabled' || $statusFilter === 'disabled') {
    $query .= ' AND is_active = ?';
}
$query .= ' ORDER BY is_super_admin DESC, full_name, username';
$list = $conn->prepare($query);
if ($statusFilter === 'enabled') {
    $activeFilter = 1;
    $list->bind_param('ssi', $searchLike, $searchLike, $activeFilter);
} elseif ($statusFilter === 'disabled') {
    $activeFilter = 0;
    $list->bind_param('ssi', $searchLike, $searchLike, $activeFilter);
} else {
    $list->bind_param('ss', $searchLike, $searchLike);
}
$list->execute();
$admins = $list->get_result();
$currentPage = 'admins.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Admins</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/custom.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="dashboard-container text-white">
<div class="admin-wrapper flex h-screen overflow-hidden">
    <?php include 'sidebar.php'; ?>
    <div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-40 hidden md:hidden backdrop-blur-sm"></div>
    <div class="flex-1 flex flex-col h-full min-w-0 overflow-hidden">
        <header class="h-20 bg-slate-900/50 border-b border-slate-700 flex items-center justify-between px-6">
            <div class="flex items-center gap-4">
                <button id="toggleSidebar" class="text-gray-400 hidden md:block"><i class="fas fa-bars text-xl"></i></button>
                <button id="mobileToggle" class="text-gray-400 md:hidden"><i class="fas fa-bars text-xl"></i></button>
                <h1 class="text-xl font-bold">Manage Admins</h1>
            </div>
            <button type="button" onclick="document.getElementById('createAdminModal').classList.remove('hidden');document.getElementById('createAdminModal').classList.add('flex')" class="action-btn action-btn-primary">
                <i class="fas fa-user-plus mr-2"></i>Create Admin
            </button>
        </header>
        <main class="flex-1 overflow-y-auto bg-slate-900 p-4 md:p-6">
            <?php if ($flash !== ''): ?>
                <div class="mb-5 rounded-xl border border-amber-500/20 bg-amber-500/10 px-4 py-3 text-sm text-amber-200"><?php echo htmlspecialchars($flash, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>
            <form method="GET" class="mb-5 flex flex-col gap-3 sm:flex-row">
                <label class="relative min-w-0 flex-1">
                    <span class="sr-only">Search admins</span>
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-500"></i>
                    <input type="search" name="search" value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Search by name or phone" class="admin-input w-full pl-11">
                </label>
                <select name="status" class="admin-input sm:w-44" aria-label="Filter by account status">
                    <option value="all" <?php echo $statusFilter === 'all' ? 'selected' : ''; ?>>All accounts</option>
                    <option value="enabled" <?php echo $statusFilter === 'enabled' ? 'selected' : ''; ?>>Enabled</option>
                    <option value="disabled" <?php echo $statusFilter === 'disabled' ? 'selected' : ''; ?>>Disabled</option>
                </select>
                <button type="submit" class="action-btn action-btn-primary"><i class="fas fa-filter mr-2"></i>Filter</button>
            </form>
            <div class="overflow-x-auto rounded-2xl border border-slate-700 bg-slate-800/50 p-4 md:p-6">
                <table class="admin-table min-w-[900px] w-full">
                    <thead><tr><th>Name</th><th>Phone</th><th>Role</th><th>Status</th><th>Password</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php while ($admin = $admins->fetch_assoc()): ?>
                        <tr>
                            <td class="font-semibold"><?php echo htmlspecialchars((string) $admin['full_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($admin['username'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo (int) $admin['is_super_admin'] === 1 ? 'Super admin' : 'Admin'; ?></td>
                            <td><span class="rounded-full px-3 py-1 text-xs font-bold <?php echo (int) $admin['is_active'] === 1 ? 'bg-green-500/10 text-green-400' : 'bg-red-500/10 text-red-400'; ?>"><?php echo (int) $admin['is_active'] === 1 ? 'Enabled' : 'Disabled'; ?></span></td>
                            <td><?php echo (int) $admin['must_change_password'] === 1 ? 'Change required' : 'Set'; ?></td>
                            <td>
                                <?php if ((int) $admin['is_super_admin'] !== 1 && (int) $admin['id'] !== $adminId): ?>
                                    <div class="flex items-center gap-2">
                                        <form method="POST">
                                            <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($_SESSION['admin_csrf'], ENT_QUOTES, 'UTF-8'); ?>">
                                            <input type="hidden" name="admin_id" value="<?php echo (int) $admin['id']; ?>">
                                            <input type="hidden" name="action" value="<?php echo (int) $admin['is_active'] === 1 ? 'disable' : 'enable'; ?>">
                                            <button class="rounded-lg px-3 py-2 text-xs font-semibold <?php echo (int) $admin['is_active'] === 1 ? 'bg-amber-500/10 text-amber-300' : 'bg-green-500/10 text-green-300'; ?>" type="submit"><?php echo (int) $admin['is_active'] === 1 ? 'Disable' : 'Enable'; ?></button>
                                        </form>
                                        <?php if ((int) $admin['is_active'] === 1): ?>
                                            <form method="POST">
                                                <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($_SESSION['admin_csrf'], ENT_QUOTES, 'UTF-8'); ?>">
                                                <input type="hidden" name="admin_id" value="<?php echo (int) $admin['id']; ?>">
                                                <input type="hidden" name="action" value="generate_reset">
                                                <button class="rounded-lg bg-blue-500/10 px-3 py-2 text-xs font-semibold text-blue-300" type="submit">Reset code</button>
                                            </form>
                                        <?php endif; ?>
                                        <form method="POST" onsubmit="return confirm('Permanently delete this admin account?')">
                                            <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($_SESSION['admin_csrf'], ENT_QUOTES, 'UTF-8'); ?>">
                                            <input type="hidden" name="admin_id" value="<?php echo (int) $admin['id']; ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <button class="rounded-lg bg-red-500/10 px-3 py-2 text-xs font-semibold text-red-300" type="submit">Delete</button>
                                        </form>
                                    </div>
                                <?php else: ?>
                                    <span class="text-xs text-slate-500">Protected</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<div id="createAdminModal" class="fixed inset-0 z-[150] hidden items-center justify-center bg-black/75 p-4">
    <section class="w-full max-w-md rounded-2xl border border-slate-700 bg-slate-900 p-6 shadow-2xl">
        <div class="mb-5 flex items-center justify-between">
            <h2 class="text-xl font-bold">Create Admin</h2>
            <button type="button" aria-label="Close" onclick="document.getElementById('createAdminModal').classList.add('hidden');document.getElementById('createAdminModal').classList.remove('flex')" class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-800 text-slate-300"><i class="fas fa-times"></i></button>
        </div>
        <form method="POST" class="space-y-4">
            <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($_SESSION['admin_csrf'], ENT_QUOTES, 'UTF-8'); ?>">
            <input type="hidden" name="action" value="create">
            <div><label for="admin-name" class="mb-1 block text-sm text-slate-300">Full name</label><input id="admin-name" name="full_name" maxlength="100" required class="admin-input w-full"></div>
            <div><label for="admin-phone" class="mb-1 block text-sm text-slate-300">Phone number</label><input id="admin-phone" name="phone" type="tel" maxlength="30" required class="admin-input w-full"></div>
            <div><label for="admin-temp-password" class="mb-1 block text-sm text-slate-300">Temporary password</label><div class="relative"><input id="admin-temp-password" name="temporary_password" type="password" minlength="4" required class="admin-input w-full pr-12"><button type="button" onclick="toggleAdminPassword('admin-temp-password', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400" aria-label="Show temporary password"><i class="fas fa-eye"></i></button></div><p class="mt-1 text-xs text-slate-500">Minimum 4 characters. The admin must change it at first login.</p></div>
            <button type="submit" class="action-btn action-btn-primary w-full"><i class="fas fa-user-plus mr-2"></i>Create Admin</button>
        </form>
    </section>
</div>
<?php if (is_array($generatedReset)): ?>
<div id="resetCodeModal" class="fixed inset-0 z-[160] flex items-center justify-center bg-black/75 p-4">
    <section class="w-full max-w-md rounded-2xl border border-slate-700 bg-slate-900 p-6 shadow-2xl">
        <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-blue-500/10 text-blue-300"><i class="fas fa-key"></i></div>
        <h2 class="text-xl font-bold">Temporary reset code</h2>
        <p class="mt-2 text-sm text-slate-400">Give this one-time code to <?php echo htmlspecialchars($generatedReset['name'], ENT_QUOTES, 'UTF-8'); ?> at <?php echo htmlspecialchars($generatedReset['phone'], ENT_QUOTES, 'UTF-8'); ?>. It expires in 24 hours.</p>
        <div class="mt-5 flex items-center gap-2">
            <code id="generatedResetCode" class="flex-1 rounded-xl bg-slate-800 px-4 py-3 text-center text-2xl font-bold tracking-widest text-white"><?php echo htmlspecialchars($generatedReset['code'], ENT_QUOTES, 'UTF-8'); ?></code>
            <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('generatedResetCode').textContent);this.innerHTML='<i class=&quot;fas fa-check&quot;></i>';" class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-700 text-white" title="Copy code" aria-label="Copy reset code"><i class="fas fa-copy"></i></button>
        </div>
        <p class="mt-3 text-xs text-amber-300">This code is shown only once. Store or share it securely.</p>
        <a href="admins.php" class="action-btn action-btn-primary mt-6 block w-full text-center">Done</a>
    </section>
</div>
<?php endif; ?>
<script>
function toggleAdminPassword(inputId, button) {
    const input = document.getElementById(inputId);
    const icon = button.querySelector('i');
    input.type = input.type === 'password' ? 'text' : 'password';
    icon.classList.toggle('fa-eye');
    icon.classList.toggle('fa-eye-slash');
}
</script>
</body>
</html>
