<?php
require_once 'includes/auth_middleware.php';

requirePermission('manage_roles');

$error = '';

try {
    $db = Database::getInstance()->getConnection();
    
    // Get all permissions
    $stmt = $db->query("SELECT * FROM permissions ORDER BY permission_name");
    $allPermissions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    error_log("Add role page error: " . $e->getMessage());
    $allPermissions = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roleName = trim($_POST['role_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $selectedPermissions = $_POST['permissions'] ?? [];
    
    if (empty($roleName)) {
        $error = 'Role name is required.';
    } else {
        try {
            // Check if role exists
            $stmt = $db->prepare("SELECT id FROM roles WHERE role_name = ?");
            $stmt->execute([$roleName]);
            
            if ($stmt->fetch()) {
                $error = 'Role name already exists.';
            } else {
                // Create role
                $stmt = $db->prepare("INSERT INTO roles (role_name, description) VALUES (?, ?)");
                $stmt->execute([$roleName, $description]);
                
                $roleId = $db->lastInsertId();
                
                // Assign permissions
                if (!empty($selectedPermissions)) {
                    $stmt = $db->prepare("INSERT INTO role_permissions (role_id, permission_id) VALUES (?, ?)");
                    foreach ($selectedPermissions as $permissionId) {
                        $stmt->execute([$roleId, $permissionId]);
                    }
                }
                
                // Log activity
                $stmt = $db->prepare("INSERT INTO activity_logs (user_id, action, description) VALUES (?, ?, ?)");
                $stmt->execute([$currentUser['id'], 'role_created', "Created new role: $roleName"]);
                
                $_SESSION['message'] = 'Role created successfully!';
                $_SESSION['message_type'] = 'success';
                header('Location: roles.php');
                exit;
            }
        } catch (Exception $e) {
            error_log("Role creation error: " . $e->getMessage());
            $error = 'Failed to create role. Please try again.';
        }
    }
}

$pageTitle = 'Add New Role';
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
                        <h1 class="page-title">Add New Role</h1>
                        <p class="page-subtitle">Create a new user role with permissions</p>
                        <div class="breadcrumb">
                            <span class="breadcrumb-item">🏠 Home</span>
                            <span class="breadcrumb-item">→</span>
                            <span class="breadcrumb-item"><a href="roles.php">Roles</a></span>
                            <span class="breadcrumb-item">→</span>
                            <span class="breadcrumb-item">Add New</span>
                        </div>
                    </div>
                </div>
                
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                        <!-- Role Information -->
                        <div class="card">
                            <div class="card-header">
                                <h2 class="card-title">Role Information</h2>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label class="form-label">Role Name *</label>
                                    <input type="text" name="role_name" class="form-control" required 
                                           placeholder="e.g., content_manager"
                                           value="<?php echo isset($roleName) ? htmlspecialchars($roleName, ENT_QUOTES, 'UTF-8') : ''; ?>">
                                    <small style="color: var(--text-muted); font-size: 12px;">Use lowercase with underscores (e.g., content_manager)</small>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" rows="4"
                                              placeholder="Describe the purpose of this role..."><?php echo isset($description) ? htmlspecialchars($description, ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                </div>
                                
                                <!-- Quick Select -->
                                <div style="background: var(--background); padding: 16px; border-radius: 10px;">
                                    <strong style="display: block; margin-bottom: 12px;">Quick Select:</strong>
                                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                        <button type="button" class="btn btn-sm btn-outline" onclick="selectAllPermissions()">
                                            Select All
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline" onclick="deselectAllPermissions()">
                                            Deselect All
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline" onclick="selectViewPermissions()">
                                            View Only
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline" onclick="selectManagePermissions()">
                                            Manage Only
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Permissions -->
                        <div class="card">
                            <div class="card-header">
                                <h2 class="card-title">Assign Permissions</h2>
                            </div>
                            <div class="card-body">
                                <div style="max-height: 500px; overflow-y: auto;">
                                    <?php 
                                    // Group permissions by category
                                    $categories = [
                                        'manage' => [],
                                        'view' => [],
                                        'other' => []
                                    ];
                                    
                                    foreach ($allPermissions as $permission) {
                                        if (strpos($permission['permission_name'], 'manage') !== false) {
                                            $categories['manage'][] = $permission;
                                        } elseif (strpos($permission['permission_name'], 'view') !== false) {
                                            $categories['view'][] = $permission;
                                        } else {
                                            $categories['other'][] = $permission;
                                        }
                                    }
                                    
                                    // Display permissions by category
                                    $categoryLabels = [
                                        'manage' => 'Management Permissions',
                                        'view' => 'View Permissions',
                                        'other' => 'Other Permissions'
                                    ];
                                    
                                    foreach ($categories as $categoryKey => $categoryPermissions):
                                        if (empty($categoryPermissions)) continue;
                                    ?>
                                        <div style="margin-bottom: 24px;">
                                            <strong style="display: block; margin-bottom: 12px; color: var(--text-primary); font-size: 13px;">
                                                <?php echo $categoryLabels[$categoryKey]; ?>
                                            </strong>
                                            
                                            <?php foreach ($categoryPermissions as $permission): ?>
                                                <div class="form-group">
                                                    <div class="form-check" style="padding: 12px; background: var(--background); border-radius: 8px; margin-bottom: 8px;">
                                                        <input type="checkbox" name="permissions[]" value="<?php echo $permission['id']; ?>" 
                                                               id="perm_<?php echo $permission['id']; ?>" 
                                                               class="form-check-input permission-checkbox"
                                                               data-category="<?php echo $categoryKey; ?>">
                                                        <label for="perm_<?php echo $permission['id']; ?>" class="form-label" style="margin-bottom: 0; cursor: pointer;">
                                                            <strong><?php echo htmlspecialchars($permission['permission_name'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                                            <?php if ($permission['description']): ?>
                                                                <br>
                                                                <small style="color: var(--text-muted);">
                                                                    <?php echo htmlspecialchars($permission['description'], ENT_QUOTES, 'UTF-8'); ?>
                                                                </small>
                                                            <?php endif; ?>
                                                        </label>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: 12px; margin-top: 24px;">
                        <button type="submit" class="btn btn-success">
                            <span>💾</span>
                            <span>Create Role</span>
                        </button>
                        <a href="roles.php" class="btn btn-secondary">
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
        function selectAllPermissions() {
            document.querySelectorAll('.permission-checkbox').forEach(cb => cb.checked = true);
        }
        
        function deselectAllPermissions() {
            document.querySelectorAll('.permission-checkbox').forEach(cb => cb.checked = false);
        }
        
        function selectViewPermissions() {
            deselectAllPermissions();
            document.querySelectorAll('.permission-checkbox[data-category="view"]').forEach(cb => cb.checked = true);
        }
        
        function selectManagePermissions() {
            deselectAllPermissions();
            document.querySelectorAll('.permission-checkbox[data-category="manage"]').forEach(cb => cb.checked = true);
        }
    </script>
</body>
</html>
