<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';
require_once '../models/Project.php';

$database = new Database();
$db = $database->getConnection();
$projectModel = new Project($database);

$message = '';
$messageType = '';
$action = $_GET['action'] ?? '';
$projectId = $_GET['id'] ?? null;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'title' => $_POST['title'] ?? '',
        'description' => $_POST['description'] ?? '',
        'category' => $_POST['category'] ?? '',
        'technologies' => $_POST['technologies'] ?? '',
        'project_url' => $_POST['project_url'] ?? '',
        'github_url' => $_POST['github_url'] ?? '',
        'status' => $_POST['status'] ?? 'active'
    ];

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../assets/img/projects/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $uploadPath = $uploadDir . $fileName;

        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        if (in_array($_FILES['image']['type'], $allowedTypes)) {
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                $data['image'] = $fileName;
            } else {
                $message = 'Failed to upload image';
                $messageType = 'danger';
            }
        } else {
            $message = 'Invalid file type. Only JPG, PNG, and GIF allowed.';
            $messageType = 'danger';
        }
    }

    if (empty($message)) {
        if (isset($_POST['project_id']) && !empty($_POST['project_id'])) {
            // Update existing project
            if ($projectModel->update($_POST['project_id'], $data)) {
                $message = 'Project updated successfully!';
                $messageType = 'success';
            } else {
                $message = 'Failed to update project';
                $messageType = 'danger';
            }
        } else {
            // Create new project
            if ($projectModel->create($data)) {
                $message = 'Project created successfully!';
                $messageType = 'success';
            } else {
                $message = 'Failed to create project';
                $messageType = 'danger';
            }
        }
    }
}

// Handle delete action
if ($action === 'delete' && $projectId) {
    if ($projectModel->delete($projectId)) {
        $message = 'Project deleted successfully!';
        $messageType = 'success';
    } else {
        $message = 'Failed to delete project';
        $messageType = 'danger';
    }
}

// Get project for editing
$editingProject = null;
if ($action === 'edit' && $projectId) {
    $editingProject = $projectModel->getById($projectId);
}

// Get all projects
$projects = $projectModel->getAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Projects - Admin Panel</title>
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

        .form-label {
            font-weight: 600;
            color: #2d3748;
        }

        .table thead th {
            border-top: none;
            border-bottom: 2px solid #e2e8f0;
            color: #718096;
            font-weight: 600;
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
                <a href="dashboard.php">
                    <i class="bi bi-speedometer2"></i>
                    Dashboard
                </a>
            </li>
            <li>
                <a href="project-manage.php" class="active">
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
                <h5 style="margin: 0; color: #2d3748;">Manage Projects</h5>
                <p style="margin: 0; color: #718096;">Add, edit, or delete your portfolio projects</p>
            </div>
            <a href="dashboard.php" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-2"></i>Back to Dashboard
            </a>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                <i class="bi bi-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?>-fill me-2"></i>
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Form Card -->
        <div class="content-card">
            <div class="card-header">
                <h5 class="card-title">
                    <?php echo $editingProject ? 'Edit Project' : 'Add New Project'; ?>
                </h5>
                <?php if ($editingProject): ?>
                    <a href="project-manage.php" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-x-lg me-2"></i>Cancel
                    </a>
                <?php endif; ?>
            </div>

            <form method="POST" action="" enctype="multipart/form-data">
                <?php if ($editingProject): ?>
                    <input type="hidden" name="project_id" value="<?php echo $editingProject['id']; ?>">
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="title" class="form-label">Project Title *</label>
                        <input type="text"
                               class="form-control"
                               id="title"
                               name="title"
                               required
                               value="<?php echo htmlspecialchars($editingProject['title'] ?? ''); ?>">
                    </div>

                    <div class="col-md-6">
                        <label for="category" class="form-label">Category *</label>
                        <select class="form-select" id="category" name="category" required>
                            <option value="">Select Category</option>
                            <option value="Web Application" <?php echo (isset($editingProject['category']) && $editingProject['category'] === 'Web Application') ? 'selected' : ''; ?>>Web Application</option>
                            <option value="Mobile Application" <?php echo (isset($editingProject['category']) && $editingProject['category'] === 'Mobile Application') ? 'selected' : ''; ?>>Mobile Application</option>
                            <option value="E-Commerce" <?php echo (isset($editingProject['category']) && $editingProject['category'] === 'E-Commerce') ? 'selected' : ''; ?>>E-Commerce</option>
                            <option value="Desktop Application" <?php echo (isset($editingProject['category']) && $editingProject['category'] === 'Desktop Application') ? 'selected' : ''; ?>>Desktop Application</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label">Description *</label>
                        <textarea class="form-control"
                                  id="description"
                                  name="description"
                                  rows="4"
                                  required><?php echo htmlspecialchars($editingProject['description'] ?? ''); ?></textarea>
                    </div>

                    <div class="col-md-6">
                        <label for="technologies" class="form-label">Technologies (comma-separated)</label>
                        <input type="text"
                               class="form-control"
                               id="technologies"
                               name="technologies"
                               placeholder="PHP, MySQL, Bootstrap 5"
                               value="<?php echo htmlspecialchars($editingProject['technologies'] ?? ''); ?>">
                    </div>

                    <div class="col-md-6">
                        <label for="image" class="form-label">Project Image</label>
                        <input type="file"
                               class="form-control"
                               id="image"
                               name="image"
                               accept="image/*">
                        <?php if ($editingProject && $editingProject['image']): ?>
                            <small class="text-muted">
                                Current: <?php echo htmlspecialchars($editingProject['image']); ?>
                            </small>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <label for="project_url" class="form-label">Project URL</label>
                        <input type="url"
                               class="form-control"
                               id="project_url"
                               name="project_url"
                               placeholder="https://example.com"
                               value="<?php echo htmlspecialchars($editingProject['project_url'] ?? ''); ?>">
                    </div>

                    <div class="col-md-6">
                        <label for="github_url" class="form-label">GitHub URL</label>
                        <input type="url"
                               class="form-control"
                               id="github_url"
                               name="github_url"
                               placeholder="https://github.com/username/repo"
                               value="<?php echo htmlspecialchars($editingProject['github_url'] ?? ''); ?>">
                    </div>

                    <div class="col-md-6">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="active" <?php echo (isset($editingProject['status']) && $editingProject['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo (isset($editingProject['status']) && $editingProject['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>
                            <?php echo $editingProject ? 'Update Project' : 'Create Project'; ?>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Projects List -->
        <div class="content-card">
            <div class="card-header">
                <h5 class="card-title">All Projects</h5>
                <span class="badge bg-primary"><?php echo count($projects); ?> Projects</span>
            </div>

            <?php if (!empty($projects)): ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Technologies</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($projects as $project): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($project['title']); ?></td>
                                    <td><?php echo htmlspecialchars($project['category']); ?></td>
                                    <td><?php echo htmlspecialchars($project['technologies'] ?? 'N/A'); ?></td>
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
                    No projects found. Add your first project above.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
