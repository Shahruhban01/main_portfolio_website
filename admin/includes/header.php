<header class="header">
    <div class="header-left">
        <button class="hamburger-btn" id="hamburger-btn">
            <span>☰</span>
        </button>
        
        <div class="search-box">
            <span class="search-icon">🔍</span>
            <input type="text" class="search-input" placeholder="Search...">
        </div>
    </div>
    
    <div class="header-right">
        <button class="theme-toggle" id="theme-toggle">
            <span class="moon-icon">🌙</span>
            <span class="sun-icon">☀️</span>
        </button>
        
        <button class="header-btn">
            <span>🔔</span>
            <span class="notification-badge"></span>
        </button>
        
        <button class="header-btn">
            <span>✉️</span>
        </button>
        
        <div class="user-menu" onclick="toggleUserMenu()">
            <div class="user-avatar">
                <?php echo strtoupper(substr($currentUser['first_name'] ?? $currentUser['username'], 0, 1)); ?>
            </div>
            <div class="user-info">
                <div class="user-name">
                    <?php echo htmlspecialchars($currentUser['first_name'] ?? $currentUser['username'], ENT_QUOTES, 'UTF-8'); ?>
                </div>
                <div class="user-role">Administrator</div>
            </div>
            <span>▾</span>
        </div>
        
        <!-- User dropdown menu (hidden by default) -->
        <div class="user-dropdown" id="user-dropdown" style="display: none; position: absolute; right: 20px; top: 60px; background: var(--surface); border: 1px solid var(--border); border-radius: 12px; padding: 8px; box-shadow: var(--shadow-lg); min-width: 200px; z-index: 1000;">
            <a href="profile.php" style="display: flex; align-items: center; gap: 12px; padding: 10px 12px; border-radius: 8px; color: var(--text-primary); transition: var(--transition);">
                <span>👤</span>
                <span>Profile</span>
            </a>
            <a href="settings.php" style="display: flex; align-items: center; gap: 12px; padding: 10px 12px; border-radius: 8px; color: var(--text-primary); transition: var(--transition);">
                <span>⚙️</span>
                <span>Settings</span>
            </a>
            <hr style="margin: 8px 0; border: none; border-top: 1px solid var(--border);">
            <a href="logout.php" style="display: flex; align-items: center; gap: 12px; padding: 10px 12px; border-radius: 8px; color: var(--danger); transition: var(--transition);">
                <span>🚪</span>
                <span>Logout</span>
            </a>
        </div>
    </div>
</header>
