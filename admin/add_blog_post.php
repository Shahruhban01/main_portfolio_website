<?php
require_once 'includes/auth_middleware.php';

requirePermission('manage_works'); // Or 'manage_blog'

$error = '';

try {
    $db = Database::getInstance()->getConnection();
    
    // Get categories
    $stmt = $db->query("SELECT * FROM blog_categories ORDER BY name");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get all tags
    $stmt = $db->query("SELECT * FROM blog_tags ORDER BY name");
    $allTags = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    error_log("Add blog post error: " . $e->getMessage());
    $categories = [];
    $allTags = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $excerpt = trim($_POST['excerpt'] ?? '');
    $content = $_POST['content'] ?? '';
    $categoryId = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    $status = $_POST['status'] ?? 'draft';
    $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
    $featuredImage = trim($_POST['featured_image'] ?? '');
    $selectedTags = $_POST['tags'] ?? [];
    
    // SEO fields
    $metaTitle = trim($_POST['meta_title'] ?? '');
    $metaDescription = trim($_POST['meta_description'] ?? '');
    $metaKeywords = trim($_POST['meta_keywords'] ?? '');
    
    // Generate slug if empty
    if (empty($slug)) {
        require_once '../classes/Blog.php';
        $slug = Blog::generateSlug($title);
    }
    
    // Set published date for published posts
// Set published date for published posts
$publishedAt = null;
if ($status === 'published') {
    // Use database's NOW() to avoid timezone issues
    $publishedAt = 'CURRENT_TIMESTAMP';
}

    
    if (empty($title) || empty($content)) {
        $error = 'Title and content are required.';
    } else {
        try {
            // Check slug uniqueness
            $stmt = $db->prepare("SELECT id FROM blog_posts WHERE slug = ?");
            $stmt->execute([$slug]);
            
            if ($stmt->fetch()) {
                $error = 'Slug already exists. Please use a different one.';
            } else {
                // Insert post
  // Build query dynamically based on status
if ($status === 'published') {
    $query = "INSERT INTO blog_posts 
              (title, slug, excerpt, content, featured_image, author_id, category_id, 
               status, is_featured, published_at, meta_title, meta_description, meta_keywords)
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?, ?, ?)";
    
    $stmt = $db->prepare($query);
    $stmt->execute([
        $title, $slug, $excerpt, $content, $featuredImage, $currentUser['id'],
        $categoryId, $status, $isFeatured,
        $metaTitle, $metaDescription, $metaKeywords
    ]);
} else {
    $query = "INSERT INTO blog_posts 
              (title, slug, excerpt, content, featured_image, author_id, category_id, 
               status, is_featured, published_at, meta_title, meta_description, meta_keywords)
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NULL, ?, ?, ?)";
    
    $stmt = $db->prepare($query);
    $stmt->execute([
        $title, $slug, $excerpt, $content, $featuredImage, $currentUser['id'],
        $categoryId, $status, $isFeatured,
        $metaTitle, $metaDescription, $metaKeywords
    ]);
}

                
                $postId = $db->lastInsertId();
                
                // Assign tags
                if (!empty($selectedTags)) {
                    $stmt = $db->prepare("INSERT INTO blog_post_tags (post_id, tag_id) VALUES (?, ?)");
                    foreach ($selectedTags as $tagId) {
                        $stmt->execute([$postId, $tagId]);
                    }
                }
                
                // Log activity
                $stmt = $db->prepare("INSERT INTO activity_logs (user_id, action, description) VALUES (?, ?, ?)");
                $stmt->execute([$currentUser['id'], 'blog_post_created', "Created blog post: $title"]);
                
                $_SESSION['message'] = 'Blog post created successfully!';
                $_SESSION['message_type'] = 'success';
                header('Location: blog_posts.php');
                exit;
            }
        } catch (Exception $e) {
            error_log("Blog post creation error: " . $e->getMessage());
            $error = 'Failed to create blog post. Please try again.';
        }
    }
}

