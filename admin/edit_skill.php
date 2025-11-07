<?php
require_once 'includes/auth_middleware.php';
require_once '../classes/Skills.php';

requirePermission('manage_works');

$error = '';
$skillsObj = new Skills();

$skillId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$skillId) {
    header('Location: skills.php');
    exit;
}

$skill = $skillsObj->getSkillById($skillId);

if (!$skill) {
    $_SESSION['message'] = 'Skill not found.';
    $_SESSION['message_type'] = 'error';
    header('Location: skills.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $iconUrl = trim($_POST['icon_url'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $proficiencyLevel = $_POST['proficiency_level'] ?? 'Intermediate';
    $displayOrder = (int)($_POST['display_order'] ?? 0);
    $isActive = isset($_POST['is_active']) ? 1 : 0;
    
    if (empty($name)) {
        $error = 'Skill name is required.';
    } else {
        $data = [
            'name' => $name,
            'icon_url' => $iconUrl,
            'category' => $category,
            'proficiency_level' => $proficiencyLevel,
            'display_order' => $displayOrder,
            'is_active' => $isActive
        ];
        
        if ($skillsObj->updateSkill($skillId, $data)) {
            $_SESSION['message'] = 'Skill updated successfully!';
            $_SESSION['message_type'] = 'success';
            header('Location: skills.php');
            exit;
        } else {
            $error = 'Failed to update skill.';
        }
    }
} else {
    // Pre-fill form
    $name = $skill['name'];
    $iconUrl = $skill['icon_url'];
    $category = $skill['category'];
    $proficiencyLevel = $skill['proficiency_level'];
    $displayOrder = $skill['display_order'];
    $isActive = $skill['is_active'];
}

$pageTitle = 'Edit Skill';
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
                        <h1 class="page-title">Edit Skill</h1>
                        <p class="page-subtitle">Update skill details</p>
                        <div class="breadcrumb">
                            <span class="breadcrumb-item">🏠 Home</span>
                            <span class="breadcrumb-item">→</span>
                            <span class="breadcrumb-item"><a href="skills.php">Skills</a></span>
                            <span class="breadcrumb-item">→</span>
                            <span class="breadcrumb-item">Edit</span>
                        </div>
                    </div>
                </div>
                
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
                        <!-- Skill Details -->
                        <div class="card">
                            <div class="card-header">
                                <h2 class="card-title">Skill Details</h2>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label class="form-label">Skill Name *</label>
                                    <input type="text" name="name" class="form-control" required 
                                           value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Icon URL</label>
                                    <input type="text" name="icon_url" id="icon_url" class="form-control" 
                                           value="<?php echo htmlspecialchars($iconUrl, ENT_QUOTES, 'UTF-8'); ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Category</label>
                                    <input type="text" name="category" class="form-control" list="categoryList"
                                           value="<?php echo htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?>">
                                    <datalist id="categoryList">
                                        <option value="Programming Languages">
                                        <option value="Frameworks">
                                        <option value="Databases">
                                        <option value="Cloud & DevOps">
                                        <option value="Hardware">
                                        <option value="Mobile Development">
                                        <option value="Tools">
                                    </datalist>
                                </div>
                                
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                                    <div class="form-group">
                                        <label class="form-label">Proficiency Level</label>
                                        <select name="proficiency_level" class="form-control">
                                            <option value="Beginner" <?php echo $proficiencyLevel === 'Beginner' ? 'selected' : ''; ?>>Beginner</option>
                                            <option value="Intermediate" <?php echo $proficiencyLevel === 'Intermediate' ? 'selected' : ''; ?>>Intermediate</option>
                                            <option value="Advanced" <?php echo $proficiencyLevel === 'Advanced' ? 'selected' : ''; ?>>Advanced</option>
                                            <option value="Expert" <?php echo $proficiencyLevel === 'Expert' ? 'selected' : ''; ?>>Expert</option>
                                        </select>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="form-label">Display Order</label>
                                        <input type="number" name="display_order" class="form-control" 
                                               value="<?php echo $displayOrder; ?>" min="0">
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" name="is_active" id="is_active" class="form-check-input" 
                                               <?php echo $isActive ? 'checked' : ''; ?>>
                                        <label for="is_active" class="form-label" style="margin-bottom: 0; cursor: pointer;">
                                            Active (visible on website)
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Preview -->
                        <div>
                            <div class="card">
                                <div class="card-header">
                                    <h2 class="card-title">Preview</h2>
                                </div>
                                <div class="card-body">
                                    <div style="text-align: center; padding: 20px; background: var(--background); border-radius: 8px;">
                                        <div id="previewIcon" style="width: 80px; height: 80px; margin: 0 auto 16px; display: flex; align-items: center; justify-content: center; background: white; border-radius: 8px; border: 1px solid var(--border);">
                                            <?php if ($iconUrl): ?>
                                                <img src="<?php echo htmlspecialchars($iconUrl, ENT_QUOTES, 'UTF-8'); ?>" 
                                                     style="width: 100%; height: 100%; object-fit: contain; padding: 10px;">
                                            <?php else: ?>
                                                <span style="font-size: 48px;">⚡</span>
                                            <?php endif; ?>
                                        </div>
                                        <div id="previewName" style="font-weight: 600; font-size: 16px; color: var(--text-primary);">
                                            <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>
                                        </div>
                                        <div id="previewCategory" style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">
                                            <?php echo htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?>
                                        </div>
                                        <div id="previewLevel" style="margin-top: 12px;">
                                            <?php
                                            $levelColors = [
                                                'Expert' => 'badge-danger',
                                                'Advanced' => 'badge-warning',
                                                'Intermediate' => 'badge-primary',
                                                'Beginner' => 'badge-secondary'
                                            ];
                                            $levelColor = $levelColors[$proficiencyLevel] ?? 'badge-primary';
                                            ?>
                                            <span class="badge <?php echo $levelColor; ?>"><?php echo $proficiencyLevel; ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card">
                                <div class="card-header">
                                    <h2 class="card-title">Skill Info</h2>
                                </div>
                                <div class="card-body">
                                    <div style="display: flex; flex-direction: column; gap: 12px; font-size: 14px;">
                                        <div>
                                            <strong>ID:</strong> <?php echo $skill['id']; ?>
                                        </div>
                                        <div>
                                            <strong>Created:</strong> <?php echo date('M j, Y', strtotime($skill['created_at'])); ?>
                                        </div>
                                        <div>
                                            <strong>Updated:</strong> <?php echo date('M j, Y', strtotime($skill['updated_at'])); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: 12px; margin-top: 24px;">
                        <button type="submit" class="btn btn-success">
                            <span>💾</span>
                            <span>Update Skill</span>
                        </button>
                        <a href="skills.php" class="btn btn-secondary">
                            <span>❌</span>
                            <span>Cancel</span>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="assets/js/admin.js"></script>
    <script>
        // Same preview script as add page
        function updatePreview() {
            const name = document.querySelector('input[name="name"]').value;
            const category = document.querySelector('input[name="category"]').value;
            const level = document.querySelector('select[name="proficiency_level"]').value;
            const iconUrl = document.querySelector('input[name="icon_url"]').value;
            
            document.getElementById('previewName').textContent = name;
            document.getElementById('previewCategory').textContent = category;
            
            const levelColors = {
                'Expert': 'badge-danger',
                'Advanced': 'badge-warning',
                'Intermediate': 'badge-primary',
                'Beginner': 'badge-secondary'
            };
            const levelBadge = document.getElementById('previewLevel');
            levelBadge.innerHTML = `<span class="badge ${levelColors[level]}">${level}</span>`;
            
            const iconPreview = document.getElementById('previewIcon');
            if (iconUrl) {
                iconPreview.innerHTML = `<img src="${iconUrl}" style="width: 100%; height: 100%; object-fit: contain; padding: 10px;">`;
            }
        }
        
        document.querySelector('input[name="name"]').addEventListener('input', updatePreview);
        document.querySelector('input[name="category"]').addEventListener('input', updatePreview);
        document.querySelector('select[name="proficiency_level"]').addEventListener('change', updatePreview);
        document.querySelector('input[name="icon_url"]').addEventListener('input', updatePreview);
    </script>
</body>
</html>
