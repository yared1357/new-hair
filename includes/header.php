<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/site_branding.php';
$siteBranding = loadSiteBranding($conn);
$siteName = htmlspecialchars($siteBranding['site_name'], ENT_QUOTES, 'UTF-8');
$headerPhones = array_values(array_filter(getSiteContactItems($siteBranding), static fn(array $item): bool => $item['type'] === 'phone'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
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
            --button-color: <?php echo htmlspecialchars($siteBranding['button_color'], ENT_QUOTES, 'UTF-8'); ?>;
            --button-text-color: <?php echo getBrandingButtonTextColor($siteBranding['button_color']); ?>;
            --body-bg-color: <?php echo htmlspecialchars($siteBranding['body_bg_color'], ENT_QUOTES, 'UTF-8'); ?>;
            --body-text-color: <?php echo htmlspecialchars($siteBranding['body_text_color'], ENT_QUOTES, 'UTF-8'); ?>;
            --header-bg-color: <?php echo htmlspecialchars($siteBranding['header_bg_color'], ENT_QUOTES, 'UTF-8'); ?>;
            --header-text-color: <?php echo htmlspecialchars($siteBranding['header_text_color'], ENT_QUOTES, 'UTF-8'); ?>;
            --footer-text-color: <?php echo htmlspecialchars($siteBranding['footer_text_color'], ENT_QUOTES, 'UTF-8'); ?>;
        }
        body.site-theme {
            background-color: var(--body-bg-color) !important;
            color: var(--body-text-color) !important;
        }
        body.site-theme > section {
            background-color: var(--body-bg-color) !important;
        }
        #services .service-card-theme,
        #blog .blog-card-theme,
        #stylists .stylist-card-theme,
        #stylists .stylist-card-details {
            background-color: var(--body-bg-color) !important;
        }
        .branding-header { color: var(--header-text-color); }
        .branding-header * { color: var(--header-text-color) !important; }
        .branding-mobile-drawer { color: var(--header-text-color); }
        .branding-header .gradient-text,
        .branding-mobile-drawer .gradient-text {
            background: none !important;
            -webkit-text-fill-color: var(--header-text-color) !important;
        }
        #services .gradient-text,
        #blog h2 .gradient-text,
        #gallery h2 .gradient-text,
        #stylists h2 .gradient-text {
            background: none !important;
            color: var(--button-color) !important;
            -webkit-text-fill-color: var(--button-color) !important;
        }
        #services .service-price {
            border-color: color-mix(in srgb, var(--button-color) 20%, transparent) !important;
            background-color: color-mix(in srgb, var(--button-color) 10%, transparent) !important;
            color: var(--body-text-color) !important;
        }
        #services .service-card-theme h3,
        #services .service-card-theme p,
        #services .service-price,
        #blog .blog-card-theme h3,
        #blog .blog-card-theme p,
        #stylists .stylist-card-theme h3 {
            color: var(--body-text-color) !important;
        }
        #contact-modal .gradient-text {
            background: none !important;
            color: var(--button-color) !important;
            -webkit-text-fill-color: var(--button-color) !important;
        }
        #contact-modal input:focus,
        #contact-modal textarea:focus {
            border-color: var(--button-color) !important;
            box-shadow: 0 0 0 2px color-mix(in srgb, var(--button-color) 40%, transparent) !important;
        }
        #contact-modal #contact-form .btn-primary,
        #contact-modal #contact-form .btn-primary:hover {
            background: var(--button-color) !important;
            color: var(--button-text-color) !important;
        }
        .branding-mobile-drawer * { color: var(--header-text-color) !important; }
        .branding-footer,
        .branding-mobile-footer { color: var(--footer-text-color); }
        .text-amber-500 { color: var(--accent-gold) !important; }
        .text-amber-400 { color: var(--accent-gold-light) !important; }
        .bg-amber-500 { background-color: var(--accent-gold) !important; }
        .bg-amber-500\/10 { background-color: color-mix(in srgb, var(--accent-gold) 10%, transparent) !important; }
        .bg-amber-500\/20 { background-color: color-mix(in srgb, var(--accent-gold) 20%, transparent) !important; }
        .border-amber-500 { border-color: var(--accent-gold) !important; }
        .border-amber-500\/20 { border-color: color-mix(in srgb, var(--accent-gold) 20%, transparent) !important; }
        .hover\:text-amber-500:hover { color: var(--accent-gold) !important; }
        .hover\:bg-amber-500:hover { background-color: var(--accent-gold) !important; }
        body > section .hover\:bg-amber-500:hover { background-color: var(--button-color) !important; }
        body > section button.hover\:bg-amber-500:hover { color: var(--button-text-color) !important; }
        body > section .hover\:text-amber-500:hover { color: var(--button-color) !important; }
        body > section .group:hover .group-hover\:text-amber-500 { color: var(--button-color) !important; }
        #blog-grid .branding-button:hover {
            border-color: color-mix(in srgb, var(--button-color) 30%, transparent) !important;
            background-color: color-mix(in srgb, var(--button-color) 10%, transparent) !important;
            color: var(--button-color) !important;
            transform: none !important;
            box-shadow: none !important;
        }
        .branding-button {
            border-color: color-mix(in srgb, var(--button-color) 30%, transparent) !important;
            background-color: color-mix(in srgb, var(--button-color) 10%, transparent) !important;
            color: var(--button-color) !important;
        }
        .branding-button:hover {
            border-color: color-mix(in srgb, var(--button-color) 30%, transparent) !important;
            background-color: color-mix(in srgb, var(--button-color) 10%, transparent) !important;
            color: var(--button-color) !important;
            transform: none !important;
            box-shadow: none !important;
        }
        #gallery-cta .btn-secondary {
            border-color: var(--button-color) !important;
            color: var(--button-color) !important;
        }
        #gallery-cta .btn-secondary:hover {
            background: transparent !important;
            color: var(--button-color) !important;
            transform: none !important;
            box-shadow: none !important;
        }
        body > #blog-detail-dialog .hover\:bg-amber-500:hover { background-color: var(--button-color) !important; }
        body > #blog-detail-dialog button.hover\:bg-amber-500:hover { color: var(--button-text-color) !important; }
        .branding-header .hover\:text-amber-500:hover,
        .branding-mobile-drawer .hover\:text-amber-500:hover { color: var(--header-text-color) !important; }
        .branding-footer .hover\:text-amber-500:hover,
        .branding-mobile-footer .hover\:text-amber-500:hover { color: var(--footer-text-color) !important; }
        #contact.bg-amber-500 {
            background-color: var(--button-color) !important;
            color: var(--button-text-color) !important;
        }
        .from-amber-500 { --tw-gradient-from: var(--accent-gold) var(--tw-gradient-from-position) !important; }
        .to-yellow-400 { --tw-gradient-to: var(--accent-gold-light) var(--tw-gradient-to-position) !important; }
        .branding-footer *,
        .branding-mobile-footer * { color: var(--footer-text-color) !important; }
        .branding-mobile-footer .mobile-signup-icon {
            background-color: var(--header-bg-color) !important;
        }
        .branding-mobile-footer .mobile-signup-icon i,
        .branding-mobile-footer .mobile-signup-label {
            color: var(--header-text-color) !important;
        }
        .branding-header .header-signup,
        .branding-mobile-drawer .header-signup {
            background: var(--header-bg-color) !important;
            color: var(--header-text-color) !important;
            box-shadow: none !important;
        }
        .branding-header .header-signup:hover,
        .branding-mobile-drawer .header-signup:hover {
            background: var(--header-bg-color) !important;
            color: var(--header-text-color) !important;
        }
    </style>
    
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Favicon -->
    <link rel="icon" type="<?php echo htmlspecialchars($siteBranding['logo_mime'] ?: 'image/x-icon', ENT_QUOTES, 'UTF-8'); ?>" href="<?php echo !empty($siteBranding['logo_path']) ? htmlspecialchars($siteBranding['logo_path'], ENT_QUOTES, 'UTF-8') : (!empty($siteBranding['logo_mime']) ? 'site_logo.php' : 'assets/images/favicon.ico'); ?>">
