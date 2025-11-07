<?php
require_once 'includes/auth_middleware.php';
require_once '../classes/Works.php';

requirePermission('manage_works');

$error = '';
$success = '';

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
        
        $worksObj = new Works();
        $result = $worksObj->addWork($data);
        
        if ($result) {
            $_SESSION['message'] = 'Work added successfully!';
            $_SESSION['message_type'] = 'success';
            header('Location: works.php');
            exit;
        } else {
            $error = 'Failed to add work. Please try again.';
        }
    }
}

$pageTitle = 'Add New Work';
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
                        <h1 class="page-title">Add New Work</h1>
                        <p class="page-subtitle">Create a new portfolio project</p>
                        <div class="breadcrumb">
                            <span class="breadcrumb-item">🏠 Home</span>
                            <span class="breadcrumb-item">→</span>
                            <span class="breadcrumb-item"><a href="works.php">Works</a></span>
                            <span class="breadcrumb-item">→</span>
                            <span class="breadcrumb-item">Add New</span>
                        </div>
                    </div>
                </div>
                
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>
                
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Work Details</h2>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="" enctype="multipart/form-data">
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                                <div>
                                    <div class="form-group">
                                        <label class="form-label">Title *</label>
                                        <input type="text" name="title" class="form-control" required 
                                               placeholder="Enter project title"
                                               value="<?php echo isset($title) ? htmlspecialchars($title, ENT_QUOTES, 'UTF-8') : ''; ?>">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="form-label">Image URL</label>
                                        <input type="text" name="image_url" id="image_url" class="form-control" 
                                               placeholder="/_nuxt/img/project.png"
                                               value="<?php echo isset($image_url) ? htmlspecialchars($image_url, ENT_QUOTES, 'UTF-8') : ''; ?>">
                                        <small style="color: var(--text-muted); font-size: 12px;">Relative path from root (e.g., /_nuxt/img/project.png)</small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="form-label">Project URL</label>
                                        <input type="url" name="project_url" class="form-control" 
                                               placeholder="https://example.com"
                                               value="<?php echo isset($project_url) ? htmlspecialchars($project_url, ENT_QUOTES, 'UTF-8') : ''; ?>">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="form-label">GitHub URL</label>
                                        <input type="url" name="github_url" class="form-control" 
                                               placeholder="https://github.com/username/repo"
                                               value="<?php echo isset($github_url) ? htmlspecialchars($github_url, ENT_QUOTES, 'UTF-8') : ''; ?>">
                                    </div>
                                </div>
                                
                                <div>
                                    <div class="form-group">
                                        <label class="form-label">Description *</label>
                                        <textarea name="description" class="form-control" required 
                                                  placeholder="Describe your project..."
                                                  style="min-height: 120px;"><?php echo isset($description) ? htmlspecialchars($description, ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="form-label">Tags</label>
                                        <input type="text" name="tags" class="form-control" 
                                               placeholder="PHP, MySQL, Laravel (comma-separated)"
                                               value="<?php echo isset($tags) ? htmlspecialchars($tags, ENT_QUOTES, 'UTF-8') : ''; ?>">
                                        <small style="color: var(--text-muted); font-size: 12px;">Separate tags with commas</small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="form-label">Display Order</label>
                                        <input type="number" name="display_order" class="form-control" 
                                               value="0" min="0">
                                        <small style="color: var(--text-muted); font-size: 12px;">Lower numbers appear first</small>
                                    </div>
                                    
                                    <div class="form-group">
                                        <div class="form-check">
                                            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" checked>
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
                                    <span>Save Work</span>
                                </button>
                                <a href="works.php" class="btn btn-secondary">
                                    <span>❌</span>
                                    <span>Cancel</span>
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Preview Card -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Live Preview</h2>
                    </div>
                    <div class="card-body">
                        <div id="preview" style="background: var(--background); padding: 40px; border-radius: 12px; text-align: center;">
                            <div id="preview-image" style="width: 200px; height: 200px; margin: 0 auto 24px; background: var(--surface); border-radius: 12px; border: 2px dashed var(--border); display: flex; align-items: center; justify-content: center; color: var(--text-muted);">
                                <span>📷 Image Preview</span>
                            </div>
                            <h3 id="preview-title" style="margin-bottom: 12px; color: var(--text-primary);">Project Title</h3>
                            <p id="preview-description" style="color: var(--text-secondary); margin-bottom: 16px;">Project description will appear here...</p>
                            <div id="preview-tags"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/admin.js"></script>
    <script>
        // Live preview
        function updatePreview() {
            const title = document.querySelector('input[name="title"]').value || 'Project Title';
            const description = document.querySelector('textarea[name="description"]').value || 'Project description will appear here...';
            const tags = document.querySelector('input[name="tags"]').value;
            const imageUrl = document.querySelector('input[name="image_url"]').value;
            
            document.getElementById('preview-title').textContent = title;
            document.getElementById('preview-description').textContent = description;
            
            // Update tags
            const tagsContainer = document.getElementById('preview-tags');
            if (tags) {
                const tagArray = tags.split(',').map(t => t.trim()).filter(t => t);
                tagsContainer.innerHTML = tagArray.map(tag => 
                    `<span class="badge badge-primary" style="margin: 4px;">${tag}</span>`
                ).join('');
            } else {
                tagsContainer.innerHTML = '';
            }
            
            // Update image
            const previewImage = document.getElementById('preview-image');
            if (imageUrl) {
                previewImage.innerHTML = `<img src="../${imageUrl}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 12px;" onerror="this.parentElement.innerHTML='<span>❌ Invalid Image</span>'">`;
            } else {
                previewImage.innerHTML = '<span>📷 Image Preview</span>';
            }
        }
        
        // Attach event listeners
        document.querySelector('input[name="title"]').addEventListener('input', updatePreview);
        document.querySelector('textarea[name="description"]').addEventListener('input', updatePreview);
        document.querySelector('input[name="tags"]').addEventListener('input', updatePreview);
        document.querySelector('input[name="image_url"]').addEventListener('input', updatePreview);
    </script>
</body>
</html>
