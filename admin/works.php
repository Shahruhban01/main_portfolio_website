<?php
require_once 'includes/auth_middleware.php';
require_once '../classes/Works.php';

// Check permission
requirePermission('view_works');

$worksObj = new Works();
$allWorks = $worksObj->getAllWorks();

// Handle delete
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    requirePermission('manage_works');
    
    $id = (int)$_GET['id'];
    if ($worksObj->deleteWork($id)) {
        $_SESSION['message'] = 'Work deleted successfully!';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'Failed to delete work.';
        $_SESSION['message_type'] = 'error';
    }
    header('Location: works.php');
    exit;
}

$pageTitle = 'Manage Works';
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
                        <h1 class="page-title">Manage Works</h1>
                        <p class="page-subtitle">View and manage your portfolio projects</p>
                        <div class="breadcrumb">
                            <span class="breadcrumb-item">🏠 Home</span>
                            <span class="breadcrumb-item">→</span>
                            <span class="breadcrumb-item">Works</span>
                        </div>
                    </div>
                    <?php if ($auth->hasPermission('manage_works')): ?>
                        <a href="add_work.php" class="btn btn-primary">
                            <span>➕</span>
                            <span>Add New Work</span>
                        </a>
                    <?php endif; ?>
                </div>
                
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $messageType; ?>">
                        <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>
                
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">All Works (<?php echo count($allWorks); ?>)</h2>
                        <div class="card-actions">
                            <input type="text" id="searchWorks" placeholder="Search works..." style="padding: 8px 16px; border: 1px solid var(--border); border-radius: 8px; background: var(--background);">
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($allWorks)): ?>
                            <div class="table-container">
                                <table class="table" id="worksTable">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Image</th>
                                            <th>Title</th>
                                            <th>Description</th>
                                            <th>Tags</th>
                                            <th>Order</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($allWorks as $work): ?>
                                            <tr>
                                                <td><?php echo $work['id']; ?></td>
                                                <td>
                                                    <img src="../<?php echo htmlspecialchars($work['image_url'], ENT_QUOTES, 'UTF-8'); ?>" 
                                                         alt="<?php echo htmlspecialchars($work['title'], ENT_QUOTES, 'UTF-8'); ?>" 
                                                         style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border);">
                                                </td>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($work['title'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                                </td>
                                                <td>
                                                    <?php echo substr(htmlspecialchars($work['description'], ENT_QUOTES, 'UTF-8'), 0, 60) . '...'; ?>
                                                </td>
                                                <td>
                                                    <?php 
                                                    if ($work['tags']) {
                                                        $tags = explode(',', $work['tags']);
                                                        foreach (array_slice($tags, 0, 3) as $tag): 
                                                    ?>
                                                        <span class="badge badge-primary" style="margin: 2px;"><?php echo trim($tag); ?></span>
                                                    <?php 
                                                        endforeach;
                                                        if (count($tags) > 3) {
                                                            echo '<span class="badge badge-secondary">+' . (count($tags) - 3) . '</span>';
                                                        }
                                                    }
                                                    ?>
                                                </td>
                                                <td><?php echo $work['display_order']; ?></td>
                                                <td>
                                                    <span class="badge badge-success">Active</span>
                                                </td>
                                                <td>
                                                    <div style="display: flex; gap: 8px;">
                                                        <a href="view_work.php?id=<?php echo $work['id']; ?>" 
                                                           class="btn btn-sm btn-outline" 
                                                           title="View">👁️</a>
                                                        
                                                        <?php if ($auth->hasPermission('manage_works')): ?>
                                                            <a href="edit_work.php?id=<?php echo $work['id']; ?>" 
                                                               class="btn btn-sm btn-primary" 
                                                               title="Edit">✏️</a>
                                                            
                                                            <a href="works.php?action=delete&id=<?php echo $work['id']; ?>" 
                                                               class="btn btn-sm btn-danger" 
                                                               onclick="return confirm('Are you sure you want to delete this work?')" 
                                                               title="Delete">🗑️</a>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div style="text-align: center; padding: 60px 20px; color: var(--text-muted);">
                                <div style="font-size: 48px; margin-bottom: 16px;">📁</div>
                                <h3 style="margin-bottom: 8px;">No Works Found</h3>
                                <p style="margin-bottom: 24px;">Start by adding your first portfolio work</p>
                                <?php if ($auth->hasPermission('manage_works')): ?>
                                    <a href="add_work.php" class="btn btn-primary">Add New Work</a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/admin.js"></script>
    <script>
        // Search functionality
        document.getElementById('searchWorks')?.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#worksTable tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    </script>
</body>
</html>
