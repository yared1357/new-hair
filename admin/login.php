<?php
/**
 * Admin Login Page
 * Admin Login
 */

session_start();

if (($_GET['cancel_password_reset'] ?? '') === '1') {
    unset(
        $_SESSION['admin_reset_verified_id'],
        $_SESSION['admin_reset_verified_until'],
        $_SESSION['admin_reset_csrf'],
        $_SESSION['admin_reset_error']
    );
    header('Location: login.php');
    exit;
}

// Redirect if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}

// Handle login error messages
$error = isset($_SESSION['login_error']) ? $_SESSION['login_error'] : '';
unset($_SESSION['login_error']);

require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/site_branding.php';
$siteBranding = loadSiteBranding($conn);
$siteName = $siteBranding['site_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - <?php echo htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8'); ?></title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/custom.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="admin-login-container">
        <!-- Decorative Elements -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-20 left-10 w-72 h-72 bg-amber-500 rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-pulse"></div>
            <div class="absolute bottom-20 right-10 w-72 h-72 bg-yellow-400 rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-pulse" style="animation-delay: 1s;"></div>
        </div>
        
        <div class="admin-login-box relative z-10">
            <!-- Logo and Header -->
            <div class="text-center mb-8">
                <div class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4 overflow-hidden" style="background-color: <?php echo htmlspecialchars($siteBranding['primary_color'], ENT_QUOTES, 'UTF-8'); ?>">
                    <?php if (!empty($siteBranding['logo_mime']) || !empty($siteBranding['logo_path'])): ?>
                        <img src="<?php echo !empty($siteBranding['logo_mime']) ? '../site_logo.php' : '../' . htmlspecialchars($siteBranding['logo_path'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8'); ?> logo" class="h-full w-full object-contain p-2">
                    <?php else: ?>
                        <i class="fas fa-cut text-slate-900 text-3xl"></i>
                    <?php endif; ?>
                </div>
                <h1 class="text-3xl font-bold gradient-text mb-2"><?php echo htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8'); ?></h1>
            </div>
            
            <!-- Error Message -->
            <?php if ($error): ?>
            <div class="bg-red-500 bg-opacity-20 border border-red-500 border-opacity-30 text-red-400 px-4 py-3 rounded-lg mb-6">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
            <?php
endif; ?>
            
            <!-- Login Form -->
            <form action="authenticate.php" method="POST" id="login-form">
                <div class="mb-6">
                    <label for="phone" class="block text-sm font-semibold text-gray-300 mb-2">
                        <i class="fas fa-phone mr-2 text-amber-500"></i>Phone Number
                    </label>
                    <input type="tel" 
                           id="phone" 
                           name="username" 
                           class="admin-input" 
                           placeholder="Enter 0926862255"
                           required
                           autofocus>
                </div>
                
                <div class="mb-6">
                    <label for="password" class="block text-sm font-semibold text-gray-300 mb-2">
                        <i class="fas fa-lock mr-2 text-amber-500"></i>Password
                    </label>
                    <div class="relative">
                        <input type="password" 
                               id="password" 
                               name="password" 
                               class="admin-input pr-12 w-full" 
                               placeholder="Enter your password"
                               required>
                        <button type="button" class="toggle-password absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-amber-500 focus:outline-none transition-colors">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <button type="submit" class="btn-primary w-full mb-4">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login to Dashboard
                </button>

                <div class="mb-4 text-right">
                    <a href="reset_password.php" class="text-sm text-amber-500 hover:text-amber-400">Forgot password?</a>
                </div>
                
                <div class="text-center">
                    <a href="../index.php" class="text-amber-500 hover:text-amber-400 text-sm transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Website
                    </a>
                </div>
            </form>
            
            <!-- Default Credentials Info (Remove in production) -->
            <div class="mt-8 pt-6 border-t border-gray-700">
            </div>
        </div>
    </div>
    
    <script>
        // Add loading state on form submit
        document.getElementById('login-form').addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Logging in...';
            submitBtn.disabled = true;
        });

        // Toggle Password Visibility
        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', function() {
                const input = this.parentElement.querySelector('input');
                const icon = this.querySelector('i');
                
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });
        });
    </script>
</body>
</html>
