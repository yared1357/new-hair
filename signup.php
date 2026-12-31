<?php
/**
 * User Signup Page
 * Eyoba Men's Hair Salon
 */
session_start();

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: user/dashboard.php');
    exit;
}

$error = isset($_SESSION['signup_error']) ? $_SESSION['signup_error'] : '';
unset($_SESSION['signup_error']);

require_once __DIR__ . '/includes/db_connect.php';
require_once __DIR__ . '/includes/site_branding.php';
$siteBranding = loadSiteBranding($conn);
$siteName = $siteBranding['site_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - <?php echo htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/css/intlTelInput.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap');

        :root {
            --accent-color: <?php echo htmlspecialchars($siteBranding['primary_color'], ENT_QUOTES, 'UTF-8'); ?>;
            --body-bg-color: <?php echo htmlspecialchars($siteBranding['body_bg_color'], ENT_QUOTES, 'UTF-8'); ?>;
            --body-text-color: <?php echo htmlspecialchars($siteBranding['body_text_color'], ENT_QUOTES, 'UTF-8'); ?>;
        }
        .text-amber-500 { color: var(--accent-color) !important; }
        .border-amber-500\/20 { border-color: color-mix(in srgb, var(--accent-color) 20%, transparent) !important; }
        .bg-amber-500\/10 { background-color: color-mix(in srgb, var(--accent-color) 10%, transparent) !important; }
        .hover\:text-amber-500:hover { color: var(--accent-color) !important; }
        
        body {
            font-family: 'Outfit', sans-serif;
            background: var(--body-bg-color);
            color: var(--body-text-color);
        }

        .glass-card {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .btn-primary {
            background: linear-gradient(135deg, color-mix(in srgb, <?php echo htmlspecialchars($siteBranding['primary_color'], ENT_QUOTES, 'UTF-8'); ?> 72%, white) 0%, <?php echo htmlspecialchars($siteBranding['primary_color'], ENT_QUOTES, 'UTF-8'); ?> 100%);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px color-mix(in srgb, <?php echo htmlspecialchars($siteBranding['primary_color'], ENT_QUOTES, 'UTF-8'); ?> 40%, transparent);
        }

        .input-accent {
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: border-color 0.3s ease;
        }

        .input-accent:focus {
            border-color: <?php echo htmlspecialchars($siteBranding['primary_color'], ENT_QUOTES, 'UTF-8'); ?>;
            outline: none;
        }

        .iti { width: 100%; }
        .iti__country-list { background: #1e293b; border: 1px solid #334155; color: #f8fafc; }
        .iti__country:hover { background: #334155; }

        .blob {
            position: absolute;
            width: 500px;
            height: 500px;
            background: linear-gradient(180deg, color-mix(in srgb, <?php echo htmlspecialchars($siteBranding['primary_color'], ENT_QUOTES, 'UTF-8'); ?> 15%, transparent) 0%, transparent 100%);
            filter: blur(80px);
            border-radius: 50%;
            z-index: -1;
            animation: move 25s infinite alternate;
        }

        @keyframes move {
            from { transform: translate(-10%, -10%); }
            to { transform: translate(10%, 10%); }
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="blob" style="top: -100px; left: -100px;"></div>
    <div class="blob" style="bottom: -100px; right: -100px; animation-delay: -5s;"></div>

    <div class="w-full max-w-lg py-4">
        <div class="text-center mb-5">
            <div class="inline-flex items-center justify-center h-16 w-16 bg-amber-500/10 rounded-full mb-2 border border-amber-500/20 overflow-hidden">
                <?php if (!empty($siteBranding['logo_mime']) || !empty($siteBranding['logo_path'])): ?>
                    <img src="<?php echo !empty($siteBranding['logo_path']) ? htmlspecialchars($siteBranding['logo_path'], ENT_QUOTES, 'UTF-8') : 'site_logo.php'; ?>" alt="<?php echo htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8'); ?> logo" class="h-full w-full object-contain p-2">
                <?php else: ?>
                    <i class="fas fa-user-plus text-4xl text-amber-500"></i>
                <?php endif; ?>
            </div>
            <h1 class="text-2xl font-bold mb-1">Sign Up</h1>
            </div>

        <div class="glass-card rounded-3xl p-8 md:p-10 shadow-2xl">
            <?php if ($error): ?>
                <div class="bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 rounded-2xl mb-6 flex items-center gap-3">
                    <i class="fas fa-exclamation-circle text-lg"></i>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <form action="process_user_signup.php" method="POST" class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Full Name</label>
                    <input type="text" name="full_name" required
                           class="w-full px-5 py-4 rounded-2xl input-accent text-white"
                           placeholder="John Doe">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Phone Number</label>
                    <input type="tel" id="user_phone" name="phone" required
                           class="w-full px-5 py-4 rounded-2xl input-accent text-white"
                           placeholder="Enter your phone">
                    <input type="hidden" id="full_phone" name="full_phone">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Email Address (Optional)</label>
                    <input type="email" name="email"
                           class="w-full px-5 py-4 rounded-2xl input-accent text-white"
                           placeholder="john@example.com">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Password</label>
                    <div class="relative">
                        <input type="password" name="password" required minlength="4"
                               class="w-full px-5 py-4 rounded-2xl input-accent text-white pr-12"
                               placeholder="Min. 4 characters">
                        <button type="button" class="toggle-password absolute right-4 top-1/2 -translate-y-1/2 text-slate-500 hover:text-amber-500 focus:outline-none transition-colors">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Confirm Password</label>
                    <div class="relative">
                        <input type="password" name="confirm_password" required minlength="4"
                               class="w-full px-5 py-4 rounded-2xl input-accent text-white pr-12"
                               placeholder="Repeat password">
                        <button type="button" class="toggle-password absolute right-4 top-1/2 -translate-y-1/2 text-slate-500 hover:text-amber-500 focus:outline-none transition-colors">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-start gap-3 text-sm py-2">
                    <input type="checkbox" required class="mt-1 w-4 h-4 rounded border-slate-700 bg-slate-800 text-amber-500 focus:ring-amber-500">
                    <span class="text-slate-400">I agree to the <a href="#" class="text-amber-500 hover:underline">Terms of Service</a> and <a href="#" class="text-amber-500 hover:underline">Privacy Policy</a></span>
                </div>

                <button type="submit" class="w-full py-4 rounded-2xl btn-primary text-slate-900 font-bold text-lg shadow-lg mt-4">
                    Create Account
                </button>
            </form>

            <div class="mt-8 pt-8 border-t border-slate-700/50 text-center">
                <p class="text-slate-400">Already have an account? 
                    <a href="login.php" class="text-amber-500 hover:text-amber-400 font-bold ml-1">Sign In</a>
                </p>
            </div>
        </div>

        <div class="mt-5 text-center">
            <a href="index.php" class="inline-flex items-center gap-2 text-slate-400 hover:text-amber-500 transition-colors group">
                <i class="fas fa-arrow-left text-sm group-hover:-translate-x-1 transition-transform" aria-hidden="true"></i>
                <span class="font-medium">Back to Home</span>
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/intlTelInput.min.js"></script>
    <script>
        const phoneInput = document.querySelector("#user_phone");
        const fullPhoneInput = document.querySelector("#full_phone");
        
        const iti = window.intlTelInput(phoneInput, {
            initialCountry: "et",
            preferredCountries: ["et", "us", "gb"],
            separateDialCode: true,
            utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js",
        });

        document.querySelector("form").addEventListener("submit", function(e) {
            const pass = document.querySelector('input[name="password"]').value;
            const confirm = document.querySelector('input[name="confirm_password"]').value;
            
            if (pass !== confirm) {
                e.preventDefault();
                alert("Passwords do not match!");
                return;
            }
            
            fullPhoneInput.value = iti.getNumber();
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
