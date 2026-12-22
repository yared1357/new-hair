<?php
/**
 * Admin Dashboard
 * Eyoba Men's Hair Salon - Booking Management
 */

session_start();

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/calendar_utils.php';

// Load bookings from Database
$query = "SELECT * FROM bookings ORDER BY created_at DESC";
$result = $conn->query($query);
$bookings = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }
}

// Load counts
$servicesCount = 0;
try {
    $result = $conn->query("SELECT COUNT(*) as count FROM services");
    if ($result && $row = $result->fetch_assoc()) {
        $servicesCount = $row['count'];
    }
} catch (mysqli_sql_exception $e) {
    // Fallback if services table doesn't exist yet
    $servicesFile = __DIR__ . '/../data/services.json';
    if (file_exists($servicesFile)) {
        $servicesData = json_decode(file_get_contents($servicesFile), true);
        $servicesCount = is_array($servicesData) ? count($servicesData) : 0;
    }
}

// Load gallery count from JSON (Source of truth)
$galleryCount = 0;
$galleryFile = __DIR__ . '/../data/gallery.json';
if (file_exists($galleryFile)) {
    $galleryData = json_decode(file_get_contents($galleryFile), true);
    $galleryCount = is_array($galleryData) ? count($galleryData) : 0;
} else {
    // Legacy fallback attempt to DB
    try {
        $result = $conn->query("SELECT COUNT(*) as count FROM gallery");
        if ($result && $row = $result->fetch_assoc()) {
            $galleryCount = $row['count'];
        }
    } catch (mysqli_sql_exception $e) {
        $galleryCount = 0;
    }
}

try {
    $result = $conn->query("SELECT COUNT(*) as count FROM stylists");
    if ($result && $row = $result->fetch_assoc()) {
        $stylistCount = $row['count'];
    }
} catch (mysqli_sql_exception $e) {
    // Table might not exist yet
    $stylistCount = 0;
}

// Load messages count
$messagesCount = 0;
$unreadMessagesCount = 0;
try {
    $result = $conn->query("SELECT COUNT(*) as total, SUM(CASE WHEN status = 'unread' THEN 1 ELSE 0 END) as unread FROM contact_message");
    if ($result && $row = $result->fetch_assoc()) {
        $messagesCount = $row['total'];
        $unreadMessagesCount = $row['unread'] ?? 0;
    }
} catch (mysqli_sql_exception $e) {
    $messagesCount = 0;
}

// Load blogs count
$blogsCount = 0;
$blogFile = __DIR__ . '/../data/blog.json';
if (file_exists($blogFile)) {
    $blogData = json_decode(file_get_contents($blogFile), true);
    $blogsCount = is_array($blogData) ? count($blogData) : 0;
}

// Calculate statistics
$stats = [
    'total' => count($bookings),
    'pending' => 0,
    'confirmed' => 0,
    'completed' => 0,
    'cancelled' => 0,
    'today' => 0
];

$today = date('Y-m-d');

foreach ($bookings as $booking) {
    if ($booking['status'] === 'pending') $stats['pending']++;
    if ($booking['status'] === 'confirmed') $stats['confirmed']++;
    if ($booking['status'] === 'completed') $stats['completed']++;
    if ($booking['status'] === 'cancelled') $stats['cancelled']++;
    
    if ($booking['booking_date'] === $today) {
        $stats['today']++;
    }
}

