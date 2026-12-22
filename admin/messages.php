<?php
/**
 * Admin Panel - View Contact Messages & Feedback
 */
session_start();

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../includes/db_connect.php';

// Ensure table exists
$conn->query("CREATE TABLE IF NOT EXISTS contact_message (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    email VARCHAR(255),
    message TEXT NOT NULL,
    status ENUM('unread', 'read') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Load messages from Database
$query = "SELECT * FROM contact_message ORDER BY created_at DESC";
$result = $conn->query($query);
$messages = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Messages - Eyoba Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/custom.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="dashboard-container text-white">
    
    <div class="admin-wrapper flex h-screen overflow-hidden">
        
        <?php include 'sidebar.php'; ?>

        <div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-40 hidden md:hidden backdrop-blur-sm"></div>

        <div class="flex-1 flex flex-col h-full relative overflow-hidden">
            <header class="h-20 bg-slate-900/50 backdrop-blur-md border-b border-slate-700 flex items-center justify-between px-6 z-30">
                <div class="flex items-center space-x-4">
                    <button id="toggleSidebar" class="text-gray-400 hover:text-white hidden md:block"><i class="fas fa-bars text-xl"></i></button>
                    <button id="mobileToggle" class="text-gray-400 hover:text-white md:hidden"><i class="fas fa-bars text-xl"></i></button>
                    <h2 class="text-xl font-bold hidden sm:block">Contact Messages</h2>
                </div>
                
                 <div class="flex items-center space-x-6">
                    <div class="flex items-center space-x-3">
                        <div class="text-right hidden sm:block">
                            <p class="text-xs text-gray-400">Current Date</p>
                            <p class="font-medium text-sm"><?php echo date('M d, Y'); ?></p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-slate-700 flex items-center justify-center border border-slate-600">
                             <i class="fas fa-user-tie text-gray-400"></i>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-900 p-6">
                <!-- Page Header with Count -->
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h1 class="text-3xl font-bold gradient-text">Inbox</h1>
                        <p class="text-gray-400 mt-1">Management of all user messages and feedback</p>
                    </div>
                </div>

                <div class="bg-slate-800 bg-opacity-50 backdrop-filter backdrop-blur-lg rounded-2xl p-6 border border-gray-700">
                    <div class="overflow-x-auto">
                        <table class="admin-table w-full text-left">
                            <thead>
                                <tr>
                                    <th class="p-4 border-b border-slate-700 text-gray-400">Status</th>
                                    <th class="p-4 border-b border-slate-700 text-gray-400">Client</th>
                                    <th class="p-4 border-b border-slate-700 text-gray-400">Contact</th>
                                    <th class="p-4 border-b border-slate-700 text-gray-400">Message Snippet</th>
                                    <th class="p-4 border-b border-slate-700 text-gray-400">Received On</th>
                                    <th class="p-4 border-b border-slate-700 text-gray-400">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($messages)): ?>
                                    <?php foreach ($messages as $msg): ?>
                                    <tr class="<?php echo $msg['status'] == 'unread' ? 'bg-amber-500/5' : ''; ?>">
                                        <td class="p-4">
                                            <?php if ($msg['status'] == 'unread'): ?>
                                                <span class="bg-amber-500 w-2.5 h-2.5 rounded-full inline-block animate-pulse" title="New message"></span>
                                            <?php else: ?>
                                                <i class="fas fa-check text-gray-600"></i>
                                            <?php endif; ?>
                                        </td>
                                        <td class="p-4 font-semibold text-white"><?php echo htmlspecialchars($msg['name']); ?></td>
                                        <td class="p-4 text-sm">
                                            <div><?php echo htmlspecialchars($msg['phone']); ?></div>
                                            <div class="text-gray-500 text-xs italic"><?php echo htmlspecialchars($msg['email']); ?></div>
                                        </td>
                                        <td class="p-4 text-xs text-gray-400 max-w-xs truncate"><?php echo htmlspecialchars($msg['message']); ?></td>
                                        <td class="p-4 text-xs font-mono"><?php echo date('M d, H:i', strtotime($msg['created_at'])); ?></td>
                                        <td class="p-4">
                                            <div class="flex items-center gap-2">
                                                <button onclick='viewMessage(<?php echo json_encode($msg); ?>)' class="w-8 h-8 rounded-lg bg-slate-700 text-amber-500 flex items-center justify-center hover:bg-amber-500 hover:text-slate-900 transition-all" title="View Message"><i class="fas fa-eye"></i></button>
                                                <?php if ($msg['status'] == 'unread'): ?>
                                                    <button onclick="updateMsg(<?php echo $msg['id']; ?>, 'mark_read')" class="w-8 h-8 rounded-lg bg-green-500/10 text-green-500 flex items-center justify-center hover:bg-green-500 hover:text-white transition-all" title="Mark as Read"><i class="fas fa-check"></i></button>
                                                <?php endif; ?>
                                                <button onclick="updateMsg(<?php echo $msg['id']; ?>, 'delete')" class="w-8 h-8 rounded-lg bg-red-500/10 text-red-500 flex items-center justify-center hover:bg-red-600 hover:text-white transition-all" title="Delete"><i class="fas fa-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="p-12 text-center text-gray-500 uppercase font-bold tracking-widest bg-slate-800/20">It's quiet in here... No messages yet.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Message Modal -->
    <div id="msgModal" class="fixed inset-0 bg-black/80 hidden items-center justify-center z-[70] backdrop-blur-md p-4">
        <div class="bg-slate-900 border border-amber-500/20 rounded-[2rem] p-8 max-w-lg w-full">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-2xl font-bold gradient-text">Message Details</h3>
                <button onclick="closeMsgModal()" class="text-gray-400 hover:text-white"><i class="fas fa-times"></i></button>
            </div>
            <div id="msgDetails" class="space-y-4"></div>
            <button onclick="closeMsgModal()" class="mt-8 w-full py-4 bg-slate-800 rounded-xl font-bold hover:bg-slate-700 transition-all border border-white/5">Close</button>
        </div>
    </div>

    <script>
        function viewMessage(msg) {
            const details = document.getElementById('msgDetails');
            details.innerHTML = `
                <div class="space-y-4">
                    <div class="flex border-b border-slate-800 pb-4 justify-between">
                         <div><p class="text-slate-500 text-[10px] uppercase">From</p><p class="text-xl font-bold">${msg.name}</p></div>
                         <div class="text-right"><p class="text-slate-500 text-[10px] uppercase">Received</p><p class="text-xs text-slate-400 font-mono">${msg.created_at}</p></div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                         <div><p class="text-slate-500 text-[10px] uppercase">Phone</p><p class="font-semibold text-amber-500 tracking-wide">${msg.phone}</p></div>
                         <div><p class="text-slate-500 text-[10px] uppercase">Email</p><p class="font-semibold text-slate-300">${msg.email || 'N/A'}</p></div>
                    </div>
                    <div class="bg-slate-800/50 p-6 rounded-2xl border border-white/5">
                        <p class="text-slate-500 text-[10px] uppercase mb-3">Content / Ideas / Feedback</p>
                        <p class="text-white leading-relaxed italic text-lg opacity-90">"${msg.message}"</p>
                    </div>
                </div>
            `;
            document.getElementById('msgModal').classList.remove('hidden');
            document.getElementById('msgModal').classList.add('flex');
            if (msg.status === 'unread') updateMsg(msg.id, 'mark_read', false);
        }

        function closeMsgModal() {
            document.getElementById('msgModal').classList.add('hidden');
            document.getElementById('msgModal').classList.remove('flex');
        }

        function updateMsg(id, action, reload=true) {
            if (action === 'delete' && !confirm('Permanently delete this message?')) return;
            const body = new URLSearchParams({ id, action });
            fetch('manage_messages.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body
            }).then(r => r.json()).then(res => {
                if (res.success && reload) location.reload();
            });
        }

    </script>
</body>
</html>
