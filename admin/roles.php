<?php
require_once 'includes/auth_middleware.php';

requirePermission('manage_roles');

$error = '';
$success = '';

try {
    $db = Database::getInstance()->getConnection();
    
    // Handle role deletion
    if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
        $roleId = (int)$_GET['id'];
        
        // Check if role is assigned to any users
        $stmt = $db->prepare("SELECT COUNT(*) as count FROM user_roles WHERE role_id = ?");
        $stmt->execute([$roleId]);
        $userCount = $stmt->fetch()['count'];
        
        if ($userCount > 0) {
            $_SESSION['message'] = "Cannot delete role. It is assigned to $userCount user(s).";
            $_SESSION['message_type'] = 'error';
        } else {
            // Delete role permissions first
            $stmt = $db->prepare("DELETE FROM role_permissions WHERE role_id = ?");
            $stmt->execute([$roleId]);
            
            // Delete role
            $stmt = $db->prepare("DELETE FROM roles WHERE id = ?");
            $stmt->execute([$roleId]);
            
            $_SESSION['message'] = 'Role deleted successfully!';
            $_SESSION['message_type'] = 'success';
        }
        
        header('Location: roles.php');
        exit;
    }
    
    // Get all roles with user count and permissions
    $query = "
        SELECT r.*, 
               COUNT(DISTINCT ur.user_id) as user_count,
               COUNT(DISTINCT rp.permission_id) as permission_count,
               GROUP_CONCAT(DISTINCT p.permission_name) as permissions
        FROM roles r
        LEFT JOIN user_roles ur ON r.id = ur.role_id
        LEFT JOIN role_permissions rp ON r.id = rp.role_id
        LEFT JOIN permissions p ON rp.permission_id = p.id
        GROUP BY r.id
        ORDER BY r.role_name
    ";
    
    $stmt = $db->query($query);
    $roles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get all permissions for display
    $stmt = $db->query("SELECT * FROM permissions ORDER BY permission_name");
    $allPermissions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    error_log("Roles page error: " . $e->getMessage());
    $roles = [];
    $allPermissions = [];
}

