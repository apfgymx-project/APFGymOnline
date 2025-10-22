<?php
session_start();

// Check if logged in and is Manager
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Manager') {
    header("Location: ../../login.php");
    exit;
}

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Member.php';
// after you update status to 'Approved'
require_once __DIR__ . '/../../models/Notification.php';

$database = new Database();
$db = $database->getConnection();
$member = new Member($db);
$notif = new Notification($db);
$msg = "Your membership application has been approved.";
$notif->create(null, null, $member_id, $msg); // member_id set so fetchForUser returns it
// optionally send email via Mailer::send(...)
// Fetch all members
$members = $member->getAll();
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Member Management</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">

        <div class="container mt-4">
            <h2 class="mb-4">Member Management</h2>

            <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <?= $_SESSION['message'];
                    unset($_SESSION['message']);
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
<?php endif; ?>

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    All Members
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($members)): ?>
    <?php foreach ($members as $m): ?>
                                    <tr>
                                        <td><?= $m['id'] ?></td>
                                        <td><?= $m['first_name'] . ' ' . $m['last_name'] ?></td>
                                        <td><?= $m['email'] ?></td>
                                        <td>
                                            <?php if ($m['status'] == 'Pending'): ?>
                                                <span class="badge bg-warning">Pending</span>
                                            <?php elseif ($m['status'] == 'Approved'): ?>
                                                <span class="badge bg-success">Approved</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Rejected</span>
        <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="approve_member.php?id=<?= $m['id'] ?>" class="btn btn-success btn-sm">Approve</a>
                                            <a href="reject_member.php?id=<?= $m['id'] ?>" class="btn btn-warning btn-sm">Reject</a>
                                            <<a href="member_detail.php?id=<?= $m['id'] ?>" class="btn btn-sm btn-info">View</a>
                                            <a href="edit_member.php?id=<?= $m['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                            <a href="delete_member.php?id=<?= $m['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this member?')">Delete</a>

                                        </td>
                                    </tr>
                                <?php endforeach; ?>
<?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center">No members found.</td>
                                </tr>
<?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
