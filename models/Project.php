<?php
/**
 * Project Model
 * Handles all project-related database operations
 */

class Project {
    private $db;
    private $table = 'projects';

    public function __construct($database) {
        $this->db = $database;
    }

    /**
     * Get all active projects
     * @return array
     */
    public function getAllActive() {
        $query = "SELECT * FROM " . $this->table . " WHERE status = 'active' ORDER BY created_at DESC";
        $stmt = $this->db->query($query);
        return $this->db->fetchAll($stmt);
    }

    /**
     * Get all projects (including inactive)
     * @return array
     */
    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY created_at DESC";
        $stmt = $this->db->query($query);
        return $this->db->fetchAll($stmt);
    }

    /**
     * Get project by ID
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->db->query($query, [':id' => $id]);
        return $this->db->fetch($stmt);
    }

    /**
     * Get projects by category
     * @param string $category
     * @return array
     */
    public function getByCategory($category) {
        $query = "SELECT * FROM " . $this->table . " WHERE category = :category AND status = 'active' ORDER BY created_at DESC";
        $stmt = $this->db->query($query, [':category' => $category]);
        return $this->db->fetchAll($stmt);
    }

    /**
     * Create new project
     * @param array $data
     * @return bool
     */
    public function create($data) {
        $query = "INSERT INTO " . $this->table . "
                  (title, description, category, image, technologies, project_url, github_url, status)
                  VALUES
                  (:title, :description, :category, :image, :technologies, :project_url, :github_url, :status)";

        $params = [
            ':title' => htmlspecialchars(strip_tags($data['title'])),
            ':description' => htmlspecialchars(strip_tags($data['description'])),
            ':category' => htmlspecialchars(strip_tags($data['category'])),
            ':image' => isset($data['image']) ? htmlspecialchars(strip_tags($data['image'])) : null,
            ':technologies' => isset($data['technologies']) ? htmlspecialchars(strip_tags($data['technologies'])) : null,
            ':project_url' => isset($data['project_url']) ? htmlspecialchars(strip_tags($data['project_url'])) : null,
            ':github_url' => isset($data['github_url']) ? htmlspecialchars(strip_tags($data['github_url'])) : null,
            ':status' => isset($data['status']) ? htmlspecialchars(strip_tags($data['status'])) : 'active'
        ];

        try {
            $this->db->query($query, $params);
            return true;
        } catch (PDOException $e) {
            error_log("Error creating project: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Update project
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data) {
        $query = "UPDATE " . $this->table . "
                  SET
                    title = :title,
                    description = :description,
                    category = :category,
                    image = :image,
                    technologies = :technologies,
                    project_url = :project_url,
                    github_url = :github_url,
                    status = :status,
                    updated_at = CURRENT_TIMESTAMP
                  WHERE id = :id";

        $params = [
            ':id' => (int)$id,
            ':title' => htmlspecialchars(strip_tags($data['title'])),
            ':description' => htmlspecialchars(strip_tags($data['description'])),
            ':category' => htmlspecialchars(strip_tags($data['category'])),
            ':image' => isset($data['image']) ? htmlspecialchars(strip_tags($data['image'])) : null,
            ':technologies' => isset($data['technologies']) ? htmlspecialchars(strip_tags($data['technologies'])) : null,
            ':project_url' => isset($data['project_url']) ? htmlspecialchars(strip_tags($data['project_url'])) : null,
            ':github_url' => isset($data['github_url']) ? htmlspecialchars(strip_tags($data['github_url'])) : null,
            ':status' => isset($data['status']) ? htmlspecialchars(strip_tags($data['status'])) : 'active'
        ];

        try {
            $this->db->query($query, $params);
            return true;
        } catch (PDOException $e) {
            error_log("Error updating project: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete project
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";

        try {
            $this->db->query($query, [':id' => (int)$id]);
            return true;
        } catch (PDOException $e) {
            error_log("Error deleting project: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Count total projects
     * @return int
     */
    public function countTotal() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $stmt = $this->db->query($query);
        $result = $this->db->fetch($stmt);
        return (int)$result['total'];
    }

    /**
     * Count active projects
     * @return int
     */
    public function countActive() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE status = 'active'";
        $stmt = $this->db->query($query);
        $result = $this->db->fetch($stmt);
        return (int)$result['total'];
    }
}
