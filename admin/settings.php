<?php
require_once 'includes/auth_middleware.php';

$error = '';
$success = '';

// Load current settings (you can create a settings table or use JSON file)
$settingsFile = '../config/settings.json';

if (!file_exists($settingsFile)) {
    $defaultSettings = [
        'site_name' => 'Portfolio',
        'site_description' => 'Personal Portfolio Website',
        'site_email' => 'admin@portfolio.com',
        'maintenance_mode' => false,
        'items_per_page' => 10,
        'allow_registration' => false,
        'enable_comments' => false,
        'timezone' => 'UTC'
    ];
    file_put_contents($settingsFile, json_encode($defaultSettings, JSON_PRETTY_PRINT));
}

$settings = json_decode(file_get_contents($settingsFile), true);

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_settings'])) {
    requirePermission('manage_settings');
    
    $newSettings = [
        'site_name' => trim($_POST['site_name'] ?? ''),
        'site_description' => trim($_POST['site_description'] ?? ''),
        'site_email' => trim($_POST['site_email'] ?? ''),
        'maintenance_mode' => isset($_POST['maintenance_mode']),
        'items_per_page' => (int)($_POST['items_per_page'] ?? 10),
        'allow_registration' => isset($_POST['allow_registration']),
        'enable_comments' => isset($_POST['enable_comments']),
        'timezone' => $_POST['timezone'] ?? 'UTC'
    ];
    
    if (file_put_contents($settingsFile, json_encode($newSettings, JSON_PRETTY_PRINT))) {
        $success = 'Settings updated successfully!';
        $settings = $newSettings;
        
        // Log activity
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("INSERT INTO activity_logs (user_id, action, description) VALUES (?, ?, ?)");
        $stmt->execute([$currentUser['id'], 'settings_updated', 'User updated system settings']);
    } else {
        $error = 'Failed to update settings.';
    }
}

