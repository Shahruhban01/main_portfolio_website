<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
session_start();
require_once 'includes/auth_middleware.php';
require_once '../classes/Works.php';

require_once '../classes/VisitorCounter.php';

// Track visitor
$visitorCounter = new VisitorCounter();
$visitorCounter->trackVisitor();

// Get stats for display
$stats = $visitorCounter->getStats();

// Get statistics
$worksObj = new Works();
$allWorks = $worksObj->getAllWorks();
$totalWorks = count($allWorks);

// Get user stats (you can extend this)
try {
    $db = Database::getInstance()->getConnection();
    
    // Total users
    $stmt = $db->query("SELECT COUNT(*) as count FROM users WHERE is_active = 1");
    $totalUsers = $stmt->fetch()['count'];
    
    // Total views (placeholder - implement view tracking)
    $totalViews = rand(1000, 5000);
    
    // New users this month
    $stmt = $db->query("SELECT COUNT(*) as count FROM users WHERE MONTH(created_at) = MONTH(NOW()) AND YEAR(created_at) = YEAR(NOW())");
    $newUsersThisMonth = $stmt->fetch()['count'];
    
    // Recent activity logs
    $stmt = $db->query("SELECT al.*, u.username, u.first_name, u.last_name 
                        FROM activity_logs al 
                        LEFT JOIN users u ON al.user_id = u.id 
                        ORDER BY al.created_at DESC 
                        LIMIT 10");
    $recentActivities = $stmt->fetchAll();
    
} catch (PDOException $e) {
    error_log("Dashboard stats error: " . $e->getMessage());
    $totalUsers = 0;
    $totalViews = 0;
    $newUsersThisMonth = 0;
    $recentActivities = [];
}

$pageTitle = 'Dashboard';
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
        <!-- Sidebar -->
        <?php include 'includes/sidebar.php'; ?>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <?php include 'includes/header.php'; ?>
            
            <!-- Content -->
            <div class="content">
                <div class="page-header">
                    <h1 class="page-title">Dashboard</h1>
                    <p class="page-subtitle">Welcome back, <?php echo htmlspecialchars($currentUser['first_name'] ?? $currentUser['username'], ENT_QUOTES, 'UTF-8'); ?>! 👋</p>
                    <div class="breadcrumb">
                        <span class="breadcrumb-item">🏠 Home</span>
                        <span class="breadcrumb-item">→</span>
                        <span class="breadcrumb-item">Dashboard</span>
                    </div>
                </div>
                
                <!-- Statistics Cards -->
                <div class="stats-grid">
                    <div class="stat-card primary">
                        <div class="stat-header">
                            <span class="stat-label">Total Works</span>
                            <div class="stat-icon primary">📁</div>
                        </div>
                        <div class="stat-value"><?php echo $totalWorks; ?></div>
                        <div class="stat-change positive">
                            <span>↑ 12%</span>
                            <span>from last month</span>
                        </div>
                    </div>
                    
                    <div class="stat-card success">
                        <div class="stat-header">
                            <span class="stat-label">Total Users</span>
                            <div class="stat-icon success">👥</div>
                        </div>
                        <div class="stat-value"><?php echo $totalUsers; ?></div>
                        <div class="stat-change positive">
                            <span>↑ 8%</span>
                            <span>from last month</span>
                        </div>
                    </div>
                    
                    <div class="stat-card warning">
                        <div class="stat-header">
                            <span class="stat-label">Total Views</span>
                            <div class="stat-icon warning">👁️</div>
                        </div>
                        <div class="stat-value"><?php echo number_format($stats['total_page_views']); ?></div>
                        <div class="stat-change positive">
                            <span>↑ 23% </span>
                            <span>from last week</span>
                        </div>
                    </div>
                    
                    <div class="stat-card danger">
                        <div class="stat-header">
                            <span class="stat-label">New This Month</span>
                            <div class="stat-icon danger">✨</div>
                        </div>
                        <div class="stat-value"><?php echo $newUsersThisMonth; ?></div>
                        <div class="stat-change positive">
                            <span>↑ 5</span>
                            <span>new registrations</span>
                        </div>
                    </div>
                </div>
                <!-- Visitor Counter Section -->
<div class="visitor-counter" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 40px 20px; border-radius: 12px; color: white; margin: 40px 0; text-align: center;">
    <h3 style="font-size: 20px; margin-bottom: 24px; font-weight: 600;">Website Statistics</h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; max-width: 900px; margin: 0 auto;">
        <div style="background: rgba(255,255,255,0.1); padding: 20px; border-radius: 10px; backdrop-filter: blur(10px);">
            <div style="font-size: 36px; font-weight: 700; margin-bottom: 8px;">
                <?php echo number_format($stats['total_visitors']); ?>
            </div>
            <div style="font-size: 14px; opacity: 0.9;">Total Visitors</div>
        </div>
        
        <div style="background: rgba(255,255,255,0.1); padding: 20px; border-radius: 10px; backdrop-filter: blur(10px);">
            <div style="font-size: 36px; font-weight: 700; margin-bottom: 8px;">
                <?php echo number_format($stats['unique_visitors_today']); ?>
            </div>
            <div style="font-size: 14px; opacity: 0.9;">Today's Visitors</div>
        </div>
        
        <div style="background: rgba(255,255,255,0.1); padding: 20px; border-radius: 10px; backdrop-filter: blur(10px);">
            <div style="font-size: 36px; font-weight: 700; margin-bottom: 8px;">
                <?php echo number_format($stats['unique_visitors_month']); ?>
            </div>
            <div style="font-size: 14px; opacity: 0.9;">This Month</div>
        </div>
        
        <div style="background: rgba(255,255,255,0.1); padding: 20px; border-radius: 10px; backdrop-filter: blur(10px);">
            <div style="font-size: 36px; font-weight: 700; margin-bottom: 8px;">
                <?php echo number_format($stats['total_page_views']); ?>
            </div>
            <div style="font-size: 14px; opacity: 0.9;">Page Views</div>
        </div>
    </div>
</div>

                
                <!-- Recent Works -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Recent Works</h2>
                        <div class="card-actions">
                            <a href="works.php" class="btn btn-primary btn-sm">View All</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($allWorks)): ?>
                            <div class="table-container">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Title</th>
                                            <th>Description</th>
                                            <th>Tags</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach (array_slice($allWorks, 0, 5) as $work): ?>
                                            <tr>
                                                <td><?php echo $work['id']; ?></td>
                                                <td><strong><?php echo htmlspecialchars($work['title'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                                <td><?php echo substr(htmlspecialchars($work['description'], ENT_QUOTES, 'UTF-8'), 0, 50) . '...'; ?></td>
                                                <td>
                                                    <?php 
                                                    $tags = explode(',', $work['tags']);
                                                    foreach (array_slice($tags, 0, 2) as $tag): 
                                                    ?>
                                                        <span class="badge badge-primary"><?php echo trim($tag); ?></span>
                                                    <?php endforeach; ?>
                                                </td>
                                                <td><span class="badge badge-success">Active</span></td>
                                                <td>
                                                    <a href="edit_work.php?id=<?php echo $work['id']; ?>" class="btn btn-sm btn-outline">Edit</a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-center" style="padding: 40px; color: var(--text-muted);">
                                No works found. <a href="add_work.php">Create your first work</a>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Recent Activity -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Recent Activity</h2>
                        <div class="card-actions">
                            <a href="activity.php" class="btn btn-secondary btn-sm">View All</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($recentActivities)): ?>
                            <div class="activity-list">
                                <?php foreach ($recentActivities as $activity): ?>
                                    <div class="activity-item" style="display: flex; gap: 16px; padding: 16px 0; border-bottom: 1px solid var(--border);">
                                        <div class="activity-icon" style="width: 40px; height: 40px; border-radius: 10px; background: var(--background); display: flex; align-items: center; justify-content: center;">
                                            <?php 
                                            $icon = '📝';
                                            if (strpos($activity['action'], 'login') !== false) $icon = '🔐';
                                            if (strpos($activity['action'], 'logout') !== false) $icon = '👋';
                                            if (strpos($activity['action'], 'delete') !== false) $icon = '🗑️';
                                            if (strpos($activity['action'], 'create') !== false) $icon = '✨';
                                            echo $icon;
                                            ?>
                                        </div>
                                        <div class="activity-content" style="flex: 1;">
                                            <div style="font-weight: 500; color: var(--text-primary); margin-bottom: 4px;">
                                                <?php echo htmlspecialchars($activity['description'] ?? $activity['action'], ENT_QUOTES, 'UTF-8'); ?>
                                            </div>
                                            <div style="font-size: 13px; color: var(--text-muted);">
                                                <?php 
                                                $userName = $activity['username'] ?? 'System';
                                                if ($activity['first_name']) {
                                                    $userName = $activity['first_name'] . ' ' . ($activity['last_name'] ?? '');
                                                }
                                                echo htmlspecialchars($userName, ENT_QUOTES, 'UTF-8'); 
                                                ?> • 
                                                <?php 
                                                $time = strtotime($activity['created_at']);
                                                $diff = time() - $time;
                                                if ($diff < 60) echo 'Just now';
                                                elseif ($diff < 3600) echo floor($diff / 60) . ' minutes ago';
                                                elseif ($diff < 86400) echo floor($diff / 3600) . ' hours ago';
                                                else echo date('M j, Y', $time);
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-center" style="padding: 40px; color: var(--text-muted);">
                                No recent activity
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/admin.js"></script>
</body>
</html>
