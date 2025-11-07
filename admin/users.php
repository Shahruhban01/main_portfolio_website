<?php
require_once 'includes/auth_middleware.php';

requirePermission('manage_users');

$error = '';
$success = '';

try {
    $db = Database::getInstance()->getConnection();
    
    // Handle user deletion
    if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
        $userId = (int)$_GET['id'];
        
        // Prevent self-deletion
        if ($userId === $currentUser['id']) {
            $_SESSION['message'] = 'You cannot delete your own account.';
            $_SESSION['message_type'] = 'error';
        } else {
            $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            
            $_SESSION['message'] = 'User deleted successfully!';
            $_SESSION['message_type'] = 'success';
        }
        
        header('Location: users.php');
        exit;
    }
    
    // Handle user activation toggle
    if (isset($_GET['action']) && $_GET['action'] === 'toggle' && isset($_GET['id'])) {
        $userId = (int)$_GET['id'];
        
        $stmt = $db->prepare("UPDATE users SET is_active = NOT is_active WHERE id = ?");
        $stmt->execute([$userId]);
        
        $_SESSION['message'] = 'User status updated successfully!';
        $_SESSION['message_type'] = 'success';
        
        header('Location: users.php');
        exit;
    }
    
    // Get all users with their roles
    $query = "
        SELECT u.*, 
               GROUP_CONCAT(r.role_name) as roles,
               COUNT(DISTINCT al.id) as activity_count
        FROM users u
        LEFT JOIN user_roles ur ON u.id = ur.user_id
        LEFT JOIN roles r ON ur.role_id = r.id
        LEFT JOIN activity_logs al ON u.id = al.user_id
        GROUP BY u.id
        ORDER BY u.created_at DESC
    ";
    
    $stmt = $db->query($query);
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    error_log("Users page error: " . $e->getMessage());
    $users = [];
}

$pageTitle = 'User Management';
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
                        <h1 class="page-title">User Management</h1>
                        <p class="page-subtitle">Manage system users and their permissions</p>
                        <div class="breadcrumb">
                            <span class="breadcrumb-item">🏠 Home</span>
                            <span class="breadcrumb-item">→</span>
                            <span class="breadcrumb-item">Users</span>
                        </div>
                    </div>
                    <a href="add_user.php" class="btn btn-primary">
                        <span>➕</span>
                        <span>Add New User</span>
                    </a>
                </div>
                
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $messageType; ?>">
                        <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>
                
                <!-- Stats Cards -->
                <div class="stats-grid" style="grid-template-columns: repeat(4, 1fr);">
                    <div class="stat-card primary">
                        <div class="stat-header">
                            <span class="stat-label">Total Users</span>
                            <div class="stat-icon primary">👥</div>
                        </div>
                        <div class="stat-value"><?php echo count($users); ?></div>
                    </div>
                    
                    <div class="stat-card success">
                        <div class="stat-header">
                            <span class="stat-label">Active Users</span>
                            <div class="stat-icon success">✓</div>
                        </div>
                        <div class="stat-value"><?php echo count(array_filter($users, fn($u) => $u['is_active'] == 1)); ?></div>
                    </div>
                    
                    <div class="stat-card warning">
                        <div class="stat-header">
                            <span class="stat-label">Inactive Users</span>
                            <div class="stat-icon warning">⏸️</div>
                        </div>
                        <div class="stat-value"><?php echo count(array_filter($users, fn($u) => $u['is_active'] == 0)); ?></div>
                    </div>
                    
                    <div class="stat-card info">
                        <div class="stat-header">
                            <span class="stat-label">Admins</span>
                            <div class="stat-icon danger">🔐</div>
                        </div>
                        <div class="stat-value">
                            <?php 
                            echo count(array_filter($users, function($u) {
                                return $u['roles'] && (strpos($u['roles'], 'admin') !== false || strpos($u['roles'], 'super_admin') !== false);
                            }));
                            ?>
                        </div>
                    </div>
                </div>
                
                <!-- Users Table -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">All Users</h2>
                        <div class="card-actions">
                            <input type="text" id="searchUsers" placeholder="Search users..." 
                                   style="padding: 8px 16px; border: 1px solid var(--border); border-radius: 8px; background: var(--background);">
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-container">
                            <table class="table" id="usersTable">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Email</th>
                                        <th>Roles</th>
                                        <th>Status</th>
                                        <th>Activity</th>
                                        <th>Last Login</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($users as $user): ?>
                                        <tr>
                                            <td>
                                                <div style="display: flex; align-items: center; gap: 12px;">
                                                    <div style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), var(--primary-light)); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600;">
                                                        <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                                                    </div>
                                                    <div>
                                                        <strong><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                                        <br>
                                                        <small style="color: var(--text-muted);">@<?php echo htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8'); ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?php echo htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td>
                                                <?php 
                                                if ($user['roles']) {
                                                    $roles = explode(',', $user['roles']);
                                                    foreach ($roles as $role):
                                                        $badgeClass = 'badge-secondary';
                                                        if ($role === 'super_admin') $badgeClass = 'badge-danger';
                                                        elseif ($role === 'admin') $badgeClass = 'badge-warning';
                                                        elseif ($role === 'editor') $badgeClass = 'badge-primary';
                                                ?>
                                                    <span class="badge <?php echo $badgeClass; ?>" style="margin: 2px;">
                                                        <?php echo htmlspecialchars($role, ENT_QUOTES, 'UTF-8'); ?>
                                                    </span>
                                                <?php 
                                                    endforeach;
                                                } else {
                                                    echo '<span class="badge badge-secondary">No Role</span>';
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <?php if ($user['is_active']): ?>
                                                    <span class="badge badge-success">Active</span>
                                                <?php else: ?>
                                                    <span class="badge badge-danger">Inactive</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo number_format($user['activity_count']); ?> logs</td>
                                            <td>
                                                <?php 
                                                if ($user['last_login']) {
                                                    echo date('M j, Y', strtotime($user['last_login']));
                                                } else {
                                                    echo '<em style="color: var(--text-muted);">Never</em>';
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <div style="display: flex; gap: 8px;">
                                                    <a href="edit_user.php?id=<?php echo $user['id']; ?>" 
                                                       class="btn btn-sm btn-primary" 
                                                       title="Edit">✏️</a>
                                                    
                                                    <a href="users.php?action=toggle&id=<?php echo $user['id']; ?>" 
                                                       class="btn btn-sm btn-warning" 
                                                       title="<?php echo $user['is_active'] ? 'Deactivate' : 'Activate'; ?>">
                                                       <?php echo $user['is_active'] ? '⏸️' : '▶️'; ?>
                                                    </a>
                                                    
                                                    <?php if ($user['id'] !== $currentUser['id']): ?>
                                                        <a href="users.php?action=delete&id=<?php echo $user['id']; ?>" 
                                                           class="btn btn-sm btn-danger" 
                                                           onclick="return confirm('Are you sure you want to delete this user?')" 
                                                           title="Delete">🗑️</a>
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
    
    <script src="assets/js/admin.js"></script>
    <script>
        // Search functionality
        document.getElementById('searchUsers')?.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#usersTable tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    </script>
</body>
</html>
