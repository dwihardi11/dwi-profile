<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';
require_once '../models/Skill.php';

$database = new Database();
$db = $database->getConnection();
$skillModel = new Skill($database);

$message = '';
$messageType = '';
$action = $_GET['action'] ?? '';
$skillId = $_GET['id'] ?? null;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => $_POST['name'] ?? '',
        'category' => $_POST['category'] ?? '',
        'proficiency' => $_POST['proficiency'] ?? 50,
        'icon' => $_POST['icon'] ?? '',
        'status' => $_POST['status'] ?? 'active'
    ];

    if (empty($message)) {
        if (isset($_POST['skill_id']) && !empty($_POST['skill_id'])) {
            // Update existing skill
            if ($skillModel->update($_POST['skill_id'], $data)) {
                $message = 'Skill updated successfully!';
                $messageType = 'success';
            } else {
                $message = 'Failed to update skill';
                $messageType = 'danger';
            }
        } else {
            // Create new skill
            if ($skillModel->create($data)) {
                $message = 'Skill created successfully!';
                $messageType = 'success';
            } else {
                $message = 'Failed to create skill';
                $messageType = 'danger';
            }
        }
    }
}

// Handle delete action
if ($action === 'delete' && $skillId) {
    if ($skillModel->delete($skillId)) {
        $message = 'Skill deleted successfully!';
        $messageType = 'success';
    } else {
        $message = 'Failed to delete skill';
        $messageType = 'danger';
    }
}

// Get skill for editing
$editingSkill = null;
if ($action === 'edit' && $skillId) {
    $editingSkill = $skillModel->getById($skillId);
}

// Get all skills
$skills = $skillModel->getAll();
$categories = $skillModel->getCategories();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Skills - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f7fafc; }
        .sidebar {
            position: fixed; top: 0; left: 0; width: 260px; height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white; padding: 2rem 0; z-index: 1000;
        }
        .sidebar-brand { padding: 0 2rem; margin-bottom: 3rem; font-size: 1.5rem; font-weight: 700; }
        .sidebar-menu { list-style: none; padding: 0; }
        .sidebar-menu li a {
            display: flex; align-items: center; padding: 1rem 2rem;
            color: rgba(255, 255, 255, 0.8); text-decoration: none; transition: all 0.3s;
        }
        .sidebar-menu li a:hover, .sidebar-menu li a.active {
            background: rgba(255, 255, 255, 0.1); color: white; border-left: 4px solid white;
        }
        .sidebar-menu li a i { margin-right: 1rem; font-size: 1.25rem; }
        .main-content { margin-left: 260px; padding: 2rem; }
        .top-bar {
            background: white; padding: 1rem 2rem; border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05); margin-bottom: 2rem;
            display: flex; justify-content: space-between; align-items: center;
        }
        .content-card {
            background: white; border-radius: 15px; padding: 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05); margin-bottom: 2rem;
        }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .card-title { font-size: 1.25rem; font-weight: 700; color: #2d3748; }
        .form-label { font-weight: 600; color: #2d3748; }
        .table thead th { border-top: none; border-bottom: 2px solid #e2e8f0; color: #718096; font-weight: 600; }
        .badge { padding: 0.5rem 1rem; border-radius: 20px; font-weight: 500; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-brand"><i class="bi bi-code-square me-2"></i>Admin Panel</div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php"><i class="bi bi-speedometer2"></i>Dashboard</a></li>
            <li><a href="project-manage.php"><i class="bi bi-briefcase"></i>Projects</a></li>
            <li><a href="skill-manage.php" class="active"><i class="bi bi-tools"></i>Skills</a></li>
            <li><a href="contact-messages.php"><i class="bi bi-envelope"></i>Messages</a></li>
            <li><a href="../index.php" target="_blank"><i class="bi bi-globe"></i>View Website</a></li>
            <li><a href="logout.php"><i class="bi bi-box-arrow-right"></i>Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <div>
                <h5 style="margin: 0; color: #2d3748;">Manage Skills</h5>
                <p style="margin: 0; color: #718096;">Add, edit, or delete your skills</p>
            </div>
            <a href="dashboard.php" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-2"></i>Back to Dashboard
            </a>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                <i class="bi bi-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?>-fill me-2"></i>
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="content-card">
            <div class="card-header">
                <h5 class="card-title"><?php echo $editingSkill ? 'Edit Skill' : 'Add New Skill'; ?></h5>
                <?php if ($editingSkill): ?>
                    <a href="skill-manage.php" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-x-lg me-2"></i>Cancel
                    </a>
                <?php endif; ?>
            </div>

            <form method="POST" action="">
                <?php if ($editingSkill): ?>
                    <input type="hidden" name="skill_id" value="<?php echo $editingSkill['id']; ?>">
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Skill Name *</label>
                        <input type="text" class="form-control" id="name" name="name" required
                               value="<?php echo htmlspecialchars($editingSkill['name'] ?? ''); ?>">
                    </div>

                    <div class="col-md-6">
                        <label for="category" class="form-label">Category *</label>
                        <select class="form-select" id="category" name="category" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $key => $label): ?>
                                <option value="<?php echo $key; ?>"
                                    <?php echo (isset($editingSkill['category']) && $editingSkill['category'] === $key) ? 'selected' : ''; ?>>
                                    <?php echo $label; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="proficiency" class="form-label">Proficiency Level (0-100) *</label>
                        <input type="number" class="form-control" id="proficiency" name="proficiency"
                               min="0" max="100" required
                               value="<?php echo htmlspecialchars($editingSkill['proficiency'] ?? 50); ?>">
                    </div>

                    <div class="col-md-6">
                        <label for="icon" class="form-label">Bootstrap Icon Class</label>
                        <input type="text" class="form-control" id="icon" name="icon"
                               placeholder="bi bi-code-slash"
                               value="<?php echo htmlspecialchars($editingSkill['icon'] ?? ''); ?>">
                        <small class="text-muted">Use Bootstrap Icons class names</small>
                    </div>

                    <div class="col-md-6">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="active" <?php echo (isset($editingSkill['status']) && $editingSkill['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo (isset($editingSkill['status']) && $editingSkill['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i><?php echo $editingSkill ? 'Update Skill' : 'Create Skill'; ?>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="content-card">
            <div class="card-header">
                <h5 class="card-title">All Skills</h5>
                <span class="badge bg-primary"><?php echo count($skills); ?> Skills</span>
            </div>

            <?php if (!empty($skills)): ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Proficiency</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($skills as $skill): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($skill['name']); ?></td>
                                    <td><?php echo $skillModel->getCategoryLabel($skill['category']); ?></td>
                                    <td>
                                        <div class="progress" style="width: 100px; display: inline-block;">
                                            <div class="progress-bar" style="width: <?php echo $skill['proficiency']; ?>%"></div>
                                        </div>
                                        <span><?php echo $skill['proficiency']; ?>%</span>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo $skill['status'] === 'active' ? 'bg-success' : 'bg-secondary'; ?>">
                                            <?php echo ucfirst($skill['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="skill-manage.php?action=edit&id=<?php echo $skill['id']; ?>"
                                           class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                        <a href="skill-manage.php?action=delete&id=<?php echo $skill['id']; ?>"
                                           class="btn btn-sm btn-outline-danger"
                                           onclick="return confirm('Delete this skill?');"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info">No skills found. Add your first skill above.</div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
