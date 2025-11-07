<?php
require_once 'includes/auth_middleware.php';

requirePermission('manage_works');

$error = '';

try {
    $db = Database::getInstance()->getConnection();
    
    // Handle add category
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $description = trim($_POST['description'] ?? '');
        
        if (empty($slug)) {
            require_once '../classes/Blog.php';
            $slug = Blog::generateSlug($name);
        }
        
        if (!empty($name)) {
            $stmt = $db->prepare("INSERT INTO blog_categories (name, slug, description) VALUES (?, ?, ?)");
            $stmt->execute([$name, $slug, $description]);
            
            $_SESSION['message'] = 'Category added successfully!';
            $_SESSION['message_type'] = 'success';
            header('Location: blog_categories.php');
            exit;
        }
    }
    
    // Handle delete
    if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
        $catId = (int)$_GET['id'];
        $stmt = $db->prepare("DELETE FROM blog_categories WHERE id = ?");
        $stmt->execute([$catId]);
        
        $_SESSION['message'] = 'Category deleted successfully!';
        $_SESSION['message_type'] = 'success';
        header('Location: blog_categories.php');
        exit;
    }
    
    // Get all categories with post count
    $query = "SELECT bc.*, COUNT(bp.id) as post_count
              FROM blog_categories bc
              LEFT JOIN blog_posts bp ON bc.id = bp.category_id
              GROUP BY bc.id
              ORDER BY bc.name";
    
    $stmt = $db->query($query);
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    error_log("Categories error: " . $e->getMessage());
    $categories = [];
}

$pageTitle = 'Blog Categories';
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
                        <h1 class="page-title">Blog Categories</h1>
                        <p class="page-subtitle">Organize your blog content</p>
                        <div class="breadcrumb">
                            <span class="breadcrumb-item">🏠 Home</span>
                            <span class="breadcrumb-item">→</span>
                            <span class="breadcrumb-item"><a href="blog_posts.php">Blog</a></span>
                            <span class="breadcrumb-item">→</span>
                            <span class="breadcrumb-item">Categories</span>
                        </div>
                    </div>
                    <a href="blog_posts.php" class="btn btn-outline">
                        ← Back to Posts
                    </a>
                </div>
                
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $messageType; ?>">
                        <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                    <!-- Add Category Form -->
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Add New Category</h2>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="">
                                <div class="form-group">
                                    <label class="form-label">Name *</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Slug</label>
                                    <input type="text" name="slug" class="form-control">
                                    <small style="color: var(--text-muted); font-size: 12px;">Leave blank to auto-generate</small>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" rows="3"></textarea>
                                </div>
                                
                                <button type="submit" name="add_category" class="btn btn-success">
                                    <span>➕</span>
                                    <span>Add Category</span>
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Categories List -->
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">All Categories (<?php echo count($categories); ?>)</h2>
                        </div>
                        <div class="card-body">
                            <div class="table-container">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Posts</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($categories as $cat): ?>
                                            <tr>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                                    <br>
                                                    <small style="color: var(--text-muted);">/<?php echo $cat['slug']; ?></small>
                                                </td>
                                                <td>
                                                    <span class="badge badge-primary"><?php echo $cat['post_count']; ?></span>
                                                </td>
                                                <td>
                                                    <div style="display: flex; gap: 8px;">
                                                        <a href="/blog/category/<?php echo $cat['slug']; ?>" 
                                                           target="_blank"
                                                           class="btn btn-sm btn-outline">View</a>
                                                        <?php if ($cat['post_count'] == 0): ?>
                                                            <a href="?action=delete&id=<?php echo $cat['id']; ?>" 
                                                               class="btn btn-sm btn-danger"
                                                               onclick="return confirm('Delete this category?')">Delete</a>
                                                        <?php endif; ?>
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
    </div>
    
    <script src="assets/js/admin.js"></script>
</body>
</html>
