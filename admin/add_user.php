<?php
require_once 'includes/auth_middleware.php';
require_once '../classes/Auth.php';

requirePermission('manage_users');

$error = '';

try {
    $db = Database::getInstance()->getConnection();
    
    // Get all roles
    $stmt = $db->query("SELECT * FROM roles ORDER BY role_name");
    $allRoles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    error_log("Add user page error: " . $e->getMessage());
    $allRoles = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $isActive = isset($_POST['is_active']) ? 1 : 0;
    $selectedRoles = $_POST['roles'] ?? [];
    
    // Validation
    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Username, email, and password are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        try {
            // Check if username or email exists
            $stmt = $db->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            
            if ($stmt->fetch()) {
                $error = 'Username or email already exists.';
            } else {
                // Create user
                $passwordHash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
                
                $stmt = $db->prepare("
                    INSERT INTO users (username, email, password_hash, first_name, last_name, is_active, is_verified)
                    VALUES (?, ?, ?, ?, ?, ?, 1)
                ");
                $stmt->execute([$username, $email, $passwordHash, $firstName, $lastName, $isActive]);
                
                $userId = $db->lastInsertId();
                
                // Assign roles
                if (!empty($selectedRoles)) {
                    $stmt = $db->prepare("INSERT INTO user_roles (user_id, role_id) VALUES (?, ?)");
                    foreach ($selectedRoles as $roleId) {
                        $stmt->execute([$userId, $roleId]);
                    }
                }
                
                // Log activity
                $stmt = $db->prepare("INSERT INTO activity_logs (user_id, action, description) VALUES (?, ?, ?)");
                $stmt->execute([$currentUser['id'], 'user_created', "Created new user: $username"]);
                
                $_SESSION['message'] = 'User created successfully!';
                $_SESSION['message_type'] = 'success';
                header('Location: users.php');
                exit;
            }
        } catch (Exception $e) {
            error_log("User creation error: " . $e->getMessage());
            $error = 'Failed to create user. Please try again.';
        }
    }
}

$pageTitle = 'Add New User';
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
                        <h1 class="page-title">Add New User</h1>
                        <p class="page-subtitle">Create a new user account</p>
                        <div class="breadcrumb">
                            <span class="breadcrumb-item">🏠 Home</span>
                            <span class="breadcrumb-item">→</span>
                            <span class="breadcrumb-item"><a href="users.php">Users</a></span>
                            <span class="breadcrumb-item">→</span>
                            <span class="breadcrumb-item">Add New</span>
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
                                               value="<?php echo isset($firstName) ? htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8') : ''; ?>">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="form-label">Last Name</label>
                                        <input type="text" name="last_name" class="form-control" 
                                               value="<?php echo isset($lastName) ? htmlspecialchars($lastName, ENT_QUOTES, 'UTF-8') : ''; ?>">
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Username *</label>
                                    <input type="text" name="username" class="form-control" required 
                                           value="<?php echo isset($username) ? htmlspecialchars($username, ENT_QUOTES, 'UTF-8') : ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Email Address *</label>
                                    <input type="email" name="email" class="form-control" required 
                                           value="<?php echo isset($email) ? htmlspecialchars($email, ENT_QUOTES, 'UTF-8') : ''; ?>">
                                </div>
                                
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                                    <div class="form-group">
                                        <label class="form-label">Password *</label>
                                        <input type="password" name="password" class="form-control" required minlength="8">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="form-label">Confirm Password *</label>
                                        <input type="password" name="confirm_password" class="form-control" required minlength="8">
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" name="is_active" id="is_active" class="form-check-input" checked>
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
                                                       id="role_<?php echo $role['id']; ?>" class="form-check-input">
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
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: 12px; margin-top: 24px;">
                        <button type="submit" class="btn btn-success">
                            <span>💾</span>
                            <span>Create User</span>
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
