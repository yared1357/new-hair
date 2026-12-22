<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/site_branding.php';
$siteBranding = loadSiteBranding($conn);
$siteName = htmlspecialchars($siteBranding['site_name'], ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo $siteName; ?> - Premium men's hair salon offering international standard haircuts, styling, and grooming services.">
    <meta name="keywords" content="men's hair salon, barber, haircut, styling, grooming, Eyoba">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') . ' - ' : ''; ?><?php echo $siteName; ?></title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/custom.css">
    <style>
        :root {
            --accent-gold: <?php echo htmlspecialchars($siteBranding['primary_color'], ENT_QUOTES, 'UTF-8'); ?>;
            --accent-gold-light: color-mix(in srgb, var(--accent-gold) 70%, white);
            --header-text-color: <?php echo htmlspecialchars($siteBranding['header_text_color'], ENT_QUOTES, 'UTF-8'); ?>;
            --footer-text-color: <?php echo htmlspecialchars($siteBranding['footer_text_color'], ENT_QUOTES, 'UTF-8'); ?>;
        }
        .branding-header { color: var(--header-text-color); }
        .branding-header > nav a:not(.btn-primary) { color: var(--header-text-color); }
        .branding-header > nav a:not(.btn-primary):hover { color: var(--accent-gold) !important; }
        .branding-header #mobile-menu-btn { color: var(--header-text-color); }
        .branding-mobile-drawer { color: var(--header-text-color); }
        .branding-mobile-drawer nav a { color: var(--header-text-color) !important; }
        .branding-mobile-drawer nav a:hover { color: var(--accent-gold) !important; }
        .branding-footer { color: var(--footer-text-color); }
        .branding-footer .text-gray-400, .branding-footer .text-white, .branding-footer a { color: var(--footer-text-color) !important; }
        .branding-footer a:hover { color: var(--accent-gold) !important; }
        .branding-mobile-footer { color: var(--footer-text-color); }
        .branding-mobile-footer .text-gray-500, .branding-mobile-footer .text-gray-400 { color: var(--footer-text-color) !important; }
        .text-amber-500 { color: var(--accent-gold) !important; }
        .text-amber-400 { color: var(--accent-gold-light) !important; }
        .bg-amber-500 { background-color: var(--accent-gold) !important; }
        .bg-amber-500\/10 { background-color: color-mix(in srgb, var(--accent-gold) 10%, transparent) !important; }
        .bg-amber-500\/20 { background-color: color-mix(in srgb, var(--accent-gold) 20%, transparent) !important; }
        .border-amber-500 { border-color: var(--accent-gold) !important; }
        .border-amber-500\/20 { border-color: color-mix(in srgb, var(--accent-gold) 20%, transparent) !important; }
        .hover\:text-amber-500:hover { color: var(--accent-gold) !important; }
        .hover\:bg-amber-500:hover { background-color: var(--accent-gold) !important; }
        .from-amber-500 { --tw-gradient-from: var(--accent-gold) var(--tw-gradient-from-position) !important; }
        .to-yellow-400 { --tw-gradient-to: var(--accent-gold-light) var(--tw-gradient-to-position) !important; }
    </style>
    
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Favicon -->
    <link rel="icon" type="<?php echo htmlspecialchars($siteBranding['logo_mime'] ?: 'image/x-icon', ENT_QUOTES, 'UTF-8'); ?>" href="<?php echo !empty($siteBranding['logo_mime']) ? 'site_logo.php' : 'assets/images/favicon.ico'; ?>">
</head>
<body class="bg-gray-900 text-white">
    
    <!-- Header / Navigation -->
    <header class="branding-header fixed w-full top-0 z-50 transition-all duration-300" style="background-color: <?php echo htmlspecialchars($siteBranding['header_bg_color'], ENT_QUOTES, 'UTF-8'); ?>; color: <?php echo htmlspecialchars($siteBranding['header_text_color'], ENT_QUOTES, 'UTF-8'); ?>; backdrop-filter: blur(10px);">
        <nav class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <?php if (!empty($siteBranding['logo_path']) || !empty($siteBranding['logo_mime'])): ?>
                        <img src="<?php echo htmlspecialchars(!empty($siteBranding['logo_mime']) ? 'site_logo.php' : $siteBranding['logo_path'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo $siteName; ?> logo" class="h-12 w-12 rounded-full bg-slate-800 object-contain">
                    <?php else: ?>
                        <div class="w-12 h-12 rounded-full flex items-center justify-center" style="background-color: <?php echo htmlspecialchars($siteBranding['primary_color'], ENT_QUOTES, 'UTF-8'); ?>">
                            <i class="fas fa-cut text-slate-900 text-xl"></i>
                        </div>
                    <?php endif; ?>
                    <div>
                        <h1 class="text-2xl font-bold gradient-text"><?php echo $siteName; ?></h1>
                         </div>
                </div>
                
                <!-- Desktop Navigation -->
                <ul class="hidden md:flex items-center space-x-8">
                    <li><a href="index.php#home" class="hover:text-amber-500 transition-colors duration-300">Home</a></li>
                    <li><a href="index.php#services" class="hover:text-amber-500 transition-colors duration-300">Services</a></li>
                    <li><a href="index.php#gallery" class="hover:text-amber-500 transition-colors duration-300">Gallery</a></li>
                    <li><a href="index.php#blog" class="hover:text-amber-500 transition-colors duration-300">Blogs</a></li>
                    <li><a href="index.php#stylists" class="hover:text-amber-500 transition-colors duration-300">Stylists</a></li>
                    <li><a href="index.php#contact" class="hover:text-amber-500 transition-colors duration-300">Contact</a></li>
                </ul>
                
                <!-- CTA Button -->
                <div class="hidden md:flex items-center space-x-4">
                    <?php if (isset($_SESSION['user_id'])) { ?>
                        <a href="user/dashboard.php" class="btn-secondary inline-block px-6 py-2">
                           <i class="fas fa-user-circle mr-2"></i>Portal
                        </a>
                    <?php } else { ?>
                        <a href="login.php" class="hover:text-amber-500 transition-colors font-medium">Login</a>
                        <a href="signup.php" class="btn-primary inline-block px-5 py-2 text-sm">
                           Sign Up
                        </a>
                    <?php } ?>
                </div>
                
                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden text-white focus:outline-none">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
        </nav>
    </header>
    
    <!-- Mobile Menu Drawer -->
    <div id="mobile-menu" class="fixed inset-0 z-[60] hidden">
        <!-- Backdrop -->
        <div id="mobile-menu-backdrop" class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity duration-300"></div>
        
        <!-- Drawer -->
        <div id="mobile-menu-drawer" class="branding-mobile-drawer absolute inset-y-0 right-0 w-[80%] max-w-sm shadow-2xl transform translate-x-full transition-transform duration-500 ease-out border-l border-slate-700/50" style="background-color: <?php echo htmlspecialchars($siteBranding['header_bg_color'], ENT_QUOTES, 'UTF-8'); ?>; color: <?php echo htmlspecialchars($siteBranding['header_text_color'], ENT_QUOTES, 'UTF-8'); ?>">
            <div class="flex flex-col h-full">
                <!-- Drawer Header -->
                <div class="flex items-center justify-between p-6 border-b border-slate-800">
                    <div class="flex items-center space-x-3">
                        <?php if (!empty($siteBranding['logo_path']) || !empty($siteBranding['logo_mime'])): ?>
                            <img src="<?php echo htmlspecialchars(!empty($siteBranding['logo_mime']) ? 'site_logo.php' : $siteBranding['logo_path'], ENT_QUOTES, 'UTF-8'); ?>" alt="" class="h-10 w-10 rounded-xl bg-slate-800 object-contain">
                        <?php else: ?>
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background-color: <?php echo htmlspecialchars($siteBranding['primary_color'], ENT_QUOTES, 'UTF-8'); ?>">
                                <i class="fas fa-cut text-slate-900"></i>
                            </div>
                        <?php endif; ?>
                        <h2 class="text-xl font-bold gradient-text"><?php echo $siteName; ?></h2>
                    </div>
                    <button id="mobile-menu-close" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center text-gray-400 hover:text-white transition-colors focus:outline-none">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <!-- Drawer Content -->
                <div class="flex-1 overflow-y-auto py-8">
                    <nav class="px-6">
                        <ul class="space-y-2">
                            <li><a href="index.php#home" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-slate-800 hover:text-amber-500 transition-all duration-300 group">
                                <span class="w-10 h-10 rounded-xl bg-slate-800 group-hover:bg-amber-500/10 flex items-center justify-center transition-colors">
                                    <i class="fas fa-home text-lg"></i>
                                </span>
                                <span class="text-lg font-semibold uppercase tracking-wider">Home</span>
                            </a></li>
                            <li><a href="index.php#services" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-slate-800 hover:text-amber-500 transition-all duration-300 group">
                                <span class="w-10 h-10 rounded-xl bg-slate-800 group-hover:bg-amber-500/10 flex items-center justify-center transition-colors">
                                    <i class="fas fa-scissors text-lg"></i>
                                </span>
                                <span class="text-lg font-semibold uppercase tracking-wider">Services</span>
                            </a></li>
                            <li><a href="index.php#gallery" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-slate-800 hover:text-amber-500 transition-all duration-300 group">
                                <span class="w-10 h-10 rounded-xl bg-slate-800 group-hover:bg-amber-500/10 flex items-center justify-center transition-colors">
                                    <i class="fas fa-images text-lg"></i>
                                </span>
                                <span class="text-lg font-semibold uppercase tracking-wider">Gallery</span>
                            </a></li>
                            <li><a href="index.php#blog" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-slate-800 hover:text-amber-500 transition-all duration-300 group">
                                <span class="w-10 h-10 rounded-xl bg-slate-800 group-hover:bg-amber-500/10 flex items-center justify-center transition-colors">
                                    <i class="fas fa-newspaper text-lg"></i>
                                </span>
                                <span class="text-lg font-semibold uppercase tracking-wider">Blogs</span>
                            </a></li>
                            <li><a href="index.php#stylists" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-slate-800 hover:text-amber-500 transition-all duration-300 group">
                                <span class="w-10 h-10 rounded-xl bg-slate-800 group-hover:bg-amber-500/10 flex items-center justify-center transition-colors">
                                    <i class="fas fa-user-tie text-lg"></i>
                                </span>
                                <span class="text-lg font-semibold uppercase tracking-wider">Stylists</span>
                            </a></li>
                            <li><a href="index.php#contact" class="flex items-center space-x-4 p-4 rounded-2xl text-gray-300 hover:bg-slate-800 hover:text-amber-500 transition-all duration-300 group">
                                <span class="w-10 h-10 rounded-xl bg-slate-800 group-hover:bg-amber-500/10 flex items-center justify-center transition-colors">
                                    <i class="fas fa-envelope text-lg"></i>
                                </span>
                                <span class="text-lg font-semibold uppercase tracking-wider">Contact</span>
                            </a></li>
                        </ul>
                    </nav>

                    <!-- Social Icons -->
                    <div class="mt-12 px-10">
                        <p class="text-[10px] uppercase font-bold text-slate-500 tracking-[0.2em] mb-4">Follow Us</p>
                        <div class="flex flex-wrap gap-3">
                            <?php foreach (getSiteSocialLinks($siteBranding) as $socialLink): ?>
                                <a href="<?php echo htmlspecialchars($socialLink['url'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo htmlspecialchars($socialLink['label'], ENT_QUOTES, 'UTF-8'); ?>" class="w-10 h-10 rounded-full border border-slate-700 flex items-center justify-center text-slate-400 hover:border-amber-500 hover:text-amber-500 transition-all">
                                    <i class="<?php echo htmlspecialchars($socialLink['icon'], ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true"></i>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Drawer Footer -->
                <div class="p-8 bg-slate-900/50 backdrop-blur-md border-t border-slate-800">
                    <?php if (isset($_SESSION['user_id'])) { ?>
                        <a href="user/dashboard.php" class="btn-primary flex items-center justify-center gap-3 w-full py-4 text-sm uppercase tracking-widest font-bold">
                            <i class="fas fa-user-circle"></i>
                            Dashboard
                        </a>
                    <?php } else { ?>
                        <div class="space-y-4">
                            <a href="login.php" class="flex items-center justify-center gap-3 w-full py-4 rounded-xl font-bold text-sm uppercase tracking-widest border border-slate-700 hover:bg-slate-800 transition-all">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </a>
                            <a href="signup.php" class="btn-primary flex items-center justify-center gap-3 w-full py-4 text-sm uppercase tracking-widest font-bold">
                                <i class="fas fa-user-plus"></i> Join Us
                            </a>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
