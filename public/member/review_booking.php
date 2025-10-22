<?php
/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

session_start();
require_once __DIR__ . '/../../app/config/Database.php';
require_once __DIR__ . '/../../app/models/Booking.php';

if (!isset($_SESSION['member_id'])) {
    header("Location: ../../public/login.php");
    exit;
}

$db = (new Database())->getConnection();
$booking = new Booking($db);

if (!isset($_GET['booking_id'])) {
    header("Location: my_bookings.php?error=Missing booking id");
    exit;
}
$booking_id = intval($_GET['booking_id']);
$member_id = $_SESSION['member_id'];

$existing = $booking->getById($booking_id);
if (!$existing || $existing['member_id'] != $member_id) {
    header("Location: my_bookings.php?error=Booking not found");
    exit;
}

if ($existing['status'] !== 'Completed') {
    header("Location: my_bookings.php?error=Reviews allowed only on completed bookings");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating = intval($_POST['rating']);
    $feedback = trim($_POST['feedback']);
    if ($rating < 1 || $rating > 5) {
        $err = "Rating must be between 1 and 5";
    } else {
        if ($booking->addRating($booking_id, $member_id, $rating, $feedback)) {
            header("Location: my_bookings.php?success=Thank you for the review");
            exit;
        } else {
            $err = "Failed to save review";
        }
    }
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Leave Review</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="container mt-4">
        <h3>Leave Review for <?= htmlspecialchars($existing['coach_name']) ?></h3>
        <?php if (isset($err)): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
        <form method="POST" class="w-50">
            <div class="mb-3">
                <label>Rating</label>
                <select name="rating" class="form-control" required>
                    <option value="">Select</option>
                    <option>1</option><option>2</option><option>3</option><option>4</option><option>5</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Feedback (optional)</label>
                <textarea name="feedback" class="form-control"></textarea>
            </div>
            <button class="btn btn-primary">Submit Review</button>
            <a href="my_bookings.php" class="btn btn-secondary">Back</a>
        </form>
    </body>
</html>

