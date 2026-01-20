<?php
/**
 * Project Controller
 * Handles project display and management
 */

class ProjectController {
    private $db;
    private $projectModel;

    public function __construct($database) {
        $this->db = $database;
        $this->projectModel = new Project($database);
    }

    /**
     * Display all projects
     */
    public function index() {
        $projects = $this->projectModel->getAllActive();
        require_once 'views/pages/projects.php';
    }

    /**
     * Display single project details
     * @param int $id
     */
    public function show($id) {
        $project = $this->projectModel->getById($id);

        if (!$project || $project['status'] !== 'active') {
            header('Location: index.php?page=projects');
            exit;
        }

        require_once 'views/pages/project-detail.php';
    }

    /**
     * Get projects by category
     * @param string $category
     */
    public function byCategory($category) {
        $projects = $this->projectModel->getByCategory($category);
        require_once 'views/pages/projects.php';
    }

    /**
     * Get project statistics
     * @return array
     */
    public function getStats() {
        return [
            'total' => $this->projectModel->countTotal(),
            'active' => $this->projectModel->countActive()
        ];
    }
}
