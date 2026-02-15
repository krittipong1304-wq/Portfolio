<?php
require_once 'config.php';

// Check if logged in
if (!isLoggedIn()) {
    redirect('login.php');
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <a href="../index.php" class="logo">Port<span>folio</span></a>
            </div>
            <nav class="sidebar-menu">
                <p class="menu-category">เมนูหลัก</p>
                <div class="menu-item"><a href="dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a></div>
                <p class="menu-category">จัดการเนื้อหา</p>
                <div class="menu-item"><a href="#" onclick="filterByCategory('Portfolio')"><i class="fas fa-briefcase"></i> ผลงาน</a></div>
                <div class="menu-item"><a href="#" onclick="filterByCategory('Blog')"><i class="fas fa-blog"></i> บล็อค</a></div>
                <div class="menu-item"><a href="#" onclick="filterByCategory('Projects')"><i class="fas fa-project-diagram"></i> โปรเจกต์</a></div>
                <div class="menu-item"><a href="#" onclick="filterByCategory('')"><i class="fas fa-list"></i> ทั้งหมด</a></div>
                <div class="menu-item"><a href="messages.php"><i class="fas fa-envelope"></i> ข้อความติดต่อ</a></div>
                <p class="menu-category">ตั้งค่า</p>
                <div class="menu-item"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> ออกจากระบบ</a></div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-content">
            <header class="admin-header">
                <h1>Dashboard</h1>
                <div class="admin-user">
                    <div class="admin-avatar">A</div>
                    <div><div class="admin-name"><?php echo $_SESSION['admin_username']; ?></div><div class="admin-role">Administrator</div></div>
                </div>
            </header>

            <div class="admin-main">
                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-info"><h3 id="totalPosts">0</h3><p>ประกาศทั้งหมด</p></div>
                        <div class="stat-icon primary"><i class="fas fa-file-alt"></i></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info"><h3 id="publishedPosts">0</h3><p>เผยแพร่แล้ว</p></div>
                        <div class="stat-icon secondary"><i class="fas fa-check-circle"></i></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info"><h3 id="draftPosts">0</h3><p>แบบร่าง</p></div>
                        <div class="stat-icon accent"><i class="fas fa-edit"></i></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-info"><h3 id="categoryCount">0</h3><p>หมวดหมู่</p></div>
                        <div class="stat-icon primary"><i class="fas fa-folder"></i></div>
                    </div>
                </div>

                <!-- Data Table -->
                <div class="data-table-wrapper">
                    <div class="table-header">
                        <h3 id="tableTitle">ประกาศทั้งหมด</h3>
                        <div class="table-actions">
                            <div class="search-box"><i class="fas fa-search"></i><input type="text" id="searchInput" placeholder="ค้นหา..." onkeyup="searchPosts()"></div>
                            <button class="btn btn-primary" onclick="openModal()"><i class="fas fa-plus"></i> เพิ่มใหม่</button>
                        </div>
                    </div>
                    <table class="data-table">
                        <thead><tr><th>หัวข้อ</th><th>หมวดหมู่</th><th>สถานะ</th><th>วันที่</th><th>การดำเนินการ</th></tr></thead>
                        <tbody id="postsTableBody">
                            <tr><td colspan="5" style="text-align:center;padding:40px;">กำลังโหลด...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Add/Edit Modal -->
    <div class="modal-overlay" id="modal">
        <div class="modal">
            <div class="modal-header">
                <h3 id="modalTitle">เพิ่มประกาศใหม่</h3>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body">
                <form id="postForm">
                    <input type="hidden" id="postId" name="id">
                    <div class="form-group">
                        <label>หัวข้อ</label>
                        <input type="text" id="postTitle" name="title" required>
                    </div>
                    <div class="form-group">
                        <label>หมวดหมู่</label>
                        <select id="postCategory" name="category" style="width:100%;padding:15px;background:var(--bg-darker);border:1px solid var(--border-color);border-radius:10px;color:var(--text-primary);">
                            <option value="Portfolio">ผลงาน</option>
                            <option value="Blog">บล็อค</option>
                            <option value="Projects">โปรเจกต์</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>คำอธิบายสั้น</label>
                        <input type="text" id="postDescription" name="description">
                    </div>
                    <div class="form-group">
                        <label>เนื้อหา</label>
                        <textarea id="postContent" name="content" rows="5"></textarea>
                    </div>
                    <div class="form-group">
                        <label>URL รูปภาพ</label>
                        <input type="text" id="postImage" name="image" placeholder="https://...">
                    </div>
                    <div class="form-group">
                        <label>ลิ้งค์ผลงาน (URL)</label>
                        <input type="text" id="postLink" name="link" placeholder="https://example.com">
                    </div>
                    <div class="form-group">
                        <label>สถานะ</label>
                        <select id="postStatus" name="status" style="width:100%;padding:15px;background:var(--bg-darker);border:1px solid var(--border-color);border-radius:10px;color:var(--text-primary);">
                            <option value="published">เผยแพร่</option>
                            <option value="draft">แบบร่าง</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeModal()">ยกเลิก</button>
                <button class="btn btn-primary" onclick="savePost()"><i class="fas fa-save"></i> บันทึก</button>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal-overlay" id="deleteModal">
        <div class="modal" style="max-width:400px;">
            <div class="modal-header">
                <h3>ยืนยันการลบ</h3>
                <button class="modal-close" onclick="closeDeleteModal()">&times;</button>
            </div>
            <div class="modal-body" style="text-align:center;">
                <i class="fas fa-exclamation-triangle" style="font-size:3rem;color:var(--secondary-color);margin-bottom:20px;"></i>
                <p>คุณต้องการลบรายการนี้หรือไม่?</p>
                <p style="color:var(--text-muted);font-size:0.9rem;">การกระทำนี้ไม่สามารถยกเลิกได้</p>
                <input type="hidden" id="deletePostId">
            </div>
            <div class="modal-footer" style="justify-content:center;">
                <button class="btn btn-secondary" onclick="closeDeleteModal()">ยกเลิก</button>
                <button class="btn btn-primary" style="background:var(--secondary-color);" onclick="confirmDelete()"><i class="fas fa-trash"></i> ลบ</button>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" style="position:fixed;bottom:30px;right:30px;padding:15px 25px;background:var(--bg-card);border:1px solid var(--primary-color);border-radius:12px;display:none;z-index:9999;box-shadow:0 10px 40px rgba(0,0,0,0.3);">
        <span id="toastMessage"></span>
    </div>

    <script>
        const API_URL = 'api.php';
        let allPosts = [];
        let currentFilter = '';
        let isEditing = false;

        // Load data on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadStats();
            loadPosts();
        });

        // Load statistics
        async function loadStats() {
            try {
                const response = await fetch(`${API_URL}?action=stats`);
                const result = await response.json();
                if (result.success) {
                    document.getElementById('totalPosts').textContent = result.data.total;
                    document.getElementById('publishedPosts').textContent = result.data.published;
                    document.getElementById('draftPosts').textContent = result.data.draft;
                    document.getElementById('categoryCount').textContent = result.data.categoryCount;
                }
            } catch (error) {
                console.error('Error loading stats:', error);
            }
        }

        // Load all posts
        async function loadPosts(category = '') {
            try {
                let url = `${API_URL}?action=list`;
                if (category) {
                    url += `&category=${category}`;
                }
                const response = await fetch(url);
                const result = await response.json();
                
                if (result.success) {
                    allPosts = result.data;
                    renderPosts(allPosts);
                }
            } catch (error) {
                console.error('Error loading posts:', error);
                document.getElementById('postsTableBody').innerHTML = 
                    '<tr><td colspan="5" style="text-align:center;padding:40px;color:var(--secondary-color);">เกิดข้อผิดพลาดในการโหลดข้อมูล</td></tr>';
            }
        }

        // Render posts table
        function renderPosts(posts) {
            const tbody = document.getElementById('postsTableBody');
            
            if (posts.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;padding:40px;">ไม่พบข้อมูล</td></tr>';
                return;
            }

            tbody.innerHTML = posts.map(post => `
                <tr>
                    <td>${escapeHtml(post.title)}</td>
                    <td>${getCategoryThai(post.category)}</td>
                    <td><span class="status-badge ${post.status}">${post.status === 'published' ? 'เผยแพร่' : 'แบบร่าง'}</span></td>
                    <td>${post.date}</td>
                    <td class="action-buttons">
                        <button class="action-btn edit" onclick="editPost(${post.id})" title="แก้ไข"><i class="fas fa-edit"></i></button>
                        <button class="action-btn delete" onclick="deletePost(${post.id})" title="ลบ"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            `).join('');
        }

        // Get Thai category name
        function getCategoryThai(category) {
            const categories = {
                'Portfolio': 'ผลงาน',
                'Blog': 'บล็อค',
                'Projects': 'โปรเจกต์'
            };
            return categories[category] || category;
        }

        // Escape HTML to prevent XSS
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Filter by category
        function filterByCategory(category) {
            currentFilter = category;
            document.getElementById('tableTitle').textContent = category ? `${getCategoryThai(category)}` : 'ประกาศทั้งหมด';
            loadPosts(category);
        }

        // Search posts
        function searchPosts() {
            const query = document.getElementById('searchInput').value.toLowerCase();
            const filtered = allPosts.filter(post => 
                post.title.toLowerCase().includes(query) ||
                post.category.toLowerCase().includes(query) ||
                (post.description && post.description.toLowerCase().includes(query))
            );
            renderPosts(filtered);
        }

        // Open modal for adding
        function openModal() {
            isEditing = false;
            document.getElementById('modalTitle').textContent = 'เพิ่มประกาศใหม่';
            document.getElementById('postForm').reset();
            document.getElementById('postId').value = '';
            document.getElementById('modal').classList.add('active');
        }

        // Close modal
        function closeModal() {
            document.getElementById('modal').classList.remove('active');
        }

        // Edit post
        async function editPost(id) {
            try {
                const response = await fetch(`${API_URL}?action=get&id=${id}`);
                const result = await response.json();
                
                if (result.success) {
                    isEditing = true;
                    const post = result.data;
                    document.getElementById('modalTitle').textContent = 'แก้ไขประกาศ';
                    document.getElementById('postId').value = post.id;
                    document.getElementById('postTitle').value = post.title;
                    document.getElementById('postCategory').value = post.category;
                    document.getElementById('postDescription').value = post.description || '';
                    document.getElementById('postContent').value = post.content || '';
                    document.getElementById('postImage').value = post.image || '';
                    document.getElementById('postLink').value = post.link || '';
                    document.getElementById('postStatus').value = post.status;
                    document.getElementById('modal').classList.add('active');
                } else {
                    showToast('ไม่พบข้อมูล', 'error');
                }
            } catch (error) {
                console.error('Error fetching post:', error);
                showToast('เกิดข้อผิดพลาด', 'error');
            }
        }

        // Save post (create or update)
        async function savePost() {
            const formData = new FormData();
            const id = document.getElementById('postId').value;
            
            formData.append('action', id ? 'update' : 'create');
            if (id) formData.append('id', id);
            formData.append('title', document.getElementById('postTitle').value);
            formData.append('category', document.getElementById('postCategory').value);
            formData.append('description', document.getElementById('postDescription').value);
            formData.append('content', document.getElementById('postContent').value);
            formData.append('image', document.getElementById('postImage').value);
            formData.append('link', document.getElementById('postLink').value);
            formData.append('status', document.getElementById('postStatus').value);

            try {
                const response = await fetch(API_URL, {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                
                if (result.success) {
                    showToast(result.message, 'success');
                    closeModal();
                    loadStats();
                    loadPosts(currentFilter);
                } else {
                    showToast(result.message, 'error');
                }
            } catch (error) {
                console.error('Error saving post:', error);
                showToast('เกิดข้อผิดพลาดในการบันทึก', 'error');
            }
        }

        // Delete post - show confirmation
        function deletePost(id) {
            document.getElementById('deletePostId').value = id;
            document.getElementById('deleteModal').classList.add('active');
        }

        // Close delete modal
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.remove('active');
        }

        // Confirm delete
        async function confirmDelete() {
            const id = document.getElementById('deletePostId').value;
            
            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('id', id);

            try {
                const response = await fetch(API_URL, {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                
                if (result.success) {
                    showToast(result.message, 'success');
                    closeDeleteModal();
                    loadStats();
                    loadPosts(currentFilter);
                } else {
                    showToast(result.message, 'error');
                }
            } catch (error) {
                console.error('Error deleting post:', error);
                showToast('เกิดข้อผิดพลาดในการลบ', 'error');
            }
        }

        // Show toast notification
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toastMessage');
            
            toast.style.borderColor = type === 'success' ? 'var(--primary-color)' : 'var(--secondary-color)';
            toastMessage.textContent = message;
            toast.style.display = 'block';
            
            setTimeout(() => {
                toast.style.display = 'none';
            }, 3000);
        }
    </script>
</body>
</html>
