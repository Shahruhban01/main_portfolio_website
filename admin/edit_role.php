<?php
require_once 'includes/auth_middleware.php';

requirePermission('manage_roles');

$error = '';

try {
    $db = Database::getInstance()->getConnection();
    
    $roleId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    
    if (!$roleId) {
        header('Location: roles.php');
        exit;
    }
    
    // Get role details
    $stmt = $db->prepare("SELECT * FROM roles WHERE id = ?");
    $stmt->execute([$roleId]);
    $role = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$role) {
        $_SESSION['message'] = 'Role not found.';
        $_SESSION['message_type'] = 'error';
        header('Location: roles.php');
        exit;
    }
    
    // Get role's current permissions
    $stmt = $db->prepare("SELECT permission_id FROM role_permissions WHERE role_id = ?");
    $stmt->execute([$roleId]);
    $rolePermissions = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Get all permissions
    $stmt = $db->query("SELECT * FROM permissions ORDER BY permission_name");
    $allPermissions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    error_log("Edit role page error: " . $e->getMessage());
    header('Location: roles.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $description = trim($_POST['description'] ?? '');
    $selectedPermissions = $_POST['permissions'] ?? [];
    
    try {
        // Update role
        $stmt = $db->prepare("UPDATE roles SET description = ? WHERE id = ?");
        $stmt->execute([$description, $roleId]);
        
        // Update permissions
        $stmt = $db->prepare("DELETE FROM role_permissions WHERE role_id = ?");
        $stmt->execute([$roleId]);
        
        if (!empty($selectedPermissions)) {
            $stmt = $db->prepare("INSERT INTO role_permissions (role_id, permission_id) VALUES (?, ?)");
            foreach ($selectedPermissions as $permissionId) {
                $stmt->execute([$roleId, $permissionId]);
            }
        }
        
        // Log activity
        $stmt = $db->prepare("INSERT INTO activity_logs (user_id, action, description) VALUES (?, ?, ?)");
        $stmt->execute([$currentUser['id'], 'role_updated', "Updated role: " . $role['role_name']]);
        
        $_SESSION['message'] = 'Role updated successfully!';
        $_SESSION['message_type'] = 'success';
        header('Location: roles.php');
        exit;
        
    } catch (Exception $e) {
        error_log("Role update error: " . $e->getMessage());
        $error = 'Failed to update role. Please try again.';
    }
} else {
    $description = $role['description'];
}

$pageTitle = 'Edit Role';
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
                        <h1 class="page-title">Edit Role</h1>
                        <p class="page-subtitle">Update role permissions</p>
                        <div class="breadcrumb">
                            <span class="breadcrumb-item">🏠 Home</span>
                            <span class="breadcrumb-item">→</span>
                            <span class="breadcrumb-item"><a href="roles.php">Roles</a></span>
                            <span class="breadcrumb-item">→</span>
                            <span class="breadcrumb-item">Edit</span>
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
                                    <label class="form-label">Role Name</label>
                                    <input type="text" class="form-control" 
                                           value="<?php echo htmlspecialchars($role['role_name'], ENT_QUOTES, 'UTF-8'); ?>" 
                                           disabled>
                                    <small style="color: var(--text-muted); font-size: 12px;">Role name cannot be changed</small>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($description, ENT_QUOTES, 'UTF-8'); ?></textarea>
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
                                
                                <!-- Role Stats -->
                                <div style="margin-top: 24px; padding-top: 24px; border-top: 1px solid var(--border);">
                                    <strong style="display: block; margin-bottom: 12px;">Role Statistics:</strong>
                                    <?php
                                    $stmt = $db->prepare("SELECT COUNT(*) as count FROM user_roles WHERE role_id = ?");
                                    $stmt->execute([$roleId]);
                                    $userCount = $stmt->fetch()['count'];
                                    ?>
                                    <div style="display: flex; gap: 24px;">
                                        <div>
                                            <div style="font-size: 24px; font-weight: 700; color: var(--primary);"><?php echo $userCount; ?></div>
                                            <div style="font-size: 12px; color: var(--text-muted);">Assigned Users</div>
                                        </div>
                                        <div>
                                            <div style="font-size: 24px; font-weight: 700; color: var(--success);"><?php echo count($rolePermissions); ?></div>
                                            <div style="font-size: 12px; color: var(--text-muted);">Current Permissions</div>
                                        </div>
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
                                                               data-category="<?php echo $categoryKey; ?>"
                                                               <?php echo in_array($permission['id'], $rolePermissions) ? 'checked' : ''; ?>>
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
                            <span>Update Role</span>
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
