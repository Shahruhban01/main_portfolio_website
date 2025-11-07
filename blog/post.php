<?php
require_once '../classes/Blog.php';

// Get slug from URL (supports both methods)
$slug = '';

// Method 1: URL rewriting - /blog/post-slug
if (isset($_GET['slug'])) {
    $slug = $_GET['slug'];
}
// Method 2: Direct file access - /blog/post.php/post-slug
elseif (isset($_SERVER['PATH_INFO'])) {
    $slug = trim($_SERVER['PATH_INFO'], '/');
}
// Method 3: From request URI - /blog/post-slug
else {
    $uri = $_SERVER['REQUEST_URI'];
    $parts = explode('/blog/', $uri);
    if (isset($parts[1])) {
        $slug = trim(explode('?', $parts[1])[0], '/');
    }
}

if (empty($slug)) {
    header('Location: /blog/');
    exit;
}

$blog = new Blog();
$post = $blog->getPostBySlug($slug);

if (!$post) {
    echo "Post not found: " . htmlspecialchars($slug);
    echo "<br><a href='/blog/'>Back to Blog</a>";
    exit;
}

// Get related posts
$relatedPosts = $blog->getRelatedPosts($post['id'], $post['category_id']);

// Get recent posts for sidebar
$recentPosts = $blog->getRecentPosts();
$categories = $blog->getCategories();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($post['meta_title'] ?? $post['title'], ENT_QUOTES, 'UTF-8'); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($post['meta_description'] ?? $post['excerpt'], ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($post['meta_keywords'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
    
    <!-- Open Graph -->
    <meta property="og:title" content="<?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($post['excerpt'], ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($post['featured_image'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:type" content="article">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Georgia', serif;
            line-height: 1.8;
            color: #2d3748;
            background: #fff;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Header */
        .post-header {
            max-width: 800px;
            margin: 60px auto 40px;
            text-align: center;
        }
        
        .post-category {
            display: inline-block;
            padding: 6px 16px;
            background: #3182ce;
            color: white;
            text-decoration: none;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 20px;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        
        .post-title {
            font-size: 48px;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 24px;
            color: #1a202c;
        }
        
        .post-meta {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 16px;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 15px;
            color: #718096;
            margin-bottom: 32px;
        }
        
        .author-info {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .author-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
        
        .post-stats {
            display: flex;
            gap: 16px;
        }
        
        .featured-image {
            max-width: 900px;
            margin: 0 auto 60px;
            border-radius: 12px;
            overflow: hidden;
        }
        
        .featured-image img {
            width: 100%;
            height: auto;
            display: block;
        }
        
        /* Content */
        .post-content {
            max-width: 720px;
            margin: 0 auto;
            font-size: 20px;
            line-height: 1.8;
        }
        
        .post-content h2 {
            font-size: 32px;
            margin: 48px 0 24px;
            font-weight: 700;
            color: #1a202c;
        }
        
        .post-content h3 {
            font-size: 26px;
            margin: 40px 0 20px;
            font-weight: 600;
            color: #2d3748;
        }
        
        .post-content p {
            margin-bottom: 24px;
        }
        
        .post-content ul,
        .post-content ol {
            margin-bottom: 24px;
            padding-left: 32px;
        }
        
        .post-content li {
            margin-bottom: 12px;
        }
        
        .post-content a {
            color: #3182ce;
            text-decoration: none;
            border-bottom: 1px solid #3182ce;
        }
        
        .post-content a:hover {
            color: #2c5aa0;
        }
        
        .post-content blockquote {
            border-left: 4px solid #3182ce;
            padding-left: 24px;
            margin: 32px 0;
            font-style: italic;
            color: #4a5568;
        }
        
        .post-content code {
            background: #f7fafc;
            padding: 2px 6px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-size: 0.9em;
        }
        
        .post-content pre {
            background: #2d3748;
            color: #e2e8f0;
            padding: 24px;
            border-radius: 8px;
            overflow-x: auto;
            margin: 32px 0;
        }
        
        .post-content pre code {
            background: none;
            padding: 0;
            color: inherit;
        }
        
        /* Tags */
        .post-tags {
            max-width: 720px;
            margin: 60px auto 40px;
            padding-top: 40px;
            border-top: 1px solid #e2e8f0;
        }
        
        .tags-label {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 14px;
            font-weight: 600;
            color: #718096;
            margin-bottom: 16px;
        }
        
        .tag-list {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }
        
        .tag {
            padding: 8px 16px;
            background: #edf2f7;
            color: #4a5568;
            text-decoration: none;
            border-radius: 20px;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 14px;
            transition: all 0.2s;
        }
        
        .tag:hover {
            background: #3182ce;
            color: white;
        }
        
        /* Author Box */
        .author-box {
            max-width: 720px;
            margin: 60px auto;
            padding: 32px;
            background: #f7fafc;
            border-radius: 12px;
        }
        
        .author-box-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .author-box-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 32px;
            font-weight: 700;
        }
        
        .author-box-info h3 {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 24px;
            margin-bottom: 4px;
        }
        
        .author-box-info p {
            color: #718096;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 14px;
        }
        
        .author-box-bio {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: #4a5568;
        }
        
        /* Related Posts */
        .related-posts {
            max-width: 1200px;
            margin: 80px auto 60px;
        }
        
        .section-title {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 28px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 40px;
        }
        
        .related-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 32px;
        }
        
        .related-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 24px;
            transition: all 0.2s;
        }
        
        .related-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        }
        
        .related-card h3 {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 20px;
            margin-bottom: 12px;
        }
        
        .related-card h3 a {
            color: #1a202c;
            text-decoration: none;
        }
        
        .related-card h3 a:hover {
            color: #3182ce;
        }
        
        .related-meta {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 14px;
            color: #718096;
        }
        
        /* Back Button */
        .back-link {
            max-width: 720px;
            margin: 40px auto 20px;
        }
        
        .back-link a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background: #f7fafc;
            color: #4a5568;
            text-decoration: none;
            border-radius: 8px;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-weight: 500;
            transition: all 0.2s;
        }
        
        .back-link a:hover {
            background: #edf2f7;
            color: #2d3748;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .post-title {
                font-size: 32px;
            }
            
            .post-content {
                font-size: 18px;
            }
            
            .post-content h2 {
                font-size: 26px;
            }
            
            .post-content h3 {
                font-size: 22px;
            }
            
            .related-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Back Link -->
    <div class="back-link">
        <a href="/blog/">← Back to Blog</a>
    </div>
    
    <!-- Post Header -->
    <header class="post-header">
        <?php if ($post['category_name']): ?>
            <a href="/blog/?category=<?php echo $post['category_slug']; ?>" class="post-category">
                <?php echo htmlspecialchars($post['category_name'], ENT_QUOTES, 'UTF-8'); ?>
            </a>
        <?php endif; ?>
        
        <h1 class="post-title"><?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?></h1>
        
        <div class="post-meta">
            <div class="author-info">
                <div class="author-avatar">
                    <?php echo strtoupper(substr($post['author_username'], 0, 1)); ?>
                </div>
                <span><?php echo htmlspecialchars($post['first_name'] . ' ' . $post['last_name'], ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
            <span>•</span>
            <span><?php echo date('F j, Y', strtotime($post['published_at'])); ?></span>
            <span>•</span>
            <div class="post-stats">
                <span><?php echo Blog::calculateReadingTime($post['content']); ?> min read</span>
                <span>•</span>
                <span>👁️ <?php echo number_format($post['view_count']); ?></span>
            </div>
        </div>
    </header>
    
    <!-- Featured Image -->
    <?php if ($post['featured_image']): ?>
        <div class="featured-image">
            <img src="<?php echo htmlspecialchars($post['featured_image'], ENT_QUOTES, 'UTF-8'); ?>" 
                 alt="<?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?>">
        </div>
    <?php endif; ?>
    
    <!-- Post Content -->
    <article class="post-content">
        <?php echo $post['content']; ?>
    </article>
    
    <!-- Tags -->
    <?php if (!empty($post['tags'])): ?>
        <div class="post-tags">
            <div class="tags-label">TAGS</div>
            <div class="tag-list">
                <?php foreach ($post['tags'] as $tag): ?>
                    <a href="/blog/?tag=<?php echo $tag['slug']; ?>" class="tag">
                        <?php echo htmlspecialchars($tag['name'], ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Author Box -->
    <div class="author-box">
        <div class="author-box-header">
            <div class="author-box-avatar">
                <?php echo strtoupper(substr($post['author_username'], 0, 1)); ?>
            </div>
            <div class="author-box-info">
                <h3><?php echo htmlspecialchars($post['first_name'] . ' ' . $post['last_name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                <p>@<?php echo htmlspecialchars($post['author_username'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
        </div>
        <div class="author-box-bio">
            Software engineer and tech enthusiast passionate about sharing knowledge and helping others learn.
        </div>
    </div>
    
    <!-- Related Posts -->
    <?php if (!empty($relatedPosts)): ?>
        <div class="related-posts">
            <h2 class="section-title">Related Articles</h2>
            <div class="related-grid">
                <?php foreach ($relatedPosts as $related): ?>
                    <div class="related-card">
                        <h3>
                            <a href="/blog/<?php echo $related['slug']; ?>">
                                <?php echo htmlspecialchars($related['title'], ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        </h3>
                        <div class="related-meta">
                            <?php echo date('M j, Y', strtotime($related['published_at'])); ?> • 
                            <?php echo Blog::calculateReadingTime($related['content']); ?> min read
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</body>
</html>
