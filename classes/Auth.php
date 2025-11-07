<?php
require_once __DIR__ . '/../config/Database.php';

class Auth {
    private $db;
    private $maxFailedAttempts = 5;
    private $lockoutDuration = 900;
    private $rememberDuration = 2592000;
    
    public function __construct() {
        try {
            $this->db = Database::getInstance()->getConnection();
            $this->initSession();
        } catch (Exception $e) {
            error_log("Auth constructor error: " . $e->getMessage());
            throw $e;
        }
    }
    
    private function initSession() {
        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.cookie_httponly', 1);
            ini_set('session.use_only_cookies', 1);
            ini_set('session.cookie_secure', 0);
            ini_set('session.cookie_samesite', 'Lax');
            
            session_name('PORTFOLIO_SESSION');
            session_start();
            
            if (!isset($_SESSION['created'])) {
                $_SESSION['created'] = time();
            } else if (time() - $_SESSION['created'] > 1800) {
                session_regenerate_id(true);
                $_SESSION['created'] = time();
            }
        }
    }
    
    public function login($username, $password, $remember = false) {
        try {
            error_log("=== Login Attempt Started ===");
            error_log("Username: " . $username);
            
            // Get user by username or email
            $user = $this->getUserByUsernameOrEmail($username);
            
            if (!$user) {
                error_log("User not found: " . $username);
                $this->logActivity(null, 'login_failed', "Failed login attempt for: $username", $this->getClientIp());
                return ['success' => false, 'error' => 'Invalid credentials'];
            }
            
            error_log("User found - ID: " . $user['id'] . ", Username: " . $user['username']);
            
            // Check if account is locked
            if ($this->isAccountLocked($user)) {
                error_log("Account is locked");
                return ['success' => false, 'error' => 'Account is temporarily locked. Please try again later.'];
            }
            
            error_log("Account not locked");
            
            // Verify password
            error_log("Verifying password...");
            $passwordVerified = password_verify($password, $user['password_hash']);
            error_log("Password verification result: " . ($passwordVerified ? 'SUCCESS' : 'FAILED'));
            
            if (!$passwordVerified) {
                $this->recordFailedLogin($user['id']);
                $this->logActivity($user['id'], 'login_failed', 'Failed login attempt', $this->getClientIp());
                return ['success' => false, 'error' => 'Invalid credentials'];
            }
            
            // Check if account is active
            if (!$user['is_active']) {
                error_log("Account is inactive");
                return ['success' => false, 'error' => 'Account is inactive. Please contact administrator.'];
            }
            
            error_log("Account is active");
            
            // Successful login
            error_log("Login successful - Creating session");
            $this->resetFailedAttempts($user['id']);
            $this->updateLastLogin($user['id']);
            $this->createSession($user);
            
            // Handle remember me
            if ($remember) {
                error_log("Setting remember me cookie");
                $this->setRememberMe($user['id']);
            }
            
            $this->logActivity($user['id'], 'login_success', 'User logged in successfully', $this->getClientIp());
            
            error_log("=== Login Completed Successfully ===");
            return ['success' => true, 'user' => $user];
            
        } catch (PDOException $e) {
            error_log("PDO Exception in login: " . $e->getMessage());
            error_log("Stack trace: " . $e->getTraceAsString());
            return ['success' => false, 'error' => 'Database error occurred. Please try again.'];
        } catch (Exception $e) {
            error_log("Exception in login: " . $e->getMessage());
            error_log("Stack trace: " . $e->getTraceAsString());
            return ['success' => false, 'error' => 'Login failed. Please try again.'];
        }
    }
    
