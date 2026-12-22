<?php
/**
 * Manage Services
 * Eyoba Men's Hair Salon
 */

session_start();

// Check login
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
    <title>Services - Eyoba Admin</title>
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
                    <h2 class="text-xl font-bold hidden sm:block">Manage Services</h2>
                </div>
                <!-- User Info -->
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
                <!-- Actions -->
                <div class="flex justify-end mb-6">
                    <button onclick="openModal()" class="action-btn action-btn-primary">
                        <i class="fas fa-plus mr-2"></i>Add New Service
                    </button>
                </div>

                <!-- Table -->
                <div class="bg-slate-800 bg-opacity-50 backdrop-filter backdrop-blur-lg rounded-2xl p-6 border border-gray-700">
                    <div class="overflow-x-auto">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Service Title</th>
                                    <th>Price (ETB)</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="servicesTableBody">
                                <!-- Populated by JS -->
                                <tr><td colspan="4" class="text-center py-4">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal -->
    <div id="serviceModal" class="fixed inset-0 bg-black bg-opacity-75 hidden items-center justify-center z-50">
        <div class="glass-effect rounded-3xl p-8 max-w-md w-full mx-4">
            <h3 id="modalTitle" class="text-2xl font-bold gradient-text mb-6">Add Service</h3>
            <form id="serviceForm" enctype="multipart/form-data">
                <input type="hidden" name="id" id="serviceId">
                <input type="hidden" name="action" id="formAction" value="add">
                
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2 text-sm">Service Title</label>
                    <input type="text" name="name" id="serviceName" class="admin-input" required>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2 text-sm">Price in ETB (Optional)</label>
                    <input type="number" name="price" id="servicePrice" class="admin-input" placeholder="e.g 25">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2 text-sm">Description (Optional)</label>
                    <textarea name="description" id="serviceDesc" class="admin-input" rows="3"></textarea>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-400 mb-2 text-sm">Service Image (Optional)</label>
                    <input type="file" name="image" id="serviceImage" accept="image/jpeg,image/png,image/gif,image/webp" class="admin-input file:mr-3 file:border-0 file:bg-slate-700 file:px-3 file:py-2 file:text-white">
                    <p class="mt-2 text-xs text-gray-500">JPG, PNG, GIF, or WebP. Maximum 20 MB.</p>
                    <img id="serviceImagePreview" alt="Service preview" class="mt-3 hidden h-32 w-full rounded-xl object-cover">
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-white px-4 py-2">Cancel</button>
                    <button type="submit" class="action-btn action-btn-primary px-6">Save Service</button>
                </div>
            </form>
        </div>
    </div>

    <script>

        // Service Logic
        let services = [];

        function loadServices() {
            fetch('manage_services.php?action=list')
                .then(async response => {
                    const data = await response.json();
                    if (!response.ok || !Array.isArray(data)) {
                        throw new Error(data.message || 'Services could not be loaded.');
                    }
                    return data;
                })
                .then(data => {
                    services = data;
                    renderTable();
                })
                .catch(error => {
                    document.getElementById('servicesTableBody').innerHTML = '<tr><td colspan="4" class="text-center py-4 text-red-300">' + escapeHtml(error.message) + '</td></tr>';
                });
        }

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            })[character]);
        }

        function renderTable() {
            const tbody = document.getElementById('servicesTableBody');
            tbody.innerHTML = services.map(s => `
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            ${s.image ? `<img src="${escapeHtml(s.image.startsWith('../') ? s.image : '../' + s.image)}" alt="" class="h-12 w-12 rounded-lg border border-slate-600 object-cover">` : `<div class="h-12 w-12 rounded-lg border border-slate-700 bg-slate-800"></div>`}
                            <span class="font-semibold text-white">${escapeHtml(s.name)}</span>
                        </div>
                    </td>
                    <td class="text-amber-400 font-mono">${s.price ? s.price + ' ETB' : '-'}</td>
                    <td class="text-sm text-gray-400 truncate max-w-xs">${s.description || ''}</td>
                    <td>
                        <button onclick="editService(${s.id})" class="text-blue-400 hover:text-blue-300 mr-3"><i class="fas fa-edit"></i></button>
                        <button onclick="deleteService(${s.id})" class="text-red-400 hover:text-red-300"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            `).join('');
        }

        function openModal(id = null) {
            document.getElementById('serviceModal').classList.remove('hidden');
            document.getElementById('serviceModal').classList.add('flex');
            const title = document.getElementById('modalTitle');
            
            if (id) {
                const s = services.find(x => x.id === id);
                document.getElementById('serviceId').value = s.id;
                document.getElementById('formAction').value = 'edit';
                document.getElementById('serviceName').value = s.name;
                document.getElementById('servicePrice').value = s.price || '';
                document.getElementById('serviceDesc').value = s.description || '';
                document.getElementById('serviceImage').value = '';
                const preview = document.getElementById('serviceImagePreview');
                if (s.image) {
                    preview.src = s.image.startsWith('../') ? s.image : '../' + s.image;
                    preview.classList.remove('hidden');
                } else {
                    preview.removeAttribute('src');
                    preview.classList.add('hidden');
                }
                title.innerText = 'Edit Service';
            } else {
                document.getElementById('serviceForm').reset();
                document.getElementById('serviceId').value = '';
                document.getElementById('formAction').value = 'add';
                document.getElementById('serviceImagePreview').removeAttribute('src');
                document.getElementById('serviceImagePreview').classList.add('hidden');
                title.innerText = 'Add Service';
            }
        }

        document.getElementById('serviceImage').addEventListener('change', function() {
            const file = this.files[0];
            const preview = document.getElementById('serviceImagePreview');
            if (!file) {
                preview.removeAttribute('src');
                preview.classList.add('hidden');
                return;
            }
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
        });

        function closeModal() {
            document.getElementById('serviceModal').classList.add('hidden');
            document.getElementById('serviceModal').classList.remove('flex');
        }

        function editService(id) { openModal(id); }

        function deleteService(id) {
            if(!confirm('Delete this service?')) return;
            fetch('manage_services.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `action=delete&id=${encodeURIComponent(id)}`
            }).then(async response => {
                const res = await response.json();
                if (!response.ok || !res.success) throw new Error(res.message || 'Delete failed.');
                return res;
            }).then(() => loadServices()).catch(error => alert(error.message));
        }

        document.getElementById('serviceForm').onsubmit = function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            fetch('manage_services.php', {
                method: 'POST',
                body: formData
            }).then(async response => {
                const res = await response.json();
                if (!response.ok || !res.success) throw new Error(res.message || 'Save failed.');
                return res;
            }).then(() => {
                closeModal();
                loadServices();
            }).catch(error => alert(error.message));
        };

        loadServices();
    </script>
</body>
</html>
