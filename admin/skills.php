<?php
require_once 'includes/auth_middleware.php';
require_once '../classes/Skills.php';

requirePermission('manage_works');

$skillsObj = new Skills();

// Handle delete
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if ($skillsObj->deleteSkill($id)) {
        $_SESSION['message'] = 'Skill deleted successfully!';
        $_SESSION['message_type'] = 'success';
    }
    header('Location: skills.php');
    exit;
}

$skills = $skillsObj->getAllSkills();
$categories = $skillsObj->getCategories();

$pageTitle = 'Skills Management';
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
                        <h1 class="page-title">Skills Management</h1>
                        <p class="page-subtitle">Manage your technical skills</p>
                        <div class="breadcrumb">
                            <span class="breadcrumb-item">🏠 Home</span>
                            <span class="breadcrumb-item">→</span>
                            <span class="breadcrumb-item">Skills</span>
                        </div>
                    </div>
                    <a href="add_skill.php" class="btn btn-primary">
                        <span>➕</span>
                        <span>Add Skill</span>
                    </a>
                </div>
                
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $messageType; ?>">
                        <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>
                
                <!-- Stats -->
                <div class="stats-grid" style="grid-template-columns: repeat(4, 1fr);">
                    <div class="stat-card primary">
                        <div class="stat-header">
                            <span class="stat-label">Total Skills</span>
                            <div class="stat-icon primary">⚡</div>
                        </div>
                        <div class="stat-value"><?php echo count($skills); ?></div>
                    </div>
                    
                    <div class="stat-card success">
                        <div class="stat-header">
                            <span class="stat-label">Categories</span>
                            <div class="stat-icon success">📚</div>
                        </div>
                        <div class="stat-value"><?php echo count($categories); ?></div>
                    </div>
                    
                    <div class="stat-card warning">
                        <div class="stat-header">
                            <span class="stat-label">Expert Level</span>
                            <div class="stat-icon warning">🏆</div>
                        </div>
                        <div class="stat-value">
                            <?php echo count(array_filter($skills, fn($s) => $s['proficiency_level'] === 'Expert')); ?>
                        </div>
                    </div>
                    
                    <div class="stat-card info">
                        <div class="stat-header">
                            <span class="stat-label">Advanced</span>
                            <div class="stat-icon danger">⭐</div>
                        </div>
                        <div class="stat-value">
                            <?php echo count(array_filter($skills, fn($s) => $s['proficiency_level'] === 'Advanced')); ?>
                        </div>
                    </div>
                </div>
                
                <!-- Skills Table -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">All Skills</h2>
                        <input type="text" id="searchSkills" placeholder="Search skills..." 
                               style="padding: 8px 16px; border: 1px solid var(--border); border-radius: 8px; background: var(--background);">
                    </div>
                    <div class="card-body">
                        <div class="table-container">
                            <table class="table" id="skillsTable">
                                <thead>
                                    <tr>
                                        <th>Icon</th>
                                        <th>Name</th>
                                        <th>Category</th>
                                        <th>Proficiency</th>
                                        <th>Order</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($skills as $skill): ?>
                                        <tr>
                                            <td>
                                                <img src="<?php echo htmlspecialchars($skill['icon_url'], ENT_QUOTES, 'UTF-8'); ?>" 
                                                     style="width: 40px; height: 40px; object-fit: contain;">
                                            </td>
                                            <td><strong><?php echo htmlspecialchars($skill['name'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                            <td>
                                                <span class="badge badge-primary">
                                                    <?php echo htmlspecialchars($skill['category'], ENT_QUOTES, 'UTF-8'); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php
                                                $levelColors = [
                                                    'Expert' => 'badge-danger',
                                                    'Advanced' => 'badge-warning',
                                                    'Intermediate' => 'badge-primary',
                                                    'Beginner' => 'badge-secondary'
                                                ];
                                                $levelColor = $levelColors[$skill['proficiency_level']] ?? 'badge-secondary';
                                                ?>
                                                <span class="badge <?php echo $levelColor; ?>">
                                                    <?php echo $skill['proficiency_level']; ?>
                                                </span>
                                            </td>
                                            <td><?php echo $skill['display_order']; ?></td>
                                            <td>
                                                <?php if ($skill['is_active']): ?>
                                                    <span class="badge badge-success">Active</span>
                                                <?php else: ?>
                                                    <span class="badge badge-secondary">Inactive</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div style="display: flex; gap: 8px;">
                                                    <a href="edit_skill.php?id=<?php echo $skill['id']; ?>" 
                                                       class="btn btn-sm btn-primary">✏️</a>
                                                    <a href="skills.php?action=delete&id=<?php echo $skill['id']; ?>" 
                                                       class="btn btn-sm btn-danger"
                                                       onclick="return confirm('Delete this skill?')">🗑️</a>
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
        document.getElementById('searchSkills')?.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#skillsTable tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    </script>
</body>
</html>
