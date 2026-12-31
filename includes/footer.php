    <?php
    $siteContactItems = getSiteContactItems($siteBranding);
    $siteAddresses = array_values(array_filter($siteContactItems, static fn(array $item): bool => $item['type'] === 'address'));
    $sitePhones = array_values(array_filter($siteContactItems, static fn(array $item): bool => $item['type'] === 'phone'));
    $siteSocialLinks = getSiteSocialLinks($siteBranding);
    ?>
    <!-- Standard Footer - Hidden on Mobile for App Feeling -->
    <footer class="branding-footer border-t border-gray-800 py-12 hidden md:block" style="background-color: <?php echo htmlspecialchars($siteBranding['footer_bg_color'], ENT_QUOTES, 'UTF-8'); ?>; color: <?php echo htmlspecialchars($siteBranding['footer_text_color'], ENT_QUOTES, 'UTF-8'); ?>">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-[repeat(auto-fit,minmax(160px,1fr))] items-start gap-8 text-left">
                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-semibold mb-4 text-amber-500">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="index.php#home" class="text-gray-400 hover:text-amber-500 transition-colors text-sm">Home</a></li>
                        <li><a href="index.php#services" class="text-gray-400 hover:text-amber-500 transition-colors text-sm">Services</a></li>
                        <li><a href="index.php#gallery" class="text-gray-400 hover:text-amber-500 transition-colors text-sm">Gallery</a></li>
                        <li><a href="index.php#blog" class="text-gray-400 hover:text-amber-500 transition-colors text-sm">Blogs</a></li>
                        </ul>
                </div>
                
                <!-- Contact Info -->
                <div>
                    <h4 class="text-lg font-semibold mb-4 text-amber-500">Address</h4>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <?php foreach ($siteAddresses as $contactItem): ?>
                            <li class="flex items-start space-x-3">
                                <i class="<?php echo htmlspecialchars($contactItem['icon'], ENT_QUOTES, 'UTF-8'); ?> text-amber-500 mt-1"></i>
                                <span><?php echo nl2br(htmlspecialchars($contactItem['value'], ENT_QUOTES, 'UTF-8')); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-4 text-amber-500">Social Media</h4>
                    <div class="flex flex-wrap gap-3">
                        <?php foreach ($siteSocialLinks as $socialLink): ?>
                            <a href="<?php echo htmlspecialchars($socialLink['url'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo htmlspecialchars($socialLink['label'], ENT_QUOTES, 'UTF-8'); ?>" class="w-10 h-10 bg-slate-800 rounded-full flex items-center justify-center hover:bg-amber-500 transition-colors duration-300">
                                <i class="<?php echo htmlspecialchars($socialLink['icon'], ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <?php if ($sitePhones): ?>
                    <div>
                        <h4 class="text-lg font-semibold mb-4 text-amber-500">Phone Numbers</h4>
                        <ul class="space-y-3 text-sm text-gray-400">
                            <?php foreach ($sitePhones as $phoneItem): ?>
                                <li class="flex items-center space-x-3">
                                    <i class="<?php echo htmlspecialchars($phoneItem['icon'], ENT_QUOTES, 'UTF-8'); ?> text-amber-500"></i>
                                    <a href="tel:<?php echo htmlspecialchars(preg_replace('/[^0-9+]/', '', $phoneItem['value']), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($phoneItem['value'], ENT_QUOTES, 'UTF-8'); ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Copyright -->
            <div class="border-t border-gray-800 mt-8 pt-8 text-center">
                <p class="text-gray-400 text-sm leading-relaxed">
                    Copyright &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8'); ?>. All rights reserved. | Designed by Y-Global System Solution
                </p>
            </div>
        </div>
    </footer>
    
    <!-- Mobile App-Like Bottom Navigation -->
    <div class="branding-mobile-footer md:hidden fixed bottom-0 left-0 right-0 z-[100] backdrop-blur-lg border-t border-white/10 px-6 py-3 pb-6 safe-area-bottom shadow-[0_-10px_25px_rgba(0,0,0,0.5)]" style="background-color: <?php echo htmlspecialchars($siteBranding['footer_bg_color'], ENT_QUOTES, 'UTF-8'); ?>">
        <div class="flex items-center justify-between max-w-md mx-auto">
            <!-- Styles (Services) -->
            <a href="index.php#services" class="flex flex-col items-center gap-1 group">
                <div class="w-10 h-10 rounded-2xl bg-white/5 flex items-center justify-center group-hover:bg-amber-500/10 transition-colors">
                    <i class="fas fa-scissors text-gray-400 group-hover:text-amber-500 text-lg transition-colors"></i>
                </div>
                <span class="text-[10px] font-bold text-gray-500 group-hover:text-amber-500 uppercase tracking-widest">Styles</span>
            </a>

            <!-- Stylists -->
            <a href="index.php#stylists" class="flex flex-col items-center gap-1 group">
                <div class="w-10 h-10 rounded-2xl bg-white/5 flex items-center justify-center group-hover:bg-amber-500/10 transition-colors">
                    <i class="fas fa-user-tie text-gray-400 group-hover:text-amber-500 text-lg transition-colors"></i>
                </div>
                <span class="text-[10px] font-bold text-gray-500 group-hover:text-amber-500 uppercase tracking-widest">Stylists</span>
            </a>

            <!-- Sign Up -->
            <a href="signup.php" class="flex flex-col items-center gap-1 group">
                <div class="mobile-signup-icon w-10 h-10 shrink-0 rounded-2xl flex items-center justify-center border border-white/20 transition-colors" style="background-color: <?php echo htmlspecialchars($siteBranding['header_bg_color'], ENT_QUOTES, 'UTF-8'); ?>;">
                    <i class="fas fa-user-plus text-lg transition-colors" style="color: <?php echo htmlspecialchars($siteBranding['header_text_color'], ENT_QUOTES, 'UTF-8'); ?>;" aria-hidden="true"></i>
                </div>
                <span class="mobile-signup-label whitespace-nowrap text-[9px] font-bold uppercase" style="color: <?php echo htmlspecialchars($siteBranding['header_text_color'], ENT_QUOTES, 'UTF-8'); ?>;">Sign Up</span>
            </a>

            <!-- Login / Portal -->
            <?php if (isset($_SESSION['user_id'])) { ?>
                <a href="user/dashboard.php" class="flex flex-col items-center gap-1 group">
                    <div class="w-10 h-10 rounded-2xl bg-amber-500/20 shadow-lg shadow-amber-500/10 flex items-center justify-center">
                        <i class="fas fa-th-large text-amber-500 text-lg"></i>
                    </div>
                    <span class="text-[10px] font-bold text-amber-500 uppercase tracking-widest">Portal</span>
                </a>
            <?php } else { ?>
                <a href="login.php" class="flex flex-col items-center gap-1 group">
                    <div class="w-10 h-10 rounded-2xl bg-white/5 flex items-center justify-center group-hover:bg-amber-500/10 transition-colors">
                        <i class="fas fa-sign-in-alt text-gray-400 group-hover:text-amber-500 text-lg transition-colors"></i>
                    </div>
                    <span class="text-[10px] font-bold text-gray-500 group-hover:text-amber-500 uppercase tracking-widest">Login</span>
                </a>
            <?php } ?>
        </div>
    </div>
    
    <!-- JavaScript -->
    <script src="assets/js/main.js?v=<?php echo time(); ?>"></script>
</body>
</html>
