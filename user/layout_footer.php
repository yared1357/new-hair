        </div>
    </main>

    <!-- Mobile User Portal Bottom Navigation -->
    <div class="lg:hidden fixed bottom-0 left-0 right-0 z-[60] bg-[#0f172a]/80 backdrop-blur-xl border-t border-white/5 px-4 py-3 pb-8 safe-area-bottom shadow-[0_-10px_25px_rgba(0,0,0,0.5)]">
        <div class="flex items-center justify-between max-w-lg mx-auto">
            <!-- Services -->
            <a href="services.php" class="flex flex-col items-center gap-1 group">
                <div class="w-10 h-10 rounded-xl <?php echo $current_page == 'services.php' ? 'bg-amber-500 text-slate-900' : 'bg-slate-800 text-slate-400 group-hover:text-amber-500'; ?> flex items-center justify-center transition-all duration-300">
                    <i class="fas fa-concierge-bell text-lg"></i>
                </div>
                <span class="text-[9px] font-bold uppercase tracking-wider <?php echo $current_page == 'services.php' ? 'text-amber-500' : 'text-slate-500'; ?>">Services</span>
            </a>

            <!-- New Booking -->
            <a href="book_now.php" class="flex flex-col items-center gap-1 group">
                <div class="w-10 h-10 rounded-xl <?php echo $current_page == 'book_now.php' ? 'bg-amber-500 text-slate-900' : 'bg-slate-800 text-slate-400 group-hover:text-amber-500'; ?> flex items-center justify-center transition-all duration-300">
                    <i class="fas fa-plus-circle text-lg"></i>
                </div>
                <span class="text-[9px] font-bold uppercase tracking-wider <?php echo $current_page == 'book_now.php' ? 'text-amber-500' : 'text-slate-500'; ?>">Booking</span>
            </a>

            <!-- My Bookings -->
            <a href="bookings.php" class="flex flex-col items-center gap-1 group">
                <div class="w-10 h-10 rounded-xl <?php echo $current_page == 'bookings.php' ? 'bg-amber-500 text-slate-900' : 'bg-slate-800 text-slate-400 group-hover:text-amber-500'; ?> flex items-center justify-center transition-all duration-300">
                    <i class="fas fa-calendar-alt text-lg"></i>
                </div>
                <span class="text-[9px] font-bold uppercase tracking-wider <?php echo $current_page == 'bookings.php' ? 'text-amber-500' : 'text-slate-500'; ?>">My Style</span>
            </a>

            <!-- Profile -->
            <a href="profile.php" class="flex flex-col items-center gap-1 group">
                <div class="w-10 h-10 rounded-xl <?php echo $current_page == 'profile.php' ? 'bg-amber-500 text-slate-900' : 'bg-slate-800 text-slate-400 group-hover:text-amber-500'; ?> flex items-center justify-center transition-all duration-300">
                    <i class="fas fa-user text-lg"></i>
                </div>
                <span class="text-[9px] font-bold uppercase tracking-wider <?php echo $current_page == 'profile.php' ? 'text-amber-500' : 'text-slate-500'; ?>">Profile</span>
            </a>

            <!-- Security -->
            <a href="change_password.php" class="flex flex-col items-center gap-1 group">
                <div class="w-10 h-10 rounded-xl <?php echo $current_page == 'change_password.php' ? 'bg-amber-500 text-slate-900' : 'bg-slate-800 text-slate-400 group-hover:text-amber-500'; ?> flex items-center justify-center transition-all duration-300">
                    <i class="fas fa-shield-alt text-lg"></i>
                </div>
                <span class="text-[9px] font-bold uppercase tracking-wider <?php echo $current_page == 'change_password.php' ? 'text-amber-500' : 'text-slate-500'; ?>">Security</span>
            </a>
        </div>
    </div>
    
    <style>
        @media (max-width: 1024px) {
            main > div.flex-1 {
                padding-bottom: 90px !important; /* Extra padding for user bottom nav */
            }
        }
    </style>

    <script>
        function openUserLogoutModal() {
            const modal = document.getElementById('user-logout-modal');
            if (!modal) return;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeUserLogoutModal() {
            const modal = document.getElementById('user-logout-modal');
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') closeUserLogoutModal();
        });

        // Sidebar Toggle
        const toggleBtn = document.getElementById('sidebar-toggle');
        const sidebar = document.getElementById('user-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');

        if (toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            });
        }

        const closeBtn = document.getElementById('sidebar-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', () => {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            });
        }

        if (backdrop) {
            backdrop.addEventListener('click', () => {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            });
        }

        // Active Link Highlight (already handled by PHP but mobile might need interaction)
        // ... any other common JS ...
    </script>
</body>
</html>
