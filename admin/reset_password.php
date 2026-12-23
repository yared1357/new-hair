<?php
session_start();
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

if (!empty($_SESSION['admin_logged_in'])) {
    unset($_SESSION['admin_reset_verified_id'], $_SESSION['admin_reset_verified_until'], $_SESSION['admin_reset_csrf']);
    header('Location: dashboard.php');
    exit;
}

require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/admin_roles.php';
ensureSuperAdminRole($conn);

if (empty($_SESSION['admin_reset_csrf'])) {
    $_SESSION['admin_reset_csrf'] = bin2hex(random_bytes(32));
}
$error = (string) ($_SESSION['admin_reset_error'] ?? '');
unset($_SESSION['admin_reset_error']);
$verifiedAdminId = (int) ($_SESSION['admin_reset_verified_id'] ?? 0);
$verifiedUntil = (int) ($_SESSION['admin_reset_verified_until'] ?? 0);
if ($verifiedAdminId && $verifiedUntil < time()) {
    unset($_SESSION['admin_reset_verified_id'], $_SESSION['admin_reset_verified_until']);
    $verifiedAdminId = 0;
}
$stage = $verifiedAdminId ? 'password' : 'verify';
$superAdminResult = $conn->query('SELECT username FROM admin_users WHERE is_super_admin = 1 AND is_active = 1 ORDER BY id LIMIT 1');
$superAdmin = $superAdminResult ? $superAdminResult->fetch_assoc() : null;
$superAdminPhone = (string) ($superAdmin['username'] ?? '');
$superAdminTel = preg_replace('/[^0-9+]/', '', $superAdminPhone);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = (string) ($_POST['csrf'] ?? '');
    if (empty($_SESSION['admin_reset_csrf']) || !hash_equals($_SESSION['admin_reset_csrf'], $csrf)) {
        $_SESSION['admin_reset_error'] = 'Your form session expired. Reload and try again.';
        header('Location: reset_password.php');
        exit;
    }

    $action = (string) ($_POST['action'] ?? 'verify');
    if ($action === 'verify' && !$verifiedAdminId) {
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $code = trim((string) ($_POST['code'] ?? ''));
        $stmt = $conn->prepare('SELECT id, reset_code_hash, reset_code_expires_at, reset_attempts FROM admin_users WHERE username = ? AND is_super_admin = 0 AND is_active = 1');
        $stmt->bind_param('s', $phone);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        $validCode = $admin
            && (int) $admin['reset_attempts'] < 5
            && preg_match('/^\d{6}$/', $code)
            && !empty($admin['reset_code_hash'])
            && !empty($admin['reset_code_expires_at'])
            && strtotime($admin['reset_code_expires_at']) >= time()
            && password_verify($code, $admin['reset_code_hash']);

        if ($validCode) {
            $consume = $conn->prepare('UPDATE admin_users SET reset_code_hash = NULL, reset_code_expires_at = NULL WHERE id = ? AND reset_code_hash = ? AND reset_attempts < 5 AND reset_code_expires_at >= NOW()');
            $consume->bind_param('is', $admin['id'], $admin['reset_code_hash']);
            $consume->execute();
            $consumed = $consume->affected_rows === 1;
            $consume->close();
            if ($consumed) {
                $_SESSION['admin_reset_verified_id'] = (int) $admin['id'];
                $_SESSION['admin_reset_verified_until'] = time() + 900;
                header('Location: reset_password.php');
                exit;
            }
        } elseif ($admin && (int) $admin['reset_attempts'] < 5) {
            $attempt = $conn->prepare('UPDATE admin_users SET reset_attempts = reset_attempts + 1 WHERE id = ? AND reset_attempts < 5');
            $attempt->bind_param('i', $admin['id']);
            $attempt->execute();
            $attempt->close();
        }

        $_SESSION['admin_reset_error'] = 'The phone number or reset code is invalid, expired, or locked. Contact the super admin for a new code.';
        header('Location: reset_password.php');
        exit;
    }

    if ($action === 'set_password' && $verifiedAdminId && $verifiedUntil >= time()) {
        $newPassword = (string) ($_POST['new_password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');
        if (strlen($newPassword) < 4) {
            $_SESSION['admin_reset_error'] = 'Password must be at least 4 characters.';
            header('Location: reset_password.php');
            exit;
        }
        if (!hash_equals($newPassword, $confirmPassword)) {
            $_SESSION['admin_reset_error'] = 'The passwords do not match.';
            header('Location: reset_password.php');
            exit;
        }

        $find = $conn->prepare('SELECT id, username, full_name, is_super_admin, is_active FROM admin_users WHERE id = ? AND is_super_admin = 0 AND is_active = 1');
        $find->bind_param('i', $verifiedAdminId);
        $find->execute();
        $admin = $find->get_result()->fetch_assoc();
        $find->close();
        if (!$admin) {
            unset($_SESSION['admin_reset_verified_id'], $_SESSION['admin_reset_verified_until']);
            header('Location: login.php');
            exit;
        }

        $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $update = $conn->prepare('UPDATE admin_users SET password_hash = ?, must_change_password = 0, reset_attempts = 0 WHERE id = ? AND is_active = 1 AND is_super_admin = 0');
        $update->bind_param('si', $passwordHash, $verifiedAdminId);
        $update->execute();
        $saved = $update->affected_rows === 1;
        $update->close();
        if (!$saved) {
            $_SESSION['admin_reset_error'] = 'Could not save your password. Please try again.';
            header('Location: reset_password.php');
            exit;
        }

        session_regenerate_id(true);
        unset($_SESSION['admin_reset_verified_id'], $_SESSION['admin_reset_verified_until'], $_SESSION['admin_reset_csrf']);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = (int) $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['admin_name'] = $admin['full_name'];
        $_SESSION['admin_is_super_admin'] = false;
        header('Location: dashboard.php');
        exit;
    }

    header('Location: reset_password.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Admin Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/custom.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="dashboard-container flex min-h-screen items-center justify-center p-4 text-white">
    <main class="w-full max-w-md rounded-2xl border border-slate-700 bg-slate-900/95 p-6 shadow-2xl sm:p-8">
        <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-amber-500/10 text-amber-400"><i class="fas fa-key"></i></div>
        <h1 class="text-2xl font-bold"><?php echo $stage === 'verify' ? 'Verify reset code' : 'Choose a new password'; ?></h1>
        <p class="mt-2 text-sm text-slate-400">
            <?php if ($stage === 'verify'): ?>Enter the admin phone and the six-digit code supplied by the super admin. Codes expire after 24 hours.
            <?php else: ?>Your code is verified. Choose a new password with at least 4 characters.
            <?php endif; ?>
        </p>

        <?php if ($error !== ''): ?>
            <div class="mt-5 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <?php if ($stage === 'verify'): ?>
            <form method="POST" class="mt-6 space-y-4">
                <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($_SESSION['admin_reset_csrf'], ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="action" value="verify">
                <div><label for="reset-phone" class="mb-2 block text-sm font-medium text-slate-300">Admin phone number</label><input id="reset-phone" name="phone" type="tel" required autocomplete="tel" class="admin-input w-full"></div>
                <div><label for="reset-code" class="mb-2 block text-sm font-medium text-slate-300">Six-digit reset code</label><input id="reset-code" name="code" type="text" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required class="admin-input w-full"></div>
                <button type="submit" class="btn-primary w-full">Verify code</button>
            </form>
            <?php if ($superAdminPhone !== ''): ?>
                <a href="tel:<?php echo htmlspecialchars($superAdminTel, ENT_QUOTES, 'UTF-8'); ?>" class="mt-4 flex items-center justify-center gap-2 rounded-xl border border-slate-700 px-4 py-3 text-sm text-slate-300 hover:bg-slate-800">
                    <i class="fas fa-phone text-amber-400"></i>Call super admin: <?php echo htmlspecialchars($superAdminPhone, ENT_QUOTES, 'UTF-8'); ?>
                </a>
            <?php endif; ?>
        <?php else: ?>
            <form method="POST" class="mt-6 space-y-4">
                <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($_SESSION['admin_reset_csrf'], ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="action" value="set_password">
                <div><label for="new-password" class="mb-2 block text-sm font-medium text-slate-300">New password</label><div class="relative"><input id="new-password" name="new_password" type="password" minlength="4" required autocomplete="new-password" class="admin-input w-full pr-12"><button type="button" onclick="toggleResetPassword('new-password', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-amber-400" aria-label="Show new password"><i class="fas fa-eye"></i></button></div></div>
                <div><label for="confirm-password" class="mb-2 block text-sm font-medium text-slate-300">Confirm new password</label><div class="relative"><input id="confirm-password" name="confirm_password" type="password" minlength="4" required autocomplete="new-password" class="admin-input w-full pr-12"><button type="button" onclick="toggleResetPassword('confirm-password', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-amber-400" aria-label="Show confirmation password"><i class="fas fa-eye"></i></button></div></div>
                <button type="submit" class="btn-primary w-full">Change password and sign in</button>
            </form>
        <?php endif; ?>
        <a href="login.php?cancel_password_reset=1" class="mt-5 block text-center text-sm text-amber-400 hover:text-amber-300">Back to admin login</a>
    </main>
    <script>
        function toggleResetPassword(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');
            const showingPassword = input.type === 'password';
            input.type = showingPassword ? 'text' : 'password';
            icon.classList.toggle('fa-eye', !showingPassword);
            icon.classList.toggle('fa-eye-slash', showingPassword);
            button.setAttribute('aria-label', showingPassword ? 'Hide password' : 'Show password');
        }

        window.addEventListener('pageshow', function(event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>
</body>
</html>
