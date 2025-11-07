<?php
require_once 'includes/auth_middleware.php';
require_once '../classes/Blog.php';

requirePermission('manage_works'); // Or create 'manage_blog' permission

$error = '';
$success = '';

try {
    $db = Database::getInstance()->getConnection();
    
    // Handle delete
    if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
        $postId = (int)$_GET['id'];
        
        $stmt = $db->prepare("DELETE FROM blog_posts WHERE id = ?");
        $stmt->execute([$postId]);
        
        $_SESSION['message'] = 'Post deleted successfully!';
        $_SESSION['message_type'] = 'success';
        header('Location: blog_posts.php');
        exit;
    }
    
    // Get all posts
    $query = "SELECT bp.*, 
                     u.username as author_name,
                     bc.name as category_name,
                     (SELECT COUNT(*) FROM blog_post_tags WHERE post_id = bp.id) as tag_count
              FROM blog_posts bp
              LEFT JOIN users u ON bp.author_id = u.id
              LEFT JOIN blog_categories bc ON bp.category_id = bc.id
              ORDER BY bp.created_at DESC";
    
    $stmt = $db->query($query);
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    error_log("Blog posts page error: " . $e->getMessage());
    $posts = [];
}

$pageTitle = 'Blog Posts';
$message = $_SESSION['message'] ?? '';
$messageType = $_SESSION['message_type'] ?? '';
unset($_SESSION['message'], $_SESSION['message_type']);
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - Admin Panel</title>
    <link rel="stylesheet" href="assets/css/admin-style.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'includes/sidebar.php'; ?>
        
        <div class="main-content">
            <?php include 'includes/header.php'; ?>
            
            <div class="content">
                <div class="page-header">
                    <div>
                        <h1 class="page-title">Blog Posts</h1>
                        <p class="page-subtitle">Manage your blog content</p>
                        <div class="breadcrumb">
                            <span class="breadcrumb-item">🏠 Home</span>
                            <span class="breadcrumb-item">→</span>
                            <span class="breadcrumb-item">Blog Posts</span>
                        </div>
                    </div>
                    <div style="display: flex; gap: 12px;">
                        <a href="add_blog_post.php" class="btn btn-primary">
                            <span>➕</span>
                            <span>New Post</span>
                        </a>
                        <a href="blog_categories.php" class="btn btn-outline">
                            <span>📁</span>
                            <span>Categories</span>
                        </a>
                    </div>
                </div>
                
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $messageType; ?>">
                        <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>
                
                <!-- Stats -->
                <div class="stats-grid" style="grid-template-columns: repeat(4, 1fr);">
                    <?php
                    $totalPosts = count($posts);
                    $publishedPosts = count(array_filter($posts, fn($p) => $p['status'] === 'published'));
                    $draftPosts = count(array_filter($posts, fn($p) => $p['status'] === 'draft'));
                    $totalViews = array_sum(array_column($posts, 'view_count'));
                    ?>
                    
                    <div class="stat-card primary">
                        <div class="stat-header">
                            <span class="stat-label">Total Posts</span>
                            <div class="stat-icon primary">📝</div>
                        </div>
                        <div class="stat-value"><?php echo $totalPosts; ?></div>
                    </div>
                    
                    <div class="stat-card success">
                        <div class="stat-header">
                            <span class="stat-label">Published</span>
                            <div class="stat-icon success">✓</div>
                        </div>
                        <div class="stat-value"><?php echo $publishedPosts; ?></div>
                    </div>
                    
                    <div class="stat-card warning">
                        <div class="stat-header">
                            <span class="stat-label">Drafts</span>
                            <div class="stat-icon warning">📄</div>
                        </div>
                        <div class="stat-value"><?php echo $draftPosts; ?></div>
                    </div>
                    
                    <div class="stat-card info">
                        <div class="stat-header">
                            <span class="stat-label">Total Views</span>
                            <div class="stat-icon danger">👁️</div>
                        </div>
                        <div class="stat-value"><?php echo number_format($totalViews); ?></div>
                    </div>
                </div>
                
                <!-- Posts Table -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">All Posts</h2>
                        <input type="text" id="searchPosts" placeholder="Search posts..." 
                               style="padding: 8px 16px; border: 1px solid var(--border); border-radius: 8px; background: var(--background);">
                    </div>
                    <div class="card-body">
                        <div class="table-container">
                            <table class="table" id="postsTable">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Author</th>
                                        <th>Status</th>
                                        <th>Views</th>
                                        <th>Published</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($posts as $post): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                                <?php if ($post['is_featured']): ?>
                                                    <span class="badge badge-warning" style="margin-left: 8px;">Featured</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($post['category_name']): ?>
                                                    <span class="badge badge-primary">
                                                        <?php echo htmlspecialchars($post['category_name'], ENT_QUOTES, 'UTF-8'); ?>
                                                    </span>
                                                <?php else: ?>
                                                    <em style="color: var(--text-muted);">Uncategorized</em>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($post['author_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td>
                                                <?php
                                                $statusClass = 'badge-secondary';
                                                if ($post['status'] === 'published') $statusClass = 'badge-success';
                                                elseif ($post['status'] === 'draft') $statusClass = 'badge-warning';
                                                ?>
                                                <span class="badge <?php echo $statusClass; ?>">
                                                    <?php echo ucfirst($post['status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo number_format($post['view_count']); ?></td>
                                            <td>
                                                <?php 
                                                if ($post['published_at']) {
                                                    echo date('M j, Y', strtotime($post['published_at']));
                                                } else {
                                                    echo '<em style="color: var(--text-muted);">Not published</em>';
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <div style="display: flex; gap: 8px;">
                                                    <a href="/blog/<?php echo $post['slug']; ?>" 
                                                       target="_blank"
                                                       class="btn btn-sm btn-outline" 
                                                       title="View">👁️</a>
                                                    
                                                    <a href="edit_blog_post.php?id=<?php echo $post['id']; ?>" 
                                                       class="btn btn-sm btn-primary" 
                                                       title="Edit">✏️</a>
                                                    
                                                    <a href="blog_posts.php?action=delete&id=<?php echo $post['id']; ?>" 
                                                       class="btn btn-sm btn-danger" 
                                                       onclick="return confirm('Are you sure you want to delete this post?')" 
                                                       title="Delete">🗑️</a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/admin.js"></script>
    <script>
        document.getElementById('searchPosts')?.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#postsTable tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    </script>
</body>
</html>
