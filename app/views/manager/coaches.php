<?php
require_once __DIR__ . '/../../../partials/header.php';
require_once __DIR__ . '/../../../partials/sidebar_manager.php';
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Coach.php';

// Check Manager role
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Manager') {
    header("Location: ../login.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();
$coach = new Coach($db);

$coaches = $coach->getAll();
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Coach List</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            footer {
                margin-top: 50px;
                padding: 10px 0;
                background: #f8f9fa;
                text-align: center;
            }
            .page-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 20px;
            }
        </style>
    </head>
    <body class="container mt-4">

        <!-- Header -->
        <div class="page-header">
            <h2>Coaches/Trainers</h2>
            <div>
                <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                <a href="../logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>

        <!-- Add Coach Button -->
        <a href="add_coach.php" class="btn btn-primary mb-3">Add Coach</a>

        <!-- Coaches Table -->
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Specialty</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($coaches)): ?>
                    <?php foreach ($coaches as $c): ?>
                        <tr>
                            <td><?= htmlspecialchars($c['id']); ?></td>
                            <td><?= htmlspecialchars($c['fullname']); ?></td>
                            <td><?= htmlspecialchars($c['email']); ?></td>
                            <td><?= htmlspecialchars($c['phone']); ?></td>
                            <td><?= htmlspecialchars($c['specialty']); ?></td>
                            <td><?= htmlspecialchars($c['status']); ?></td>
                            <td>
                                <a href="edit_coach.php?id=<?= $c['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="delete_coach.php?id=<?= $c['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this coach?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="text-center">No coaches found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php require_once __DIR__ . '/../../../partials/footer.php'; ?>
        <!-- Footer 
        <footer>
            <p>&copy; <?= date('Y'); ?> Gym Management System. All Rights Reserved.</p>
        </footer>
        -->
    </body>
</html>
