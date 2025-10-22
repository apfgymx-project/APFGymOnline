<?php
session_start();
require_once "../../app/config/Database.php";
require_once "../../app/models/Booking.php";

// Ensure coach is logged in
if (!isset($_SESSION['coach_id'])) {
    header("Location: /login.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();
$booking = new Booking($db);

$coach_id = $_SESSION['coach_id'];
$bookings = $booking->getBookingsByCoach($coach_id);
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>My Bookings - Coach</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            .status-badge {
                font-size: 0.9em;
                padding: 5px 10px;
                border-radius: 12px;
            }
        </style>
    </head>
    <body class="bg-light">
        <div class="container mt-5">
            <h3 class="mb-4">My Bookings</h3>

            <table class="table table-bordered table-hover bg-white shadow-sm">
                <thead class="table-dark">
                    <tr>
                        <th>Member</th>
                        <th>Booking Date</th>
                        <th>Status</th>
                        <th>Review</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($bookings)): ?>
                        <?php foreach ($bookings as $b): ?>
                            <tr>
                                <td><?= htmlspecialchars($b['member_display']); ?></td>
                                <td><?= date("F j, Y, g:i a", strtotime($b['booking_date'])); ?></td>
                                <td>
                                    <?php if ($b['status'] === 'Pending'): ?>
                                        <span class="badge bg-warning text-dark status-badge">Pending</span>
                                    <?php elseif ($b['status'] === 'Confirmed'): ?>
                                        <span class="badge bg-primary status-badge">Confirmed</span>
                                    <?php elseif ($b['status'] === 'Completed'): ?>
                                        <span class="badge bg-success status-badge">Completed</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger status-badge">Cancelled</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($b['rating'])): ?>
                                        ⭐ <?= $b['rating']; ?>/5 <br>
                                        <small><?= htmlspecialchars($b['feedback']); ?></small>
                                    <?php else: ?>
                                        <em>No review yet</em>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center">No bookings found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <a href="Dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </body>
</html>
