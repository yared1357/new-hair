<?php
/**
 * User Booking Details Page
 */
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/calendar_utils.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$booking_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$stmt = $conn->prepare("SELECT * FROM bookings WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $booking_id, $user_id);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();

if (!$booking) {
    header('Location: bookings.php');
    exit;
}

include 'layout_header.php';
?>

<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <a href="bookings.php" class="text-slate-500 hover:text-white transition-all flex items-center gap-2 text-sm font-bold">
            <i class="fas fa-arrow-left text-xs"></i>
            Back to Bookings
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Details -->
        <div class="lg:col-span-2 space-y-8">
            <div class="glass-card rounded-[2.5rem] p-10 lg:p-12 relative overflow-hidden">
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-10">
                        <div>
                            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-amber-500 mb-2 block">Reservation ID</span>
                            <h2 class="text-3xl font-black">#<?php echo str_pad($booking['id'], 5, '0', STR_PAD_LEFT); ?></h2>
                        </div>
                        <div class="flex flex-col items-end gap-2">
                            <span class="status-badge status-<?php echo $booking['status']; ?> scale-110">
                                <?php echo ucfirst($booking['status']); ?>
                            </span>
                            <?php if ($booking['status'] == 'cancelled'): ?>
                                <span class="text-[10px] font-black uppercase tracking-widest <?php echo ($booking['cancelled_by'] == 'admin') ? 'text-red-500' : 'text-slate-500'; ?>">
                                    by <?php echo ($booking['cancelled_by'] == 'admin') ? 'Salon' : 'You'; ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-10">
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">Service Selected</p>
                            <p class="text-xl font-bold text-slate-200"><?php echo htmlspecialchars($booking['style_service']); ?></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2 font-bold">Ethiopian Date & Time</p>
                            <?php 
                            $eth = EthiopicCalendar::gregToEth($booking['booking_date']); 
                            $ethT = EthiopicCalendar::convertTimeToEth($booking['booking_time']);
                            ?>
                            <p class="text-xl font-bold text-amber-500"><?php echo "{$eth['day']} {$eth['month_name']}, {$eth['year']}"; ?> at <?php echo $ethT; ?></p>
                            <p class="text-xs text-slate-500 mt-1 italic"><?php echo date('D, M d, Y', strtotime($booking['booking_date'])); ?> at <?php echo htmlspecialchars($booking['booking_time']); ?> (GC)</p>
                        </div>
                    </div>

                    <div class="mt-12 pt-10 border-t border-white/5">
                        <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 mb-4">Your Message / Request</p>
                        <div class="bg-slate-900/50 rounded-2xl p-6 italic text-slate-400">
                            <?php echo $booking['message'] ? '"'.htmlspecialchars($booking['message']).'"' : 'No message provided.'; ?>
                        </div>
                    </div>

                    <?php if ($booking['status'] == 'cancelled' && $booking['cancellation_reason']): ?>
                        <div class="mt-8 pt-8 border-t border-red-500/10">
                            <p class="text-[10px] font-black uppercase tracking-widest text-red-500/60 mb-4">Cancellation Reason</p>
                            <div class="bg-red-500/5 rounded-2xl p-6 text-red-400/80">
                                <?php echo htmlspecialchars($booking['cancellation_reason']); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Background Decoration -->
                <div class="absolute -bottom-20 -right-20 w-64 h-64 bg-amber-500/5 rounded-full blur-[80px]"></div>
            </div>
        </div>

        <!-- Sidebar Actions -->
        <div class="lg:col-span-1 space-y-6">


            <?php if ($booking['status'] == 'pending' || $booking['status'] == 'confirmed'): ?>
                <div class="glass-card rounded-[2rem] p-8 bg-red-500/5 border-red-500/10 mb-6">
                    <h4 class="font-bold text-red-400 mb-4">Danger Zone</h4>
                    <p class="text-xs text-slate-500 mb-6 leading-relaxed italic">Once cancelled, you cannot un-cancel this appointment. You will need to book a new one.</p>
                    <button onclick="cancelBooking()" class="w-full py-4 rounded-2xl bg-red-500 text-white font-bold hover:bg-red-600 transition-all shadow-lg shadow-red-500/20">
                        Cancel Appointment
                    </button>
                </div>
            <?php endif; ?>


        </div>
    </div>
</div>

<!-- Cancellation Modal (Same as other pages) -->
<div id="cancel-modal" class="fixed inset-0 bg-black/80 z-[100] hidden items-center justify-center p-4 backdrop-blur-md">
    <div class="glass-card rounded-[2rem] p-8 max-w-md w-full">
        <div class="flex items-center gap-4 mb-6">
            <div class="w-12 h-12 rounded-2xl bg-red-500/10 flex items-center justify-center text-red-500">
                <i class="fas fa-exclamation-triangle text-xl"></i>
            </div>
            <div>
                <h3 class="text-xl font-bold">Confirm Cancellation</h3>
            </div>
        </div>

        <form action="cancel_booking.php" method="POST">
            <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-300 mb-2 font-bold">Reason <span class="text-slate-500 font-normal">(Optional)</span></label>
                <textarea name="reason" rows="3" class="w-full px-4 py-3 rounded-xl bg-slate-800 border border-white/5 text-slate-200 focus:border-red-500 focus:outline-none transition-colors" placeholder="Why are you cancelling?"></textarea>
            </div>
            
            <div class="flex gap-4">
                <button type="button" onclick="closeCancelModal()" class="flex-1 py-3 px-4 rounded-xl bg-slate-800 text-slate-300 font-bold hover:bg-slate-700 transition-colors">Go Back</button>
                <button type="submit" class="flex-1 py-3 px-4 rounded-xl bg-red-500 text-white font-bold hover:bg-red-600 transition-colors">Confirm</button>
            </div>
        </form>
    </div>
</div>

<script>
    function cancelBooking() {
        document.getElementById('cancel-modal').classList.remove('hidden');
        document.getElementById('cancel-modal').classList.add('flex');
    }

    function closeCancelModal() {
        document.getElementById('cancel-modal').classList.add('hidden');
        document.getElementById('cancel-modal').classList.remove('flex');
    }


</script>

<?php include 'layout_footer.php'; ?>
