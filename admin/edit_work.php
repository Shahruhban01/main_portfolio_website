<?php
require_once 'includes/auth_middleware.php';
require_once '../classes/Works.php';

requirePermission('manage_works');

$worksObj = new Works();
$error = '';
$success = '';

// Get work ID
$workId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$workId) {
    header('Location: works.php');
    exit;
}

// Get work details
$work = $worksObj->getWorkById($workId);

if (!$work) {
    $_SESSION['message'] = 'Work not found.';
    $_SESSION['message_type'] = 'error';
    header('Location: works.php');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $image_url = trim($_POST['image_url'] ?? '');
    $project_url = trim($_POST['project_url'] ?? '');
    $github_url = trim($_POST['github_url'] ?? '');
    $tags = trim($_POST['tags'] ?? '');
    $display_order = (int)($_POST['display_order'] ?? 0);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    if (empty($title) || empty($description)) {
        $error = 'Title and description are required.';
    } else {
        $data = [
            'title' => $title,
            'description' => $description,
            'image_url' => $image_url,
            'project_url' => $project_url,
            'github_url' => $github_url,
            'tags' => $tags,
            'display_order' => $display_order,
            'is_active' => $is_active
        ];
        
        if ($worksObj->updateWork($workId, $data)) {
            $_SESSION['message'] = 'Work updated successfully!';
            $_SESSION['message_type'] = 'success';
            header('Location: works.php');
            exit;
        } else {
            $error = 'Failed to update work. Please try again.';
        }
    }
} else {
    // Pre-fill form with existing data
    $title = $work['title'];
    $description = $work['description'];
    $image_url = $work['image_url'];
    $project_url = $work['project_url'];
    $github_url = $work['github_url'];
    $tags = $work['tags'];
    $display_order = $work['display_order'];
    $is_active = $work['is_active'];
}

$pageTitle = 'Edit Work';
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
                        <h1 class="page-title">Edit Work</h1>
                        <p class="page-subtitle">Update project details</p>
                        <div class="breadcrumb">
                            <span class="breadcrumb-item">🏠 Home</span>
                            <span class="breadcrumb-item">→</span>
                            <span class="breadcrumb-item"><a href="works.php">Works</a></span>
                            <span class="breadcrumb-item">→</span>
                            <span class="breadcrumb-item">Edit</span>
                        </div>
                    </div>
                </div>
                
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>
                
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Work Details</h2>
                        <div class="card-actions">
                            <span class="badge badge-secondary">ID: <?php echo $workId; ?></span>
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                                <div>
                                    <div class="form-group">
                                        <label class="form-label">Title *</label>
                                        <input type="text" name="title" class="form-control" required 
                                               value="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="form-label">Image URL</label>
                                        <input type="text" name="image_url" class="form-control" 
                                               value="<?php echo htmlspecialchars($image_url, ENT_QUOTES, 'UTF-8'); ?>">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="form-label">Project URL</label>
                                        <input type="url" name="project_url" class="form-control" 
                                               value="<?php echo htmlspecialchars($project_url, ENT_QUOTES, 'UTF-8'); ?>">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="form-label">GitHub URL</label>
                                        <input type="url" name="github_url" class="form-control" 
                                               value="<?php echo htmlspecialchars($github_url, ENT_QUOTES, 'UTF-8'); ?>">
                                    </div>
                                </div>
                                
                                <div>
                                    <div class="form-group">
                                        <label class="form-label">Description *</label>
                                        <textarea name="description" class="form-control" required 
                                                  style="min-height: 120px;"><?php echo htmlspecialchars($description, ENT_QUOTES, 'UTF-8'); ?></textarea>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="form-label">Tags</label>
                                        <input type="text" name="tags" class="form-control" 
                                               value="<?php echo htmlspecialchars($tags, ENT_QUOTES, 'UTF-8'); ?>">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="form-label">Display Order</label>
                                        <input type="number" name="display_order" class="form-control" 
                                               value="<?php echo $display_order; ?>" min="0">
                                    </div>
                                    
                                    <div class="form-group">
                                        <div class="form-check">
                                            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" 
                                                   <?php echo $is_active ? 'checked' : ''; ?>>
                                            <label for="is_active" class="form-label" style="margin-bottom: 0; cursor: pointer;">
                                                Active (visible on website)
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div style="display: flex; gap: 12px; margin-top: 24px; padding-top: 24px; border-top: 1px solid var(--border);">
                                <button type="submit" class="btn btn-success">
                                    <span>💾</span>
                                    <span>Update Work</span>
                                </button>
                                <a href="works.php" class="btn btn-secondary">
                                    <span>❌</span>
                                    <span>Cancel</span>
                                </a>
                                <a href="view_work.php?id=<?php echo $workId; ?>" class="btn btn-outline" style="margin-left: auto;">
                                    <span>👁️</span>
                                    <span>View</span>
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/admin.js"></script>
</body>
</html>
