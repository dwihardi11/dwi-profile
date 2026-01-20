<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Get all contact messages
$query = "SELECT * FROM contacts ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle mark as read/replied
if (isset($_GET['action']) && isset($_GET['id'])) {
    $messageId = $_GET['id'];
    $action = $_GET['action'];

    if ($action === 'mark_read' || $action === 'mark_replied') {
        $status = $action === 'mark_read' ? 'read' : 'replied';
        $updateQuery = "UPDATE contacts SET status = :status WHERE id = :id";
        $updateStmt = $db->prepare($updateQuery);
        $updateStmt->execute([':status' => $status, ':id' => $messageId]);

        header('Location: contact-messages.php');
        exit;
    }

    if ($action === 'delete') {
        $deleteQuery = "DELETE FROM contacts WHERE id = :id";
        $deleteStmt = $db->prepare($deleteQuery);
        $deleteStmt->execute([':id' => $messageId]);

        header('Location: contact-messages.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Messages - Admin Panel</title>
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
        .table thead th { border-top: none; border-bottom: 2px solid #e2e8f0; color: #718096; font-weight: 600; }
        .badge { padding: 0.5rem 1rem; border-radius: 20px; font-weight: 500; }
        .message-preview { max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-brand"><i class="bi bi-code-square me-2"></i>Admin Panel</div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php"><i class="bi bi-speedometer2"></i>Dashboard</a></li>
            <li><a href="project-manage.php"><i class="bi bi-briefcase"></i>Projects</a></li>
            <li><a href="skill-manage.php"><i class="bi bi-tools"></i>Skills</a></li>
            <li><a href="contact-messages.php" class="active"><i class="bi bi-envelope"></i>Messages</a></li>
            <li><a href="../index.php" target="_blank"><i class="bi bi-globe"></i>View Website</a></li>
            <li><a href="logout.php"><i class="bi bi-box-arrow-right"></i>Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <div>
                <h5 style="margin: 0; color: #2d3748;">Contact Messages</h5>
                <p style="margin: 0; color: #718096;">View and manage messages from visitors</p>
            </div>
            <a href="dashboard.php" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-2"></i>Back to Dashboard
            </a>
        </div>

        <div class="content-card">
            <div class="card-header">
                <h5 class="card-title">All Messages</h5>
                <span class="badge bg-primary"><?php echo count($messages); ?> Messages</span>
            </div>

            <?php if (!empty($messages)): ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Subject</th>
                                <th>Message</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($messages as $msg): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($msg['name']); ?></td>
                                    <td><?php echo htmlspecialchars($msg['email']); ?></td>
                                    <td><?php echo htmlspecialchars($msg['subject']); ?></td>
                                    <td>
                                        <div class="message-preview" title="<?php echo htmlspecialchars($msg['message']); ?>">
                                            <?php echo htmlspecialchars($msg['message']); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge <?php
                                            echo $msg['status'] === 'new' ? 'bg-primary' :
                                                 ($msg['status'] === 'read' ? 'bg-warning' : 'bg-success');
                                        ?>">
                                            <?php echo ucfirst($msg['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y H:i', strtotime($msg['created_at'])); ?></td>
                                    <td>
                                        <a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>?subject=Re: <?php echo htmlspecialchars($msg['subject']); ?>"
                                           class="btn btn-sm btn-outline-primary" title="Reply via Email">
                                            <i class="bi bi-reply"></i>
                                        </a>
                                        <?php if ($msg['status'] === 'new'): ?>
                                            <a href="contact-messages.php?action=mark_read&id=<?php echo $msg['id']; ?>"
                                               class="btn btn-sm btn-outline-warning" title="Mark as Read">
                                                <i class="bi bi-envelope-open"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($msg['status'] !== 'replied'): ?>
                                            <a href="contact-messages.php?action=mark_replied&id=<?php echo $msg['id']; ?>"
                                               class="btn btn-sm btn-outline-success" title="Mark as Replied">
                                                <i class="bi bi-check-circle"></i>
                                            </a>
                                        <?php endif; ?>
                                        <a href="contact-messages.php?action=delete&id=<?php echo $msg['id']; ?>"
                                           class="btn btn-sm btn-outline-danger"
                                           onclick="return confirm('Delete this message?');"
                                           title="Delete">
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
                    No messages yet. Messages from the contact form will appear here.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
