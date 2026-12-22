<?php
/**
 * User Bookings List
 */
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/calendar_utils.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Get Search/Filter
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';

// Base query
$query = "SELECT * FROM bookings WHERE user_id = ? AND user_hidden = 0";
$params = [$user_id];
$types = "i";

if ($status_filter) {
    $query .= " AND status = ?";
    $params[] = $status_filter;
    $types .= "s";
}

$query .= " ORDER BY booking_date DESC, booking_time DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$bookings = $stmt->get_result();

include 'layout_header.php';
?>

<!-- Filter Bar -->
<div class="flex flex-col md:flex-row gap-4 mb-8">
    <div class="flex-1 flex gap-2 overflow-x-auto pb-2 md:pb-0">
        <a href="bookings.php" class="px-5 py-2.5 rounded-xl text-sm font-bold whitespace-nowrap <?php echo $status_filter == '' ? 'bg-amber-500 text-slate-900 shadow-lg shadow-amber-500/20' : 'bg-slate-800 text-slate-400 hover:text-white'; ?>">All Appointments</a>
        <a href="bookings.php?status=pending" class="px-5 py-2.5 rounded-xl text-sm font-bold whitespace-nowrap <?php echo $status_filter == 'pending' ? 'bg-amber-500 text-slate-900 shadow-lg shadow-amber-500/20' : 'bg-slate-800 text-slate-400 hover:text-white'; ?>">Pending</a>
        <a href="bookings.php?status=confirmed" class="px-5 py-2.5 rounded-xl text-sm font-bold whitespace-nowrap <?php echo $status_filter == 'confirmed' ? 'bg-amber-500 text-slate-900 shadow-lg shadow-amber-500/20' : 'bg-slate-800 text-slate-400 hover:text-white'; ?>">Confirmed</a>
        <a href="bookings.php?status=completed" class="px-5 py-2.5 rounded-xl text-sm font-bold whitespace-nowrap <?php echo $status_filter == 'completed' ? 'bg-amber-500 text-slate-900 shadow-lg shadow-amber-500/20' : 'bg-slate-800 text-slate-400 hover:text-white'; ?>">Completed</a>
        <a href="bookings.php?status=absent" class="px-5 py-2.5 rounded-xl text-sm font-bold whitespace-nowrap <?php echo $status_filter == 'absent' ? 'bg-amber-500 text-slate-900 shadow-lg shadow-amber-500/20' : 'bg-slate-800 text-slate-400 hover:text-white'; ?>">Absent</a>
        <a href="bookings.php?status=cancelled" class="px-5 py-2.5 rounded-xl text-sm font-bold whitespace-nowrap <?php echo $status_filter == 'cancelled' ? 'bg-amber-500 text-slate-900 shadow-lg shadow-amber-500/20' : 'bg-slate-800 text-slate-400 hover:text-white'; ?>">Cancelled</a>
    </div>
    
    <a href="book_now.php" class="px-6 py-2.5 rounded-xl gradient-btn text-sm flex items-center justify-center gap-2">
        <i class="fas fa-plus"></i>
        New Booking
    </a>
</div>

