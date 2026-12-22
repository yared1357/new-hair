<?php
/**
 * Admin Bookings Management
 */
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/calendar_utils.php';

// Filter by status
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$where_clause = "";
if ($status_filter) {
    if ($status_filter === 'pending') $where_clause = "WHERE b.status = 'pending'";
    else if ($status_filter === 'confirmed') $where_clause = "WHERE b.status = 'confirmed'";
    else if ($status_filter === 'completed') $where_clause = "WHERE b.status = 'completed'";
    else if ($status_filter === 'cancelled') $where_clause = "WHERE b.status = 'cancelled'";
}

// Load bookings with Stylist details
$query = "SELECT b.*, s.name as stylist_name 
          FROM bookings b 
          LEFT JOIN stylists s ON b.stylist_id = s.id 
          $where_clause
          ORDER BY b.created_at DESC";
$result = $conn->query($query);
$bookings = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Requests - Eyoba Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="dashboard-container text-white bg-slate-950">
    
    <div class="admin-wrapper flex h-screen overflow-hidden">
        
        <?php include 'sidebar.php'; ?>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col h-full relative overflow-hidden">
            <header class="h-20 bg-slate-900/50 backdrop-blur-md border-b border-slate-700 flex items-center justify-between px-6 z-30">
                <div class="flex items-center space-x-4">
                    <button id="toggleSidebar" class="text-gray-400 hover:text-white hidden md:block"><i class="fas fa-bars text-xl"></i></button>
                    <button id="mobileToggle" class="text-gray-400 hover:text-white md:hidden"><i class="fas fa-bars text-xl"></i></button>
                    <h2 class="text-xl font-bold hidden sm:block">Booking Requests</h2>
                </div>
                
                <div class="flex items-center space-x-6">
                    <div class="flex gap-2 mr-4">
                        <a href="?status=" class="px-3 py-1 rounded-full text-xs font-bold <?php echo !$status_filter ? 'bg-amber-500 text-slate-900' : 'bg-slate-800 text-gray-400'; ?>">All</a>
                        <a href="?status=pending" class="px-3 py-1 rounded-full text-xs font-bold <?php echo $status_filter === 'pending' ? 'bg-yellow-500 text-slate-900' : 'bg-slate-800 text-gray-400'; ?>">Pending</a>
                        <a href="?status=confirmed" class="px-3 py-1 rounded-full text-xs font-bold <?php echo $status_filter === 'confirmed' ? 'bg-green-500 text-slate-900' : 'bg-slate-800 text-gray-400'; ?>">Confirmed</a>
                    </div>
                    <div class="flex items-center space-x-3 border-l border-slate-700 pl-6">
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

            <main class="flex-1 overflow-x-hidden overflow-y-auto p-6 bg-slate-900">
                <div class="bg-slate-800/40 backdrop-blur-xl rounded-3xl p-6 border border-white/5">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-slate-500 text-[10px] uppercase tracking-widest border-b border-white/5">
                                    <th class="pb-4">Client / Stylist</th>
                                    <th class="pb-4">Service</th>
                                    <th class="pb-4">Date & Time</th>
                                    <th class="pb-4">Status</th>
                                    <th class="pb-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                <?php if (!empty($bookings)): ?>
                                    <?php foreach ($bookings as $b): ?>
                                    <tr class="group hover:bg-white/[0.02] transition-colors">
                                        <td class="py-4">
                                            <div class="font-bold text-slate-200"><?php echo htmlspecialchars($b['name']); ?></div>
                                            <div class="text-[10px] text-amber-500/80">With: <span class="font-bold uppercase"><?php echo htmlspecialchars($b['stylist_name'] ?? 'Any One'); ?></span></div>
                                        </td>
                                        <td class="py-4">
                                            <div class="text-sm"><?php echo htmlspecialchars($b['style_service']); ?></div>
                                        </td>
                                        <td class="py-4">
                                            <?php 
                                            $eth = EthiopicCalendar::gregToEth($b['booking_date']); 
                                            $ethT = EthiopicCalendar::convertTimeToEth($b['booking_time']);
                                            ?>
                                            <div class="text-xs font-bold text-amber-500"><?php echo "{$eth['day']} {$eth['month_name']}, {$eth['year']}"; ?></div>
                                            <div class="text-xs text-slate-200"><?php echo $ethT; ?></div>
                                            <div class="text-[10px] text-gray-500 italic mt-1"><?php echo date('M d, Y', strtotime($b['booking_date'])); ?> (<?php echo htmlspecialchars($b['booking_time']); ?>)</div>
                                        </td>
                                        <td class="py-4">
                                            <span class="px-3 py-1 rounded-full text-[10px] font-bold 
                                                <?php 
                                                if($b['status'] === 'pending') echo 'bg-yellow-500/10 text-yellow-500';
                                                else if($b['status'] === 'confirmed') echo 'bg-green-500/10 text-green-500';
                                                else if($b['status'] === 'completed') echo 'bg-blue-500/10 text-blue-500';
                                                else if($b['status'] === 'absent') echo 'bg-purple-500/10 text-purple-500';
                                                else echo 'bg-slate-700/50 text-gray-400';
                                                ?>">
                                                <?php echo strtoupper($b['status']); ?>
                                            </span>
                                        </td>
                                        <td class="py-4 text-right">
                                            <div class="flex justify-end gap-2">
                                                <!-- Action Buttons based on status -->
                                                <?php if($b['status'] === 'pending'): ?>
                                                    <!-- Confirm -->
                                                    <button onclick="updateStatus(<?php echo $b['id']; ?>, 'confirmed')" class="w-8 h-8 rounded-lg bg-green-500/10 text-green-500 flex items-center justify-center hover:bg-green-500 hover:text-white transition-all" title="Confirm Booking"><i class="fas fa-check"></i></button>
                                                    <button onclick="updateStatus(<?php echo $b['id']; ?>, 'cancelled')" class="w-8 h-8 rounded-lg bg-red-500/10 text-red-500 flex items-center justify-center hover:bg-red-500 hover:text-white transition-all" title="Cancel Request"><i class="fas fa-times"></i></button>
                                                <?php endif; ?>

                                                <?php if($b['status'] === 'confirmed'): ?>
                                                    <!-- Finalize: Completed or Absent -->
                                                    <button onclick="updateStatus(<?php echo $b['id']; ?>, 'completed')" class="w-8 h-8 rounded-lg bg-blue-500/10 text-blue-500 flex items-center justify-center hover:bg-blue-500 hover:text-white transition-all" title="Mark as Completed"><i class="fas fa-check-double"></i></button>
                                                    <button onclick="updateStatus(<?php echo $b['id']; ?>, 'absent')" class="w-8 h-8 rounded-lg bg-purple-500/10 text-purple-500 flex items-center justify-center hover:bg-purple-500 hover:text-white transition-all" title="Mark as Absent (No-show)"><i class="fas fa-user-slash"></i></button>
                                                    <button onclick="updateStatus(<?php echo $b['id']; ?>, 'cancelled')" class="w-8 h-8 rounded-lg bg-red-500/10 text-red-500 flex items-center justify-center hover:bg-red-500 hover:text-white transition-all" title="Cancel Booking"><i class="fas fa-ban"></i></button>
                                                <?php endif; ?>

                                                <button onclick="viewBooking(<?php echo $b['id']; ?>)" class="w-8 h-8 rounded-lg bg-gray-500/10 text-gray-400 flex items-center justify-center hover:bg-gray-700 hover:text-white transition-all" title="View Details"><i class="fas fa-eye"></i></button>
                                                <button onclick="deleteBooking(<?php echo $b['id']; ?>)" class="w-8 h-8 rounded-lg bg-red-500/10 text-red-500 flex items-center justify-center hover:bg-red-600 hover:text-white transition-all" title="Delete"><i class="fas fa-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="py-20 text-center text-slate-500 text-sm italic">No booking requests found.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Main Booking Details Modal -->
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

        function viewBooking(id) {
            fetch(`get_booking.php?id=${id}`).then(r => r.json()).then(res => {
                if(res.success) {
                    const b = res.booking;
                    document.getElementById('booking-details').innerHTML = `
                        <div class="grid grid-cols-2 gap-4">
                            <div><p class="text-slate-500 text-[10px] uppercase">Client</p><p class="font-bold">${b.name}</p></div>
                            <div><p class="text-slate-500 text-[10px] uppercase">Status</p><p class="font-bold uppercase text-amber-500">${b.status}</p></div>
                        </div>
                        <div class="mt-4"><p class="text-slate-500 text-[10px] uppercase">Service</p><p class="font-bold">${b.style_service}</p></div>
                        <div class="mt-4"><p class="text-slate-500 text-[10px] uppercase">Phone</p><p class="font-bold">${b.phone}</p></div>
                        <div class="mt-4"><p class="text-slate-500 text-[10px] uppercase">Stylist Selected</p><p class="font-bold">${b.stylist_id ? 'Stylist ID: '+b.stylist_id : 'Any One'}</p></div>
                        <div class="mt-4 text-amber-500 font-bold"><p class="text-slate-500 text-[10px] uppercase">Ethiopian Date & Time</p><p class="text-lg">${b.eth_date_formatted} at ${b.eth_time_formatted}</p></div>
                        <div class="mt-2 text-slate-500 text-[10px] italic">Gregorian: ${b.booking_date} at ${b.booking_time}</div>
                        <div class="mt-4"><p class="text-slate-500 text-[10px] uppercase">Message</p><p class="italic text-slate-400">"${b.message || 'No message'}"</p></div>
                    `;
                    document.getElementById('booking-modal').classList.remove('hidden');
                    document.getElementById('booking-modal').classList.add('flex');
                }
            });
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
        function closeModal() {
            document.getElementById('booking-modal').classList.add('hidden');
            document.getElementById('booking-modal').classList.remove('flex');
        }
    </script>
</body>
</html>