$pageTitle = 'Settings';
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
                        <h1 class="page-title">Settings</h1>
                        <p class="page-subtitle">Configure your application settings</p>
                        <div class="breadcrumb">
                            <span class="breadcrumb-item">🏠 Home</span>
                            <span class="breadcrumb-item">→</span>
                            <span class="breadcrumb-item">Settings</span>
                        </div>
                    </div>
                </div>
                
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>
                
                <?php if (!$auth->hasPermission('manage_settings')): ?>
                    <div class="alert alert-warning">
                        ⚠️ You do not have permission to modify settings. You can only view them.
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                        <!-- General Settings -->
                        <div class="card">
                            <div class="card-header">
                                <h2 class="card-title">General Settings</h2>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label class="form-label">Site Name</label>
                                    <input type="text" name="site_name" class="form-control" 
                                           value="<?php echo htmlspecialchars($settings['site_name'], ENT_QUOTES, 'UTF-8'); ?>"
                                           <?php echo !$auth->hasPermission('manage_settings') ? 'disabled' : ''; ?>>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Site Description</label>
                                    <textarea name="site_description" class="form-control"
                                              <?php echo !$auth->hasPermission('manage_settings') ? 'disabled' : ''; ?>><?php echo htmlspecialchars($settings['site_description'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Contact Email</label>
                                    <input type="email" name="site_email" class="form-control" 
                                           value="<?php echo htmlspecialchars($settings['site_email'], ENT_QUOTES, 'UTF-8'); ?>"
                                           <?php echo !$auth->hasPermission('manage_settings') ? 'disabled' : ''; ?>>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Timezone</label>
                                    <select name="timezone" class="form-control"
                                            <?php echo !$auth->hasPermission('manage_settings') ? 'disabled' : ''; ?>>
                                        <option value="UTC" <?php echo $settings['timezone'] === 'UTC' ? 'selected' : ''; ?>>UTC</option>
                                        <option value="America/New_York" <?php echo $settings['timezone'] === 'America/New_York' ? 'selected' : ''; ?>>America/New York</option>
                                        <option value="America/Chicago" <?php echo $settings['timezone'] === 'America/Chicago' ? 'selected' : ''; ?>>America/Chicago</option>
                                        <option value="America/Los_Angeles" <?php echo $settings['timezone'] === 'America/Los_Angeles' ? 'selected' : ''; ?>>America/Los Angeles</option>
                                        <option value="Europe/London" <?php echo $settings['timezone'] === 'Europe/London' ? 'selected' : ''; ?>>Europe/London</option>
                                        <option value="Europe/Paris" <?php echo $settings['timezone'] === 'Europe/Paris' ? 'selected' : ''; ?>>Europe/Paris</option>
                                        <option value="Asia/Tokyo" <?php echo $settings['timezone'] === 'Asia/Tokyo' ? 'selected' : ''; ?>>Asia/Tokyo</option>
                                        <option value="Asia/Dubai" <?php echo $settings['timezone'] === 'Asia/Dubai' ? 'selected' : ''; ?>>Asia/Dubai</option>
                                        <option value="Asia/Karachi" <?php echo $settings['timezone'] === 'Asia/Karachi' ? 'selected' : ''; ?>>Asia/Karachi</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Display Settings -->
                        <div class="card">
                            <div class="card-header">
                                <h2 class="card-title">Display Settings</h2>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label class="form-label">Items Per Page</label>
                                    <input type="number" name="items_per_page" class="form-control" 
                                           value="<?php echo $settings['items_per_page']; ?>" 
                                           min="5" max="100"
                                           <?php echo !$auth->hasPermission('manage_settings') ? 'disabled' : ''; ?>>
                                    <small style="color: var(--text-muted); font-size: 12px;">Number of items to display per page</small>
                                </div>
                                
                                <div style="background: var(--background); padding: 20px; border-radius: 10px;">
                                    <strong style="display: block; margin-bottom: 16px; color: var(--text-primary);">Feature Toggles</strong>
                                    
                                    <div class="form-group">
                                        <div class="form-check">
                                            <input type="checkbox" name="maintenance_mode" id="maintenance_mode" class="form-check-input" 
                                                   <?php echo $settings['maintenance_mode'] ? 'checked' : ''; ?>
                                                   <?php echo !$auth->hasPermission('manage_settings') ? 'disabled' : ''; ?>>
                                            <label for="maintenance_mode" class="form-label" style="margin-bottom: 0; cursor: pointer;">
                                                <strong>Maintenance Mode</strong><br>
                                                <small style="color: var(--text-muted);">Disable public access to the site</small>
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <div class="form-check">
                                            <input type="checkbox" name="allow_registration" id="allow_registration" class="form-check-input" 
                                                   <?php echo $settings['allow_registration'] ? 'checked' : ''; ?>
                                                   <?php echo !$auth->hasPermission('manage_settings') ? 'disabled' : ''; ?>>
                                            <label for="allow_registration" class="form-label" style="margin-bottom: 0; cursor: pointer;">
                                                <strong>Allow Registration</strong><br>
                                                <small style="color: var(--text-muted);">Enable public user registration</small>
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <div class="form-check">
                                            <input type="checkbox" name="enable_comments" id="enable_comments" class="form-check-input" 
                                                   <?php echo $settings['enable_comments'] ? 'checked' : ''; ?>
                                                   <?php echo !$auth->hasPermission('manage_settings') ? 'disabled' : ''; ?>>
                                            <label for="enable_comments" class="form-label" style="margin-bottom: 0; cursor: pointer;">
                                                <strong>Enable Comments</strong><br>
                                                <small style="color: var(--text-muted);">Allow comments on works</small>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- System Information -->
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">System Information</h2>
                        </div>
                        <div class="card-body">
                            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px;">
                                <div style="text-align: center; padding: 20px; background: var(--background); border-radius: 10px;">
                                    <div style="font-size: 32px; font-weight: 700; color: var(--primary); margin-bottom: 8px;">
                                        <?php echo phpversion(); ?>
                                    </div>
                                    <div style="color: var(--text-muted); font-size: 13px;">PHP Version</div>
                                </div>
                                
                                <div style="text-align: center; padding: 20px; background: var(--background); border-radius: 10px;">
                                    <div style="font-size: 32px; font-weight: 700; color: var(--success); margin-bottom: 8px;">
                                        <?php 
                                        try {
                                            $db = Database::getInstance()->getConnection();
                                            echo $db->query('SELECT VERSION()')->fetchColumn();
                                        } catch (Exception $e) {
                                            echo 'N/A';
                                        }
                                        ?>
                                    </div>
                                    <div style="color: var(--text-muted); font-size: 13px;">MySQL Version</div>
                                </div>
                                
                                <div style="text-align: center; padding: 20px; background: var(--background); border-radius: 10px;">
                                    <div style="font-size: 32px; font-weight: 700; color: var(--warning); margin-bottom: 8px;">
                                        <?php echo round(memory_get_usage() / 1024 / 1024, 2); ?> MB
                                    </div>
                                    <div style="color: var(--text-muted); font-size: 13px;">Memory Usage</div>
                                </div>
                                
                                <div style="text-align: center; padding: 20px; background: var(--background); border-radius: 10px;">
                                    <div style="font-size: 32px; font-weight: 700; color: var(--info); margin-bottom: 8px;">
                                        <?php echo PHP_OS; ?>
                                    </div>
                                    <div style="color: var(--text-muted); font-size: 13px;">Server OS</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <?php if ($auth->hasPermission('manage_settings')): ?>
                        <div style="display: flex; gap: 12px; margin-top: 24px;">
                            <button type="submit" name="update_settings" class="btn btn-success">
                                <span>💾</span>
                                <span>Save Settings</span>
                            </button>
                            <button type="button" class="btn btn-secondary" onclick="window.location.reload()">
                                <span>↻</span>
                                <span>Reset</span>
                            </button>
                        </div>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
    
    <script src="assets/js/admin.js"></script>
    <script>
        // Warning for maintenance mode
        document.getElementById('maintenance_mode')?.addEventListener('change', function(e) {
            if (e.target.checked) {
                if (!confirm('Are you sure you want to enable maintenance mode? This will disable public access to the site.')) {
                    e.target.checked = false;
                }
            }
        });
    </script>
</body>
</html>
