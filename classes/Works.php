<?php
require_once __DIR__ . '/../config/Database.php';

/**
 * Works Class - Handles all operations related to portfolio works
 */
class Works {
    private $db;
    private $table = 'works';
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Get all active works ordered by display_order
     * 
     * @return array Array of work records
     */
    public function getAllWorks() {
        try {
            $query = "SELECT id, title, description, image_url, project_url, github_url, tags, display_order 
                      FROM {$this->table} 
                      WHERE is_active = 1 
                      ORDER BY display_order ASC, created_at DESC";
            
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            error_log("Error fetching works: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get single work by ID
     * 
     * @param int $id Work ID
     * @return array|false Work record or false if not found
     */
    public function getWorkById($id) {
        try {
            $query = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
            
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetch();
            
        } catch (PDOException $e) {
            error_log("Error fetching work by ID: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Add new work
     * 
     * @param array $data Work data
     * @return int|false Inserted ID or false on failure
     */
    public function addWork($data) {
        try {
            $query = "INSERT INTO {$this->table} 
                      (title, description, image_url, project_url, github_url, tags, display_order, is_active) 
                      VALUES (:title, :description, :image_url, :project_url, :github_url, :tags, :display_order, :is_active)";
            
            $stmt = $this->db->prepare($query);
            
            // Sanitize and bind parameters
            $stmt->bindParam(':title', $data['title'], PDO::PARAM_STR);
            $stmt->bindParam(':description', $data['description'], PDO::PARAM_STR);
            $stmt->bindParam(':image_url', $data['image_url'], PDO::PARAM_STR);
            $stmt->bindParam(':project_url', $data['project_url'], PDO::PARAM_STR);
            $stmt->bindParam(':github_url', $data['github_url'], PDO::PARAM_STR);
            $stmt->bindParam(':tags', $data['tags'], PDO::PARAM_STR);
            $stmt->bindParam(':display_order', $data['display_order'], PDO::PARAM_INT);
            $stmt->bindParam(':is_active', $data['is_active'], PDO::PARAM_INT);
            
            if ($stmt->execute()) {
                return $this->db->lastInsertId();
            }
            return false;
            
        } catch (PDOException $e) {
            error_log("Error adding work: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update existing work
     * 
     * @param int $id Work ID
     * @param array $data Updated work data
     * @return bool Success status
     */
    public function updateWork($id, $data) {
        try {
            $query = "UPDATE {$this->table} 
                      SET title = :title, 
                          description = :description, 
                          image_url = :image_url, 
                          project_url = :project_url, 
                          github_url = :github_url, 
                          tags = :tags, 
                          display_order = :display_order, 
                          is_active = :is_active 
                      WHERE id = :id";
            
            $stmt = $this->db->prepare($query);
            
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':title', $data['title'], PDO::PARAM_STR);
            $stmt->bindParam(':description', $data['description'], PDO::PARAM_STR);
            $stmt->bindParam(':image_url', $data['image_url'], PDO::PARAM_STR);
            $stmt->bindParam(':project_url', $data['project_url'], PDO::PARAM_STR);
            $stmt->bindParam(':github_url', $data['github_url'], PDO::PARAM_STR);
            $stmt->bindParam(':tags', $data['tags'], PDO::PARAM_STR);
            $stmt->bindParam(':display_order', $data['display_order'], PDO::PARAM_INT);
            $stmt->bindParam(':is_active', $data['is_active'], PDO::PARAM_INT);
            
            return $stmt->execute();
            
        } catch (PDOException $e) {
            error_log("Error updating work: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete work (soft delete by setting is_active = 0)
     * 
     * @param int $id Work ID
     * @return bool Success status
     */
    public function deleteWork($id) {
        try {
            $query = "UPDATE {$this->table} SET is_active = 0 WHERE id = :id";
            
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            
            return $stmt->execute();
            
        } catch (PDOException $e) {
            error_log("Error deleting work: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Permanently delete work from database
     * 
     * @param int $id Work ID
     * @return bool Success status
     */
    public function permanentDelete($id) {
        try {
            $query = "DELETE FROM {$this->table} WHERE id = :id";
            
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            
            return $stmt->execute();
            
        } catch (PDOException $e) {
            error_log("Error permanently deleting work: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Search works by title or tags
     * 
     * @param string $keyword Search keyword
     * @return array Matching work records
     */
    public function searchWorks($keyword) {
        try {
            $query = "SELECT * FROM {$this->table} 
                      WHERE is_active = 1 
                      AND (title LIKE :keyword OR tags LIKE :keyword) 
                      ORDER BY display_order ASC";
            
            $stmt = $this->db->prepare($query);
            $searchTerm = "%{$keyword}%";
            $stmt->bindParam(':keyword', $searchTerm, PDO::PARAM_STR);
            $stmt->execute();
            
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            error_log("Error searching works: " . $e->getMessage());
            return [];
        }
    }
}
?>
