<?php
require_once 'includes/auth_middleware.php';
require_once '../classes/Works.php';

requirePermission('view_works');

$worksObj = new Works();
$workId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$workId) {
    header('Location: works.php');
    exit;
}

$work = $worksObj->getWorkById($workId);

if (!$work) {
    $_SESSION['message'] = 'Work not found.';
    $_SESSION['message_type'] = 'error';
    header('Location: works.php');
    exit;
}

$pageTitle = 'View Work';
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
                        <h1 class="page-title"><?php echo htmlspecialchars($work['title'], ENT_QUOTES, 'UTF-8'); ?></h1>
                        <p class="page-subtitle">Work Details</p>
                        <div class="breadcrumb">
                            <span class="breadcrumb-item">🏠 Home</span>
                            <span class="breadcrumb-item">→</span>
                            <span class="breadcrumb-item"><a href="works.php">Works</a></span>
                            <span class="breadcrumb-item">→</span>
                            <span class="breadcrumb-item">View</span>
                        </div>
                    </div>
                    <?php if ($auth->hasPermission('manage_works')): ?>
                        <a href="edit_work.php?id=<?php echo $work['id']; ?>" class="btn btn-primary">
                            <span>✏️</span>
                            <span>Edit Work</span>
                        </a>
                    <?php endif; ?>
                </div>
                
                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
                    <!-- Main Content -->
                    <div>
                        <div class="card">
                            <div class="card-body">
                                <div style="margin-bottom: 24px;">
                                    <img src="../<?php echo htmlspecialchars($work['image_url'], ENT_QUOTES, 'UTF-8'); ?>" 
                                         alt="<?php echo htmlspecialchars($work['title'], ENT_QUOTES, 'UTF-8'); ?>" 
                                         style="width: 100%; max-height: 400px; object-fit: cover; border-radius: 12px; border: 1px solid var(--border);">
                                </div>
                                
                                <h2 style="margin-bottom: 16px; color: var(--text-primary);">
                                    <?php echo htmlspecialchars($work['title'], ENT_QUOTES, 'UTF-8'); ?>
                                </h2>
                                
                                <p style="color: var(--text-secondary); line-height: 1.8; margin-bottom: 24px;">
                                    <?php echo nl2br(htmlspecialchars($work['description'], ENT_QUOTES, 'UTF-8')); ?>
                                </p>
                                
                                <?php if ($work['tags']): ?>
                                    <div style="margin-bottom: 24px;">
                                        <h3 style="font-size: 14px; font-weight: 600; margin-bottom: 12px; color: var(--text-primary);">Technologies Used</h3>
                                        <div>
                                            <?php 
                                            $tags = explode(',', $work['tags']);
                                            foreach ($tags as $tag): 
                                            ?>
                                                <span class="badge badge-primary" style="margin: 4px; padding: 6px 12px;">
                                                    <?php echo trim(htmlspecialchars($tag, ENT_QUOTES, 'UTF-8')); ?>
                                                </span>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <div style="display: flex; gap: 12px; padding-top: 24px; border-top: 1px solid var(--border);">
                                    <?php if ($work['project_url']): ?>
                                        <a href="<?php echo htmlspecialchars($work['project_url'], ENT_QUOTES, 'UTF-8'); ?>" 
                                           target="_blank" 
                                           class="btn btn-primary">
                                            <span>🔗</span>
                                            <span>View Project</span>
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if ($work['github_url']): ?>
                                        <a href="<?php echo htmlspecialchars($work['github_url'], ENT_QUOTES, 'UTF-8'); ?>" 
                                           target="_blank" 
                                           class="btn btn-outline">
                                            <span>💻</span>
                                            <span>View on GitHub</span>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sidebar -->
                    <div>
                        <div class="card">
                            <div class="card-header">
                                <h2 class="card-title">Work Information</h2>
                            </div>
                            <div class="card-body">
                                <div style="display: flex; flex-direction: column; gap: 16px;">
                                    <div>
                                        <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">ID</div>
                                        <div style="font-weight: 500; color: var(--text-primary);">#<?php echo $work['id']; ?></div>
                                    </div>
                                    
                                    <div>
                                        <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Status</div>
                                        <span class="badge badge-success">Active</span>
                                    </div>
                                    
                                    <div>
                                        <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Display Order</div>
                                        <div style="font-weight: 500; color: var(--text-primary);"><?php echo $work['display_order']; ?></div>
                                    </div>
                                    
                                    <div>
                                        <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Created</div>
                                        <div style="font-weight: 500; color: var(--text-primary);">
                                            <?php echo date('M j, Y', strtotime($work['created_at'])); ?>
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Last Updated</div>
                                        <div style="font-weight: 500; color: var(--text-primary);">
                                            <?php echo date('M j, Y', strtotime($work['updated_at'])); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <?php if ($auth->hasPermission('manage_works')): ?>
                            <div class="card">
                                <div class="card-header">
                                    <h2 class="card-title">Quick Actions</h2>
                                </div>
                                <div class="card-body">
                                    <div style="display: flex; flex-direction: column; gap: 8px;">
                                        <a href="edit_work.php?id=<?php echo $work['id']; ?>" class="btn btn-outline w-100">
                                            <span>✏️</span>
                                            <span>Edit Work</span>
                                        </a>
                                        <a href="works.php?action=delete&id=<?php echo $work['id']; ?>" 
                                           class="btn btn-danger w-100"
                                           onclick="return confirm('Are you sure you want to delete this work?')">
                                            <span>🗑️</span>
                                            <span>Delete Work</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/admin.js"></script>
</body>
</html>