<div class="space-y-4">
    <?php if ($bookings->num_rows > 0): ?>
        <?php while ($row = $bookings->fetch_assoc()): ?>
            <div class="glass-card rounded-3xl p-6 md:p-8 flex flex-col md:flex-row md:items-center justify-between gap-6 transition-all hover:border-amber-500/20 overflow-hidden relative">
                <!-- Service Info -->
                <div class="flex items-center gap-6">
                    <div class="w-16 h-16 rounded-2xl bg-slate-800 flex flex-col items-center justify-center flex-shrink-0 text-amber-500">
                        <?php $eth = EthiopicCalendar::gregToEth($row['booking_date']); ?>
                        <span class="text-[10px] font-bold uppercase tracking-tight text-slate-500"><?php echo $eth['month_name']; ?></span>
                        <span class="text-2xl font-black leading-none"><?php echo $eth['day']; ?></span>
                        <span class="text-[10px] font-bold text-slate-600 mt-1"><?php echo $eth['year']; ?></span>
                    </div>
                    <div>
                        <h4 class="text-xl font-bold mb-1"><?php echo htmlspecialchars($row['style_service']); ?></h4>
                        <div class="flex flex-wrap items-center gap-y-1 gap-x-4">
                            <span class="text-amber-500 text-sm flex items-center gap-2">
                                <i class="far fa-clock"></i>
                                <?php echo EthiopicCalendar::convertTimeToEth($row['booking_time']); ?>
                                <span class="text-slate-600 text-xs italic ml-2">(<?php echo htmlspecialchars($row['booking_time']); ?> GC)</span>
                            </span>
                            <span class="text-slate-500 text-sm flex items-center gap-2">
                                <i class="fas fa-barcode text-amber-500/50"></i>
                                ID: #<?php echo str_pad($row['id'], 5, '0', STR_PAD_LEFT); ?>
                            </span>
                        </div>
                        <?php if ($row['status'] == 'cancelled' && $row['cancellation_reason']): ?>
                            <div class="mt-2 text-xs text-red-400/80 italic flex items-center gap-2">
                                <i class="fas fa-info-circle"></i>
                                Reason: <?php echo htmlspecialchars($row['cancellation_reason']); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Status & Actions -->
                <div class="flex flex-col md:items-end gap-3 z-10">
                    <div class="flex flex-col md:items-end gap-1">
                        <span class="status-badge status-<?php echo $row['status']; ?> self-start md:self-auto">
                            <?php echo ucfirst($row['status']); ?>
                        </span>
                        <?php if ($row['status'] == 'cancelled'): ?>
                            <span class="text-[10px] font-bold uppercase tracking-tight <?php echo ($row['cancelled_by'] == 'admin') ? 'text-red-400' : 'text-slate-500'; ?> px-2 mb-1">
                                <?php echo ($row['cancelled_by'] == 'admin') ? 'by Salon' : 'by You'; ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="flex items-center gap-2">
                        <a href="booking_details.php?id=<?php echo $row['id']; ?>" class="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 font-bold text-xs hover:bg-slate-700 hover:text-white transition-all shadow-sm">Details</a>
                        
                        <?php if ($row['status'] == 'pending' || $row['status'] == 'confirmed'): ?>
                            <button onclick="cancelBooking(<?php echo $row['id']; ?>)" class="px-4 py-2 rounded-xl bg-red-500/10 text-red-400 font-bold text-xs hover:bg-red-500 hover:text-white transition-all border border-red-500/10 hover:border-red-500 shadow-sm">Cancel</button>
                        <?php endif; ?>

                        <?php if (in_array($row['status'], ['cancelled', 'confirmed', 'completed', 'absent'])): ?>
                            <button onclick="hideBooking(<?php echo $row['id']; ?>)" 
                                    class="w-8 h-8 rounded-xl bg-slate-800 text-slate-500 flex items-center justify-center hover:bg-red-500/20 hover:text-red-500 transition-all border border-white/5" 
                                    title="Remove from history">
                                <i class="fas fa-trash-alt text-xs"></i>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="glass-card rounded-[2rem] p-12 text-center">
            <div class="w-20 h-20 bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-600">
                <i class="fas fa-calendar-times text-3xl"></i>
            </div>
            <h3 class="text-2xl font-bold mb-2">No Appointments Found</h3>
            <p class="text-slate-500 mb-8">You don't have any appointments matching this status.</p>
            <a href="book_now.php" class="gradient-btn px-8 py-3 rounded-xl inline-block">Book a Session</a>
        </div>
    <?php endif; ?>
</div>

<!-- Cancellation Modal (Shared) -->
<div id="cancel-modal" class="fixed inset-0 bg-black/80 z-[100] hidden items-center justify-center p-4 backdrop-blur-md">
    <div class="glass-card rounded-[2rem] p-8 max-w-md w-full border border-red-500/10">
        <div class="flex items-center gap-4 mb-6">
            <div class="w-12 h-12 rounded-2xl bg-red-500/10 flex items-center justify-center text-red-500">
                <i class="fas fa-exclamation-triangle text-xl"></i>
            </div>
            <div>
                <h3 class="text-xl font-bold">Cancel Appointment</h3>
                <p class="text-xs text-slate-400">Are you sure you want to cancel?</p>
            </div>
        </div>

        <form action="cancel_booking.php" method="POST">
            <input type="hidden" name="booking_id" id="cancel_booking_id">
            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-300 mb-2 font-bold">Reason for Cancellation <span class="text-slate-500 font-normal">(Optional)</span></label>
                <textarea name="reason" rows="3" class="w-full px-4 py-3 rounded-xl bg-slate-800 border border-white/5 text-slate-200 focus:border-red-500 focus:outline-none transition-colors" placeholder="Let us know why you are cancelling..."></textarea>
            </div>
            
            <div class="flex gap-4">
                <button type="button" onclick="closeCancelModal()" class="flex-1 py-3 px-4 rounded-xl bg-slate-800 text-slate-300 font-bold hover:bg-slate-700 transition-colors">Go Back</button>
                <button type="submit" class="flex-1 py-3 px-4 rounded-xl bg-red-500 text-white font-bold hover:bg-red-600 transition-colors shadow-lg shadow-red-500/20">Confirm Cancellation</button>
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

    function hideBooking(id) {
        if (!confirm('Are you sure you want to remove this record from your history?')) return;
        
        fetch('hide_booking.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'booking_id=' + id
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message);
            }
        });
    }
</script>

<?php include 'layout_footer.php'; ?>
