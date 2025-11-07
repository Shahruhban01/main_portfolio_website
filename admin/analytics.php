<?php
require_once 'includes/auth_middleware.php';
require_once '../classes/VisitorCounter.php';

requirePermission('view_logs');

$visitorCounter = new VisitorCounter();
$stats = $visitorCounter->getStats();
$analytics = $visitorCounter->getAnalytics(30);

$pageTitle = 'Analytics & Visitors';
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - Admin Panel</title>
    <link rel="stylesheet" href="assets/css/admin-style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'includes/sidebar.php'; ?>
        
        <div class="main-content">
            <?php include 'includes/header.php'; ?>
            
            <div class="content">
                <div class="page-header">
                    <div>
                        <h1 class="page-title">Analytics & Visitors</h1>
                        <p class="page-subtitle">Track your website traffic and visitor statistics</p>
                    </div>
                </div>
                
                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card primary">
                        <div class="stat-header">
                            <span class="stat-label">Total Visitors</span>
                            <div class="stat-icon primary">👥</div>
                        </div>
                        <div class="stat-value"><?php echo number_format($stats['total_visitors']); ?></div>
                    </div>
                    
                    <div class="stat-card success">
                        <div class="stat-header">
                            <span class="stat-label">Today's Visitors</span>
                            <div class="stat-icon success">📅</div>
                        </div>
                        <div class="stat-value"><?php echo number_format($stats['unique_visitors_today']); ?></div>
                    </div>
                    
                    <div class="stat-card warning">
                        <div class="stat-header">
                            <span class="stat-label">This Month</span>
                            <div class="stat-icon warning">📊</div>
                        </div>
                        <div class="stat-value"><?php echo number_format($stats['unique_visitors_month']); ?></div>
                    </div>
                    
                    <div class="stat-card info">
                        <div class="stat-header">
                            <span class="stat-label">Total Page Views</span>
                            <div class="stat-icon danger">👁️</div>
                        </div>
                        <div class="stat-value"><?php echo number_format($stats['total_page_views']); ?></div>
                    </div>
                </div>
                
                <!-- Charts -->
                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Daily Visitors (Last 30 Days)</h2>
                        </div>
                        <div class="card-body">
                            <canvas id="visitorsChart"></canvas>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Device Types</h2>
                        </div>
                        <div class="card-body">
                            <canvas id="devicesChart"></canvas>
                        </div>
                    </div>
                </div>
                
                <!-- Tables -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Top Browsers</h2>
                        </div>
                        <div class="card-body">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Browser</th>
                                        <th>Visitors</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($analytics['browser_breakdown'] as $browser): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($browser['browser'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td><?php echo number_format($browser['count']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Top Referrers</h2>
                        </div>
                        <div class="card-body">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Source</th>
                                        <th>Visits</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($analytics['top_referrers'] as $referrer): ?>
                                        <tr>
                                            <td style="max-width: 300px; overflow: hidden; text-overflow: ellipsis;">
                                                <?php echo htmlspecialchars(parse_url($referrer['referrer'], PHP_URL_HOST) ?? 'Direct', ENT_QUOTES, 'UTF-8'); ?>
                                            </td>
                                            <td><?php echo number_format($referrer['count']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/admin.js"></script>
    <script>
        // Daily Visitors Chart
        const visitorData = <?php echo json_encode(array_reverse($analytics['daily_visitors'])); ?>;
        const visitorLabels = visitorData.map(d => d.visit_date);
        const visitorCounts = visitorData.map(d => parseInt(d.visitors));
        
        new Chart(document.getElementById('visitorsChart'), {
            type: 'line',
            data: {
                labels: visitorLabels,
                datasets: [{
                    label: 'Unique Visitors',
                    data: visitorCounts,
                    borderColor: 'rgb(75, 192, 192)',
                    backgroundColor: 'rgba(75, 192, 192, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                    }
                }
            }
        });
        
        // Device Types Chart
        const deviceData = <?php echo json_encode($analytics['device_breakdown']); ?>;
        const deviceLabels = deviceData.map(d => d.device_type);
        const deviceCounts = deviceData.map(d => parseInt(d.count));
        
        new Chart(document.getElementById('devicesChart'), {
            type: 'doughnut',
            data: {
                labels: deviceLabels,
                datasets: [{
                    data: deviceCounts,
                    backgroundColor: [
                        'rgb(255, 99, 132)',
                        'rgb(54, 162, 235)',
                        'rgb(255, 205, 86)',
                        'rgb(75, 192, 192)'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    </script>
</body>
</html>
