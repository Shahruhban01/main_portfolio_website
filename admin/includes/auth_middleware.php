<?php
/**
 * Authentication Middleware
 * Include this file at the top of protected pages
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../classes/Auth.php';

$auth = new Auth();

// Check if user is authenticated
if (!$auth->isAuthenticated()) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header('Location: login.php');
    exit;
}

// Get current user
$currentUser = $auth->getCurrentUser();

// Function to check permission
function requirePermission($permissionName) {
    global $auth;
    
    if (!$auth->hasPermission($permissionName)) {
        http_response_code(403);
        die('
            <html>
            <head>
                <title>Access Denied</title>
                <style>
                    body { font-family: Arial, sans-serif; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; background: #f5f5f5; }
                    .error-box { text-align: center; background: white; padding: 40px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                    h1 { color: #e74c3c; margin-bottom: 10px; }
                    p { color: #666; margin-bottom: 20px; }
                    a { color: #3498db; text-decoration: none; }
                </style>
            </head>
            <body>
                <div class="error-box">
                    <h1>🚫 Access Denied</h1>
                    <p>You do not have permission to access this resource.</p>
                    <a href="index.php">← Back to Dashboard</a>
                </div>
            </body>
            </html>
        ');
    }
}

// Function to check role
function requireRole($roleName) {
    global $auth;
    
    if (!$auth->hasRole($roleName)) {
        http_response_code(403);
        die('
            <html>
            <head>
                <title>Access Denied</title>
                <style>
                    body { font-family: Arial, sans-serif; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; background: #f5f5f5; }
                    .error-box { text-align: center; background: white; padding: 40px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                    h1 { color: #e74c3c; margin-bottom: 10px; }
                    p { color: #666; margin-bottom: 20px; }
                    a { color: #3498db; text-decoration: none; }
                </style>
            </head>
            <body>
                <div class="error-box">
                    <h1>🚫 Access Denied</h1>
                    <p>Your role does not have access to this resource.</p>
                    <a href="index.php">← Back to Dashboard</a>
                </div>
            </body>
            </html>
        ');
    }
}
?>
