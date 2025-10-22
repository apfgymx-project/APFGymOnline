<?php
/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Auth check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Manager') {
    header("Location: ../../public/login.php");
    exit;
}

require_once __DIR__ . '/../../../partials/header.php';
require_once __DIR__ . '/../../../partials/sidebar_manager.php';
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Booking.php';

$db = (new Database())->getConnection();
$booking = new Booking($db);

// Validate booking ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = "Invalid booking ID.";
    header("Location: manager_bookings.php");
    exit;
}

$bookingId = intval($_GET['id']);
$details = $booking->getBookingById($bookingId);

if (!$details) {
    $_SESSION['error'] = "Booking not found.";
    header("Location: manager_bookings.php");
    exit;
}
?>

<div class="container mt-4" style="margin-left: 250px;">
    <h2 class="mb-4">📖 Booking Details</h2>

    <div class="card shadow-sm">
        <div class="card-header bg-info text-white">
            Booking #<?= htmlspecialchars($details['id']); ?>
        </div>
        <div class="card-body">
            <p><strong>Member:</strong> <?= htmlspecialchars($details['member_name']); ?></p>
            <p><strong>Coach:</strong> <?= htmlspecialchars($details['coach_name']); ?></p>
            <p><strong>Date:</strong> <?= htmlspecialchars($details['booking_date']); ?></p>
            <p><strong>Status:</strong> 
                <span class="badge 
                <?= $details['status'] === 'approved' ? 'bg-success' :
                        ($details['status'] === 'rejected' ? 'bg-danger' : 'bg-warning');
                ?>">
                          <?= htmlspecialchars(ucfirst($details['status'])); ?>
                </span>
            </p>
            <?php if (!empty($details['feedback'])): ?>
                <p><strong>Feedback:</strong> <?= htmlspecialchars($details['feedback']); ?></p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Actions -->
    <div class="mt-3">
        <?php if ($details['status'] === 'pending'): ?>
            <form action="manager_booking_action.php" method="POST" class="d-inline">
                <input type="hidden" name="booking_id" value="<?= $details['id']; ?>">
                <button type="submit" name="action" value="approve" class="btn btn-success"
                        onclick="return confirm('Approve this booking?');">Approve</button>
            </form>
            <form action="manager_booking_action.php" method="POST" class="d-inline">
                <input type="hidden" name="booking_id" value="<?= $details['id']; ?>">
                <button type="submit" name="action" value="reject" class="btn btn-danger"
                        onclick="return confirm('Reject this booking?');">Reject</button>
            </form>
        <?php endif; ?>
        <a href="manager_bookings.php" class="btn btn-secondary">⬅ Back to Dashboard</a>
    </div>
</div>

<?php require_once __DIR__ . '/../../../partials/footer.php'; ?>