$pageTitle = 'Add Blog Post';
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - Admin Panel</title>
    <link rel="stylesheet" href="assets/css/admin-style.css">
    
    <!-- TinyMCE -->
    <!-- 41k44nnfzymopc2uj4hfmd2rw6j3w2n5iv3zx1lj4fgm3bxs - API Key -->
    <script src="https://cdn.tiny.cloud/1/41k44nnfzymopc2uj4hfmd2rw6j3w2n5iv3zx1lj4fgm3bxs/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: '#content',
            height: 500,
            menubar: true,
            plugins: [
                'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                'insertdatetime', 'media', 'table', 'help', 'wordcount', 'codesample'
            ],
            toolbar: 'undo redo | blocks | bold italic underline strikethrough | ' +
                     'alignleft aligncenter alignright alignjustify | ' +
                     'bullist numlist outdent indent | link image media | ' +
                     'forecolor backcolor | codesample code | removeformat | help',
            content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; font-size: 16px; line-height: 1.6; }',
            image_advtab: true,
            codesample_languages: [
                { text: 'HTML/XML', value: 'markup' },
                { text: 'JavaScript', value: 'javascript' },
                { text: 'CSS', value: 'css' },
                { text: 'PHP', value: 'php' },
                { text: 'Python', value: 'python' },
                { text: 'Java', value: 'java' },
                { text: 'SQL', value: 'sql' }
            ]
        });
    </script>
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'includes/sidebar.php'; ?>
        
        <div class="main-content">
            <?php include 'includes/header.php'; ?>
            
            <div class="content">
                <div class="page-header">
                    <div>
                        <h1 class="page-title">Add Blog Post</h1>
                        <p class="page-subtitle">Create a new blog article</p>
                        <div class="breadcrumb">
                            <span class="breadcrumb-item">🏠 Home</span>
                            <span class="breadcrumb-item">→</span>
                            <span class="breadcrumb-item"><a href="blog_posts.php">Blog</a></span>
                            <span class="breadcrumb-item">→</span>
                            <span class="breadcrumb-item">Add New</span>
                        </div>
                    </div>
                </div>
                
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" id="blogPostForm">
                    <div style="display: grid; grid-template-columns: 1fr 350px; gap: 24px;">
                        <!-- Main Content -->
                        <div>
                            <!-- Title -->
                            <div class="card">
                                <div class="card-body">
                                    <div class="form-group">
                                        <input type="text" name="title" id="title" class="form-control" 
                                               placeholder="Post Title" required
                                               style="font-size: 28px; font-weight: 600; border: none; padding: 0; margin-bottom: 16px;"
                                               value="<?php echo isset($title) ? htmlspecialchars($title, ENT_QUOTES, 'UTF-8') : ''; ?>">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="form-label">Permalink</label>
                                        <div style="display: flex; align-items: center; gap: 8px; background: var(--background); padding: 12px; border-radius: 8px;">
                                            <span style="color: var(--text-muted);">/blog/</span>
                                            <input type="text" name="slug" id="slug" class="form-control" 
                                                   placeholder="post-slug"
                                                   style="border: none; background: transparent; padding: 0;"
                                                   value="<?php echo isset($slug) ? htmlspecialchars($slug, ENT_QUOTES, 'UTF-8') : ''; ?>">
                                        </div>
                                        <small style="color: var(--text-muted); font-size: 12px;">Leave blank to auto-generate from title</small>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Content Editor -->
                            <div class="card">
                                <div class="card-header">
                                    <h2 class="card-title">Content</h2>
                                </div>
                                <div class="card-body">
                                    <textarea name="content" id="content"><?php echo isset($content) ? htmlspecialchars($content, ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                </div>
                            </div>
                            
                            <!-- Excerpt -->
                            <div class="card">
                                <div class="card-header">
                                    <h2 class="card-title">Excerpt</h2>
                                </div>
                                <div class="card-body">
                                    <textarea name="excerpt" class="form-control" rows="4" 
                                              placeholder="Brief summary of the post..."><?php echo isset($excerpt) ? htmlspecialchars($excerpt, ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                </div>
                            </div>
                            
                            <!-- SEO Settings -->
                            <div class="card">
                                <div class="card-header">
                                    <h2 class="card-title">SEO Settings</h2>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label class="form-label">Meta Title</label>
                                        <input type="text" name="meta_title" class="form-control" 
                                               placeholder="SEO title (leave blank to use post title)"
                                               value="<?php echo isset($metaTitle) ? htmlspecialchars($metaTitle, ENT_QUOTES, 'UTF-8') : ''; ?>">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="form-label">Meta Description</label>
                                        <textarea name="meta_description" class="form-control" rows="3"
                                                  placeholder="SEO description for search engines"><?php echo isset($metaDescription) ? htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="form-label">Meta Keywords</label>
                                        <input type="text" name="meta_keywords" class="form-control" 
                                               placeholder="keyword1, keyword2, keyword3"
                                               value="<?php echo isset($metaKeywords) ? htmlspecialchars($metaKeywords, ENT_QUOTES, 'UTF-8') : ''; ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Sidebar -->
                        <div>
                            <!-- Publish -->
                            <div class="card">
                                <div class="card-header">
                                    <h2 class="card-title">Publish</h2>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-control">
                                            <option value="draft" <?php echo (isset($status) && $status === 'draft') ? 'selected' : ''; ?>>Draft</option>
                                            <option value="published" <?php echo (isset($status) && $status === 'published') ? 'selected' : ''; ?>>Published</option>
                                            <option value="scheduled" <?php echo (isset($status) && $status === 'scheduled') ? 'selected' : ''; ?>>Scheduled</option>
                                        </select>
                                    </div>
                                    
                                    <div class="form-group">
                                        <div class="form-check">
                                            <input type="checkbox" name="is_featured" id="is_featured" class="form-check-input">
                                            <label for="is_featured" class="form-label" style="margin-bottom: 0; cursor: pointer;">
                                                Featured Post
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <div style="display: flex; gap: 8px; margin-top: 20px;">
                                        <button type="submit" class="btn btn-primary w-100">
                                            <span>📝</span>
                                            <span>Publish</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Category -->
                            <div class="card">
                                <div class="card-header">
                                    <h2 class="card-title">Category</h2>
                                </div>
                                <div class="card-body">
                                    <select name="category_id" class="form-control">
                                        <option value="">Uncategorized</option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?php echo $cat['id']; ?>" 
                                                    <?php echo (isset($categoryId) && $categoryId === $cat['id']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8'); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <!-- Tags -->
                            <div class="card">
                                <div class="card-header">
                                    <h2 class="card-title">Tags</h2>
                                </div>
                                <div class="card-body">
                                    <div style="max-height: 200px; overflow-y: auto;">
                                        <?php foreach ($allTags as $tag): ?>
                                            <div class="form-group">
                                                <div class="form-check">
                                                    <input type="checkbox" name="tags[]" value="<?php echo $tag['id']; ?>" 
                                                           id="tag_<?php echo $tag['id']; ?>" class="form-check-input">
                                                    <label for="tag_<?php echo $tag['id']; ?>" class="form-label" style="margin-bottom: 0; cursor: pointer;">
                                                        <?php echo htmlspecialchars($tag['name'], ENT_QUOTES, 'UTF-8'); ?>
                                                    </label>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Featured Image -->
                            <div class="card">
                                <div class="card-header">
                                    <h2 class="card-title">Featured Image</h2>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <input type="text" name="featured_image" id="featured_image" class="form-control" 
                                               placeholder="Image URL"
                                               value="<?php echo isset($featuredImage) ? htmlspecialchars($featuredImage, ENT_QUOTES, 'UTF-8') : ''; ?>">
                                    </div>
                                    <div id="imagePreview" style="margin-top: 12px; display: none;">
                                        <img id="previewImg" src="" style="width: 100%; border-radius: 8px;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="assets/js/admin.js"></script>
    <script>
        // Auto-generate slug from title
        document.getElementById('title').addEventListener('input', function() {
            const title = this.value;
            const slug = title.toLowerCase()
                              .replace(/[^a-z0-9]+/g, '-')
                              .replace(/^-+|-+$/g, '');
            document.getElementById('slug').value = slug;
        });
        
        // Image preview
        document.getElementById('featured_image').addEventListener('input', function() {
            const url = this.value;
            const preview = document.getElementById('imagePreview');
            const img = document.getElementById('previewImg');
            
            if (url) {
                img.src = url;
                preview.style.display = 'block';
            } else {
                preview.style.display = 'none';
            }
        });
    </script>
</body>
</html>
