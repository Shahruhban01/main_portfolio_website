<?php
require_once '../classes/Blog.php';

$blog = new Blog();

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 10;

// Filters
$categorySlug = $_GET['category'] ?? null;
$tagSlug = $_GET['tag'] ?? null;
$search = $_GET['s'] ?? null;

// Get posts
if ($search) {
    $posts = $blog->searchPosts($search, $page, $perPage);
    $totalPosts = count($posts); // Simplified for search
} else {
    $posts = $blog->getPosts($page, $perPage, $categorySlug, $tagSlug);
    $totalPosts = $blog->getTotalPosts($categorySlug, $tagSlug);
}

$totalPages = ceil($totalPosts / $perPage);

// Get sidebar data
$categories = $blog->getCategories();
$popularTags = $blog->getPopularTags();
$recentPosts = $blog->getRecentPosts();
$featuredPosts = $blog->getFeaturedPosts();

$pageTitle = 'Blog';
if ($categorySlug) {
    $pageTitle = 'Category: ' . ucfirst(str_replace('-', ' ', $categorySlug));
} elseif ($tagSlug) {
    $pageTitle = 'Tag: ' . ucfirst(str_replace('-', ' ', $tagSlug));
} elseif ($search) {
    $pageTitle = 'Search Results for: ' . htmlspecialchars($search);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - Portfolio</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background: #f8f9fa;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Header */
        .blog-header {
            background: #fff;
            border-bottom: 1px solid #e1e8ed;
            padding: 60px 0 40px;
            margin-bottom: 40px;
        }
        
        .blog-title {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 12px;
            color: #1a202c;
        }
        
        .blog-subtitle {
            font-size: 18px;
            color: #718096;
            margin-bottom: 24px;
        }
        
        .blog-nav {
            display: flex;
            gap: 24px;
            flex-wrap: wrap;
        }
        
        .blog-nav a {
            color: #4a5568;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }
        
        .blog-nav a:hover,
        .blog-nav a.active {
            color: #3182ce;
        }
        
        /* Search Bar */
        .search-bar {
            max-width: 600px;
            margin: 24px 0;
        }
        
        .search-form {
            display: flex;
            gap: 12px;
        }
        
        .search-input {
            flex: 1;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 16px;
        }
        
        .search-input:focus {
            outline: none;
            border-color: #3182ce;
        }
        
        .search-btn {
            padding: 12px 24px;
            background: #3182ce;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }
        
        /* Layout */
        .blog-layout {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 40px;
            margin-bottom: 60px;
        }
        
        /* Featured Posts */
        .featured-section {
            margin-bottom: 48px;
        }
        
        .section-title {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 24px;
            color: #1a202c;
        }
        
        .featured-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
        }
        
        /* Post Card */
        .post-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .post-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        }
        
        .post-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .post-content {
            padding: 24px;
        }
        
        .post-meta {
            display: flex;
            gap: 12px;
            margin-bottom: 12px;
            font-size: 14px;
            color: #718096;
        }
        
        .post-category {
            color: #3182ce;
            text-decoration: none;
            font-weight: 600;
        }
        
        .post-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 12px;
            line-height: 1.3;
        }
        
        .post-title a {
            color: #1a202c;
            text-decoration: none;
        }
        
        .post-title a:hover {
            color: #3182ce;
        }
        
        .post-excerpt {
            color: #4a5568;
            margin-bottom: 16px;
            line-height: 1.6;
        }
        
        .post-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 16px;
            border-top: 1px solid #e2e8f0;
        }
        
        .post-author {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #4a5568;
        }
        
        .post-stats {
            font-size: 14px;
            color: #718096;
        }
        
        /* Sidebar */
        .sidebar-widget {
            background: #fff;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .widget-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 16px;
            color: #1a202c;
        }
        
        .category-list,
        .recent-posts {
            list-style: none;
        }
        
        .category-list li,
        .recent-posts li {
            padding: 8px 0;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .category-list li:last-child,
        .recent-posts li:last-child {
            border-bottom: none;
        }
        
        .category-list a,
        .recent-posts a {
            color: #4a5568;
            text-decoration: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .category-list a:hover,
        .recent-posts a:hover {
            color: #3182ce;
        }
        
        .post-count {
            background: #edf2f7;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        
        /* Tags */
        .tag-cloud {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        
        .tag {
            display: inline-block;
            padding: 6px 12px;
            background: #edf2f7;
            color: #4a5568;
            text-decoration: none;
            border-radius: 16px;
            font-size: 14px;
            transition: all 0.2s;
        }
        
        .tag:hover {
            background: #3182ce;
            color: white;
        }
        
        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 48px;
        }
        
        .page-link {
            padding: 8px 16px;
            background: #fff;
            color: #4a5568;
            text-decoration: none;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            transition: all 0.2s;
        }
        
        .page-link:hover,
        .page-link.active {
            background: #3182ce;
            color: white;
            border-color: #3182ce;
        }
        
        .page-link.disabled {
            opacity: 0.5;
            pointer-events: none;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .blog-layout {
                grid-template-columns: 1fr;
            }
            
            .blog-title {
                font-size: 32px;
            }
            
            .featured-grid {
                grid-template-columns: 1fr;
            }
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: #fff;
            border-radius: 12px;
        }
        
        .empty-state-icon {
            font-size: 64px;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="blog-header">
        <div class="container">
            <h1 class="blog-title"><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></h1>
            <p class="blog-subtitle">
                I believe that an effective way to learn something is by teaching others.
                I share everything I know about my field.
            </p>
            
            <!-- Search -->
            <div class="search-bar">
                <form class="search-form" action="" method="GET">
                    <input type="text" name="s" class="search-input" placeholder="Search articles..." 
                           value="<?php echo htmlspecialchars($search ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    <button type="submit" class="search-btn">Search</button>
                </form>
            </div>
            
            <!-- Navigation -->
            <nav class="blog-nav">
                <a href="/blog/" class="<?php echo !$categorySlug && !$tagSlug ? 'active' : ''; ?>">All Posts</a>
                <?php foreach (array_slice($categories, 0, 5) as $cat): ?>
                    <a href="/blog/?category=<?php echo $cat['slug']; ?>" 
                       class="<?php echo $categorySlug === $cat['slug'] ? 'active' : ''; ?>">
                        <?php echo htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>
    </div>
    
    <div class="container">
        <!-- Featured Posts -->
        <?php if (!$categorySlug && !$tagSlug && !$search && $page === 1 && !empty($featuredPosts)): ?>
            <div class="featured-section">
                <h2 class="section-title">✨ Featured Posts</h2>
                <div class="featured-grid">
                    <?php foreach ($featuredPosts as $post): ?>
                        <div class="post-card">
                            <?php if ($post['featured_image']): ?>
                                <img src="<?php echo htmlspecialchars($post['featured_image'], ENT_QUOTES, 'UTF-8'); ?>" 
                                     alt="<?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?>" 
                                     class="post-image">
                            <?php else: ?>
                                <div class="post-image"></div>
                            <?php endif; ?>
                            
                            <div class="post-content">
                                <div class="post-meta">
                                    <?php if ($post['category_name']): ?>
                                        <a href="/blog/?category=<?php echo $post['category_slug']; ?>" class="post-category">
                                            <?php echo htmlspecialchars($post['category_name'], ENT_QUOTES, 'UTF-8'); ?>
                                        </a>
                                    <?php endif; ?>
                                    <span>•</span>
                                    <span><?php echo date('M j, Y', strtotime($post['published_at'])); ?></span>
                                </div>
                                
                                <h3 class="post-title">
                                    <a href="/blog/<?php echo $post['slug']; ?>">
                                        <?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?>
                                    </a>
                                </h3>
                                
                                <?php if ($post['excerpt']): ?>
                                    <p class="post-excerpt">
                                        <?php echo htmlspecialchars(substr($post['excerpt'], 0, 150), ENT_QUOTES, 'UTF-8'); ?>...
                                    </p>
                                <?php endif; ?>
                                
                                <div class="post-footer">
                                    <div class="post-author">
                                        By <?php echo htmlspecialchars($post['author_username'], ENT_QUOTES, 'UTF-8'); ?>
                                    </div>
                                    <div class="post-stats">
                                        <?php echo Blog::calculateReadingTime($post['content']); ?> min read
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Main Content -->
        <div class="blog-layout">
            <!-- Posts -->
            <div class="posts-container">
                <h2 class="section-title">Latest Articles</h2>
                
                <?php if (!empty($posts)): ?>
                    <?php foreach ($posts as $post): ?>
                        <div class="post-card" style="margin-bottom: 24px;">
                            <div class="post-content">
                                <div class="post-meta">
                                    <?php if ($post['category_name']): ?>
                                        <a href="/blog/?category=<?php echo $post['category_slug']; ?>" class="post-category">
                                            <?php echo htmlspecialchars($post['category_name'], ENT_QUOTES, 'UTF-8'); ?>
                                        </a>
                                    <?php endif; ?>
                                    <span>•</span>
                                    <span><?php echo date('F j, Y', strtotime($post['published_at'])); ?></span>
                                    <span>•</span>
                                    <span><?php echo Blog::calculateReadingTime($post['content']); ?> min read</span>
                                </div>
                                
                                <h3 class="post-title">
                                    <a href="/blog/<?php echo $post['slug']; ?>">
                                        <?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?>
                                    </a>
                                </h3>
                                
                                <?php if ($post['excerpt']): ?>
                                    <p class="post-excerpt">
                                        <?php echo htmlspecialchars($post['excerpt'], ENT_QUOTES, 'UTF-8'); ?>
                                    </p>
                                <?php endif; ?>
                                
                                <div class="post-footer">
                                    <div class="post-author">
                                        By <?php echo htmlspecialchars($post['author_username'], ENT_QUOTES, 'UTF-8'); ?>
                                    </div>
                                    <div class="post-stats">
                                        👁️ <?php echo number_format($post['view_count']); ?> views
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                        <div class="pagination">
                            <?php if ($page > 1): ?>
                                <a href="?page=<?php echo $page - 1; ?><?php echo $categorySlug ? '&category=' . $categorySlug : ''; ?><?php echo $tagSlug ? '&tag=' . $tagSlug : ''; ?>" 
                                   class="page-link">← Previous</a>
                            <?php endif; ?>
                            
                            <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                                <a href="?page=<?php echo $i; ?><?php echo $categorySlug ? '&category=' . $categorySlug : ''; ?><?php echo $tagSlug ? '&tag=' . $tagSlug : ''; ?>" 
                                   class="page-link <?php echo $i === $page ? 'active' : ''; ?>">
                                    <?php echo $i; ?>
                                </a>
                            <?php endfor; ?>
                            
                            <?php if ($page < $totalPages): ?>
                                <a href="?page=<?php echo $page + 1; ?><?php echo $categorySlug ? '&category=' . $categorySlug : ''; ?><?php echo $tagSlug ? '&tag=' . $tagSlug : ''; ?>" 
                                   class="page-link">Next →</a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-state-icon">📝</div>
                        <h3>No Posts Found</h3>
                        <p>There are no posts matching your criteria.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Sidebar -->
            <aside class="sidebar">
                <!-- Categories -->
                <div class="sidebar-widget">
                    <h3 class="widget-title">Categories</h3>
                    <ul class="category-list">
                        <?php foreach ($categories as $cat): ?>
                            <li>
                                <a href="/blog/?category=<?php echo $cat['slug']; ?>">
                                    <span><?php echo htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    <span class="post-count"><?php echo $cat['post_count']; ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <!-- Popular Tags -->
                <?php if (!empty($popularTags)): ?>
                    <div class="sidebar-widget">
                        <h3 class="widget-title">Popular Tags</h3>
                        <div class="tag-cloud">
                            <?php foreach ($popularTags as $tag): ?>
                                <a href="/blog/?tag=<?php echo $tag['slug']; ?>" class="tag">
                                    <?php echo htmlspecialchars($tag['name'], ENT_QUOTES, 'UTF-8'); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- Recent Posts -->
                <?php if (!empty($recentPosts)): ?>
                    <div class="sidebar-widget">
                        <h3 class="widget-title">Recent Posts</h3>
                        <ul class="recent-posts">
                            <?php foreach ($recentPosts as $recent): ?>
                                <li>
                                    <a href="/blog/<?php echo $recent['slug']; ?>">
                                        <?php echo htmlspecialchars($recent['title'], ENT_QUOTES, 'UTF-8'); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </aside>
        </div>
    </div>
</body>
</html>