public function logout() {
    $userId = $_SESSION['user_id'] ?? null;
    
    // Remove remember me token if exists
    if (isset($_COOKIE['remember_token'])) {
        $this->removeRememberToken($_COOKIE['remember_token']);
        setcookie('remember_token', '', time() - 3600, '/', '', false, true);
    }
    
    // Log activity before destroying session
    if ($userId) {
        $this->logActivity($userId, 'logout', 'User logged out');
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
    
    return true;
}

    
    public function isAuthenticated() {
        if (isset($_SESSION['user_id']) && isset($_SESSION['authenticated'])) {
            return true;
        }
        
        if (isset($_COOKIE['remember_token'])) {
            return $this->loginWithRememberToken($_COOKIE['remember_token']);
        }
        
        return false;
    }
    
    public function getCurrentUser() {
        if (!$this->isAuthenticated()) {
            return null;
        }
        
        $userId = $_SESSION['user_id'];
        return $this->getUserById($userId);
    }
    
    public function hasPermission($permissionName) {
        $user = $this->getCurrentUser();
        if (!$user) {
            return false;
        }
        
        try {
            $query = "SELECT COUNT(*) as count
                      FROM user_roles ur
                      JOIN role_permissions rp ON ur.role_id = rp.role_id
                      JOIN permissions p ON rp.permission_id = p.id
                      WHERE ur.user_id = :user_id 
                      AND p.permission_name = :permission_name";
            
            $stmt = $this->db->prepare($query);
            $stmt->execute([
                ':user_id' => $user['id'],
                ':permission_name' => $permissionName
            ]);
            
            $result = $stmt->fetch();
            return $result['count'] > 0;
            
        } catch (PDOException $e) {
            error_log("Permission check error: " . $e->getMessage());
            return false;
        }
    }
    
    public function hasRole($roleName) {
        $user = $this->getCurrentUser();
        if (!$user) {
            return false;
        }
        
        try {
            $query = "SELECT COUNT(*) as count
                      FROM user_roles ur
                      JOIN roles r ON ur.role_id = r.id
                      WHERE ur.user_id = :user_id 
                      AND r.role_name = :role_name";
            
            $stmt = $this->db->prepare($query);
            $stmt->execute([
                ':user_id' => $user['id'],
                ':role_name' => $roleName
            ]);
            
            $result = $stmt->fetch();
            return $result['count'] > 0;
            
        } catch (PDOException $e) {
            error_log("Role check error: " . $e->getMessage());
            return false;
        }
    }
    
    // ========== PRIVATE HELPER METHODS ==========
    
private function getUserByUsernameOrEmail($usernameOrEmail) {
    try {
        $query = "SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$usernameOrEmail, $usernameOrEmail]);
        
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user === false) {
            error_log("getUserByUsernameOrEmail: No user found");
            return null;
        }
        
        error_log("getUserByUsernameOrEmail: User found - ID: " . $user['id']);
        return $user;
        
    } catch (PDOException $e) {
        error_log("Error in getUserByUsernameOrEmail: " . $e->getMessage());
        return null;
    }
}

private function getUserById($id) {
    try {
        $query = "SELECT id, username, email, first_name, last_name, avatar, is_active, is_verified, last_login, created_at 
                  FROM users WHERE id = ? LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    } catch (PDOException $e) {
        error_log("Error in getUserById: " . $e->getMessage());
        return null;
    }
}
    
    private function isAccountLocked($user) {
        if (isset($user['account_locked_until']) && $user['account_locked_until']) {
            $lockoutTime = strtotime($user['account_locked_until']);
            if (time() < $lockoutTime) {
                return true;
            }
        }
        return false;
    }
    
private function recordFailedLogin($userId) {
    try {
        $query = "UPDATE users 
                  SET failed_login_attempts = failed_login_attempts + 1,
                      last_failed_login = NOW()
                  WHERE id = ?";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$userId]);
        
        // Check if should lock account
        $query = "SELECT failed_login_attempts FROM users WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result && $result['failed_login_attempts'] >= $this->maxFailedAttempts) {
            $lockUntil = date('Y-m-d H:i:s', time() + $this->lockoutDuration);
            $query = "UPDATE users SET account_locked_until = ? WHERE id = ?";
            $stmt = $this->db->prepare($query);
            $stmt->execute([$lockUntil, $userId]);
        }
    } catch (PDOException $e) {
        error_log("Error in recordFailedLogin: " . $e->getMessage());
    }
}

