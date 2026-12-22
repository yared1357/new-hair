<?php
/**
 * User Dashboard Overview
 */
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/calendar_utils.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Get Stats
$stats_query = "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
    SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed,
    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed
FROM bookings WHERE user_id = ?";
$stmt = $conn->prepare($stats_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stats = $stmt->get_result()->fetch_assoc();

// Get Recent Bookings
$bookings_query = "SELECT * FROM bookings WHERE user_id = ? ORDER BY created_at DESC LIMIT 5";
$stmt = $conn->prepare($bookings_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$recent_bookings = $stmt->get_result();

include 'layout_header.php';
?>

<!-- Welcome Banner -->
<div class="glass-card rounded-[2rem] p-6 lg:p-12 mb-10 overflow-hidden relative">
    <div class="relative z-10 flex flex-row justify-between items-center gap-4">
        <div>
            <h2 class="text-xl lg:text-4xl font-bold">Hello, <span class="text-amber-500"><?php echo explode(' ', $_SESSION['user_name'])[0]; ?>!</span></h2>
            <p class="text-[10px] lg:text-sm text-slate-400 mt-1">Welcome back to <?php echo htmlspecialchars($siteBranding['site_name'], ENT_QUOTES, 'UTF-8'); ?>!</p>
        </div>
         <a href="book_now.php" class="inline-flex items-center gap-2 lg:gap-3 px-4 py-3 lg:px-8 lg:py-4 rounded-xl lg:rounded-2xl gradient-btn text-xs lg:text-base whitespace-nowrap">
            <i class="fas fa-calendar-plus"></i>
            <span>Book Now</span>
        </a>
    </div>
    
    <!-- Decorative Blobs -->
    <div class="absolute top-0 right-0 w-64 h-64 bg-amber-500/10 blur-[100px] rounded-full translate-x-1/2 -translate-y-1/2"></div>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-10">
    <div class="glass-card p-6 rounded-3xl">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-2xl bg-slate-800 flex items-center justify-center text-slate-400">
                <i class="fas fa-calendar-check text-xl"></i>
            </div>
            <span class="text-[10px] font-bold text-slate-500 uppercase">Lifetime</span>
        </div>
        <h3 class="text-3xl font-bold mb-1"><?php echo $stats['total'] ?? 0; ?></h3>
        <p class="text-sm text-slate-500">Total Bookings</p>
    </div>

    <div class="glass-card p-6 rounded-3xl border-l-4 border-l-amber-500">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-500/10 flex items-center justify-center text-amber-500">
                <i class="fas fa-clock text-xl"></i>
            </div>
            <span class="text-[10px] font-bold text-amber-500 uppercase">Action Needed</span>
        </div>
        <h3 class="text-3xl font-bold mb-1"><?php echo $stats['pending'] ?? 0; ?></h3>
        <p class="text-sm text-slate-500">Pending Approval</p>
    </div>

    <div class="glass-card p-6 rounded-3xl border-l-4 border-l-green-500">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-2xl bg-green-500/10 flex items-center justify-center text-green-500">
                <i class="fas fa-check-circle text-xl"></i>
            </div>
            <span class="text-[10px] font-bold text-green-500 uppercase">Confirmed</span>
        </div>
        <h3 class="text-3xl font-bold mb-1"><?php echo $stats['confirmed'] ?? 0; ?></h3>
        <p class="text-sm text-slate-500">Upcoming Sessions</p>
    </div>

    <div class="glass-card p-6 rounded-3xl border-l-4 border-l-blue-500">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-2xl bg-blue-500/10 flex items-center justify-center text-blue-500">
                <i class="fas fa-history text-xl"></i>
            </div>
            <span class="text-[10px] font-bold text-blue-500 uppercase">Completed</span>
        </div>
        <h3 class="text-3xl font-bold mb-1"><?php echo $stats['completed'] ?? 0; ?></h3>
        <p class="text-sm text-slate-500">Grooming History</p>
    </div>
</div>

<!-- Recent Appointments -->
<div class="glass-card rounded-[2rem] p-8 lg:p-10 mb-10">
    <div class="flex items-center justify-between mb-8">
        <h3 class="text-2xl font-bold">Recent Appointments</h3>
        <a href="bookings.php" class="text-amber-500 hover:text-amber-400 font-semibold text-sm flex items-center gap-2">
            View All
            <i class="fas fa-arrow-right text-xs"></i>
        </a>
    </div>

    <?php if ($recent_bookings->num_rows > 0): ?>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-left text-slate-500 text-xs uppercase tracking-widest border-b border-white/5">
                        <th class="pb-4 font-bold">Service</th>
                        <th class="pb-4 font-bold">Date & Time</th>
                        <th class="pb-4 font-bold">Status</th>
                        <th class="pb-4 font-bold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    <?php while ($row = $recent_bookings->fetch_assoc()): ?>
                        <tr class="group">
                            <td class="py-5">
                                <span class="font-bold text-slate-200 group-hover:text-amber-500 transition-colors"><?php echo htmlspecialchars($row['style_service']); ?></span>
                            </td>
                            <td class="py-5">
                                <div class="flex flex-col">
                                    <?php 
                                    $eth = EthiopicCalendar::gregToEth($row['booking_date']); 
                                    $ethTime = EthiopicCalendar::convertTimeToEth($row['booking_time']);
                                    ?>
                                    <span class="text-sm font-medium text-amber-500"><?php echo "{$eth['day']} {$eth['month_name']}, {$eth['year']}"; ?></span>
                                    <span class="text-xs text-slate-400"><?php echo $ethTime; ?></span>
                                    <span class="text-[10px] text-slate-600 mt-1 italic"><?php echo date('M d, Y', strtotime($row['booking_date'])); ?> (<?php echo htmlspecialchars($row['booking_time']); ?>)</span>
                                </div>
                            </td>
                            <td class="py-5">
                                <span class="status-badge status-<?php echo $row['status']; ?>">
                                    <?php echo ucfirst($row['status']); ?>
                                </span>
                            </td>
                            <td class="py-5">
                                <div class="flex items-center gap-2">
                                    <a href="booking_details.php?id=<?php echo $row['id']; ?>" class="w-9 h-9 flex items-center justify-center rounded-xl bg-slate-800 text-slate-400 hover:text-white hover:bg-slate-700 transition-all">
                                        <i class="fas fa-eye text-sm"></i>
                                    </a>
                                    <?php if ($row['status'] == 'pending' || $row['status'] == 'confirmed'): ?>
                                        <button onclick="cancelBooking(<?php echo $row['id']; ?>)" class="w-9 h-9 flex items-center justify-center rounded-xl bg-red-500/10 text-red-400 hover:bg-red-500/20 transition-all">
                                            <i class="fas fa-times text-sm"></i>
                                        </button>
                                    <?php
        endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php
    endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php
else: ?>
        <div class="text-center py-12">
            <div class="w-16 h-16 bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-500">
                <i class="fas fa-calendar-times text-2xl"></i>
            </div>
            <p class="text-slate-400 font-medium">No bookings found yet.</p>
            <a href="book_now.php" class="text-amber-500 hover:underline mt-2 inline-block">Book your first style now</a>
        </div>
    <?php
endif; ?>
</div>

<!-- Dashboard items end -->

<!-- Cancellation Modal (Shared) -->
<div id="cancel-modal" class="fixed inset-0 bg-black/80 z-[100] hidden items-center justify-center p-4 backdrop-blur-md">
    <div class="glass-card rounded-[2rem] p-8 max-w-md w-full animate-in zoom-in duration-300">
        <div class="flex items-center gap-4 mb-6">
            <div class="w-12 h-12 rounded-2xl bg-red-500/10 flex items-center justify-center text-red-500">
                <i class="fas fa-exclamation-triangle text-xl"></i>
            </div>
            <div>
                <h3 class="text-xl font-bold">Cancel Appointment</h3>
                <p class="text-xs text-slate-400 uppercase font-bold tracking-widest">Confirmation Required</p>
            </div>
        </div>

        <form action="cancel_booking.php" method="POST">
            <input type="hidden" name="booking_id" id="cancel_booking_id">
            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-300 mb-2 font-bold">Reason for Cancellation <span class="text-slate-500 font-normal">(Optional)</span></label>
                <textarea name="reason" rows="3" class="w-full px-4 py-3 rounded-xl bg-slate-800 border border-white/5 text-slate-200 focus:border-amber-500 focus:outline-none transition-colors" placeholder="Let us know why you are cancelling..."></textarea>
            </div>
            
            <div class="flex gap-4">
                <button type="button" onclick="closeCancelModal()" class="flex-1 py-3 px-4 rounded-xl bg-slate-800 text-slate-300 font-bold hover:bg-slate-700 transition-colors">Go Back</button>
                <button type="submit" class="flex-1 py-3 px-4 rounded-xl bg-red-500 text-white font-bold hover:bg-red-600 transition-colors shadow-lg shadow-red-500/20">Cancel Booking</button>
            </div>
        </form>
    </div>
</div>

<script>
    function cancelBooking(id) {
        document.getElementById('cancel_booking_id').value = id;
        document.getElementById('cancel-modal').classList.remove('hidden');
        document.getElementById('cancel-modal').classList.add('flex');
    }

    function closeCancelModal() {
        document.getElementById('cancel-modal').classList.add('hidden');
        document.getElementById('cancel-modal').classList.remove('flex');
    }
</script>

<?php include 'layout_footer.php'; ?>
