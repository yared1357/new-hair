<?php
/**
 * Manage Blog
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
    <title>Blog Management - Eyoba Admin</title>
    <script src="https://cdn.tailwindcss.com?plugins=typography"></script>
    <link rel="stylesheet" href="../assets/css/custom.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="dashboard-container text-white">
    <div class="admin-wrapper flex h-screen overflow-hidden">
        
        <?php include 'sidebar.php'; ?>

        <!-- Overlay -->
        <div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-40 hidden md:hidden backdrop-blur-sm"></div>

        <!-- content -->
        <div class="flex-1 flex flex-col h-full relative overflow-hidden">
            <header class="h-20 bg-slate-900/50 backdrop-blur-md border-b border-slate-700 flex items-center justify-between px-6 z-30">
                <div class="flex items-center space-x-4">
                    <button id="toggleSidebar" class="text-gray-400 hover:text-white hidden md:block"><i class="fas fa-bars text-xl"></i></button>
                    <button id="mobileToggle" class="text-gray-400 hover:text-white md:hidden"><i class="fas fa-bars text-xl"></i></button>
                    <h2 class="text-xl font-bold hidden sm:block text-white">Blog & Portfolio</h2>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-900 p-6">
                <!-- Actions -->
                <div class="flex justify-end mb-6">
                    <button onclick="openModal()" class="action-btn action-btn-primary">
                        <i class="fas fa-plus mr-2"></i>New Post
                    </button>
                </div>

                <!-- Blog Grid -->
                <div id="blogGrid" class="grid grid-cols-2 xl:grid-cols-4 gap-4 md:gap-6">
                    <!-- Populated by JS -->
                </div>
            </main>
        </div>
    </div>

    <!-- Modal -->
    <div id="blogModal" class="fixed inset-0 bg-black bg-opacity-75 hidden items-center justify-center z-[140]">
        <div class="glass-effect rounded-3xl p-8 max-w-lg w-full mx-4 overflow-y-auto max-h-[90vh]">
            <h3 id="modalTitle" class="text-2xl font-bold gradient-text mb-6">New Post</h3>
            <form id="blogForm" enctype="multipart/form-data">
                <input type="hidden" name="id" id="postId">
                <input type="hidden" name="action" id="formAction" value="add">
                
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2 text-sm">Post Title</label>
                    <input type="text" name="title" id="postTitle" class="admin-input" required>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-400 mb-2 text-sm">Post Images</label>
                    <input type="file" name="images[]" id="postImages" class="admin-input w-full" accept="image/jpeg,image/png,image/webp,image/gif" multiple>
                    <p class="mt-2 text-xs text-gray-500">Choose up to 8 images. Maximum 20 MB per image.</p>
                    <div id="imagePreviewContainer" class="mt-3 hidden grid grid-cols-4 gap-2"></div>
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-400 mb-2 text-sm">Content (HTML or Markdown)</label>
                    <textarea name="content" id="postContent" class="admin-input" rows="8"></textarea>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-white px-4 py-2">Cancel</button>
                    <button type="submit" class="action-btn action-btn-primary px-6">Save Post</button>
                </div>
            </form>
        </div>
    </div>

    <!-- View Modal -->
    <div id="viewModal" class="fixed inset-0 bg-black bg-opacity-75 hidden items-center justify-center z-[140]">
        <div class="glass-effect rounded-3xl p-0 max-w-2xl w-full mx-4 overflow-hidden flex flex-col max-h-[90vh]">
            <div class="relative h-64 w-full bg-slate-800">
                <img id="viewImage" src="" class="w-full h-full object-cover">
                <button onclick="closeViewModal()" class="absolute top-4 right-4 w-10 h-10 bg-black/50 backdrop-blur-md rounded-full flex items-center justify-center text-white hover:bg-black/70 transition-colors">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-8 overflow-y-auto">
                <div class="flex items-center space-x-4 mb-4">
                    <span id="viewDate" class="text-amber-500 text-sm font-bold uppercase tracking-widest"></span>
                    <span class="text-slate-600">•</span>
                    <span id="viewAuthor" class="text-slate-400 text-sm"></span>
                </div>
                <h3 id="viewTitle" class="text-3xl font-bold text-white mb-6"></h3>
                <div id="viewContent" class="text-slate-300 leading-relaxed prose prose-invert max-w-none"></div>
            </div>
            <div class="p-6 border-t border-slate-700/50 flex justify-end bg-slate-800/10 backdrop-blur-sm">
                <button onclick="closeViewModal()" class="px-8 py-3 bg-slate-700 hover:bg-slate-600 text-white font-bold rounded-xl transition-all">Close Viewer</button>
            </div>
        </div>
    </div>

    <script>
        // Blog Logic
        let blogPosts = [];

        function loadPosts() {
            fetch('manage_blog.php?action=list')
                .then(async response => {
                    const data = await response.json();
                    if (!response.ok || !Array.isArray(data)) {
                        const detail = data.detail ? ` ${data.detail}` : '';
                        throw new Error((data.message || 'Blog posts could not be loaded.') + detail);
                    }
                    return data;
                })
                .then(data => {
                    blogPosts = data;
                    renderPosts();
                })
                .catch(error => {
                    document.getElementById('blogGrid').innerHTML = '<div class="col-span-full rounded-lg border border-red-500/30 bg-red-500/10 p-4 text-center text-red-300">Could not load blog posts. Refresh the page or check the database connection.</div>';
                    console.error('Blog load failed:', error);
                });
        }

        function renderPosts() {
            const grid = document.getElementById('blogGrid');
            if (blogPosts.length === 0) {
                grid.innerHTML = '<div class="col-span-full text-center py-20 text-gray-500">No blog posts yet</div>';
                return;
            }
            grid.innerHTML = blogPosts.map(p => `
                <div class="glass-effect rounded-[1.5rem] md:rounded-[2rem] overflow-hidden border border-slate-700/50 flex flex-col h-full group hover:border-amber-500/30 transition-all duration-500 shadow-xl">
                    <div class="h-48 md:h-64 relative overflow-hidden bg-slate-800">
                        <img src="${blogImageUrl(p.image)}" alt="${escapeHtml(p.title)}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    </div>
                    <div class="p-4 md:p-8 flex-1">
                        <div class="flex items-center text-[10px] md:text-xs text-amber-500 font-bold uppercase tracking-[0.2em] mb-2 md:mb-4">
                            <span><i class="far fa-calendar-alt mr-2"></i>${p.date}</span>
                        </div>
                        <h4 class="font-bold text-sm md:text-2xl mb-2 md:mb-4 text-white group-hover:text-amber-500 transition-colors line-clamp-2">${escapeHtml(p.title)}</h4>
                        <p class="text-slate-400 text-[10px] md:text-sm line-clamp-2 md:line-clamp-3 mb-4 md:mb-6 leading-relaxed">${escapeHtml((p.content || '').replace(/<[^>]*>/g, ''))}</p>
                    </div>
                    <div class="px-4 py-3 md:px-8 md:py-4 border-t border-slate-700/50 flex items-center justify-between bg-slate-900/40">
                        <div class="flex space-x-1 md:space-x-2">
                            <button onclick="viewPost(${p.id})" class="p-2 md:p-3 rounded-xl flex items-center justify-center text-slate-400 hover:text-white hover:bg-slate-700 transition-all" title="View"><i class="fas fa-eye text-xs md:text-base"></i></button>
                            <button onclick="editPost(${p.id})" class="p-2 md:p-3 rounded-xl flex items-center justify-center text-slate-400 hover:text-blue-400 hover:bg-blue-500/10 transition-all" title="Edit"><i class="fas fa-edit text-xs md:text-base"></i></button>
                        </div>
                        <button onclick="deletePost(${p.id})" class="p-2 md:p-3 rounded-xl flex items-center justify-center text-slate-400 hover:text-red-400 hover:bg-red-500/10 transition-all" title="Delete"><i class="fas fa-trash text-xs md:text-base"></i></button>
                    </div>
                </div>
            `).join('');
        }

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            })[character]);
        }

        function blogImageUrl(image) {
            if (!image) return 'https://via.placeholder.com/600x400';
            if (/^https?:\/\//i.test(image)) return image;
            return `../${image.replace(/^\/+/, '')}`;
        }

        function viewPost(id) {
            const p = blogPosts.find(x => String(x.id) === String(id));
            if (!p) {
                alert('This post is no longer available. Refresh the list and try again.');
                loadPosts();
                return;
            }
            document.getElementById('viewTitle').innerText = p.title;
            document.getElementById('viewDate').innerText = p.date;
            document.getElementById('viewAuthor').innerText = 'Published by ' + (p.author || 'Admin');
            document.getElementById('viewContent').innerHTML = p.content;
            document.getElementById('viewImage').src = blogImageUrl(p.image);
            
            document.getElementById('viewModal').classList.remove('hidden');
            document.getElementById('viewModal').classList.add('flex');
        }

        function closeViewModal() {
            document.getElementById('viewModal').classList.add('hidden');
            document.getElementById('viewModal').classList.remove('flex');
        }

        function openModal(id = null) {
            document.getElementById('blogModal').classList.remove('hidden');
            document.getElementById('blogModal').classList.add('flex');
            const title = document.getElementById('modalTitle');
            const imgPreview = document.getElementById('imagePreviewContainer');
            
            if (id) {
                const p = blogPosts.find(x => String(x.id) === String(id));
                if (!p) {
                    alert('This post is no longer available. Refresh the list and try again.');
                    loadPosts();
                    closeModal();
                    return;
                }
                document.getElementById('postId').value = p.id;
                document.getElementById('formAction').value = 'edit';
                document.getElementById('postTitle').value = p.title;
                document.getElementById('postContent').value = p.content;
                title.innerText = 'Edit Post';
                
                const existingImages = Array.isArray(p.images) ? p.images : (p.image ? [p.image] : []);
                if (existingImages.length) {
                    imgPreview.innerHTML = existingImages.slice(0, 8).map(image => `<img src="${blogImageUrl(image)}" alt="" class="h-20 w-full rounded-lg border border-slate-700 object-cover">`).join('');
                    imgPreview.classList.remove('hidden');
                    imgPreview.classList.add('grid');
                } else {
                    imgPreview.innerHTML = '';
                    imgPreview.classList.add('hidden');
                    imgPreview.classList.remove('grid');
                }
            } else {
                document.getElementById('blogForm').reset();
                document.getElementById('postId').value = '';
                document.getElementById('formAction').value = 'add';
                imgPreview.innerHTML = '';
                imgPreview.classList.add('hidden');
                imgPreview.classList.remove('grid');
                title.innerText = 'New Blog Post';
            }
        }

        function closeModal() {
            document.getElementById('blogModal').classList.add('hidden');
            document.getElementById('blogModal').classList.remove('flex');
        }

        function editPost(id) { openModal(id); }

        function deletePost(id) {
            if(!confirm('Delete this post?')) return;
            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('id', id);
            fetch('manage_blog.php', {
                method: 'POST',
                body: formData
            }).then(async response => {
                const res = await response.json();
                if (!response.ok || !res.success) throw new Error(res.message || 'Delete failed.');
                return res;
            }).then(() => loadPosts()).catch(error => alert(error.message));
        }

        document.getElementById('blogForm').onsubmit = function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            fetch('manage_blog.php', {
                method: 'POST',
                body: formData
            }).then(async response => {
                const res = await response.json();
                if (!response.ok || !res.success) throw new Error(res.message || 'Save failed.');
                return res;
            }).then(() => {
                closeModal();
                loadPosts();
            }).catch(error => alert(error.message));
        };

        document.getElementById('postImages').onchange = function() {
            const container = document.getElementById('imagePreviewContainer');
            const files = Array.from(this.files).slice(0, 8);
            container.innerHTML = files.map(file => `<img src="${URL.createObjectURL(file)}" alt="" class="h-20 w-full rounded-lg border border-slate-700 object-cover">`).join('');
            container.classList.toggle('hidden', files.length === 0);
            container.classList.toggle('grid', files.length > 0);
        };

        loadPosts();
    </script>
</body>
</html>
