<?php
session_start();
require_once "../../config/Database.php";
require_once "../../models/Appointment.php";

if (!isset($_SESSION['manager_id'])) {
    header("Location: ../../public/login.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();
$appointment = new Appointment($db);

if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = $_GET['id'];
    $status = $action === "approve" ? "Approved" : "Rejected";

    if ($appointment->updateStatus($id, $status)) {
        // Send email to member
        $memberEmail = $appointment->getMemberEmail($id);
        $subject = "Appointment " . $status;
        $message = "Your appointment has been " . strtolower($status) . " by the manager.";
        $headers = "From: noreply@yourdomain.com";

        mail($memberEmail, $subject, $message, $headers);

        $msg = "Appointment " . strtolower($status) . " successfully.";
    } else {
        $msg = "Failed to update appointment.";
    }
}

$stmt = $appointment->getAllAppointments();
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Manage Appointments</title>
        <link rel="stylesheet" href="../../public/css/bootstrap.min.css">
    </head>
    <body>
        <div class="container mt-5">
            <h2>Appointment Requests</h2>
            <?php if (isset($msg)): ?>
                <div class="alert alert-info"><?= $msg ?></div>
            <?php endif; ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Coach</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['member_name']) ?></td>
                            <td><?= htmlspecialchars($row['coach_id']) ?></td>
                            <td><?= $row['appointment_date'] ?></td>
                            <td><?= $row['appointment_time'] ?></td>
                            <td><?= $row['status'] ?></td>
                            <td>
                                <?php if ($row['status'] == 'Pending'): ?>
                                    <a href="?action=approve&id=<?= $row['id'] ?>" class="btn btn-success btn-sm">Approve</a>
                                    <a href="?action=reject&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Reject</a>
                                <?php else: ?>
                                    <?= $row['status'] ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </body>
</html>
