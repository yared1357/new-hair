<?php
/**
 * Change Password Page
 * Eyoba Men's Hair Salon
 */

session_start();

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Handle error/success messages
$error = isset($_SESSION['flash_error']) ? $_SESSION['flash_error'] : '';
$success = isset($_SESSION['flash_success']) ? $_SESSION['flash_success'] : '';
unset($_SESSION['flash_error']);
unset($_SESSION['flash_success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - Eyoba Admin</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/custom.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="dashboard-container text-white">
    
    <div class="admin-wrapper flex h-screen overflow-hidden">
        
        <?php include 'sidebar.php'; ?>

        <div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-40 hidden md:hidden backdrop-blur-sm"></div>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col h-full relative overflow-hidden">
            <!-- Top Bar -->
            <header class="h-20 bg-slate-900/50 backdrop-blur-md border-b border-slate-700 flex items-center justify-between px-6 z-30">
                <div class="flex items-center space-x-4">
                    <button id="toggleSidebar" class="text-gray-400 hover:text-white focus:outline-none hidden md:block">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <button id="mobileToggle" class="text-gray-400 hover:text-white focus:outline-none md:hidden">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <h2 class="text-xl font-bold hidden sm:block">Change Password</h2>
                </div>

                <div class="flex items-center space-x-6">
                    <div class="flex items-center space-x-3">
                        <div class="text-right hidden sm:block">
                            <p class="text-xs text-gray-400">Current Date</p>
                            <p class="font-medium text-sm"><?php echo date('M d, Y'); ?></p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-slate-700 flex items-center justify-center border border-slate-600">
                             <i class="fas fa-user-tie text-gray-400"></i>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Scrollable Area -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-900 p-6 flex items-center justify-center">
                
                <div class="relative w-full max-w-md">
                    <!-- Decorative Elements -->
                    <div class="absolute inset-0 overflow-hidden pointer-events-none">
                        <div class="absolute top-0 left-0 w-64 h-64 bg-amber-500 rounded-full mix-blend-multiply filter blur-3xl opacity-5 animate-pulse"></div>
                        <div class="absolute bottom-0 right-0 w-64 h-64 bg-yellow-400 rounded-full mix-blend-multiply filter blur-3xl opacity-5 animate-pulse" style="animation-delay: 1.5s;"></div>
                    </div>

                    <!-- Form Card -->
                    <div class="bg-slate-800 bg-opacity-50 backdrop-filter backdrop-blur-xl rounded-2xl border border-gray-700 p-8 shadow-2xl relative z-10">
                        
                        <div class="text-center mb-8">
                            <div class="w-16 h-16 bg-slate-700 rounded-full flex items-center justify-center mx-auto mb-4 border border-gray-600">
                                <i class="fas fa-lock text-amber-500 text-2xl"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-white mb-2">Change Password</h2>
                            <p class="text-gray-400 text-sm">Update your access credentials</p>
                        </div>
                        
                        <?php if ($error): ?>
                        <div class="bg-red-500 bg-opacity-20 border border-red-500 border-opacity-30 text-red-200 px-4 py-3 rounded-lg mb-6 flex items-start">
                            <i class="fas fa-exclamation-circle mt-1 mr-2"></i>
                            <span><?php echo htmlspecialchars($error); ?></span>
                        </div>
                        <?php endif; ?>

                        <?php if ($success): ?>
                        <div class="bg-green-500 bg-opacity-20 border border-green-500 border-opacity-30 text-green-200 px-4 py-3 rounded-lg mb-6 flex items-start">
                            <i class="fas fa-check-circle mt-1 mr-2"></i>
                            <span><?php echo htmlspecialchars($success); ?></span>
                        </div>
                        <?php endif; ?>

                        <form action="process_change_password.php" method="POST" id="password-form">
                            
                            <!-- Current Password -->
                            <div class="mb-5 relative group">
                                <label for="current_password" class="block text-sm font-semibold text-gray-300 mb-2 ml-1">Current Password</label>
                                <div class="relative">
                                    <i class="fas fa-key absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-500 group-focus-within:text-amber-500 transition-colors"></i>
                                    <input type="password" id="current_password" name="current_password" 
                                           class="w-full bg-slate-900 border border-gray-700 text-white rounded-xl py-3 pl-10 pr-12 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-all placeholder-gray-600"
                                           placeholder="Enter current password" required>
                                    <button type="button" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-300 focus:outline-none toggle-password" data-target="current_password">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="border-t border-gray-700 my-6"></div>
                            
                            <!-- New Password -->
                            <div class="mb-5 relative group">
                                <label for="new_password" class="block text-sm font-semibold text-gray-300 mb-2 ml-1">New Password</label>
                                <div class="relative">
                                    <i class="fas fa-lock absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-500 group-focus-within:text-amber-500 transition-colors"></i>
                                    <input type="password" id="new_password" name="new_password" 
                                           class="w-full bg-slate-900 border border-gray-700 text-white rounded-xl py-3 pl-10 pr-12 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-all placeholder-gray-600"
                                           placeholder="Min. 4 characters" required minlength="4">
                                    <button type="button" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-300 focus:outline-none toggle-password" data-target="new_password">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Confirm Password -->
                            <div class="mb-8 relative group">
                                <label for="confirm_password" class="block text-sm font-semibold text-gray-300 mb-2 ml-1">Confirm New Password</label>
                                <div class="relative">
                                    <i class="fas fa-check-circle absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-500 group-focus-within:text-amber-500 transition-colors"></i>
                                    <input type="password" id="confirm_password" name="confirm_password" 
                                           class="w-full bg-slate-900 border border-gray-700 text-white rounded-xl py-3 pl-10 pr-12 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-all placeholder-gray-600"
                                           placeholder="Re-enter new password" required minlength="4">
                                    <button type="button" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-300 focus:outline-none toggle-password" data-target="confirm_password">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <button type="submit" class="w-full bg-gradient-to-r from-amber-500 to-yellow-500 text-slate-900 font-bold py-3 px-4 rounded-xl hover:shadow-lg hover:shadow-amber-500/20 transform hover:-translate-y-0.5 transition-all duration-200">
                                Update Password
                            </button>
                            
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        // Toggle Password Visibility
        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const input = document.getElementById(targetId);
                const icon = this.querySelector('i');
                
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                    icon.classList.add('text-amber-500');
                } else {
                    input.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                    icon.classList.remove('text-amber-500');
                }
            });
        });

        // Form Validation/Loading
        document.getElementById('password-form').addEventListener('submit', function(e) {
            const newEx = document.getElementById('new_password').value;
            const confirmEx = document.getElementById('confirm_password').value;
            
            if (newEx !== confirmEx) {
                e.preventDefault();
                alert('Passwords do not match!');
                return;
            }

            // Show loading state
            const btn = this.querySelector('button[type="submit"]');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Updating...';
            btn.classList.add('opacity-75', 'cursor-not-allowed');
        });
    </script>
</body>
</html>