private function resetFailedAttempts($userId) {
    try {
        $query = "UPDATE users 
                  SET failed_login_attempts = 0,
                      last_failed_login = NULL,
                      account_locked_until = NULL
                  WHERE id = ?";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$userId]);
    } catch (PDOException $e) {
        error_log("Error in resetFailedAttempts: " . $e->getMessage());
    }
}

private function updateLastLogin($userId) {
    try {
        $query = "UPDATE users SET last_login = NOW() WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$userId]);
    } catch (PDOException $e) {
        error_log("Error in updateLastLogin: " . $e->getMessage());
    }
}
    
    private function createSession($user) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['authenticated'] = true;
        $_SESSION['login_time'] = time();
        
        error_log("Session created - User ID: " . $user['id']);
        error_log("Session ID: " . session_id());
    }
    
    private function setRememberMe($userId) {
        try {
            $selector = bin2hex(random_bytes(16));
            $token = bin2hex(random_bytes(32));
            $tokenHash = hash('sha256', $token);
            
            $expiresAt = date('Y-m-d H:i:s', time() + $this->rememberDuration);
            
            $query = "INSERT INTO remember_tokens (user_id, token_hash, selector, expires_at) 
                      VALUES (:user_id, :token_hash, :selector, :expires_at)";
            
            $stmt = $this->db->prepare($query);
            $stmt->execute([
                ':user_id' => $userId,
                ':token_hash' => $tokenHash,
                ':selector' => $selector,
                ':expires_at' => $expiresAt
            ]);
            
            $cookieValue = $selector . ':' . $token;
            setcookie(
                'remember_token',
                $cookieValue,
                time() + $this->rememberDuration,
                '/',
                '',
                false,
                true
            );
            
        } catch (PDOException $e) {
            error_log("Remember me error: " . $e->getMessage());
        }
    }
    
    private function loginWithRememberToken($cookieValue) {
        try {
            if (strpos($cookieValue, ':') === false) {
                return false;
            }
            
            list($selector, $token) = explode(':', $cookieValue);
            $tokenHash = hash('sha256', $token);
            
            $query = "SELECT rt.*, u.* 
                      FROM remember_tokens rt
                      JOIN users u ON rt.user_id = u.id
                      WHERE rt.selector = :selector 
                      AND rt.expires_at > NOW()
                      LIMIT 1";
            
            $stmt = $this->db->prepare($query);
            $stmt->execute([':selector' => $selector]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($result && hash_equals($result['token_hash'], $tokenHash)) {
                $this->createSession($result);
                $this->updateLastLogin($result['user_id']);
                return true;
            }
            
            $this->removeRememberToken($cookieValue);
            
        } catch (PDOException $e) {
            error_log("Remember token login error: " . $e->getMessage());
        }
        
        return false;
    }
    
private function removeRememberToken($cookieValue) {
    try {
        if (strpos($cookieValue, ':') === false) {
            return;
        }
        
        list($selector) = explode(':', $cookieValue, 2);
        
        $query = "DELETE FROM remember_tokens WHERE selector = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$selector]);
        
    } catch (PDOException $e) {
        error_log("Remove token error: " . $e->getMessage());
    }
}

    
private function logActivity($userId, $action, $description, $ipAddress = null) {
    try {
        $query = "INSERT INTO activity_logs (user_id, action, description, ip_address, user_agent) 
                  VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([
            $userId,
            $action,
            $description,
            $ipAddress ?? $this->getClientIp(),
            $_SERVER['HTTP_USER_AGENT'] ?? null
        ]);
    } catch (PDOException $e) {
        error_log("Activity log error: " . $e->getMessage());
    }
}
    
    private function getClientIp() {
        $ipKeys = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'REMOTE_ADDR'];
        
        foreach ($ipKeys as $key) {
            if (array_key_exists($key, $_SERVER) === true) {
                foreach (explode(',', $_SERVER[$key]) as $ip) {
                    $ip = trim($ip);
                    if (filter_var($ip, FILTER_VALIDATE_IP) !== false) {
                        return $ip;
                    }
                }
            }
        }
        
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }
}
?>
