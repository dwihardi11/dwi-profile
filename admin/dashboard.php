<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';
require_once '../models/Project.php';
require_once '../models/Skill.php';

$database = new Database();
$db = $database->getConnection();

$projectModel = new Project($database);
$skillModel = new Skill($database);

// Get statistics
$stats = [
    'total_projects' => $projectModel->countTotal(),
    'active_projects' => $projectModel->countActive(),
    'total_skills' => count($skillModel->getAllActive()),
];

// Get recent projects
$recentProjects = array_slice($projectModel->getAll(), 0, 5);

// Get recent contacts (if you have a Contact model)
// For now, we'll just display project stats
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f7fafc;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem 0;
            z-index: 1000;
            transition: all 0.3s;
        }

        .sidebar-brand {
            padding: 0 2rem;
            margin-bottom: 3rem;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
        }

        .sidebar-menu li a {
            display: flex;
            align-items: center;
            padding: 1rem 2rem;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s;
        }

        .sidebar-menu li a:hover,
        .sidebar-menu li a.active {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-left: 4px solid white;
        }

        .sidebar-menu li a i {
            margin-right: 1rem;
            font-size: 1.25rem;
        }

        .main-content {
            margin-left: 260px;
            padding: 2rem;
        }

        .top-bar {
            background: white;
            padding: 1rem 2rem;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            margin-bottom: 1rem;
        }

        .stat-icon.primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .stat-icon.success {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            color: white;
        }

        .stat-icon.info {
            background: linear-gradient(135deg, #4299e1 0%, #3182ce 100%);
            color: white;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: #718096;
            font-weight: 500;
        }

        .content-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #2d3748;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            border-top: none;
            border-bottom: 2px solid #e2e8f0;
            color: #718096;
            font-weight: 600;
            padding: 1rem;
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
        }

        .badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-code-square me-2"></i>Admin Panel
        </div>
        <ul class="sidebar-menu">
            <li>
                <a href="dashboard.php" class="active">
                    <i class="bi bi-speedometer2"></i>
                    Dashboard
                </a>
            </li>
            <li>
                <a href="project-manage.php">
                    <i class="bi bi-briefcase"></i>
                    Projects
                </a>
            </li>
            <li>
                <a href="skill-manage.php">
                    <i class="bi bi-tools"></i>
                    Skills
                </a>
            </li>
            <li>
                <a href="contact-messages.php">
                    <i class="bi bi-envelope"></i>
                    Messages
                </a>
            </li>
            <li>
                <a href="../index.php" target="_blank">
                    <i class="bi bi-globe"></i>
                    View Website
                </a>
            </li>
            <li>
                <a href="logout.php">
                    <i class="bi bi-box-arrow-right"></i>
                    Logout
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <div>
                <h5 style="margin: 0; color: #2d3748;">Welcome back, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</h5>
                <p style="margin: 0; color: #718096;">Here's what's happening with your portfolio</p>
            </div>
            <div class="d-flex align-items-center">
                <a href="../index.php" class="btn btn-outline-primary me-2" target="_blank">
                    <i class="bi bi-globe me-2"></i>View Site
                </a>
                <a href="logout.php" class="btn btn-outline-danger">
                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon primary">
                        <i class="bi bi-briefcase-fill"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['total_projects']; ?></div>
                    <div class="stat-label">Total Projects</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon success">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['active_projects']; ?></div>
                    <div class="stat-label">Active Projects</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon info">
                        <i class="bi bi-tools"></i>
                    </div>
                    <div class="stat-value"><?php echo $stats['total_skills']; ?></div>
                    <div class="stat-label">Total Skills</div>
                </div>
            </div>
        </div>

        <!-- Recent Projects -->
        <div class="content-card">
            <div class="card-header">
                <h5 class="card-title">Recent Projects</h5>
                <a href="project-manage.php" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-2"></i>Add New
                </a>
            </div>
            <?php if (!empty($recentProjects)): ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentProjects as $project): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($project['title']); ?></td>
                                    <td><?php echo htmlspecialchars($project['category']); ?></td>
                                    <td>
                                        <span class="badge <?php echo $project['status'] === 'active' ? 'bg-success' : 'bg-secondary'; ?>">
                                            <?php echo ucfirst($project['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($project['created_at'])); ?></td>
                                    <td>
                                        <a href="project-manage.php?action=edit&id=<?php echo $project['id']; ?>"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="project-manage.php?action=delete&id=<?php echo $project['id']; ?>"
                                           class="btn btn-sm btn-outline-danger"
                                           onclick="return confirm('Are you sure you want to delete this project?');">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    No projects found. <a href="project-manage.php">Add your first project</a>.
                </div>
            <?php endif; ?>
        </div>

        <!-- Quick Actions -->
        <div class="row g-4">
            <div class="col-md-6">
                <div class="content-card">
                    <div class="card-header">
                        <h5 class="card-title">Quick Actions</h5>
                    </div>
                    <div class="d-grid gap-2">
                        <a href="project-manage.php" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2"></i>Add New Project
                        </a>
                        <a href="skill-manage.php" class="btn btn-success">
                            <i class="bi bi-plus-circle me-2"></i>Add New Skill
                        </a>
                        <a href="contact-messages.php" class="btn btn-info">
                            <i class="bi bi-envelope me-2"></i>View Messages
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="content-card">
                    <div class="card-header">
                        <h5 class="card-title">System Info</h5>
                    </div>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="bi bi-calendar-event me-2 text-primary"></i>
                            <strong>Today:</strong> <?php echo date('F d, Y'); ?>
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-clock-history me-2 text-primary"></i>
                            <strong>PHP Version:</strong> <?php echo PHP_VERSION; ?>
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-server me-2 text-primary"></i>
                            <strong>Server:</strong> <?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?>
                        </li>
                        <li>
                            <i class="bi bi-person-circle me-2 text-primary"></i>
                            <strong>Logged in as:</strong> <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