// Sort bookings by created_at desc if not already (assuming JSON order is preserved)
// $bookings is already our list to iterate over
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Eyoba Men's Hair Salon</title>
    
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

        <!-- Overlay for mobile -->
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
                    <h2 class="text-xl font-bold hidden sm:block">Dashboard</h2>
                </div>

                <div class="flex items-center space-x-6">
                    <div class="flex items-center space-x-3">
                        <div class="text-right hidden sm:block">
                            <p class="text-[10px] text-amber-500 font-bold uppercase tracking-widest">Ethiopian Date</p>
                            <?php $todayEth = EthiopicCalendar::gregToEth(date('Y-m-d')); ?>
                            <p class="font-bold text-sm text-white"><?php echo "{$todayEth['day']} {$todayEth['month_name']}, {$todayEth['year']}"; ?></p>
                            <p class="text-[10px] text-gray-500 italic"><?php echo date('M d, Y'); ?></p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-slate-700 flex items-center justify-center border border-slate-600">
                             <i class="fas fa-user-tie text-gray-400"></i>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Scrollable Area -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-900 p-6">
                <!-- Statistics Cards -->
                <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4 md:gap-6 mb-8">
                    <div class="stat-card cursor-pointer hover:scale-[1.02] transition-all" onclick="window.location.hash = 'bookings-table'">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-400 text-sm mb-1">Total Bookings</p>
                                <h3 class="text-3xl font-bold gradient-text"><?php echo $stats['total']; ?></h3>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card cursor-pointer hover:scale-[1.02] transition-all" onclick="window.location.hash = 'bookings-table'">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-400 text-sm mb-1">Pending</p>
                                <h3 class="text-3xl font-bold text-yellow-400"><?php echo $stats['pending']; ?></h3>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card cursor-pointer hover:scale-[1.02] transition-all" onclick="window.location.hash = 'bookings-table'">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-400 text-sm mb-1">Confirmed</p>
                                <h3 class="text-3xl font-bold text-green-400"><?php echo $stats['confirmed']; ?></h3>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card cursor-pointer hover:scale-[1.02] transition-all" onclick="window.location.hash = 'bookings-table'">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-400 text-sm mb-1">Completed</p>
                                <h3 class="text-3xl font-bold text-blue-400"><?php echo $stats['completed']; ?></h3>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-check-double"></i>
                            </div>
                        </div>
                    </div>
 
                    <div class="stat-card cursor-pointer hover:scale-[1.02] transition-all" onclick="window.location.hash = 'bookings-table'">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-400 text-sm mb-1">Cancelled</p>
                                <h3 class="text-3xl font-bold text-red-500"><?php echo $stats['cancelled']; ?></h3>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-ban"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card cursor-pointer hover:scale-[1.02] transition-all" onclick="window.location.hash = 'bookings-table'">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-400 text-sm mb-1">Today's Requests</p>
                                <h3 class="text-3xl font-bold text-amber-400"><?php echo $stats['today']; ?></h3>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-calendar-day"></i>
                            </div>
                        </div>
                    </div>
 
                    <div class="stat-card cursor-pointer hover:scale-[1.02] transition-all" onclick="window.location.href = 'services.php'">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-400 text-sm mb-1">Total Services</p>
                                <h3 class="text-3xl font-bold text-purple-400"><?php echo $servicesCount; ?></h3>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-cut"></i>
                            </div>
                        </div>
                    </div>
 
                    <div class="stat-card cursor-pointer hover:scale-[1.02] transition-all" onclick="window.location.href = 'gallery.php'">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-400 text-sm mb-1">Gallery Images</p>
                                <h3 class="text-3xl font-bold text-pink-400"><?php echo $galleryCount; ?></h3>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-images"></i>
                            </div>
                        </div>
                    </div>
 
                    <div class="stat-card cursor-pointer hover:scale-[1.02] transition-all" onclick="window.location.href = 'stylists.php'">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-400 text-sm mb-1">Stylists</p>
                                <h3 class="text-3xl font-bold text-teal-400"><?php echo $stylistCount; ?></h3>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-user-tie"></i>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card cursor-pointer hover:scale-[1.02] transition-all" onclick="window.location.href = 'blog.php'">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-400 text-sm mb-1">Blog Posts</p>
                                <h3 class="text-3xl font-bold text-orange-400"><?php echo $blogsCount; ?></h3>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-newspaper"></i>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card cursor-pointer hover:scale-[1.02] transition-all" onclick="window.location.href = 'messages.php'">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-400 text-sm mb-1">Messages</p>
                                <h3 class="text-3xl font-bold text-indigo-400"><?php echo $messagesCount; ?></h3>
                                <?php if ($unreadMessagesCount > 0): ?>
                                    <span class="text-[10px] bg-amber-500/20 text-amber-500 px-2 py-0.5 rounded-full font-bold uppercase tracking-wider mt-1 inline-block"><?php echo $unreadMessagesCount; ?> New</span>
                                <?php endif; ?>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Bookings Table -->
                <div id="bookings-table" class="bg-slate-800 bg-opacity-50 backdrop-filter backdrop-blur-lg rounded-2xl p-6 border border-gray-700">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3">
                            <h2 class="text-xl font-bold gradient-text">Recent Bookings</h2>
                            <span class="text-[10px] bg-slate-700 px-2 py-0.5 rounded text-gray-400 font-bold uppercase tracking-wider">Top 3</span>
                        </div>
                        <a href="bookings.php" class="text-amber-500 hover:text-amber-400 font-bold text-sm flex items-center gap-2 transition-all">
                            View All Requests
                            <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Service</th>
                                    <th>Date & Time</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($bookings)): ?>
                                    <?php foreach (array_slice($bookings, 0, 3) as $booking): ?>
                                    <tr data-booking-id="<?php echo $booking['id']; ?>">
                                        <td class="font-mono">#<?php echo str_pad($booking['id'], 4, '0', STR_PAD_LEFT); ?></td>
                                        <td>
                                            <div class="font-semibold"><?php echo htmlspecialchars($booking['name']); ?></div>
                                            <?php if (isset($booking['email']) && $booking['email']): ?>
                                            <div class="text-xs text-gray-400"><?php echo htmlspecialchars($booking['email']); ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($booking['phone']); ?></td>
                                        <td><?php echo htmlspecialchars($booking['style_service']); ?></td>
                                        <td>
                                            <?php 
                                            $eth = EthiopicCalendar::gregToEth($booking['booking_date']); 
                                            $ethT = EthiopicCalendar::convertTimeToEth($booking['booking_time']);
                                            ?>
                                            <div class="text-xs font-bold text-amber-500"><?php echo "{$eth['day']} {$eth['month_name']}, {$eth['year']}"; ?></div>
                                            <div class="text-xs text-slate-200"><?php echo $ethT; ?></div>
                                            <div class="text-[10px] text-gray-500 italic mt-1"><?php echo date('M d, Y', strtotime($booking['booking_date'])); ?> (<?php echo htmlspecialchars($booking['booking_time']); ?>)</div>
                                        </td>
                                        <td>
                                            <span class="status-badge status-<?php echo $booking['status']; ?>">
                                                <?php echo ucfirst($booking['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="flex items-center gap-2">
                                                <!-- Action Buttons based on status -->
                                                <?php if($booking['status'] === 'pending'): ?>
                                                    <!-- Confirm -->
                                                    <button onclick="updateStatus(<?php echo $booking['id']; ?>, 'confirmed')" class="w-8 h-8 rounded-lg bg-green-500/10 text-green-500 flex items-center justify-center hover:bg-green-500 hover:text-white transition-all" title="Confirm Booking"><i class="fas fa-check"></i></button>
                                                    <button onclick="updateStatus(<?php echo $booking['id']; ?>, 'cancelled')" class="w-8 h-8 rounded-lg bg-red-500/10 text-red-500 flex items-center justify-center hover:bg-red-500 hover:text-white transition-all" title="Cancel Request"><i class="fas fa-times"></i></button>
                                                <?php endif; ?>

                                                <?php if($booking['status'] === 'confirmed'): ?>
                                                    <!-- Finalize: Completed or Absent -->
                                                    <button onclick="updateStatus(<?php echo $booking['id']; ?>, 'completed')" class="w-8 h-8 rounded-lg bg-blue-500/10 text-blue-500 flex items-center justify-center hover:bg-blue-500 hover:text-white transition-all" title="Mark as Completed"><i class="fas fa-check-double"></i></button>
                                                    <button onclick="updateStatus(<?php echo $booking['id']; ?>, 'absent')" class="w-8 h-8 rounded-lg bg-purple-500/10 text-purple-500 flex items-center justify-center hover:bg-purple-500 hover:text-white transition-all" title="Mark as Absent (No-show)"><i class="fas fa-user-slash"></i></button>
                                                    <button onclick="updateStatus(<?php echo $booking['id']; ?>, 'cancelled')" class="w-8 h-8 rounded-lg bg-red-500/10 text-red-500 flex items-center justify-center hover:bg-red-500 hover:text-white transition-all" title="Cancel Booking"><i class="fas fa-ban"></i></button>
                                                <?php endif; ?>

                                                <button onclick="viewBooking(<?php echo $booking['id']; ?>)" class="w-8 h-8 rounded-lg bg-gray-500/10 text-gray-400 flex items-center justify-center hover:bg-gray-700 hover:text-white transition-all" title="View Details"><i class="fas fa-eye"></i></button>
                                                <button onclick="deleteBooking(<?php echo $booking['id']; ?>)" class="w-8 h-8 rounded-lg bg-red-500/10 text-red-500 flex items-center justify-center hover:bg-red-600 hover:text-white transition-all" title="Delete"><i class="fas fa-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-gray-400 py-8">
                                            <i class="fas fa-inbox text-4xl mb-3 block"></i>
                                            No bookings found
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>
    
    <div id="booking-modal" class="fixed inset-0 bg-black/80 hidden items-center justify-center z-[60] backdrop-blur-md p-4">
        <div class="bg-slate-900 border border-white/5 rounded-[2rem] p-8 max-w-lg w-full">
            <h3 class="text-xl font-bold mb-6 text-amber-500">Booking Details</h3>
            <div id="booking-details" class="space-y-4 text-sm"></div>
            <button onclick="closeModal()" class="mt-8 w-full py-3 bg-slate-800 rounded-xl font-bold hover:bg-slate-700 transition-all">Close</button>
        </div>
    </div>

    <!-- Cancellation Reason Modal -->
    <div id="cancel-reason-modal" class="fixed inset-0 bg-black/80 hidden items-center justify-center z-[70] backdrop-blur-md p-4">
        <div class="bg-slate-900 border border-red-500/20 rounded-[2rem] p-8 max-w-md w-full">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-12 h-12 rounded-2xl bg-red-500/10 flex items-center justify-center text-red-500">
                    <i class="fas fa-ban text-xl"></i>
                </div>
                <h3 class="text-xl font-bold">Cancel Booking</h3>
            </div>
            
            <input type="hidden" id="cancel-booking-id">
            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-400 mb-2">Reason for Cancellation (Optional)</label>
                <textarea id="cancel-reason-text" rows="3" 
                          class="w-full px-4 py-3 rounded-xl bg-slate-800 border border-white/5 text-slate-200 focus:border-red-500 focus:outline-none transition-colors" 
                          placeholder="e.g. Schedule conflict, Stylist unavailable..."></textarea>
            </div>
            
            <div class="flex gap-4">
                <button onclick="closeCancelModal()" class="flex-1 py-3 px-4 rounded-xl bg-slate-800 text-slate-300 font-bold hover:bg-slate-700 transition-colors">Go Back</button>
                <button onclick="submitCancellation()" class="flex-1 py-3 px-4 rounded-xl bg-red-500 text-white font-bold hover:bg-red-600 transition-colors shadow-lg shadow-red-500/20">Cancel Appointment</button>
            </div>
        </div>
    </div>
    
    <script>
        // Update booking status
        function updateStatus(id, status) {
            if (status === 'cancelled') {
                document.getElementById('cancel-booking-id').value = id;
                document.getElementById('cancel-reason-modal').classList.remove('hidden');
                document.getElementById('cancel-reason-modal').classList.add('flex');
                return;
            }

            if(!confirm('Update status to ' + status + '?')) return;
            performUpdate(id, status);
        }

        function performUpdate(id, status, reason = '') {
            const formData = new URLSearchParams();
            formData.append('booking_id', id);
            formData.append('status', status);
            if(reason) formData.append('reason', reason);

            fetch('update_booking.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: formData.toString()
            }).then(r => r.json()).then(res => {
                if(res.success) location.reload(); else alert(res.message);
            });
        }

        function submitCancellation() {
            const id = document.getElementById('cancel-booking-id').value;
            const reason = document.getElementById('cancel-reason-text').value;
            performUpdate(id, 'cancelled', reason);
        }

        function closeCancelModal() {
            document.getElementById('cancel-reason-modal').classList.add('hidden');
            document.getElementById('cancel-reason-modal').classList.remove('flex');
        }

        function deleteBooking(id) {
            if(!confirm('Are you sure you want to delete this booking? This action cannot be undone.')) return;
            fetch('delete_booking.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `booking_id=${id}`
            }).then(r => r.json()).then(res => {
                if(res.success) location.reload(); else alert(res.message);
            });
        }
        
        // View booking details
        function viewBooking(bookingId) {
            fetch(`get_booking.php?id=${bookingId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const booking = data.booking;
                    document.getElementById('booking-details').innerHTML = `
                        <div class="space-y-4 text-sm">
                            <div class="grid grid-cols-2 gap-4">
                                <div><p class="text-slate-500 text-[10px] uppercase">ID</p><p class="font-bold">#${booking.id}</p></div>
                                <div><p class="text-slate-500 text-[10px] uppercase">Status</p><p class="font-bold uppercase text-amber-500">${booking.status}</p></div>
                            </div>
                            <div class="mt-4"><p class="text-slate-500 text-[10px] uppercase">Client</p><p class="font-bold">${booking.name}</p></div>
                            <div class="mt-4"><p class="text-slate-500 text-[10px] uppercase">Service</p><p class="font-bold">${booking.style_service}</p></div>
                            <div class="mt-4"><p class="text-slate-500 text-[10px] uppercase">Phone</p><p class="font-bold">${booking.phone}</p></div>
                            <div class="mt-4 text-amber-500 font-bold"><p class="text-slate-500 text-[10px] uppercase">Ethiopian Date & Time</p><p class="text-lg">${booking.eth_date_formatted} at ${booking.eth_time_formatted}</p></div>
                            <div class="mt-2 text-slate-500 text-[10px] italic">Gregorian: ${booking.booking_date} at ${booking.booking_time}</div>
                            <div class="mt-4"><p class="text-slate-500 text-[10px] uppercase">Message</p><p class="italic text-slate-400">"${booking.message || 'No message'}"</p></div>
                            ${booking.cancellation_reason ? `
                            <div class="mt-4 border-t border-red-500/10 pt-4">
                                <p class="text-red-500 text-[10px] uppercase">Cancellation Reason</p>
                                <p class="text-red-400/80 italic">"${booking.cancellation_reason}"</p>
                            </div>
                            ` : ''}
                        </div>
                    `;
                    document.getElementById('booking-modal').classList.remove('hidden');
                    document.getElementById('booking-modal').classList.add('flex');
                } else {
                    alert('Error loading booking details');
                }
            })
            .catch(error => {
                alert('An error occurred. Please try again.');
                console.error('Error:', error);
            });
        }
        
        // Close modal
        function closeModal() {
            document.getElementById('booking-modal').classList.add('hidden');
            document.getElementById('booking-modal').classList.remove('flex');
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const bookingModal = document.getElementById('booking-modal');
            const cancelModal = document.getElementById('cancel-reason-modal');
            if (event.target == bookingModal) closeModal();
            if (event.target == cancelModal) closeCancelModal();
        }
    </script>
</body>
</html>

