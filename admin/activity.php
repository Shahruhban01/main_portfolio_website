<?php
require_once 'includes/auth_middleware.php';

requirePermission('view_logs');

try {
    $db = Database::getInstance()->getConnection();
    
    // Pagination
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $perPage = 20;
    $offset = ($page - 1) * $perPage;
    
    // Get total count
    $stmt = $db->query("SELECT COUNT(*) as count FROM activity_logs");
    $totalLogs = $stmt->fetch()['count'];
    $totalPages = ceil($totalLogs / $perPage);
    
    // Get logs
    $stmt = $db->prepare("
        SELECT al.*, u.username, u.first_name, u.last_name 
        FROM activity_logs al 
        LEFT JOIN users u ON al.user_id = u.id 
        ORDER BY al.created_at DESC 
        LIMIT ? OFFSET ?
    ");
    $stmt->execute([$perPage, $offset]);
    $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    error_log("Activity logs error: " . $e->getMessage());
    $logs = [];
    $totalPages = 0;
}

$pageTitle = 'Activity Logs';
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
                        <h1 class="page-title">Activity Logs</h1>
                        <p class="page-subtitle">Monitor user activities and system events</p>
                        <div class="breadcrumb">
                            <span class="breadcrumb-item">🏠 Home</span>
                            <span class="breadcrumb-item">→</span>
                            <span class="breadcrumb-item">Activity Logs</span>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Recent Activity (<?php echo number_format($totalLogs); ?> total)</h2>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($logs)): ?>
                            <div class="table-container">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Time</th>
                                            <th>User</th>
                                            <th>Action</th>
                                            <th>Description</th>
                                            <th>IP Address</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($logs as $log): ?>
                                            <tr>
                                                <td style="white-space: nowrap;">
                                                    <?php echo date('M j, Y g:i A', strtotime($log['created_at'])); ?>
                                                </td>
                                                <td>
                                                    <?php 
                                                    if ($log['username']) {
                                                        $name = $log['first_name'] ? $log['first_name'] . ' ' . $log['last_name'] : $log['username'];
                                                        echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
                                                    } else {
                                                        echo '<em>System</em>';
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    $action = $log['action'];
                                                    $badgeClass = 'badge-secondary';
                                                    if (strpos($action, 'success') !== false || strpos($action, 'login') !== false) $badgeClass = 'badge-success';
                                                    if (strpos($action, 'failed') !== false || strpos($action, 'delete') !== false) $badgeClass = 'badge-danger';
                                                    if (strpos($action, 'update') !== false) $badgeClass = 'badge-warning';
                                                    ?>
                                                    <span class="badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($action, ENT_QUOTES, 'UTF-8'); ?></span>
                                                </td>
                                                <td><?php echo htmlspecialchars($log['description'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                <td style="font-family: monospace; font-size: 12px;">
                                                    <?php echo htmlspecialchars($log['ip_address'], ENT_QUOTES, 'UTF-8'); ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Pagination -->
                            <?php if ($totalPages > 1): ?>
                                <div style="display: flex; justify-content: center; align-items: center; gap: 8px; margin-top: 24px; padding-top: 24px; border-top: 1px solid var(--border);">
                                    <?php if ($page > 1): ?>
                                        <a href="?page=<?php echo $page - 1; ?>" class="btn btn-sm btn-outline">← Previous</a>
                                    <?php endif; ?>
                                    
                                    <span style="color: var(--text-secondary);">
                                        Page <?php echo $page; ?> of <?php echo $totalPages; ?>
                                    </span>
                                    
                                    <?php if ($page < $totalPages): ?>
                                        <a href="?page=<?php echo $page + 1; ?>" class="btn btn-sm btn-outline">Next →</a>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <div style="text-align: center; padding: 60px 20px; color: var(--text-muted);">
                                <div style="font-size: 48px; margin-bottom: 16px;">📝</div>
                                <h3>No Activity Logs</h3>
                                <p>Activity logs will appear here as users interact with the system</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/admin.js"></script>
</body>
</html>
