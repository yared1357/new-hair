<?php
/**
 * User Dashboard Header
 */
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/site_branding.php';
$siteBranding = loadSiteBranding($conn);
$siteName = htmlspecialchars($siteBranding['site_name'], ENT_QUOTES, 'UTF-8');
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo $siteName; ?></title>
    <link rel="icon" type="<?php echo htmlspecialchars($siteBranding['logo_mime'] ?: 'image/x-icon', ENT_QUOTES, 'UTF-8'); ?>" href="<?php echo !empty($siteBranding['logo_path']) ? '../' . htmlspecialchars($siteBranding['logo_path'], ENT_QUOTES, 'UTF-8') : (!empty($siteBranding['logo_mime']) ? '../site_logo.php' : '../assets/images/favicon.ico'); ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/custom.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap');

        :root {
            --accent-gold: <?php echo htmlspecialchars($siteBranding['primary_color'], ENT_QUOTES, 'UTF-8'); ?>;
            --accent-gold-light: color-mix(in srgb, var(--accent-gold) 70%, white);
            --button-color: <?php echo htmlspecialchars($siteBranding['button_color'], ENT_QUOTES, 'UTF-8'); ?>;
            --body-bg-color: <?php echo htmlspecialchars($siteBranding['body_bg_color'], ENT_QUOTES, 'UTF-8'); ?>;
            --body-text-color: <?php echo htmlspecialchars($siteBranding['body_text_color'], ENT_QUOTES, 'UTF-8'); ?>;
        }
        .text-amber-500 { color: var(--accent-gold) !important; }
        .bg-amber-500 { background-color: var(--accent-gold) !important; }
        .bg-amber-500\/10 { background-color: color-mix(in srgb, var(--accent-gold) 10%, transparent) !important; }
        .bg-amber-500\/20 { background-color: color-mix(in srgb, var(--accent-gold) 20%, transparent) !important; }
        .border-amber-500 { border-color: var(--accent-gold) !important; }
        .hover\:text-amber-500:hover { color: var(--accent-gold) !important; }
        .hover\:bg-amber-500:hover { background-color: var(--accent-gold) !important; }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--body-bg-color);
            color: var(--body-text-color);
        }

        .user-sidebar {
            background: rgba(30, 41, 59, 0.8);
            backdrop-filter: blur(12px);
            border-right: 1px solid rgba(255, 255, 255, 0.05);
        }

        .nav-link {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .nav-link.active {
            background: linear-gradient(90deg, color-mix(in srgb, var(--accent-gold) 15%, transparent) 0%, transparent 100%);
            color: var(--accent-gold);
            border-left: 4px solid var(--accent-gold);
        }

        .glass-card {
            background: rgba(30, 41, 59, 0.5);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.3s ease;
        }

        .glass-card:hover {
            border-color: rgba(245, 158, 11, 0.3);
            transform: translateY(-2px);
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-pending { background: rgba(234, 179, 8, 0.1); color: #eab308; }
        .status-confirmed { background: rgba(34, 197, 94, 0.1); color: #22c55e; }
        .status-completed { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
        .status-cancelled { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
        .status-absent { background: rgba(168, 85, 247, 0.1); color: #a855f7; }

        .gradient-btn {
            background: linear-gradient(135deg, var(--accent-gold-light) 0%, var(--accent-gold) 100%);
            color: #0f172a;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .gradient-btn:hover {
            box-shadow: 0 4px 15px color-mix(in srgb, var(--accent-gold) 40%, transparent);
            transform: scale(1.02);
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #475569; }
    </style>
</head>
<body class="flex h-screen overflow-hidden">
    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebar-backdrop" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden backdrop-blur-sm"></div>

    <!-- Sidebar -->
    <aside id="user-sidebar" class="user-sidebar fixed lg:static inset-y-0 left-0 w-72 z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col">
        <div class="p-8 border-b border-white/5 relative">
            <!-- Mobile Close Button -->
            <button id="sidebar-close" class="lg:hidden absolute top-4 right-4 w-8 h-8 flex items-center justify-center rounded-lg bg-white/5 text-slate-400 hover:text-white transition-all">
                <i class="fas fa-times"></i>
            </button>
            <div class="flex items-center gap-4">
                <?php if (!empty($siteBranding['logo_path']) || !empty($siteBranding['logo_mime'])): ?>
                    <img src="<?php echo !empty($siteBranding['logo_path']) ? '../' . htmlspecialchars($siteBranding['logo_path'], ENT_QUOTES, 'UTF-8') : '../site_logo.php'; ?>" alt="" class="h-12 w-12 rounded-2xl bg-slate-800 object-contain">
                <?php else: ?>
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center shadow-lg" style="background-color: <?php echo htmlspecialchars($siteBranding['primary_color'], ENT_QUOTES, 'UTF-8'); ?>">
                        <i class="fas fa-cut text-slate-900 text-xl"></i>
                    </div>
                <?php endif; ?>
                <div>
                    <h2 class="text-xl font-bold tracking-tight"><?php echo $siteName; ?></h2>
                    <p class="text-xs text-amber-500 font-medium uppercase tracking-widest">Customer Portal</p>
                </div>
            </div>
        </div>

        <nav class="flex-1 p-6 space-y-2 overflow-y-auto">
            <a href="dashboard.php" class="nav-link flex items-center gap-4 px-4 py-3.5 rounded-2xl group <?php echo $current_page == 'dashboard.php' ? 'active' : 'text-slate-400 hover:text-white hover:bg-white/5'; ?>">
                <i class="fas fa-th-large w-5 text-center text-lg group-hover:scale-110 transition-transform"></i>
                <span class="font-medium">Overview</span>
            </a>
            <a href="bookings.php" class="nav-link flex items-center gap-4 px-4 py-3.5 rounded-2xl group <?php echo $current_page == 'bookings.php' ? 'active' : 'text-slate-400 hover:text-white hover:bg-white/5'; ?>">
                <i class="fas fa-calendar-alt w-5 text-center text-lg group-hover:scale-110 transition-transform"></i>
                <span class="font-medium">My Bookings</span>
            </a>
            <a href="services.php" class="nav-link flex items-center gap-4 px-4 py-3.5 rounded-2xl group <?php echo $current_page == 'services.php' ? 'active' : 'text-slate-400 hover:text-white hover:bg-white/5'; ?>">
                <i class="fas fa-concierge-bell w-5 text-center text-lg group-hover:scale-110 transition-transform"></i>
                <span class="font-medium">Services</span>
            </a>
            <a href="book_now.php" class="nav-link flex items-center gap-4 px-4 py-3.5 rounded-2xl group <?php echo $current_page == 'book_now.php' ? 'active' : 'text-slate-400 hover:text-white hover:bg-white/5'; ?>">
                <i class="fas fa-plus-circle w-5 text-center text-lg group-hover:scale-110 transition-transform"></i>
                <span class="font-medium">Book Service</span>
            </a>
            
            <div class="pt-8 pb-4">
                <span class="px-4 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Personal</span>
            </div>

            <a href="profile.php" class="nav-link flex items-center gap-4 px-4 py-3.5 rounded-2xl group <?php echo $current_page == 'profile.php' ? 'active' : 'text-slate-400 hover:text-white hover:bg-white/5'; ?>">
                <i class="fas fa-user w-5 text-center text-lg group-hover:scale-110 transition-transform"></i>
                <span class="font-medium">My Profile</span>
            </a>
            <a href="change_password.php" class="nav-link flex items-center gap-4 px-4 py-3.5 rounded-2xl group <?php echo $current_page == 'change_password.php' ? 'active' : 'text-slate-400 hover:text-white hover:bg-white/5'; ?>">
                <i class="fas fa-shield-alt w-5 text-center text-lg group-hover:scale-110 transition-transform"></i>
                <span class="font-medium">Security</span>
            </a>
            
            <button type="button" onclick="openUserLogoutModal()" class="flex items-center gap-4 px-4 py-3.5 rounded-2xl text-red-400 hover:bg-red-500/10 transition-colors mt-auto">
                <i class="fas fa-sign-out-alt w-5 text-center text-lg"></i>
                <span class="font-medium">Sign Out</span>
            </button>
        </nav>

        <div class="p-6">
            <div class="glass-card p-4 rounded-2xl">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-slate-700 overflow-hidden flex-shrink-0">
                        <?php if (isset($_SESSION['user_image']) && $_SESSION['user_image']): ?>
                            <img src="../assets/images/profiles/<?php echo $_SESSION['user_image']; ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center text-slate-500">
                                <i class="fas fa-user"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-bold truncate"><?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
                        <p class="text-[10px] text-slate-500 truncate"><?php echo htmlspecialchars($_SESSION['user_phone']); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <!-- Logout Confirmation Modal -->
    <div id="user-logout-modal" class="fixed inset-0 z-[200] hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="user-logout-title">
        <button type="button" onclick="closeUserLogoutModal()" class="absolute inset-0 bg-black/75 backdrop-blur-sm" aria-label="Close logout confirmation"></button>
        <div class="relative z-10 w-full max-w-sm rounded-2xl border border-white/10 bg-slate-900 p-6 shadow-2xl">
            <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-red-500/10 text-red-400">
                <i class="fas fa-sign-out-alt text-xl"></i>
            </div>
            <h2 id="user-logout-title" class="text-xl font-bold">Are you sure you want to log out?</h2>
            <p class="mt-2 text-sm text-slate-400">You will need to sign in again to access your bookings and profile.</p>
            <div class="mt-6 flex gap-3">
                <button type="button" onclick="closeUserLogoutModal()" class="flex-1 rounded-xl bg-slate-800 px-4 py-3 font-semibold text-slate-300 hover:bg-slate-700">Cancel</button>
                <a href="../logout_user.php" class="flex-1 rounded-xl bg-red-500 px-4 py-3 text-center font-semibold text-white hover:bg-red-600">Log Out</a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col overflow-hidden relative">
        <!-- Top Nav -->
        <header class="h-20 flex items-center justify-between px-4 lg:px-10 border-b border-white/5 sticky top-0 z-30 bg-[#0f172a]/80 backdrop-blur-lg">
            <div class="flex items-center gap-4">
                <button id="sidebar-toggle" class="lg:hidden w-10 h-10 flex items-center justify-center rounded-xl bg-slate-800 text-slate-400">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="text-lg font-semibold lg:text-xl">
                    <?php 
                        if($current_page == 'dashboard.php') echo 'Dashboard Overview';
                        elseif($current_page == 'bookings.php') echo 'My Reservations';
                        elseif($current_page == 'services.php') echo 'Available Services';
                        elseif($current_page == 'book_now.php') echo 'New Booking';
                        elseif($current_page == 'profile.php') echo 'Account Settings';
                        elseif($current_page == 'change_password.php') echo 'Security Settings';
                    ?>
                </h1>
            </div>

            <div class="flex items-center gap-4">
                <div class="hidden md:flex flex-col text-right">
                    <span class="text-[10px] text-slate-500 uppercase font-bold tracking-tight"><?php echo date('l'); ?></span>
                    <span class="text-sm font-medium"><?php echo date('F d, Y'); ?></span>
                </div>
                <div class="w-px h-8 bg-white/10 hidden md:block"></div>
                <button class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-800 text-slate-400 hover:text-white transition-colors">
                    <i class="fas fa-bell"></i>
                </button>
            </div>
        </header>

        <!-- Content Area -->
        <div class="flex-1 overflow-y-auto p-4 lg:p-10">
