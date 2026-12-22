<?php
/**
 * User Change Password Page
 */
session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$error = isset($_SESSION['pass_error']) ? $_SESSION['pass_error'] : '';
$success = isset($_SESSION['pass_success']) ? $_SESSION['pass_success'] : '';
unset($_SESSION['pass_error']);
unset($_SESSION['pass_success']);

include 'layout_header.php';
?>

<div class="max-w-2xl mx-auto">
    <div class="glass-card rounded-[2rem] p-8 lg:p-12">
        <div class="flex items-center gap-6 mb-10">
            <div class="w-16 h-16 rounded-2xl bg-amber-500/10 flex items-center justify-center text-amber-500">
                <i class="fas fa-key text-2xl"></i>
            </div>
            <div>
                <h3 class="text-2xl font-bold">Security Settings</h3>
                <p class="text-slate-400">Keep your account secure by updating your password regularly.</p>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-500/10 border border-red-500/20 text-red-400 px-5 py-4 rounded-2xl mb-8 flex items-center gap-3">
                <i class="fas fa-exclamation-circle"></i>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="bg-green-500/10 border border-green-500/20 text-green-400 px-5 py-4 rounded-2xl mb-8 flex items-center gap-3">
                <i class="fas fa-check-circle"></i>
                <span><?php echo htmlspecialchars($success); ?></span>
            </div>
        <?php endif; ?>

        <form action="process_change_password.php" method="POST" class="space-y-6">
            <div>
                <label class="block text-sm font-bold text-slate-300 mb-3 ml-1">Current Password</label>
                <div class="relative">
                    <input type="password" name="current_password" required
                           class="w-full px-5 py-4 rounded-2xl bg-slate-800 border border-white/5 text-white focus:border-amber-500 focus:outline-none transition-all"
                           placeholder="Enter current password">
                    <i class="fas fa-lock absolute right-5 top-1/2 -translate-y-1/2 text-slate-500"></i>
                </div>
            </div>

            <div class="pt-4 border-t border-white/5"></div>

            <div>
                <label class="block text-sm font-bold text-slate-300 mb-3 ml-1">New Password</label>
                <div class="relative">
                    <input type="password" name="new_password" required minlength="4"
                           class="w-full px-5 py-4 rounded-2xl bg-slate-800 border border-white/5 text-white focus:border-amber-500 focus:outline-none transition-all"
                           placeholder="Min. 4 characters">
                    <i class="fas fa-shield-alt absolute right-5 top-1/2 -translate-y-1/2 text-slate-500"></i>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-300 mb-3 ml-1">Confirm New Password</label>
                <div class="relative">
                    <input type="password" name="confirm_password" required minlength="4"
                           class="w-full px-5 py-4 rounded-2xl bg-slate-800 border border-white/5 text-white focus:border-amber-500 focus:outline-none transition-all"
                           placeholder="Repeat new password">
                    <i class="fas fa-check-circle absolute right-5 top-1/2 -translate-y-1/2 text-slate-500"></i>
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full py-4 rounded-2xl gradient-btn shadow-lg">
                    Update Security Credentials
                </button>
            </div>
        </form>
    </div>

    <div class="mt-8 glass-card p-6 rounded-3xl flex items-center gap-4 border-l-4 border-l-amber-500">
        <i class="fas fa-info-circle text-amber-500 text-xl"></i>
        <p class="text-sm text-slate-400">If you've forgotten your password, please contact the salon at <span class="text-slate-200">+251 911 223 344</span> for assistance with your account recovery.</p>
    </div>
</div>

<?php include 'layout_footer.php'; ?>
