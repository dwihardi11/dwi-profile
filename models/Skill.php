<?php
/**
 * Skill Model
 * Handles all skill-related database operations
 */

class Skill {
    private $db;
    private $table = 'skills';

    public function __construct($database) {
        $this->db = $database;
    }

    /**
     * Get all active skills
     * @return array
     */
    public function getAllActive() {
        $query = "SELECT * FROM " . $this->table . " WHERE status = 'active' ORDER BY category, proficiency DESC";
        $stmt = $this->db->query($query);
        return $this->db->fetchAll($stmt);
    }

    /**
     * Get all skills (including inactive)
     * @return array
     */
    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY category, proficiency DESC";
        $stmt = $this->db->query($query);
        return $this->db->fetchAll($stmt);
    }

    /**
     * Get skill by ID
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->db->query($query, [':id' => $id]);
        return $this->db->fetch($stmt);
    }

    /**
     * Get skills by category
     * @param string $category
     * @return array
     */
    public function getByCategory($category) {
        $query = "SELECT * FROM " . $this->table . " WHERE category = :category AND status = 'active' ORDER BY proficiency DESC";
        $stmt = $this->db->query($query, [':category' => $category]);
        return $this->db->fetchAll($stmt);
    }

    /**
     * Get grouped skills by category
     * @return array
     */
    public function getGroupedByCategory() {
        $allSkills = $this->getAllActive();
        $grouped = [];

        foreach ($allSkills as $skill) {
            if (!isset($grouped[$skill['category']])) {
                $grouped[$skill['category']] = [];
            }
            $grouped[$skill['category']][] = $skill;
        }

        return $grouped;
    }

    /**
     * Create new skill
     * @param array $data
     * @return bool
     */
    public function create($data) {
        $query = "INSERT INTO " . $this->table . "
                  (name, category, proficiency, icon, status)
                  VALUES
                  (:name, :category, :proficiency, :icon, :status)";

        $params = [
            ':name' => htmlspecialchars(strip_tags($data['name'])),
            ':category' => htmlspecialchars(strip_tags($data['category'])),
            ':proficiency' => (int)$data['proficiency'],
            ':icon' => isset($data['icon']) ? htmlspecialchars(strip_tags($data['icon'])) : null,
            ':status' => isset($data['status']) ? htmlspecialchars(strip_tags($data['status'])) : 'active'
        ];

        try {
            $this->db->query($query, $params);
            return true;
        } catch (PDOException $e) {
            error_log("Error creating skill: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Update skill
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data) {
        $query = "UPDATE " . $this->table . "
                  SET
                    name = :name,
                    category = :category,
                    proficiency = :proficiency,
                    icon = :icon,
                    status = :status
                  WHERE id = :id";

        $params = [
            ':id' => (int)$id,
            ':name' => htmlspecialchars(strip_tags($data['name'])),
            ':category' => htmlspecialchars(strip_tags($data['category'])),
            ':proficiency' => (int)$data['proficiency'],
            ':icon' => isset($data['icon']) ? htmlspecialchars(strip_tags($data['icon'])) : null,
            ':status' => isset($data['status']) ? htmlspecialchars(strip_tags($data['status'])) : 'active'
        ];

        try {
            $this->db->query($query, $params);
            return true;
        } catch (PDOException $e) {
            error_log("Error updating skill: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete skill
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";

        try {
            $this->db->query($query, [':id' => (int)$id]);
            return true;
        } catch (PDOException $e) {
            error_log("Error deleting skill: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get category label
     * @param string $category
     * @return string
     */
    public function getCategoryLabel($category) {
        $labels = [
            'backend' => 'Backend Development',
            'frontend' => 'Frontend Development',
            'database' => 'Database',
            'tools' => 'Tools & Technologies',
            'soft_skill' => 'Soft Skills'
        ];

        return isset($labels[$category]) ? $labels[$category] : ucfirst($category);
    }

    /**
     * Get all categories
     * @return array
     */
    public function getCategories() {
        return [
            'backend' => 'Backend Development',
            'frontend' => 'Frontend Development',
            'database' => 'Database',
            'tools' => 'Tools & Technologies',
            'soft_skill' => 'Soft Skills'
        ];
    }
}
