<?php
/**
 * Manage Stylists UI
 */
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Stylists - Eyoba Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/custom.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="dashboard-container text-white">
    <div class="admin-wrapper flex h-screen overflow-hidden">
        
        <?php include 'sidebar.php'; ?>

        <!-- content -->
        <div class="flex-1 flex flex-col h-full relative overflow-hidden">
            <header class="h-20 bg-slate-900/50 backdrop-blur-md border-b border-slate-700 flex items-center justify-between px-6 z-30">
                <div class="flex items-center space-x-4">
                    <button id="toggleSidebar" class="text-gray-400 hover:text-white hidden md:block"><i class="fas fa-bars text-xl"></i></button>
                    <button id="mobileToggle" class="text-gray-400 hover:text-white md:hidden"><i class="fas fa-bars text-xl"></i></button>
                    <h2 class="text-xl font-bold hidden sm:block">Manage Stylists</h2>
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
                <!-- Fixed Actions Bar -->
                <div class="sticky top-0 z-40 bg-slate-900 pb-6 pt-2">
                    <div class="flex flex-row items-center bg-slate-800/40 backdrop-blur-xl p-4 rounded-2xl border border-slate-700/50 shadow-lg gap-3">
                        <div class="relative flex-1 group">
                            <i class="fas fa-search absolute left-3 md:left-4 top-1/2 -translate-y-1/2 text-slate-500 text-xs md:text-sm transition-colors group-focus-within:text-amber-500"></i>
                            <input type="text" id="stylistSearch" placeholder="Search..." 
                                   class="w-full bg-slate-900/50 border border-slate-700 rounded-xl py-2 pl-9 md:pl-10 pr-3 text-xs md:text-sm focus:outline-none focus:border-amber-500 transition-colors">
                        </div>
                        <button onclick="openModal()" class="action-btn action-btn-primary whitespace-nowrap px-3 md:px-6 py-2 text-xs md:text-base flex-shrink-0">
                            <i class="fas fa-plus mr-1 md:mr-2"></i>Add New
                        </button>
                    </div>
                </div>

                <!-- Stylists Grid: Changed to 2 columns on mobile (grid-cols-2) -->
                <div id="stylistsGrid" class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 md:gap-6">
                    <!-- Loaded via JS -->
                    <div class="text-center py-4 col-span-full">Loading stylists...</div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal -->
    <div id="stylistModal" class="fixed inset-0 bg-black bg-opacity-75 hidden items-center justify-center z-50 p-4">
        <div class="glass-effect rounded-3xl p-8 max-w-md w-full animate-in zoom-in duration-300">
            <h3 id="modalTitle" class="text-2xl font-bold gradient-text mb-6">Add Stylist</h3>
            <form id="stylistForm" enctype="multipart/form-data">
                <input type="hidden" id="stylistId" name="id">
                <input type="hidden" name="action" id="formAction" value="add">
                
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2 text-sm">Full Name</label>
                    <input type="text" name="name" id="stylistName" class="admin-input" required placeholder="e.g Abebe Kebede">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2 text-sm">Experience</label>
                    <input type="text" name="experience" id="stylistExp" class="admin-input" placeholder="e.g 10 Years Experience">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2 text-sm">Status</label>
                    <select name="status" id="stylistStatus" class="admin-input">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="mb-6">
                    <label class="block text-gray-400 mb-2 text-sm">Gmail (Optional)</label>
                    <input type="email" name="email" id="stylistEmail" class="admin-input" placeholder="e.g abebe@gmail.com">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2 text-sm">Photo</label>
                    <input type="file" name="photo" id="stylistPhoto" class="admin-input h-auto py-2" accept="image/*">
                    <p class="mt-1 text-xs text-gray-500">Optional. Maximum 20 MB. A default avatar is shown when no photo is added.</p>
                </div>
                
                <div class="flex justify-end space-x-3 mt-8">
                    <button type="button" id="modalCancelBtn" onclick="closeModal()" class="text-gray-400 hover:text-white px-4 py-2 font-bold transition-colors">Cancel</button>
                    <button type="submit" id="modalSaveBtn" class="action-btn action-btn-primary px-10">Save</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Manage Logic
        let stylists = [];

        document.getElementById('stylistSearch').addEventListener('input', (e) => {
            const term = e.target.value.toLowerCase();
            const filtered = stylists.filter(s => 
                s.name.toLowerCase().includes(term) || 
                (s.experience && s.experience.toLowerCase().includes(term)) ||
                (s.email && s.email.toLowerCase().includes(term))
            );
            renderFilteredGrid(filtered);
        });

        function renderFilteredGrid(items) {
            const grid = document.getElementById('stylistsGrid');
            if (items.length === 0) {
                grid.innerHTML = '<div class="text-center py-10 col-span-full text-gray-500"><i class="fas fa-search text-4xl mb-3 block"></i>No stylists match your search.</div>';
                return;
            }
            renderGridContent(items);
        }

        function loadStylists() {
            fetch('manage_stylists.php?action=list')
                .then(r => r.json())
                .then(data => {
                    stylists = data;
                    renderGrid();
                });
        }

        function renderGrid() {
            renderGridContent(stylists);
        }

        function renderGridContent(items) {
            const grid = document.getElementById('stylistsGrid');
            if (items.length === 0 && stylists.length === 0) {
                grid.innerHTML = '<div class="text-center py-10 col-span-full text-gray-500"><i class="fas fa-user-slash text-4xl mb-3 block"></i>No stylists added yet.</div>';
                return;
            }

            grid.innerHTML = items.map(s => `
                <div class="glass-card p-6 rounded-3xl relative overflow-hidden group border border-slate-700/50 hover:border-amber-500/30 transition-all ${s.status === 'inactive' ? 'opacity-60 grayscale' : ''}">
                    <!-- Status Badge -->
                    <span class="absolute top-4 right-4 text-[9px] uppercase font-bold px-2 py-1 rounded-full ${s.status === 'active' ? 'bg-green-500/10 text-green-400' : 'bg-red-500/10 text-red-400'}">
                        ${s.status}
                    </span>

                    <div class="flex flex-col items-center gap-4 mb-4">
                        <div class="relative w-24 h-24 rounded-2xl bg-slate-800 flex items-center justify-center border border-white/5 flex-shrink-0 overflow-hidden text-amber-500">
                                <i class="fas fa-user-tie text-4xl" aria-hidden="true"></i>
                                ${s.photo ? `<img src="${s.photo}" alt="${s.name}" onerror="this.remove()" class="absolute inset-0 h-full w-full object-cover">` : ''}
                        </div>
                        <div class="text-center">
                            <h4 class="font-bold text-lg">${s.name}</h4>
                            <p class="text-[10px] text-amber-500 uppercase tracking-widest font-bold mt-0.5">${s.experience || 'Master Barber'}</p>
                            <p class="text-[11px] text-gray-400 mt-0.5">${s.email || 'No Email'}</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-white/5 mt-auto">
                        <div class="flex gap-1.5 flex-wrap">
                            <button onclick="toggleStylistStatus(${s.id}, '${s.status === 'active' ? 'inactive' : 'active'}')" 
                                    class="text-[10px] font-bold ${s.status === 'active' ? 'text-slate-400 hover:text-red-400' : 'text-green-500 hover:text-green-400'} transition-colors">
                                ${s.status === 'active' ? 'Off' : 'On'}
                            </button>
                        </div>
                        <div class="flex gap-1.5">
                             <button onclick="viewStylist(${s.id})" class="text-amber-400 hover:text-amber-300 w-7 h-7 rounded-lg bg-amber-500/10 flex items-center justify-center transition-all border border-amber-500/10" title="View Details">
                                <i class="fas fa-eye text-[10px]"></i>
                            </button>
                             <button onclick="editStylist(${s.id})" class="text-blue-400 hover:text-blue-300 w-7 h-7 rounded-lg bg-blue-500/10 flex items-center justify-center transition-all border border-blue-500/10" title="Edit">
                                <i class="fas fa-edit text-[10px]"></i>
                            </button>
                            <button onclick="deleteStylist(${s.id})" class="text-red-400 hover:text-red-300 w-7 h-7 rounded-lg bg-red-500/10 flex items-center justify-center transition-all border border-red-500/10" title="Delete">
                                <i class="fas fa-trash text-[10px]"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function viewStylist(id) {
            openModal(id, true);
        }

        function openModal(id = null, viewOnly = false) {
            const modal = document.getElementById('stylistModal');
            const form = document.getElementById('stylistForm');
            if (!modal || !form) return;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            
            // Explicitly enable/disable ALL inputs except hidden ones
            const inputs = form.querySelectorAll('input:not([type="hidden"]), select, textarea');
            inputs.forEach(input => {
                input.disabled = viewOnly;
            });
            
            document.getElementById('modalSaveBtn').style.display = viewOnly ? 'none' : 'block';
            document.getElementById('modalCancelBtn').innerText = viewOnly ? 'Close' : 'Cancel';

            if (id) {
                // Using == instead of === for safety with string/number IDs
                const s = stylists.find(x => x.id == id);
                if (s) {
                    document.getElementById('modalTitle').innerText = viewOnly ? 'Stylist Details' : 'Edit Stylist';
                    document.getElementById('formAction').value = 'edit';
                    document.getElementById('stylistId').value = s.id;
                    document.getElementById('stylistName').value = s.name || '';
                    document.getElementById('stylistExp').value = s.experience || '';
                    document.getElementById('stylistEmail').value = s.email || '';
                    document.getElementById('stylistStatus').value = s.status || 'active';
                } else {
                    console.error('Stylist not found for editing', id);
                }
            } else {
                form.reset();
                document.getElementById('modalTitle').innerText = 'Add New Stylist';
                document.getElementById('formAction').value = 'add';
                document.getElementById('stylistId').value = '';
                document.getElementById('stylistStatus').value = 'active';
            }
        }

        function closeModal() {
            document.getElementById('stylistModal').classList.add('hidden');
            document.getElementById('stylistModal').classList.remove('flex');
        }

        function editStylist(id) { openModal(id); }

        function toggleStylistStatus(id, newStatus) {
            fetch('manage_stylists.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `action=toggle_status&id=${id}&status=${newStatus}`
            }).then(r => r.json()).then(res => {
                if(res.success) loadStylists();
            });
        }

        function deleteStylist(id) {
            if(!confirm('Permanently delete this stylist?')) return;
            fetch('manage_stylists.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `action=delete&id=${id}`
            }).then(r => r.json()).then(res => {
                if(res.success) loadStylists();
                else alert(res.message);
            });
        }

        document.getElementById('stylistForm').onsubmit = (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            
            fetch('manage_stylists.php', {
                method: 'POST',
                body: formData
            }).then(r => r.json()).then(res => {
                if(res.success) {
                    closeModal();
                    loadStylists();
                } else alert(res.message);
            });
        };

        loadStylists();
    </script>
</body>
</html>
