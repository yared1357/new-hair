<?php
/**
 * Manage Gallery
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
    <title>Gallery - Eyoba Admin</title>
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
                    <h2 class="text-xl font-bold hidden sm:block">Manage Gallery</h2>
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
                <!-- Actions -->
                <div class="flex justify-end mb-6">
                    <button onclick="openModal()" class="action-btn action-btn-primary">
                        <i class="fas fa-plus mr-2"></i>Add New Image
                    </button>
                </div>

                <!-- Grid -->
                <div id="galleryGrid" class="grid grid-cols-2 xl:grid-cols-4 gap-4 md:gap-6">
                    <!-- Populated by JS -->
                    <div class="text-gray-400 col-span-full text-center py-12">Loading...</div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal -->
    <div id="galleryModal" class="fixed inset-0 bg-black bg-opacity-75 hidden items-center justify-center z-50">
        <div class="glass-effect rounded-3xl p-8 max-w-md w-full mx-4">
            <h3 class="text-2xl font-bold gradient-text mb-6">Add Image</h3>
            <form id="galleryForm">
                <input type="hidden" id="editId">
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2 text-sm">Title (Optional)</label>
                    <input type="text" id="imgTitle" class="admin-input">
                </div>
                <div class="mb-6">
                    <label class="block text-gray-400 mb-2 text-sm">Select Image</label>
                    <input type="file" id="imgFile" class="admin-input" accept="image/*">
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-white px-4 py-2">Cancel</button>
                    <button type="submit" class="action-btn action-btn-primary px-6">Upload</button>
                </div>
            </form>
        </div>
    </div>

    <script>

        // Logic
        let currentGalleryData = [];

        function loadGallery() {
            fetch('manage_gallery.php?action=list')
                .then(r => r.json())
                .then(data => {
                    currentGalleryData = data;
                    renderGallery(data);
                });
        }

        function renderGallery(items) {
            const grid = document.getElementById('galleryGrid');
            if(items.length === 0) {
                grid.innerHTML = '<div class="col-span-full text-center text-gray-400">No images found</div>';
                return;
            }
            grid.innerHTML = items.map(item => {
                // Fix path for admin view
                const isUrl = item.image.startsWith('http');
                const adminImageSrc = isUrl ? item.image : '../' + item.image;
                
                return `
                <div class="glass-effect rounded-[1.5rem] md:rounded-[2rem] overflow-hidden border border-slate-700/50 flex flex-col h-full group hover:border-amber-500/30 transition-all duration-500 shadow-xl">
                    <div class="h-48 md:h-64 relative overflow-hidden bg-slate-800">
                        <img src="${adminImageSrc}" alt="${item.title}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    </div>
                    <div class="p-4 md:p-6 flex-1">
                        <h4 class="font-bold text-sm md:text-xl text-white group-hover:text-amber-500 transition-colors line-clamp-1">${item.title || '<span class="text-gray-500 italic">Untitled Image</span>'}</h4>
                    </div>
                    <div class="px-4 py-3 md:px-6 md:py-4 border-t border-slate-700/50 flex items-center justify-between bg-slate-900/40">
                        <div class="flex space-x-2">
                            <button onclick="editImage(${item.id})" class="w-10 h-10 rounded-xl flex items-center justify-center text-slate-400 hover:text-blue-400 hover:bg-blue-500/10 transition-all" title="Edit"><i class="fas fa-edit text-xs md:text-base"></i></button>
                        </div>
                        <button onclick="deleteImage(${item.id})" class="w-10 h-10 rounded-xl flex items-center justify-center text-slate-400 hover:text-red-400 hover:bg-red-500/10 transition-all" title="Delete"><i class="fas fa-trash text-xs md:text-base"></i></button>
                    </div>
                </div>
            `}).join('');
        }

        function openModal() {
            document.getElementById('galleryModal').classList.remove('hidden');
            document.getElementById('galleryModal').classList.add('flex');
            
            // Reset for Add
            document.getElementById('galleryForm').reset();
            document.getElementById('editId').value = '';
            document.querySelector('#galleryModal h3').textContent = 'Add Image';
            document.querySelector('#galleryModal button[type="submit"]').textContent = 'Upload';
        }

        function editImage(id) {
            const item = currentGalleryData.find(i => i.id === id);
            if(!item) return;

            document.getElementById('galleryModal').classList.remove('hidden');
            document.getElementById('galleryModal').classList.add('flex');

            // Populate for Edit
            document.getElementById('editId').value = item.id;
            document.getElementById('imgTitle').value = item.title;
            document.querySelector('#galleryModal h3').textContent = 'Edit Image';
            document.querySelector('#galleryModal button[type="submit"]').textContent = 'Update';
            
            // For file inputs, we can't pre-fill, so we leave it empty.
            // If empty on submit, backend keeps old image.
        }

        function closeModal() {
            document.getElementById('galleryModal').classList.add('hidden');
            document.getElementById('galleryModal').classList.remove('flex');
        }

        function deleteImage(id) {
            if(!confirm('Delete this image?')) return;
            fetch('manage_gallery.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `action=delete&id=${id}`
            }).then(r => r.json()).then(res => {
                if(res.success) loadGallery();
                else alert('Failed to delete');
            });
        }

        document.getElementById('galleryForm').onsubmit = (e) => {
            e.preventDefault();
            const title = document.getElementById('imgTitle').value;
            const editId = document.getElementById('editId').value;
            const fileInput = document.getElementById('imgFile');

            if (!editId && fileInput.files.length === 0) {
                alert("Please select an image file.");
                return;
            }
            
            const formData = new FormData();
            formData.append('action', editId ? 'edit' : 'add');
            if(editId) formData.append('id', editId);
            
            formData.append('title', title);
            formData.append('sourceType', 'file'); // Force file type

            if(fileInput.files.length > 0) {
                formData.append('imageFile', fileInput.files[0]);
            }

            fetch('manage_gallery.php', {
                method: 'POST',
                body: formData
            }).then(r => r.json()).then(res => {
                if(res.success) {
                    closeModal();
                    loadGallery();
                } else {
                    alert(res.message || 'Operation failed');
                }
            });
        };

        loadGallery();
    </script>
</body>
</html>