$pageTitle = 'Roles & Permissions';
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
                        <h1 class="page-title">Roles & Permissions</h1>
                        <p class="page-subtitle">Manage user roles and their permissions</p>
                        <div class="breadcrumb">
                            <span class="breadcrumb-item">🏠 Home</span>
                            <span class="breadcrumb-item">→</span>
                            <span class="breadcrumb-item">Roles & Permissions</span>
                        </div>
                    </div>
                    <div style="display: flex; gap: 12px;">
                        <a href="add_role.php" class="btn btn-primary">
                            <span>➕</span>
                            <span>Add Role</span>
                        </a>
                        <a href="permissions.php" class="btn btn-outline">
                            <span>🔐</span>
                            <span>Manage Permissions</span>
                        </a>
                    </div>
                </div>
                
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $messageType; ?>">
                        <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>
                
                <!-- Stats -->
                <div class="stats-grid" style="grid-template-columns: repeat(3, 1fr);">
                    <div class="stat-card primary">
                        <div class="stat-header">
                            <span class="stat-label">Total Roles</span>
                            <div class="stat-icon primary">🎭</div>
                        </div>
                        <div class="stat-value"><?php echo count($roles); ?></div>
                    </div>
                    
                    <div class="stat-card success">
                        <div class="stat-header">
                            <span class="stat-label">Total Permissions</span>
                            <div class="stat-icon success">🔐</div>
                        </div>
                        <div class="stat-value"><?php echo count($allPermissions); ?></div>
                    </div>
                    
                    <div class="stat-card warning">
                        <div class="stat-header">
                            <span class="stat-label">Role Assignments</span>
                            <div class="stat-icon warning">👥</div>
                        </div>
                        <div class="stat-value">
                            <?php 
                            $totalAssignments = array_sum(array_column($roles, 'user_count'));
                            echo $totalAssignments;
                            ?>
                        </div>
                    </div>
                </div>
                
                <!-- Roles Grid -->
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 24px;">
                    <?php foreach ($roles as $role): ?>
                        <div class="card" style="position: relative;">
                            <div style="position: absolute; top: 16px; right: 16px; display: flex; gap: 8px;">
                                <a href="edit_role.php?id=<?php echo $role['id']; ?>" 
                                   class="btn btn-sm btn-primary" 
                                   title="Edit">✏️</a>
                                
                                <?php if ($role['user_count'] == 0): ?>
                                    <a href="roles.php?action=delete&id=<?php echo $role['id']; ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Are you sure you want to delete this role?')" 
                                       title="Delete">🗑️</a>
                                <?php endif; ?>
                            </div>
                            
                            <div class="card-body">
                                <div style="margin-bottom: 20px;">
                                    <div style="width: 60px; height: 60px; border-radius: 12px; background: linear-gradient(135deg, var(--primary), var(--primary-light)); display: flex; align-items: center; justify-content: center; color: white; font-size: 24px; margin-bottom: 16px;">
                                        <?php 
                                        $icon = '👤';
                                        if (strpos($role['role_name'], 'super') !== false) $icon = '👑';
                                        elseif (strpos($role['role_name'], 'admin') !== false) $icon = '🔐';
                                        elseif (strpos($role['role_name'], 'editor') !== false) $icon = '✏️';
                                        echo $icon;
                                        ?>
                                    </div>
                                    
                                    <h3 style="margin-bottom: 8px; color: var(--text-primary); text-transform: capitalize;">
                                        <?php echo htmlspecialchars(str_replace('_', ' ', $role['role_name']), ENT_QUOTES, 'UTF-8'); ?>
                                    </h3>
                                    
                                    <?php if ($role['description']): ?>
                                        <p style="color: var(--text-secondary); font-size: 14px; margin-bottom: 20px;">
                                            <?php echo htmlspecialchars($role['description'], ENT_QUOTES, 'UTF-8'); ?>
                                        </p>
                                    <?php endif; ?>
                                </div>
                                
                                <div style="display: flex; gap: 24px; padding: 16px 0; border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); margin-bottom: 16px;">
                                    <div>
                                        <div style="font-size: 24px; font-weight: 700; color: var(--primary);">
                                            <?php echo $role['user_count']; ?>
                                        </div>
                                        <div style="font-size: 12px; color: var(--text-muted);">Users</div>
                                    </div>
                                    
                                    <div>
                                        <div style="font-size: 24px; font-weight: 700; color: var(--success);">
                                            <?php echo $role['permission_count']; ?>
                                        </div>
                                        <div style="font-size: 12px; color: var(--text-muted);">Permissions</div>
                                    </div>
                                </div>
                                
                                <?php if ($role['permissions']): ?>
                                    <div>
                                        <strong style="font-size: 12px; color: var(--text-muted); display: block; margin-bottom: 8px;">PERMISSIONS:</strong>
                                        <div style="display: flex; flex-wrap: wrap; gap: 6px;">
                                            <?php 
                                            $permissions = explode(',', $role['permissions']);
                                            $displayCount = min(count($permissions), 4);
                                            for ($i = 0; $i < $displayCount; $i++): 
                                            ?>
                                                <span class="badge badge-primary" style="font-size: 11px;">
                                                    <?php echo htmlspecialchars($permissions[$i], ENT_QUOTES, 'UTF-8'); ?>
                                                </span>
                                            <?php endfor; ?>
                                            
                                            <?php if (count($permissions) > 4): ?>
                                                <span class="badge badge-secondary" style="font-size: 11px;">
                                                    +<?php echo count($permissions) - 4; ?> more
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div style="text-align: center; padding: 20px; color: var(--text-muted); font-size: 13px;">
                                        No permissions assigned
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Permissions Reference Table -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">All Permissions Reference</h2>
                    </div>
                    <div class="card-body">
                        <div class="table-container">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Permission</th>
                                        <th>Description</th>
                                        <th>Assigned to Roles</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($allPermissions as $permission): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($permission['permission_name'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars($permission['description'] ?? 'No description', ENT_QUOTES, 'UTF-8'); ?>
                                            </td>
                                            <td>
                                                <?php
                                                try {
                                                    $stmt = $db->prepare("
                                                        SELECT r.role_name 
                                                        FROM role_permissions rp
                                                        JOIN roles r ON rp.role_id = r.id
                                                        WHERE rp.permission_id = ?
                                                    ");
                                                    $stmt->execute([$permission['id']]);
                                                    $assignedRoles = $stmt->fetchAll(PDO::FETCH_COLUMN);
                                                    
                                                    if (!empty($assignedRoles)) {
                                                        foreach ($assignedRoles as $roleName) {
                                                            echo '<span class="badge badge-secondary" style="margin: 2px;">' . 
                                                                 htmlspecialchars($roleName, ENT_QUOTES, 'UTF-8') . 
                                                                 '</span> ';
                                                        }
                                                    } else {
                                                        echo '<em style="color: var(--text-muted);">Not assigned</em>';
                                                    }
                                                } catch (Exception $e) {
                                                    echo '<em style="color: var(--text-muted);">Error</em>';
                                                }
                                                ?>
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
</body>
</html>
