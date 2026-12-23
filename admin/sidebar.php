<?php
/**
 * Admin Sidebar Component
 */
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/admin_roles.php';
require_once __DIR__ . '/../includes/site_branding.php';
$siteBranding = loadSiteBranding($conn);
if (!array_key_exists('admin_is_super_admin', $_SESSION)) {
    $_SESSION['admin_is_super_admin'] = isSuperAdmin($conn, (int) ($_SESSION['admin_id'] ?? 0));
}

// Get counts for notifications
$pendingCount = 0;
$result = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE status = 'pending'");
if ($result && $row = $result->fetch_assoc()) {
    $pendingCount = $row['count'];
}

$unreadMessagesCount = 0;
// Ensure table exists before querying count
$conn->query("CREATE TABLE IF NOT EXISTS contact_message (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    email VARCHAR(255),
    message TEXT NOT NULL,
    status ENUM('unread', 'read') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
$resMsg = $conn->query("SELECT COUNT(*) as count FROM contact_message WHERE status = 'unread'");
if ($resMsg && $rowMsg = $resMsg->fetch_assoc()) {
    $unreadMessagesCount = $rowMsg['count'];
}

$currentPage = basename($_SERVER['PHP_SELF']);
?>

<aside id="sidebar" class="sidebar bg-slate-900 border-r border-slate-700 flex-shrink-0 transition-all duration-300 w-64 fixed inset-y-0 left-0 z-50 md:relative md:translate-x-0 transform -translate-x-full">
    <div class="h-full flex flex-col">
        <!-- Sidebar Header -->
        <div class="p-6 flex items-center justify-between h-20 border-b border-slate-700">
            <div class="flex items-center space-x-3 logo-area overflow-hidden">
                <?php if (!empty($siteBranding['logo_mime']) || !empty($siteBranding['logo_path'])): ?>
                    <img src="<?php echo !empty($siteBranding['logo_mime']) ? '../site_logo.php' : '../' . htmlspecialchars($siteBranding['logo_path'], ENT_QUOTES, 'UTF-8'); ?>"
                         alt="<?php echo htmlspecialchars($siteBranding['site_name'], ENT_QUOTES, 'UTF-8'); ?> logo"
                         class="h-10 w-10 flex-shrink-0 rounded-full bg-slate-800 object-contain">
                <?php else: ?>
                    <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full" style="background-color: <?php echo htmlspecialchars($siteBranding['primary_color'], ENT_QUOTES, 'UTF-8'); ?>">
                        <i class="fas fa-cut text-slate-900 text-lg"></i>
                    </div>
                <?php endif; ?>
                <span class="font-bold text-xl gradient-text whitespace-nowrap sidebar-text"><?php echo htmlspecialchars($siteBranding['site_name'], ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
            <!-- Close button for mobile -->
            <button id="closeSidebar" class="md:hidden text-gray-400 hover:text-white">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto py-6 px-3 space-y-2">
            <a href="dashboard.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl <?php echo $currentPage == 'dashboard.php' ? 'bg-amber-500/10 text-amber-500 border border-amber-500/20' : 'text-gray-400 hover:bg-slate-800 hover:text-white transition-colors'; ?>">
                <i class="fas fa-home w-5 text-center"></i>
                <span class="sidebar-text font-medium">Dashboard</span>
            </a>

            <!-- New Booking Request Link with Notification -->
            <a href="bookings.php" class="flex items-center justify-between px-4 py-3 rounded-xl <?php echo $currentPage == 'bookings.php' ? 'bg-amber-500/10 text-amber-500 border border-amber-500/20' : 'text-gray-400 hover:bg-slate-800 hover:text-white transition-colors'; ?>">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-calendar-check w-5 text-center"></i>
                    <span class="sidebar-text font-medium">Booking Requests</span>
                </div>
                <?php if ($pendingCount > 0): ?>
                    <span class="bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full sidebar-text animate-pulse">
                        <?php echo $pendingCount; ?>
                    </span>
                <?php endif; ?>
            </a>

            <a href="services.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl <?php echo $currentPage == 'services.php' ? 'bg-amber-500/10 text-amber-500 border border-amber-500/20' : 'text-gray-400 hover:bg-slate-800 hover:text-white transition-colors'; ?>">
                <i class="fas fa-scissors w-5 text-center"></i>
                <span class="sidebar-text font-medium">Services</span>
            </a>

            <a href="gallery.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl <?php echo $currentPage == 'gallery.php' ? 'bg-amber-500/10 text-amber-500 border border-amber-500/20' : 'text-gray-400 hover:bg-slate-800 hover:text-white transition-colors'; ?>">
                <i class="fas fa-images w-5 text-center"></i>
                <span class="sidebar-text font-medium">Gallery</span>
            </a>

            <a href="blog.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl <?php echo $currentPage == 'blog.php' ? 'bg-amber-500/10 text-amber-500 border border-amber-500/20' : 'text-gray-400 hover:bg-slate-800 hover:text-white transition-colors'; ?>">
                <i class="fas fa-newspaper w-5 text-center"></i>
                <span class="sidebar-text font-medium">Blog & Transform</span>
            </a>

            <a href="stylists.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl <?php echo $currentPage == 'stylists.php' ? 'bg-amber-500/10 text-amber-500 border border-amber-500/20' : 'text-gray-400 hover:bg-slate-800 hover:text-white transition-colors'; ?>">
                <i class="fas fa-user-tie w-5 text-center"></i>
                <span class="sidebar-text font-medium">Stylists</span>
            </a>

            <a href="messages.php" class="flex items-center justify-between px-4 py-3 rounded-xl <?php echo $currentPage == 'messages.php' ? 'bg-amber-500/10 text-amber-500 border border-amber-500/20' : 'text-gray-400 hover:bg-slate-800 hover:text-white transition-colors'; ?>">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-comment-dots w-5 text-center"></i>
                    <span class="sidebar-text font-medium">Messages</span>
                </div>
                <?php if ($unreadMessagesCount > 0): ?>
                    <span class="bg-blue-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full sidebar-text animate-pulse">
                        <?php echo $unreadMessagesCount; ?>
                    </span>
                <?php endif; ?>
            </a>

            <?php if (!empty($_SESSION['admin_is_super_admin'])): ?>
            <a href="admins.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl <?php echo $currentPage == 'admins.php' ? 'bg-amber-500/10 text-amber-500 border border-amber-500/20' : 'text-gray-400 hover:bg-slate-800 hover:text-white transition-colors'; ?>">
                <i class="fas fa-users-cog w-5 text-center"></i>
                <span class="sidebar-text font-medium">Manage Admins</span>
            </a>
            <a href="branding.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl <?php echo $currentPage == 'branding.php' ? 'bg-amber-500/10 text-amber-500 border border-amber-500/20' : 'text-gray-400 hover:bg-slate-800 hover:text-white transition-colors'; ?>">
                <i class="fas fa-palette w-5 text-center"></i>
                <span class="sidebar-text font-medium">Site Branding</span>
            </a>
            <a href="contact_social.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl <?php echo $currentPage == 'contact_social.php' ? 'bg-amber-500/10 text-amber-500 border border-amber-500/20' : 'text-gray-400 hover:bg-slate-800 hover:text-white transition-colors'; ?>">
                <i class="fas fa-address-book w-5 text-center"></i>
                <span class="sidebar-text font-medium">Contact & Social</span>
            </a>
            <a href="hero_slides.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl <?php echo $currentPage == 'hero_slides.php' ? 'bg-amber-500/10 text-amber-500 border border-amber-500/20' : 'text-gray-400 hover:bg-slate-800 hover:text-white transition-colors'; ?>">
                <i class="fas fa-images w-5 text-center"></i>
                <span class="sidebar-text font-medium">Homepage Slider</span>
            </a>
            <?php endif; ?>
            
            <a href="../index.php" target="_blank" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-400 hover:bg-slate-800 hover:text-white transition-colors">
                <i class="fas fa-external-link-alt w-5 text-center"></i>
                <span class="sidebar-text font-medium">View Website</span>
            </a>

            <div class="my-6 border-t border-slate-700 mx-4"></div>

            <a href="change_password.php" class="flex items-center space-x-3 px-4 py-3 rounded-xl <?php echo $currentPage == 'change_password.php' ? 'bg-amber-500/10 text-amber-500 border border-amber-500/20' : 'text-gray-400 hover:bg-slate-800 hover:text-white transition-colors'; ?>">
                <i class="fas fa-key w-5 text-center"></i>
                <span class="sidebar-text font-medium">Change Password</span>
            </a>
            
            <button type="button" onclick="openAdminLogoutModal()" class="flex w-full items-center space-x-3 px-4 py-3 rounded-xl text-red-400 hover:bg-red-500/10 hover:text-red-300 transition-colors">
                <i class="fas fa-sign-out-alt w-5 text-center"></i>
                <span class="sidebar-text font-medium">Logout</span>
            </button>
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-slate-700 sidebar-text">
            <div class="bg-slate-800/50 rounded-lg p-3">
                <p class="text-xs text-gray-400">Logged in as</p>
                <p class="font-semibold text-sm truncate"><?php echo htmlspecialchars($_SESSION['admin_name'] ?? $_SESSION['admin_username'] ?? 'Admin'); ?></p>
            </div>
        </div>
    </div>
</aside>

<!-- Admin Mobile Bottom Navigation -->
<div class="md:hidden fixed bottom-0 left-0 right-0 z-[60] bg-slate-900/90 backdrop-blur-xl border-t border-slate-700 px-2 py-3 pb-8 safe-area-bottom shadow-[0_-10px_30px_rgba(0,0,0,0.6)]">
    <div class="grid grid-cols-6 gap-1 max-w-lg mx-auto">
        <!-- Dashboard -->
        <a href="dashboard.php" class="flex flex-col items-center gap-1 group">
            <div class="w-9 h-9 rounded-xl <?php echo $currentPage == 'dashboard.php' ? 'bg-amber-500 text-slate-900 shadow-lg shadow-amber-500/20' : 'bg-slate-800 text-slate-400'; ?> flex items-center justify-center transition-all">
                <i class="fas fa-home text-base"></i>
            </div>
            <span class="text-[8px] font-bold uppercase tracking-tighter <?php echo $currentPage == 'dashboard.php' ? 'text-amber-500' : 'text-slate-500'; ?>">Home</span>
        </a>

        <!-- Bookings -->
        <a href="bookings.php" class="flex flex-col items-center gap-1 group relative">
            <div class="w-9 h-9 rounded-xl <?php echo $currentPage == 'bookings.php' ? 'bg-amber-500 text-slate-900 shadow-lg shadow-amber-500/20' : 'bg-slate-800 text-slate-400'; ?> flex items-center justify-center transition-all">
                <i class="fas fa-calendar-check text-base"></i>
            </div>
            <?php if ($pendingCount > 0): ?>
                <span class="absolute top-0 right-0 -mr-1 -mt-1 w-3.5 h-3.5 bg-red-500 text-white text-[7px] font-black rounded-full flex items-center justify-center border-2 border-slate-900">
                    <?php echo $pendingCount; ?>
                </span>
            <?php endif; ?>
            <span class="text-[8px] font-bold uppercase tracking-tighter <?php echo $currentPage == 'bookings.php' ? 'text-amber-500' : 'text-slate-500'; ?>">Books</span>
        </a>

        <!-- Services -->
        <a href="services.php" class="flex flex-col items-center gap-1 group">
            <div class="w-9 h-9 rounded-xl <?php echo $currentPage == 'services.php' ? 'bg-amber-500 text-slate-900 shadow-lg shadow-amber-500/20' : 'bg-slate-800 text-slate-400'; ?> flex items-center justify-center transition-all">
                <i class="fas fa-scissors text-base"></i>
            </div>
            <span class="text-[8px] font-bold uppercase tracking-tighter <?php echo $currentPage == 'services.php' ? 'text-amber-500' : 'text-slate-500'; ?>">Styles</span>
        </a>

        <!-- Gallery -->
        <a href="gallery.php" class="flex flex-col items-center gap-1 group">
            <div class="w-9 h-9 rounded-xl <?php echo $currentPage == 'gallery.php' ? 'bg-amber-500 text-slate-900 shadow-lg shadow-amber-500/20' : 'bg-slate-800 text-slate-400'; ?> flex items-center justify-center transition-all">
                <i class="fas fa-images text-base"></i>
            </div>
            <span class="text-[8px] font-bold uppercase tracking-tighter <?php echo $currentPage == 'gallery.php' ? 'text-amber-500' : 'text-slate-500'; ?>">Media</span>
        </a>

        <!-- Stylists -->
        <a href="stylists.php" class="flex flex-col items-center gap-1 group">
            <div class="w-9 h-9 rounded-xl <?php echo $currentPage == 'stylists.php' ? 'bg-amber-500 text-slate-900 shadow-lg shadow-amber-500/20' : 'bg-slate-800 text-slate-400'; ?> flex items-center justify-center transition-all">
                <i class="fas fa-user-tie text-base"></i>
            </div>
            <span class="text-[8px] font-bold uppercase tracking-tighter <?php echo $currentPage == 'stylists.php' ? 'text-amber-500' : 'text-slate-500'; ?>">Teams</span>
        </a>

        <!-- Messages -->
        <a href="messages.php" class="flex flex-col items-center gap-1 group relative">
            <div class="w-9 h-9 rounded-xl <?php echo $currentPage == 'messages.php' ? 'bg-amber-500 text-slate-900 shadow-lg shadow-amber-500/20' : 'bg-slate-800 text-slate-400'; ?> flex items-center justify-center transition-all">
                <i class="fas fa-comment-dots text-base"></i>
            </div>
            <?php if ($unreadMessagesCount > 0): ?>
                <span class="absolute top-0 right-0 -mr-1 -mt-1 w-3.5 h-3.5 bg-blue-500 text-white text-[7px] font-black rounded-full flex items-center justify-center border-2 border-slate-900">
                    <?php echo $unreadMessagesCount; ?>
                </span>
            <?php endif; ?>
            <span class="text-[8px] font-bold uppercase tracking-tighter <?php echo $currentPage == 'messages.php' ? 'text-amber-500' : 'text-slate-500'; ?>">Inbox</span>
        </a>
    </div>
</div>

<style>
    @media (max-width: 768px) {
        body {
            padding-bottom: 90px !important;
        }
    }
</style>

<div id="admin-logout-modal" class="fixed inset-0 z-[200] hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="admin-logout-title">
    <button type="button" onclick="closeAdminLogoutModal()" class="absolute inset-0 bg-black/75 backdrop-blur-sm" aria-label="Close logout confirmation"></button>
    <div class="relative z-10 w-full max-w-sm rounded-2xl border border-slate-700 bg-slate-900 p-6 shadow-2xl">
        <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-red-500/10 text-red-400">
            <i class="fas fa-sign-out-alt text-xl"></i>
        </div>
        <h2 id="admin-logout-title" class="text-xl font-bold text-white">Are you sure you want to log out?</h2>
        <p class="mt-2 text-sm text-slate-400">Your current admin session will end.</p>
        <div class="mt-6 flex gap-3">
            <button type="button" onclick="closeAdminLogoutModal()" class="flex-1 rounded-xl bg-slate-800 px-4 py-3 font-semibold text-slate-300 hover:bg-slate-700">Cancel</button>
            <a href="logout.php" class="flex-1 rounded-xl bg-red-500 px-4 py-3 text-center font-semibold text-white hover:bg-red-600">Log Out</a>
        </div>
    </div>
</div>

<script>
    function openAdminLogoutModal() {
        const modal = document.getElementById('admin-logout-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeAdminLogoutModal() {
        const modal = document.getElementById('admin-logout-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('DOMContentLoaded', () => {
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('toggleSidebar');
        const mobileToggleBtn = document.getElementById('mobileToggle');
        const closeSidebarBtn = document.getElementById('closeSidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const sidebarTexts = document.querySelectorAll('.sidebar-text');
        
        const toggleSidebar = () => {
             if(window.innerWidth >= 768) {
                 sidebar.classList.toggle('w-64');
                 sidebar.classList.toggle('w-20');
                 sidebarTexts.forEach(t => t.classList.toggle('hidden'));
                 
                 // Save state
                 localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('w-20'));
             } else {
                 sidebar.classList.toggle('-translate-x-full');
                 sidebarOverlay.classList.toggle('hidden');
             }
        };

        [toggleBtn, mobileToggleBtn, closeSidebarBtn, sidebarOverlay].forEach(el => {
            if (el) el.addEventListener('click', toggleSidebar);
        });

        // Restore state
        if (window.innerWidth >= 768 && localStorage.getItem('sidebarCollapsed') === 'true') {
            toggleSidebar();
        }
    });
</script>
