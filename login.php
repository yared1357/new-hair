<?php
/**
 * User Login Page
 * Eyoba Men's Hair Salon
 */
session_start();

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: user/dashboard.php');
    exit;
}

$error = isset($_SESSION['login_error']) ? $_SESSION['login_error'] : '';
$success = isset($_SESSION['signup_success']) ? $_SESSION['signup_success'] : '';
unset($_SESSION['login_error']);
unset($_SESSION['signup_success']);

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
    <title>Login - <?php echo htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8'); ?></title>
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
            overflow-x: hidden;
        }

        .glass-card {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .gradient-text {
            background: linear-gradient(135deg, <?php echo htmlspecialchars($siteBranding['primary_color'], ENT_QUOTES, 'UTF-8'); ?> 0%, color-mix(in srgb, <?php echo htmlspecialchars($siteBranding['primary_color'], ENT_QUOTES, 'UTF-8'); ?> 72%, white) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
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
        .iti__flag-container { z-index: 10; }
        .iti__country-list { background: #1e293b; border: 1px solid #334155; color: #f8fafc; }
        .iti__country:hover { background: #334155; }
        .iti__selected-flag { background: transparent !important; }

        /* Animated background */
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

    <div class="w-full max-w-lg">
        <div class="text-center mb-5">
            <div class="inline-flex items-center justify-center h-16 w-16 bg-amber-500/10 rounded-full mb-2 border border-amber-500/20 overflow-hidden">
                <?php if (!empty($siteBranding['logo_mime']) || !empty($siteBranding['logo_path'])): ?>
                    <img src="<?php echo !empty($siteBranding['logo_mime']) ? 'site_logo.php' : htmlspecialchars($siteBranding['logo_path'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8'); ?> logo" class="h-full w-full object-contain p-2">
                <?php else: ?>
                    <i class="fas fa-cut text-4xl text-amber-500"></i>
                <?php endif; ?>
            </div>
            <h1 class="text-2xl font-bold mb-1">Welcome Back</h1>
              </div>

        <div class="glass-card rounded-3xl p-8 md:p-10 shadow-2xl">
            <?php if ($error): ?>
                <div class="bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 rounded-2xl mb-6 flex items-center gap-3">
                    <i class="fas fa-exclamation-circle text-lg"></i>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="bg-green-500/10 border border-green-500/20 text-green-400 px-4 py-3 rounded-2xl mb-6 flex items-center gap-3">
                    <i class="fas fa-check-circle text-lg"></i>
                    <span><?php echo htmlspecialchars($success); ?></span>
                </div>
            <?php endif; ?>

            <form action="process_user_login.php" method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Phone Number</label>
                    <input type="tel" id="user_phone" name="phone" required
                           class="w-full px-5 py-4 rounded-2xl input-accent text-white"
                           placeholder="Enter your phone">
                    <input type="hidden" id="full_phone" name="full_phone">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-400 mb-2">Password</label>
                    <div class="relative">
                        <input type="password" name="password" required
                               class="w-full px-5 py-4 rounded-2xl input-accent text-white pr-12"
                               placeholder="••••••••">
                        <button type="button" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-500 hover:text-amber-500 transition-colors">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 cursor-pointer group">
                        <input type="checkbox" class="w-4 h-4 rounded border-slate-700 bg-slate-800 text-amber-500 focus:ring-amber-500">
                        <span class="text-slate-400 group-hover:text-amber-500 transition-colors">Remember me</span>
                    </label>
                    <a href="forgot_password.php" class="text-amber-500 hover:text-amber-400 transition-colors font-medium">Forgot password?</a>
                </div>

                <button type="submit" class="w-full py-4 rounded-2xl btn-primary text-slate-900 font-bold text-lg shadow-lg">
                    Sign In
                </button>
            </form>

            <div class="mt-8 pt-8 border-t border-slate-700/50 text-center">
                <p class="text-slate-400">Don't have an account? 
                    <a href="signup.php" class="text-amber-500 hover:text-amber-400 font-bold ml-1">Create account</a>
                </p>
            </div>
        </div>

        <div class="mt-8 text-center">
            <a href="index.php" class="text-slate-500 hover:text-slate-300 transition-colors inline-flex items-center gap-2">
                <i class="fas fa-arrow-left"></i>
                Back to Website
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

        // Set full phone number before submit
        document.querySelector("form").addEventListener("submit", function() {
            fullPhoneInput.value = iti.getNumber();
        });
    </script>
</body>
</html>
