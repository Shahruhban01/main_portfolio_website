<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <div class="logo-icon">🚀</div>
            <span class="logo-text">Portfolio</span>
        </div>
    </div>
    
    <nav class="sidebar-nav">
        <div class="nav-section">
            <div class="nav-section-title">Main</div>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="index.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : ''; ?>">
                        <span class="nav-icon">📊</span>
                        <span class="nav-text">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="works.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'works.php' ? 'active' : ''; ?>">
                        <span class="nav-icon">📁</span>
                        <span class="nav-text">Works</span>
                        <span class="nav-badge"><?php echo $totalWorks ?? 0; ?></span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="analytics.php" class="nav-link">
                        <span class="nav-icon">📈</span>
                        <span class="nav-text">Analytics</span>
                    </a>
                </li>
            </ul>
        </div>
        <div class="nav-section">
    <div class="nav-section-title">Content</div>
    <ul class="nav-menu">
        <li class="nav-item">
            <a href="works.php" class="nav-link">
                <span class="nav-icon">📁</span>
                <span class="nav-text">Works</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="skills.php" class="nav-link">
                <span class="nav-icon">⚡</span>
                <span class="nav-text">Skills</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="blog_posts.php" class="nav-link">
                <span class="nav-icon">📝</span>
                <span class="nav-text">Blog Posts</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="blog_categories.php" class="nav-link">
                <span class="nav-icon">🏷️</span>
                <span class="nav-text">Categories</span>
            </a>
        </li>
    </ul>
</div>

        
        <?php if ($auth->hasPermission('manage_users')): ?>
        <div class="nav-section">
            <div class="nav-section-title">Management</div>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="users.php" class="nav-link">
                        <span class="nav-icon">👥</span>
                        <span class="nav-text">Users</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="roles.php" class="nav-link">
                        <span class="nav-icon">🔐</span>
                        <span class="nav-text">Roles & Permissions</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="activity.php" class="nav-link">
                        <span class="nav-icon">📝</span>
                        <span class="nav-text">Activity Logs</span>
                    </a>
                </li>
            </ul>
        </div>
        <?php endif; ?>
        
        <div class="nav-section">
            <div class="nav-section-title">Settings</div>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="profile.php" class="nav-link">
                        <span class="nav-icon">⚙️</span>
                        <span class="nav-text">Profile</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="settings.php" class="nav-link">
                        <span class="nav-icon">🔧</span>
                        <span class="nav-text">Settings</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>
</aside>
