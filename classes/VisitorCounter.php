<?php
require_once __DIR__ . '/../config/Database.php';

class VisitorCounter {
    private $db;
    private $cookieName = 'visitor_id';
    private $cookieExpiry = 86400; // 24 hours
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Track visitor
     */
    public function trackVisitor() {
        $ipAddress = $this->getClientIP();
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $referrer = $_SERVER['HTTP_REFERER'] ?? '';
        $currentPage = $_SERVER['REQUEST_URI'] ?? '/';
        $today = date('Y-m-d');
        
        // Check if visitor was tracked today
        if ($this->isVisitorTrackedToday($ipAddress)) {
            // Update last visit and increment visit count
            $this->updateVisitor($ipAddress);
            $this->trackPageView($ipAddress, $currentPage);
            return;
        }
        
        // Parse user agent
        $deviceInfo = $this->parseUserAgent($userAgent);
        
        try {
            // Insert or update visitor
            $query = "INSERT INTO visitors 
                      (ip_address, user_agent, browser, operating_system, device_type, 
                       referrer, page_visited, visit_date, visit_count)
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)
                      ON DUPLICATE KEY UPDATE 
                      last_visit = CURRENT_TIMESTAMP,
                      visit_count = visit_count + 1";
            
            $stmt = $this->db->prepare($query);
            $stmt->execute([
                $ipAddress,
                $userAgent,
                $deviceInfo['browser'],
                $deviceInfo['os'],
                $deviceInfo['device_type'],
                $referrer,
                $currentPage,
                $today
            ]);
            
            // Update site stats
            $this->updateSiteStats();
            
            // Set cookie
            $this->setVisitorCookie();
            
            // Track page view
            $this->trackPageView($ipAddress, $currentPage);
            
        } catch (PDOException $e) {
            error_log("Visitor tracking error: " . $e->getMessage());
        }
    }
    
    /**
     * Check if visitor was tracked today
     */
    private function isVisitorTrackedToday($ipAddress) {
        try {
            // Check cookie first
            if (isset($_COOKIE[$this->cookieName])) {
                return true;
            }
            
            // Check database
            $today = date('Y-m-d');
            $stmt = $this->db->prepare("SELECT id FROM visitors WHERE ip_address = ? AND visit_date = ?");
            $stmt->execute([$ipAddress, $today]);
            
            return $stmt->fetch() !== false;
            
        } catch (PDOException $e) {
            error_log("Check visitor error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update visitor last visit
     */
    private function updateVisitor($ipAddress) {
        try {
            $today = date('Y-m-d');
            $stmt = $this->db->prepare("UPDATE visitors SET last_visit = CURRENT_TIMESTAMP WHERE ip_address = ? AND visit_date = ?");
            $stmt->execute([$ipAddress, $today]);
        } catch (PDOException $e) {
            error_log("Update visitor error: " . $e->getMessage());
        }
    }
    
    /**
     * Track page view
     */
    private function trackPageView($ipAddress, $pageUrl) {
        try {
            $sessionId = session_id();
            
            $stmt = $this->db->prepare("INSERT INTO page_views (ip_address, page_url, session_id) VALUES (?, ?, ?)");
            $stmt->execute([$ipAddress, $pageUrl, $sessionId]);
            
            // Update total page views
            $this->db->query("UPDATE site_stats SET total_page_views = total_page_views + 1");
            
        } catch (PDOException $e) {
            error_log("Track page view error: " . $e->getMessage());
        }
    }
    
    /**
     * Update site statistics
     */
    private function updateSiteStats() {
        try {
            $today = date('Y-m-d');
            $thisMonth = date('Y-m');
            
            // Get unique visitors today
            $stmt = $this->db->prepare("SELECT COUNT(DISTINCT ip_address) as count FROM visitors WHERE visit_date = ?");
            $stmt->execute([$today]);
            $todayCount = $stmt->fetch()['count'];
            
            // Get unique visitors this month
            $stmt = $this->db->prepare("SELECT COUNT(DISTINCT ip_address) as count FROM visitors WHERE DATE_FORMAT(visit_date, '%Y-%m') = ?");
            $stmt->execute([$thisMonth]);
            $monthCount = $stmt->fetch()['count'];
            
            // Get total unique visitors
            $stmt = $this->db->query("SELECT COUNT(DISTINCT ip_address) as count FROM visitors");
            $totalCount = $stmt->fetch()['count'];
            
            // Update stats
            $stmt = $this->db->prepare("UPDATE site_stats SET 
                                        total_visitors = ?,
                                        unique_visitors_today = ?,
                                        unique_visitors_month = ?");
            $stmt->execute([$totalCount, $todayCount, $monthCount]);
            
        } catch (PDOException $e) {
            error_log("Update stats error: " . $e->getMessage());
        }
    }
    
    /**
     * Get site statistics
     */
    public function getStats() {
        try {
            $stmt = $this->db->query("SELECT * FROM site_stats LIMIT 1");
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Get stats error: " . $e->getMessage());
            return [
                'total_visitors' => 0,
                'total_page_views' => 0,
                'unique_visitors_today' => 0,
                'unique_visitors_month' => 0
            ];
        }
    }
    
    /**
     * Get visitor analytics
     */
    public function getAnalytics($days = 30) {
        try {
            $startDate = date('Y-m-d', strtotime("-$days days"));
            
            // Daily visitors
            $query = "SELECT visit_date, COUNT(DISTINCT ip_address) as visitors
                      FROM visitors
                      WHERE visit_date >= ?
                      GROUP BY visit_date
                      ORDER BY visit_date DESC";
            
            $stmt = $this->db->prepare($query);
            $stmt->execute([$startDate]);
            
            return [
                'daily_visitors' => $stmt->fetchAll(PDO::FETCH_ASSOC),
                'device_breakdown' => $this->getDeviceBreakdown(),
                'browser_breakdown' => $this->getBrowserBreakdown(),
                'top_referrers' => $this->getTopReferrers()
            ];
            
        } catch (PDOException $e) {
            error_log("Get analytics error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get device breakdown
     */
    private function getDeviceBreakdown() {
        try {
            $stmt = $this->db->query("SELECT device_type, COUNT(*) as count 
                                      FROM visitors 
                                      GROUP BY device_type 
                                      ORDER BY count DESC");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * Get browser breakdown
     */
    private function getBrowserBreakdown() {
        try {
            $stmt = $this->db->query("SELECT browser, COUNT(*) as count 
                                      FROM visitors 
                                      WHERE browser IS NOT NULL
                                      GROUP BY browser 
                                      ORDER BY count DESC 
                                      LIMIT 10");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * Get top referrers
     */
    private function getTopReferrers() {
        try {
            $stmt = $this->db->query("SELECT referrer, COUNT(*) as count 
                                      FROM visitors 
                                      WHERE referrer IS NOT NULL AND referrer != ''
                                      GROUP BY referrer 
                                      ORDER BY count DESC 
                                      LIMIT 10");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * Set visitor cookie
     */
    private function setVisitorCookie() {
        $visitorId = bin2hex(random_bytes(16));
        setcookie($this->cookieName, $visitorId, time() + $this->cookieExpiry, '/', '', false, true);
    }
    
    /**
     * Get client IP address
     */
    private function getClientIP() {
        $ipKeys = [
            'HTTP_CLIENT_IP',
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_FORWARDED',
            'HTTP_FORWARDED_FOR',
            'HTTP_FORWARDED',
            'REMOTE_ADDR'
        ];
        
        foreach ($ipKeys as $key) {
            if (array_key_exists($key, $_SERVER)) {
                foreach (explode(',', $_SERVER[$key]) as $ip) {
                    $ip = trim($ip);
                    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
                        return $ip;
                    }
                }
            }
        }
        
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }
    
    /**
     * Parse user agent
     */
    private function parseUserAgent($userAgent) {
        $browser = 'Unknown';
        $os = 'Unknown';
        $deviceType = 'Desktop';
        
        // Detect browser
        if (preg_match('/MSIE|Trident/i', $userAgent)) {
            $browser = 'Internet Explorer';
        } elseif (preg_match('/Edge/i', $userAgent)) {
            $browser = 'Microsoft Edge';
        } elseif (preg_match('/Chrome/i', $userAgent) && !preg_match('/Edge/i', $userAgent)) {
            $browser = 'Chrome';
        } elseif (preg_match('/Safari/i', $userAgent) && !preg_match('/Chrome/i', $userAgent)) {
            $browser = 'Safari';
        } elseif (preg_match('/Firefox/i', $userAgent)) {
            $browser = 'Firefox';
        } elseif (preg_match('/Opera|OPR/i', $userAgent)) {
            $browser = 'Opera';
        }
        
        // Detect OS
        if (preg_match('/Windows/i', $userAgent)) {
            $os = 'Windows';
        } elseif (preg_match('/Mac/i', $userAgent)) {
            $os = 'Mac OS';
        } elseif (preg_match('/Linux/i', $userAgent)) {
            $os = 'Linux';
        } elseif (preg_match('/Android/i', $userAgent)) {
            $os = 'Android';
        } elseif (preg_match('/iOS|iPhone|iPad/i', $userAgent)) {
            $os = 'iOS';
        }
        
        // Detect device type
        if (preg_match('/Mobile|Android|iPhone/i', $userAgent)) {
            $deviceType = 'Mobile';
        } elseif (preg_match('/Tablet|iPad/i', $userAgent)) {
            $deviceType = 'Tablet';
        } elseif (preg_match('/bot|crawler|spider|scraper/i', $userAgent)) {
            $deviceType = 'Bot';
        }
        
        return [
            'browser' => $browser,
            'os' => $os,
            'device_type' => $deviceType
        ];
    }
}
?>
