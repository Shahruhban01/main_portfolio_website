<?php
require_once 'includes/auth_middleware.php';

requirePermission('manage_users');

$error = '';

try {
    $db = Database::getInstance()->getConnection();
    
    $userId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    
    if (!$userId) {
        header('Location: users.php');
        exit;
    }
    
    // Get user details
    $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        $_SESSION['message'] = 'User not found.';
        $_SESSION['message_type'] = 'error';
        header('Location: users.php');
        exit;
    }
    
    // Get user's current roles
    $stmt = $db->prepare("SELECT role_id FROM user_roles WHERE user_id = ?");
    $stmt->execute([$userId]);
    $userRoles = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Get all roles
    $stmt = $db->query("SELECT * FROM roles ORDER BY role_name");
    $allRoles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    error_log("Edit user page error: " . $e->getMessage());
    header('Location: users.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $isActive = isset($_POST['is_active']) ? 1 : 0;
    $selectedRoles = $_POST['roles'] ?? [];
    $newPassword = $_POST['new_password'] ?? '';
    
    if (empty($email)) {
        $error = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } else {
        try {
            // Check if email is taken by another user
            $stmt = $db->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $userId]);
            
            if ($stmt->fetch()) {
                $error = 'Email is already taken.';
            } else {
                // Update user
                $stmt = $db->prepare("
                    UPDATE users 
                    SET email = ?, first_name = ?, last_name = ?, is_active = ?
                    WHERE id = ?
                ");
                $stmt->execute([$email, $firstName, $lastName, $isActive, $userId]);
                
                // Update password if provided
                if (!empty($newPassword)) {
                    if (strlen($newPassword) < 8) {
                        $error = 'Password must be at least 8 characters long.';
                    } else {
                        $passwordHash = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]);
                        $stmt = $db->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
                        $stmt->execute([$passwordHash, $userId]);
                    }
                }
                
                // Update roles
                $stmt = $db->prepare("DELETE FROM user_roles WHERE user_id = ?");
                $stmt->execute([$userId]);
                
                if (!empty($selectedRoles)) {
                    $stmt = $db->prepare("INSERT INTO user_roles (user_id, role_id) VALUES (?, ?)");
                    foreach ($selectedRoles as $roleId) {
                        $stmt->execute([$userId, $roleId]);
                    }
                }
                
                // Log activity
                $stmt = $db->prepare("INSERT INTO activity_logs (user_id, action, description) VALUES (?, ?, ?)");
                $stmt->execute([$currentUser['id'], 'user_updated', "Updated user: " . $user['username']]);
                
                if (!$error) {
                    $_SESSION['message'] = 'User updated successfully!';
                    $_SESSION['message_type'] = 'success';
                    header('Location: users.php');
                    exit;
                }
            }
        } catch (Exception $e) {
            error_log("User update error: " . $e->getMessage());
            $error = 'Failed to update user. Please try again.';
        }
    }
} else {
    // Pre-fill form
    $email = $user['email'];
    $firstName = $user['first_name'];
    $lastName = $user['last_name'];
    $isActive = $user['is_active'];
}

$pageTitle = 'Edit User';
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
                        <h1 class="page-title">Edit User</h1>
                        <p class="page-subtitle">Update user account details</p>
                        <div class="breadcrumb">
                            <span class="breadcrumb-item">🏠 Home</span>
                            <span class="breadcrumb-item">→</span>
                            <span class="breadcrumb-item"><a href="users.php">Users</a></span>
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
                        <!-- User Information -->
                        <div class="card">
                            <div class="card-header">
                                <h2 class="card-title">User Information</h2>
                            </div>
                            <div class="card-body">
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                                    <div class="form-group">
                                        <label class="form-label">First Name</label>
                                        <input type="text" name="first_name" class="form-control" 
                                               value="<?php echo htmlspecialchars($firstName ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="form-label">Last Name</label>
                                        <input type="text" name="last_name" class="form-control" 
                                               value="<?php echo htmlspecialchars($lastName ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Username</label>
                                    <input type="text" class="form-control" 
                                           value="<?php echo htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8'); ?>" 
                                           disabled>
                                    <small style="color: var(--text-muted); font-size: 12px;">Username cannot be changed</small>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Email Address *</label>
                                    <input type="email" name="email" class="form-control" required 
                                           value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">New Password</label>
                                    <input type="password" name="new_password" class="form-control" minlength="8">
                                    <small style="color: var(--text-muted); font-size: 12px;">Leave blank to keep current password</small>
                                </div>
                                
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" name="is_active" id="is_active" class="form-check-input" 
                                               <?php echo $isActive ? 'checked' : ''; ?>>
                                        <label for="is_active" class="form-label" style="margin-bottom: 0; cursor: pointer;">
                                            Account Active
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Roles -->
                        <div>
                            <div class="card">
                                <div class="card-header">
                                    <h2 class="card-title">Assign Roles</h2>
                                </div>
                                <div class="card-body">
                                    <?php foreach ($allRoles as $role): ?>
                                        <div class="form-group">
                                            <div class="form-check">
                                                <input type="checkbox" name="roles[]" value="<?php echo $role['id']; ?>" 
                                                       id="role_<?php echo $role['id']; ?>" class="form-check-input"
                                                       <?php echo in_array($role['id'], $userRoles) ? 'checked' : ''; ?>>
                                                <label for="role_<?php echo $role['id']; ?>" class="form-label" style="margin-bottom: 0; cursor: pointer;">
                                                    <strong><?php echo htmlspecialchars($role['role_name'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                                    <?php if ($role['description']): ?>
                                                        <br>
                                                        <small style="color: var(--text-muted);">
                                                            <?php echo htmlspecialchars($role['description'], ENT_QUOTES, 'UTF-8'); ?>
                                                        </small>
                                                    <?php endif; ?>
                                                </label>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            
                            <!-- User Stats -->
                            <div class="card">
                                <div class="card-header">
                                    <h2 class="card-title">User Statistics</h2>
                                </div>
                                <div class="card-body">
                                    <div style="display: flex; flex-direction: column; gap: 12px;">
                                        <div>
                                            <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">User ID</div>
                                            <div style="font-weight: 500;">#<?php echo $user['id']; ?></div>
                                        </div>
                                        <div>
                                            <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Created</div>
                                            <div style="font-weight: 500;"><?php echo date('M j, Y', strtotime($user['created_at'])); ?></div>
                                        </div>
                                        <?php if ($user['last_login']): ?>
                                        <div>
                                            <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Last Login</div>
                                            <div style="font-weight: 500;"><?php echo date('M j, Y g:i A', strtotime($user['last_login'])); ?></div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: 12px; margin-top: 24px;">
                        <button type="submit" class="btn btn-success">
                            <span>💾</span>
                            <span>Update User</span>
                        </button>
                        <a href="users.php" class="btn btn-secondary">
                            <span>❌</span>
                            <span>Cancel</span>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="assets/js/admin.js"></script>
</body>
</html>
