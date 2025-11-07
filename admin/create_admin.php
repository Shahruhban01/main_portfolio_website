<?php
require_once '../config/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    
    // Generate password hash
    $password = 'rUHBAN@12';
    $passwordHash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    
    // Check if admin already exists
    $stmt = $db->prepare("SELECT id FROM users WHERE username = 'admin'");
    $stmt->execute();
    
    if ($stmt->fetch()) {
        echo "Admin user already exists. Updating password...<br>";
        
        $stmt = $db->prepare("UPDATE users SET password_hash = :password_hash WHERE username = 'admin'");
        $stmt->execute([':password_hash' => $passwordHash]);
        
        echo "✓ Password updated successfully!<br>";
    } else {
        echo "Creating new admin user...<br>";
        
        // Create admin user
        $stmt = $db->prepare("
            INSERT INTO users (id, username, email, password_hash, first_name, last_name, is_active, is_verified)
            VALUES (2, 'admin', 'admin@developerruhban.com', :password_hash, 'Admin', 'User', 1, 1)
        ");
        $stmt->execute([':password_hash' => $passwordHash]);
        
        $userId = $db->lastInsertId();
        echo "✓ Admin user created (ID: $userId)<br>";
        
        // Assign super_admin role
        $stmt = $db->prepare("
            INSERT INTO user_roles (user_id, role_id)
            SELECT :user_id, id FROM roles WHERE role_name = 'super_admin'
        ");
        $stmt->execute([':user_id' => $userId]);
        
        echo "✓ Super admin role assigned<br>";
    }
    
    echo "<br><strong>Login Credentials:</strong><br>";
    echo "Username: admin<br>";
    echo "Password: Admin@123<br>";
    echo "<br><a href='admin/login.php'>Go to Login Page</a>";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