</head>
<body class="site-theme bg-gray-900 text-white">
    
    <!-- Header / Navigation -->
    <header class="branding-header fixed w-full top-0 z-50 transition-all duration-300" style="background-color: <?php echo htmlspecialchars($siteBranding['header_bg_color'], ENT_QUOTES, 'UTF-8'); ?>; color: <?php echo htmlspecialchars($siteBranding['header_text_color'], ENT_QUOTES, 'UTF-8'); ?>; backdrop-filter: blur(10px);">
        <nav class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <?php if (!empty($siteBranding['logo_path']) || !empty($siteBranding['logo_mime'])): ?>
                        <img src="<?php echo htmlspecialchars(!empty($siteBranding['logo_path']) ? $siteBranding['logo_path'] : 'site_logo.php', ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo $siteName; ?> logo" class="h-12 w-12 rounded-full bg-slate-800 object-contain">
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
                    <?php if (!empty($headerPhones)): ?>
                        <details class="phone-menu relative">
                            <summary class="flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-full border border-white/20 text-white transition-colors hover:border-white/50 hover:bg-white/10" aria-label="Show phone numbers">
                                <i class="fas fa-phone text-sm" aria-hidden="true"></i>
                            </summary>
                            <div class="absolute right-0 top-12 z-[60] w-52 rounded-xl border border-slate-700 bg-slate-950 p-2 shadow-2xl">
                                <?php foreach ($headerPhones as $headerPhone): ?>
                                    <a href="tel:<?php echo htmlspecialchars(preg_replace('/[^0-9+]/', '', $headerPhone['value']), ENT_QUOTES, 'UTF-8'); ?>" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-gray-200 hover:bg-slate-800 hover:text-amber-500">
                                        <i class="fas fa-phone text-xs text-amber-500" aria-hidden="true"></i>
                                        <span><?php echo htmlspecialchars($headerPhone['value'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </details>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['user_id'])) { ?>
                        <a href="user/dashboard.php" class="btn-secondary inline-block px-6 py-2">
                           <i class="fas fa-user-circle mr-2"></i>Portal
                        </a>
                    <?php } else { ?>
                        <a href="login.php" class="hover:text-amber-500 transition-colors font-medium">Login</a>
                        <a href="signup.php" class="header-signup btn-primary inline-block px-5 py-2 text-sm">
                           Sign Up
                        </a>
                    <?php } ?>
                </div>
                
                <!-- Mobile Header Controls -->
                <div class="flex items-center gap-2 md:hidden">
                    <?php if (!empty($headerPhones)): ?>
                        <details class="phone-menu relative">
                            <summary class="flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-full border border-white/20 text-white focus:outline-none" aria-label="Show phone numbers">
                                <i class="fas fa-phone text-sm" aria-hidden="true"></i>
                            </summary>
                            <div class="absolute right-0 top-12 z-[60] w-52 rounded-xl border border-slate-700 bg-slate-950 p-2 shadow-2xl">
                                <?php foreach ($headerPhones as $headerPhone): ?>
                                    <a href="tel:<?php echo htmlspecialchars(preg_replace('/[^0-9+]/', '', $headerPhone['value']), ENT_QUOTES, 'UTF-8'); ?>" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-gray-200 hover:bg-slate-800 hover:text-amber-500">
                                        <i class="fas fa-phone text-xs text-amber-500" aria-hidden="true"></i>
                                        <span><?php echo htmlspecialchars($headerPhone['value'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </details>
                    <?php endif; ?>
                    <button id="mobile-menu-btn" class="flex h-10 w-10 items-center justify-center text-white focus:outline-none" aria-label="Open navigation menu">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </nav>
    </header>
    
    <!-- Mobile Menu Drawer -->
    <div id="mobile-menu" class="fixed inset-0 z-[130] hidden">
        <!-- Backdrop -->
        <div id="mobile-menu-backdrop" class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity duration-300"></div>
        
        <!-- Drawer -->
        <div id="mobile-menu-drawer" class="branding-mobile-drawer absolute inset-y-0 right-0 w-[80%] max-w-sm shadow-2xl transform translate-x-full transition-transform duration-500 ease-out border-l border-slate-700/50" style="background-color: <?php echo htmlspecialchars($siteBranding['header_bg_color'], ENT_QUOTES, 'UTF-8'); ?>; color: <?php echo htmlspecialchars($siteBranding['header_text_color'], ENT_QUOTES, 'UTF-8'); ?>">
            <div class="flex flex-col h-full">
                <!-- Drawer Header -->
                <div class="flex items-center justify-between p-6 border-b border-slate-800">
                    <div class="flex items-center space-x-3">
                        <?php if (!empty($siteBranding['logo_path']) || !empty($siteBranding['logo_mime'])): ?>
                            <img src="<?php echo htmlspecialchars(!empty($siteBranding['logo_path']) ? '../' . $siteBranding['logo_path'] : '../site_logo.php', ENT_QUOTES, 'UTF-8'); ?>" alt="" class="h-10 w-10 rounded-xl bg-slate-800 object-contain">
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
                <div class="flex-1 overflow-y-auto py-4">
                    <nav class="px-4">
                        <ul class="space-y-1">
                            <li><a href="index.php#home" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-gray-300 hover:bg-slate-800 hover:text-amber-500 transition-colors group">
                                <span class="w-9 h-9 rounded-lg bg-slate-800 group-hover:bg-amber-500/10 flex items-center justify-center transition-colors">
                                    <i class="fas fa-home text-sm"></i>
                                </span>
                                <span class="text-sm font-medium">Home</span>
                            </a></li>
                            <li><a href="index.php#services" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-gray-300 hover:bg-slate-800 hover:text-amber-500 transition-colors group">
                                <span class="w-9 h-9 rounded-lg bg-slate-800 group-hover:bg-amber-500/10 flex items-center justify-center transition-colors">
                                    <i class="fas fa-scissors text-sm"></i>
                                </span>
                                <span class="text-sm font-medium">Services</span>
                            </a></li>
                            <li><a href="index.php#gallery" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-gray-300 hover:bg-slate-800 hover:text-amber-500 transition-colors group">
                                <span class="w-9 h-9 rounded-lg bg-slate-800 group-hover:bg-amber-500/10 flex items-center justify-center transition-colors">
                                    <i class="fas fa-images text-sm"></i>
                                </span>
                                <span class="text-sm font-medium">Gallery</span>
                            </a></li>
                            <li><a href="index.php#blog" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-gray-300 hover:bg-slate-800 hover:text-amber-500 transition-colors group">
                                <span class="w-9 h-9 rounded-lg bg-slate-800 group-hover:bg-amber-500/10 flex items-center justify-center transition-colors">
                                    <i class="fas fa-newspaper text-sm"></i>
                                </span>
                                <span class="text-sm font-medium">Blogs</span>
                            </a></li>
                            <li><a href="index.php#stylists" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-gray-300 hover:bg-slate-800 hover:text-amber-500 transition-colors group">
                                <span class="w-9 h-9 rounded-lg bg-slate-800 group-hover:bg-amber-500/10 flex items-center justify-center transition-colors">
                                    <i class="fas fa-user-tie text-sm"></i>
                                </span>
                                <span class="text-sm font-medium">Stylists</span>
                            </a></li>
                            <li><a href="index.php#contact" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-gray-300 hover:bg-slate-800 hover:text-amber-500 transition-colors group">
                                <span class="w-9 h-9 rounded-lg bg-slate-800 group-hover:bg-amber-500/10 flex items-center justify-center transition-colors">
                                    <i class="fas fa-envelope text-sm"></i>
                                </span>
                                <span class="text-sm font-medium">Contact</span>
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
                <div class="sticky bottom-0 z-20 p-4 sm:p-6 bg-slate-900/95 backdrop-blur-md border-t border-slate-800">
                    <?php if (isset($_SESSION['user_id'])) { ?>
                        <a href="user/dashboard.php" class="btn-primary flex items-center justify-center gap-3 w-full py-4 text-sm uppercase tracking-widest font-bold">
                            <i class="fas fa-user-circle"></i>
                            Dashboard
                        </a>
                    <?php } else { ?>
                        <div class="grid grid-cols-2 gap-3">
                            <a href="login.php" class="flex items-center justify-center gap-2 w-full py-4 rounded-xl font-bold text-sm border border-slate-700 hover:bg-slate-800 transition-all">
                                <i class="fas fa-sign-in-alt"></i>
                                <span>Login</span>
                            </a>
                            <a href="signup.php" class="header-signup btn-primary flex items-center justify-center gap-2 w-full py-4 rounded-xl text-sm font-bold">
                                <i class="fas fa-user-plus"></i>
                                <span>Sign Up</span>
                            </a>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
