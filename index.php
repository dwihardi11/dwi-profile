<?php
/**
 * Dwi Hardiansyah - Professional Portfolio
 * Main Entry Point
 * PHP Native MVC Structure
 */

// Error Reporting (Disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session
session_start();

// Base URL
define('BASE_URL', 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']));

// Include required files
require_once 'config/database.php';
require_once 'models/Project.php';
require_once 'models/Skill.php';
require_once 'controllers/HomeController.php';
require_once 'controllers/ProjectController.php';
require_once 'controllers/ContactController.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Get page parameter from URL
$page = $_GET['page'] ?? 'home';

// Initialize controllers
$homeController = new HomeController($database);
$projectController = new ProjectController($database);
$contactController = new ContactController($database);

// Routing
try {
    switch ($page) {
        case 'home':
            $homeController->index();
            break;

        case 'about':
            $homeController->about();
            break;

        case 'vision-mission':
            $homeController->visionMission();
            break;

        case 'skills':
            $homeController->skills();
            break;

        case 'projects':
            $homeController->projects();
            break;

        case 'project-detail':
            if (isset($_GET['id'])) {
                $projectController->show($_GET['id']);
            } else {
                header('Location: index.php?page=projects');
                exit;
            }
            break;

        case 'contact':
            $homeController->contact();
            break;

        case 'admin':
            header('Location: admin/login.php');
            exit;

        default:
            $homeController->notFound();
            break;
    }
} catch (Exception $e) {
    // Log error and show error page
    error_log("Error in index.php: " . $e->getMessage());

    http_response_code(500);
    echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error - Dwi Hardiansyah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: "Poppins", sans-serif;
        }
        .error-card {
            background: white;
            border-radius: 20px;
            padding: 3rem;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 500px;
        }
        .error-icon {
            font-size: 4rem;
            color: #667eea;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="error-card">
        <i class="bi bi-exclamation-triangle-fill error-icon"></i>
        <h1>Oops!</h1>
        <p class="text-muted mb-4">Something went wrong. Please try again later.</p>
        <a href="index.php" class="btn btn-primary">Back to Home</a>
    </div>
</body>
</html>';
    exit;
}
