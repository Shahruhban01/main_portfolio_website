<?php
require_once __DIR__ . '/../config/Database.php';

class Blog {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Get published posts with pagination
     */
    public function getPosts($page = 1, $perPage = 10, $categorySlug = null, $tagSlug = null) {
        try {
            $offset = ($page - 1) * $perPage;
            
            $query = "SELECT bp.*, 
                             u.username as author_username, 
                             u.first_name, 
                             u.last_name,
                             bc.name as category_name,
                             bc.slug as category_slug,
                             (SELECT GROUP_CONCAT(bt.name) 
                              FROM blog_post_tags bpt 
                              JOIN blog_tags bt ON bpt.tag_id = bt.id 
                              WHERE bpt.post_id = bp.id) as tags
                      FROM blog_posts bp
                      LEFT JOIN users u ON bp.author_id = u.id
                      LEFT JOIN blog_categories bc ON bp.category_id = bc.id";
            
            $conditions = ["bp.status = 'published'", "bp.published_at <= NOW()"];
            $params = [];
            
            if ($categorySlug) {
                $conditions[] = "bc.slug = ?";
                $params[] = $categorySlug;
            }
            
            if ($tagSlug) {
                $query .= " JOIN blog_post_tags bpt ON bp.id = bpt.post_id
                           JOIN blog_tags bt ON bpt.tag_id = bt.id";
                $conditions[] = "bt.slug = ?";
                $params[] = $tagSlug;
            }
            
            $query .= " WHERE " . implode(" AND ", $conditions);
            $query .= " ORDER BY bp.published_at DESC LIMIT ? OFFSET ?";
            
            $params[] = $perPage;
            $params[] = $offset;
            
            $stmt = $this->db->prepare($query);
            $stmt->execute($params);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Error fetching posts: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get single post by slug
     */
    public function getPostBySlug($slug) {
        try {
            $query = "SELECT bp.*, 
                             u.username as author_username, 
                             u.first_name, 
                             u.last_name,
                             bc.name as category_name,
                             bc.slug as category_slug
                      FROM blog_posts bp
                      LEFT JOIN users u ON bp.author_id = u.id
                      LEFT JOIN blog_categories bc ON bp.category_id = bc.id
                      WHERE bp.slug = ? AND bp.status = 'published' AND bp.published_at <= NOW()
                      LIMIT 1";
            
            $stmt = $this->db->prepare($query);
            $stmt->execute([$slug]);
            $post = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($post) {
                // Get tags
                $stmt = $this->db->prepare("
                    SELECT bt.* FROM blog_tags bt
                    JOIN blog_post_tags bpt ON bt.id = bpt.tag_id
                    WHERE bpt.post_id = ?
                ");
                $stmt->execute([$post['id']]);
                $post['tags'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                // Increment view count
                $this->incrementViewCount($post['id']);
            }
            
            return $post;
            
        } catch (PDOException $e) {
            error_log("Error fetching post: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Get total post count
     */
    public function getTotalPosts($categorySlug = null, $tagSlug = null) {
        try {
            $query = "SELECT COUNT(DISTINCT bp.id) as count FROM blog_posts bp
                      LEFT JOIN blog_categories bc ON bp.category_id = bc.id";
            
            $conditions = ["bp.status = 'published'", "bp.published_at <= NOW()"];
            $params = [];
            
            if ($categorySlug) {
                $conditions[] = "bc.slug = ?";
                $params[] = $categorySlug;
            }
            
            if ($tagSlug) {
                $query .= " JOIN blog_post_tags bpt ON bp.id = bpt.post_id
                           JOIN blog_tags bt ON bpt.tag_id = bt.id";
                $conditions[] = "bt.slug = ?";
                $params[] = $tagSlug;
            }
            
            $query .= " WHERE " . implode(" AND ", $conditions);
            
            $stmt = $this->db->prepare($query);
            $stmt->execute($params);
            
            return (int)$stmt->fetch()['count'];
            
        } catch (PDOException $e) {
            error_log("Error counting posts: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Search posts
     */
    public function searchPosts($keyword, $page = 1, $perPage = 10) {
        try {
            $offset = ($page - 1) * $perPage;
            
            $query = "SELECT bp.*, 
                             u.username as author_username, 
                             u.first_name, 
                             u.last_name,
                             bc.name as category_name,
                             bc.slug as category_slug,
                             MATCH(bp.title, bp.content, bp.excerpt) AGAINST(? IN NATURAL LANGUAGE MODE) as relevance
                      FROM blog_posts bp
                      LEFT JOIN users u ON bp.author_id = u.id
                      LEFT JOIN blog_categories bc ON bp.category_id = bc.id
                      WHERE bp.status = 'published' 
                      AND bp.published_at <= NOW()
                      AND MATCH(bp.title, bp.content, bp.excerpt) AGAINST(? IN NATURAL LANGUAGE MODE)
                      ORDER BY relevance DESC, bp.published_at DESC
                      LIMIT ? OFFSET ?";
            
            $stmt = $this->db->prepare($query);
            $stmt->execute([$keyword, $keyword, $perPage, $offset]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Error searching posts: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get featured posts
     */
    public function getFeaturedPosts($limit = 3) {
        try {
            $query = "SELECT bp.*, 
                             u.username as author_username,
                             bc.name as category_name,
                             bc.slug as category_slug
                      FROM blog_posts bp
                      LEFT JOIN users u ON bp.author_id = u.id
                      LEFT JOIN blog_categories bc ON bp.category_id = bc.id
                      WHERE bp.status = 'published' 
                      AND bp.published_at <= NOW()
                      AND bp.is_featured = 1
                      ORDER BY bp.published_at DESC
                      LIMIT ?";
            
            $stmt = $this->db->prepare($query);
            $stmt->execute([$limit]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Error fetching featured posts: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get all categories
     */
    public function getCategories() {
        try {
            $query = "SELECT bc.*, COUNT(bp.id) as post_count
                      FROM blog_categories bc
                      LEFT JOIN blog_posts bp ON bc.id = bp.category_id 
                      AND bp.status = 'published' 
                      AND bp.published_at <= NOW()
                      GROUP BY bc.id
                      ORDER BY bc.display_order, bc.name";
            
            $stmt = $this->db->query($query);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Error fetching categories: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get popular tags
     */
    public function getPopularTags($limit = 20) {
        try {
            $query = "SELECT bt.*, COUNT(bpt.post_id) as post_count
                      FROM blog_tags bt
                      JOIN blog_post_tags bpt ON bt.id = bpt.tag_id
                      JOIN blog_posts bp ON bpt.post_id = bp.id
                      WHERE bp.status = 'published' AND bp.published_at <= NOW()
                      GROUP BY bt.id
                      ORDER BY post_count DESC, bt.name
                      LIMIT ?";
            
            $stmt = $this->db->prepare($query);
            $stmt->execute([$limit]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Error fetching tags: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get recent posts
     */
/**
 * Get recent posts
 */
public function getRecentPosts($limit = 5) {
    try {
        // Simplified query - just check if published and has a date
        $query = "SELECT bp.id, bp.title, bp.slug, bp.published_at, bp.view_count, bp.content
                  FROM blog_posts bp
                  WHERE bp.status = 'published' 
                  AND bp.published_at IS NOT NULL
                  ORDER BY bp.published_at DESC
                  LIMIT ?";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$limit]);
        
        $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Debug log
        error_log("getRecentPosts returned: " . count($posts) . " posts");
        
        return $posts;
        
    } catch (PDOException $e) {
        error_log("Error fetching recent posts: " . $e->getMessage());
        return [];
    }
}

    
    /**
     * Get related posts
     */
    public function getRelatedPosts($postId, $categoryId, $limit = 3) {
        try {
            $query = "SELECT bp.*, u.username as author_username, bc.name as category_name
                      FROM blog_posts bp
                      LEFT JOIN users u ON bp.author_id = u.id
                      LEFT JOIN blog_categories bc ON bp.category_id = bc.id
                      WHERE bp.status = 'published' 
                      AND bp.published_at <= NOW()
                      AND bp.id != ?
                      AND bp.category_id = ?
                      ORDER BY bp.published_at DESC
                      LIMIT ?";
            
            $stmt = $this->db->prepare($query);
            $stmt->execute([$postId, $categoryId, $limit]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Error fetching related posts: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Increment view count
     */
    private function incrementViewCount($postId) {
        try {
            $stmt = $this->db->prepare("UPDATE blog_posts SET view_count = view_count + 1 WHERE id = ?");
            $stmt->execute([$postId]);
        } catch (PDOException $e) {
            error_log("Error incrementing view count: " . $e->getMessage());
        }
    }
    
    /**
     * Generate slug from title
     */
    public static function generateSlug($title) {
        $slug = strtolower(trim($title));
        $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
        $slug = preg_replace('/-+/', '-', $slug);
        return trim($slug, '-');
    }
    
    /**
     * Calculate reading time
     */
    public static function calculateReadingTime($content) {
        $wordCount = str_word_count(strip_tags($content));
        $minutes = ceil($wordCount / 200); // Average reading speed: 200 words per minute
        return $minutes;
    }
}
?>
