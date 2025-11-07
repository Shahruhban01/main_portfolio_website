<?php
require_once 'includes/auth_middleware.php';

$error = '';
$success = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    
    if (empty($firstName) || empty($email)) {
        $error = 'First name and email are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } else {
        try {
            $db = Database::getInstance()->getConnection();
            
            // Check if email is already taken by another user
            $stmt = $db->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $currentUser['id']]);
            
            if ($stmt->fetch()) {
                $error = 'Email is already taken by another user.';
            } else {
                $stmt = $db->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ? WHERE id = ?");
                $stmt->execute([$firstName, $lastName, $email, $currentUser['id']]);
                
                $success = 'Profile updated successfully!';
                $currentUser['first_name'] = $firstName;
                $currentUser['last_name'] = $lastName;
                $currentUser['email'] = $email;
                
                // Log activity
                $auth->logActivity($currentUser['id'], 'profile_updated', 'User updated profile information');
            }
        } catch (Exception $e) {
            error_log("Profile update error: " . $e->getMessage());
            $error = 'Failed to update profile. Please try again.';
        }
    }
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
        $error = 'All password fields are required.';
    } elseif ($newPassword !== $confirmPassword) {
        $error = 'New passwords do not match.';
    } elseif (strlen($newPassword) < 8) {
        $error = 'New password must be at least 8 characters long.';
    } else {
        try {
            $db = Database::getInstance()->getConnection();
            
            // Verify current password
            $stmt = $db->prepare("SELECT password_hash FROM users WHERE id = ?");
            $stmt->execute([$currentUser['id']]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!password_verify($currentPassword, $user['password_hash'])) {
                $error = 'Current password is incorrect.';
            } else {
                $newHash = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]);
                
                $stmt = $db->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
                $stmt->execute([$newHash, $currentUser['id']]);
                
                $success = 'Password changed successfully!';
                
                // Log activity
                $auth->logActivity($currentUser['id'], 'password_changed', 'User changed password');
            }
        } catch (Exception $e) {
            error_log("Password change error: " . $e->getMessage());
            $error = 'Failed to change password. Please try again.';
        }
    }
}

