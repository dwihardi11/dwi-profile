<?php
/**
 * Home Controller
 * Handles all homepage and general page rendering
 */

class HomeController {
    private $db;
    private $projectModel;
    private $skillModel;

    public function __construct($database) {
        $this->db = $database;
        $this->projectModel = new Project($database);
        $this->skillModel = new Skill($database);
    }

    /**
     * Render home page
     */
    public function index() {
        $projects = $this->projectModel->getAllActive();
        $skills = $this->skillModel->getGroupedByCategory();

        require_once 'views/pages/home.php';
    }

    /**
     * Render about page
     */
    public function about() {
        require_once 'views/pages/about.php';
    }

    /**
     * Render vision & mission page
     */
    public function visionMission() {
        require_once 'views/pages/vision-mission.php';
    }

    /**
     * Render skills page
     */
    public function skills() {
        $skillModel = new Skill($this->db);
        $skills = $skillModel->getGroupedByCategory();
        $categories = $skillModel->getCategories();

        require_once 'views/pages/skills.php';
    }

    /**
     * Render projects page
     */
    public function projects() {
        $projects = $this->projectModel->getAllActive();

        require_once 'views/pages/projects.php';
    }

    /**
     * Render contact page
     */
    public function contact() {
        require_once 'views/pages/contact.php';
    }

    /**
     * Render 404 page
     */
    public function notFound() {
        http_response_code(404);
        require_once 'views/pages/404.php';
    }
}
