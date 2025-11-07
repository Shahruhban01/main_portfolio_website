<?php
// Start the session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get user ID before destroying session
$userId = $_SESSION['user_id'] ?? null;

// Log the logout if database is available
if ($userId) {
    try {
        require_once '../config/Database.php';
        $db = Database::getInstance()->getConnection();
        
        $stmt = $db->prepare("INSERT INTO activity_logs (user_id, action, description, ip_address) VALUES (?, ?, ?, ?)");
        $stmt->execute([$userId, 'logout', 'User logged out', $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0']);
    } catch (Exception $e) {
        error_log("Logout logging error: " . $e->getMessage());
    }
}

// Remove remember me cookie if exists
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, '/', '', false, true);
}

// Clear all session variables
$_SESSION = [];

// Delete the session cookie
if (isset($_COOKIE[session_name()])) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Destroy the session
session_destroy();

// Redirect to login page
header('Location: login.php');
exit;
?>
<?php
// require_once '../classes/Auth.php';

// $auth = new Auth();
// $auth->logout();

// header('Location: login.php');
// exit;
?>
