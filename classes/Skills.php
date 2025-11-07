<?php
require_once __DIR__ . '/../config/Database.php';

class Skills {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Get all active skills
     */
    public function getAllSkills($category = null) {
        try {
            $query = "SELECT * FROM skills WHERE is_active = 1";
            
            if ($category) {
                $query .= " AND category = ?";
                $stmt = $this->db->prepare($query);
                $stmt->execute([$category]);
            } else {
                $query .= " ORDER BY display_order ASC, name ASC";
                $stmt = $this->db->query($query);
            }
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Error fetching skills: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get skills grouped by category
     */
    public function getSkillsByCategory() {
        try {
            $query = "SELECT * FROM skills 
                      WHERE is_active = 1 
                      ORDER BY category, display_order ASC, name ASC";
            
            $stmt = $this->db->query($query);
            $skills = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Group by category
            $grouped = [];
            foreach ($skills as $skill) {
                $category = $skill['category'] ?? 'Other';
                if (!isset($grouped[$category])) {
                    $grouped[$category] = [];
                }
                $grouped[$category][] = $skill;
            }
            
            return $grouped;
            
        } catch (PDOException $e) {
            error_log("Error fetching skills by category: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get skill by ID
     */
    public function getSkillById($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM skills WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error fetching skill: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Add new skill
     */
    public function addSkill($data) {
        try {
            $query = "INSERT INTO skills (name, icon_url, category, proficiency_level, display_order, is_active)
                      VALUES (?, ?, ?, ?, ?, ?)";
            
            $stmt = $this->db->prepare($query);
            $stmt->execute([
                $data['name'],
                $data['icon_url'],
                $data['category'],
                $data['proficiency_level'],
                $data['display_order'],
                $data['is_active']
            ]);
            
            return $this->db->lastInsertId();
            
        } catch (PDOException $e) {
            error_log("Error adding skill: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update skill
     */
    public function updateSkill($id, $data) {
        try {
            $query = "UPDATE skills 
                      SET name = ?, icon_url = ?, category = ?, 
                          proficiency_level = ?, display_order = ?, is_active = ?
                      WHERE id = ?";
            
            $stmt = $this->db->prepare($query);
            return $stmt->execute([
                $data['name'],
                $data['icon_url'],
                $data['category'],
                $data['proficiency_level'],
                $data['display_order'],
                $data['is_active'],
                $id
            ]);
            
        } catch (PDOException $e) {
            error_log("Error updating skill: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete skill
     */
    public function deleteSkill($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM skills WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Error deleting skill: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get all categories
     */
    public function getCategories() {
        try {
            $query = "SELECT DISTINCT category FROM skills WHERE is_active = 1 ORDER BY category";
            $stmt = $this->db->query($query);
            return $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            error_log("Error fetching categories: " . $e->getMessage());
            return [];
        }
    }
}
?>