$pageTitle = 'My Profile';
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
                        <h1 class="page-title">My Profile</h1>
                        <p class="page-subtitle">Manage your account information</p>
                        <div class="breadcrumb">
                            <span class="breadcrumb-item">🏠 Home</span>
                            <span class="breadcrumb-item">→</span>
                            <span class="breadcrumb-item">Profile</span>
                        </div>
                    </div>
                </div>
                
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>
                
                <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 24px;">
                    <!-- Profile Sidebar -->
                    <div>
                        <div class="card">
                            <div class="card-body" style="text-align: center;">
                                <div style="width: 120px; height: 120px; margin: 0 auto 20px; background: linear-gradient(135deg, var(--primary), var(--primary-light)); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 48px; font-weight: 700; box-shadow: var(--shadow-lg);">
                                    <?php echo strtoupper(substr($currentUser['first_name'] ?? $currentUser['username'], 0, 1)); ?>
                                </div>
                                
                                <h2 style="margin-bottom: 4px; color: var(--text-primary);">
                                    <?php echo htmlspecialchars(($currentUser['first_name'] ?? '') . ' ' . ($currentUser['last_name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>
                                </h2>
                                <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 20px;">
                                    @<?php echo htmlspecialchars($currentUser['username'], ENT_QUOTES, 'UTF-8'); ?>
                                </p>
                                
                                <div style="display: flex; flex-direction: column; gap: 12px; padding-top: 20px; border-top: 1px solid var(--border); text-align: left;">
                                    <div>
                                        <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Email</div>
                                        <div style="font-weight: 500; color: var(--text-primary); font-size: 14px;">
                                            <?php echo htmlspecialchars($currentUser['email'], ENT_QUOTES, 'UTF-8'); ?>
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Account Status</div>
                                        <span class="badge badge-success">Active</span>
                                    </div>
                                    
                                    <div>
                                        <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Member Since</div>
                                        <div style="font-weight: 500; color: var(--text-primary); font-size: 14px;">
                                            <?php echo date('F j, Y', strtotime($currentUser['created_at'])); ?>
                                        </div>
                                    </div>
                                    
                                    <?php if ($currentUser['last_login']): ?>
                                    <div>
                                        <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">Last Login</div>
                                        <div style="font-weight: 500; color: var(--text-primary); font-size: 14px;">
                                            <?php echo date('M j, Y g:i A', strtotime($currentUser['last_login'])); ?>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Profile Forms -->
                    <div>
                        <!-- Update Profile -->
                        <div class="card">
                            <div class="card-header">
                                <h2 class="card-title">Profile Information</h2>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="">
                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                                        <div class="form-group">
                                            <label class="form-label">First Name *</label>
                                            <input type="text" name="first_name" class="form-control" required 
                                                   value="<?php echo htmlspecialchars($currentUser['first_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                        </div>
                                        
                                        <div class="form-group">
                                            <label class="form-label">Last Name</label>
                                            <input type="text" name="last_name" class="form-control" 
                                                   value="<?php echo htmlspecialchars($currentUser['last_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="form-label">Email Address *</label>
                                        <input type="email" name="email" class="form-control" required 
                                               value="<?php echo htmlspecialchars($currentUser['email'], ENT_QUOTES, 'UTF-8'); ?>">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="form-label">Username</label>
                                        <input type="text" class="form-control" 
                                               value="<?php echo htmlspecialchars($currentUser['username'], ENT_QUOTES, 'UTF-8'); ?>" 
                                               disabled>
                                        <small style="color: var(--text-muted); font-size: 12px;">Username cannot be changed</small>
                                    </div>
                                    
                                    <button type="submit" name="update_profile" class="btn btn-primary">
                                        <span>💾</span>
                                        <span>Update Profile</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        <!-- Change Password -->
                        <div class="card">
                            <div class="card-header">
                                <h2 class="card-title">Change Password</h2>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="">
                                    <div class="form-group">
                                        <label class="form-label">Current Password *</label>
                                        <input type="password" name="current_password" class="form-control" required>
                                    </div>
                                    
                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                                        <div class="form-group">
                                            <label class="form-label">New Password *</label>
                                            <input type="password" name="new_password" class="form-control" required 
                                                   minlength="8" placeholder="At least 8 characters">
                                        </div>
                                        
                                        <div class="form-group">
                                            <label class="form-label">Confirm New Password *</label>
                                            <input type="password" name="confirm_password" class="form-control" required 
                                                   minlength="8">
                                        </div>
                                    </div>
                                    
                                    <div style="background: var(--background); padding: 16px; border-radius: 10px; margin-bottom: 20px;">
                                        <strong style="display: block; margin-bottom: 8px; color: var(--text-primary);">Password Requirements:</strong>
                                        <ul style="margin: 0; padding-left: 20px; color: var(--text-secondary); font-size: 13px;">
                                            <li>At least 8 characters long</li>
                                            <li>Mix of uppercase and lowercase letters recommended</li>
                                            <li>Include numbers and special characters for better security</li>
                                        </ul>
                                    </div>
                                    
                                    <button type="submit" name="change_password" class="btn btn-warning">
                                        <span>🔒</span>
                                        <span>Change Password</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        <!-- Account Security -->
                        <div class="card">
                            <div class="card-header">
                                <h2 class="card-title">Account Security</h2>
                            </div>
                            <div class="card-body">
                                <div style="display: flex; align-items: center; justify-content: space-between; padding: 16px; background: var(--background); border-radius: 10px; margin-bottom: 12px;">
                                    <div>
                                        <strong style="display: block; margin-bottom: 4px; color: var(--text-primary);">Two-Factor Authentication</strong>
                                        <small style="color: var(--text-muted);">Add an extra layer of security</small>
                                    </div>
                                    <span class="badge badge-secondary">Coming Soon</span>
                                </div>
                                
                                <div style="display: flex; align-items: center; justify-content: space-between; padding: 16px; background: var(--background); border-radius: 10px; margin-bottom: 12px;">
                                    <div>
                                        <strong style="display: block; margin-bottom: 4px; color: var(--text-primary);">Login History</strong>
                                        <small style="color: var(--text-muted);">View your recent login activity</small>
                                    </div>
                                    <a href="activity.php" class="btn btn-sm btn-outline">View</a>
                                </div>
                                
                                <div style="display: flex; align-items: center; justify-content: space-between; padding: 16px; background: var(--background); border-radius: 10px;">
                                    <div>
                                        <strong style="display: block; margin-bottom: 4px; color: var(--text-primary);">Active Sessions</strong>
                                        <small style="color: var(--text-muted);">Manage your active sessions</small>
                                    </div>
                                    <span class="badge badge-success">1 Active</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/admin.js"></script>
</body>
</html>
