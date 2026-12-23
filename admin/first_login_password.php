<?php
session_start();

if (empty($_SESSION['admin_temp_id'])) {
    header('Location: login.php');
    exit;
}
if (empty($_SESSION['first_login_csrf'])) {
    $_SESSION['first_login_csrf'] = bin2hex(random_bytes(32));
}

$error = $_SESSION['first_login_error'] ?? '';
unset($_SESSION['first_login_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set Your Password - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/custom.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="dashboard-container flex min-h-screen items-center justify-center p-4 text-white">
    <main class="w-full max-w-md rounded-2xl border border-slate-700 bg-slate-900/90 p-6 shadow-2xl sm:p-8">
        <div class="mb-6 flex h-12 w-12 items-center justify-center rounded-xl bg-amber-500/10 text-amber-400">
            <i class="fas fa-lock"></i>
        </div>
        <h1 class="text-2xl font-bold">Set your password</h1>
        <p class="mt-2 text-sm text-slate-400">For account security, create a new password before continuing. Use at least 4 characters.</p>

        <?php if ($error !== ''): ?>
            <div class="mt-5 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <form action="process_first_login_password.php" method="POST" class="mt-6 space-y-4">
            <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($_SESSION['first_login_csrf'], ENT_QUOTES, 'UTF-8'); ?>">
            <div>
                <label for="new_password" class="mb-2 block text-sm font-medium text-slate-300">New password</label>
                <div class="relative"><input id="new_password" name="new_password" type="password" minlength="4" required autocomplete="new-password" class="admin-input w-full pr-12" autofocus><button type="button" onclick="toggleFirstPassword('new_password', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400" aria-label="Show new password"><i class="fas fa-eye"></i></button></div>
            </div>
            <div>
                <label for="confirm_password" class="mb-2 block text-sm font-medium text-slate-300">Confirm new password</label>
                <div class="relative"><input id="confirm_password" name="confirm_password" type="password" minlength="4" required autocomplete="new-password" class="admin-input w-full pr-12"><button type="button" onclick="toggleFirstPassword('confirm_password', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400" aria-label="Show confirmation password"><i class="fas fa-eye"></i></button></div>
            </div>
            <button type="submit" class="btn-primary w-full">Save password and continue</button>
        </form>
    </main>
    <script>
        function toggleFirstPassword(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');
            input.type = input.type === 'password' ? 'text' : 'password';
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        }
    </script>
</body>
</html>
