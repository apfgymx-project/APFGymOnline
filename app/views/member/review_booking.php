<?php
session_start();
require_once '../config/database.php';
require_once '../models/Booking.php';

// Ensure member is logged in
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();
$booking = new Booking($db);

$member_id = $_SESSION['member_id'];

// Validate booking_id
if (!isset($_GET['booking_id'])) {
    die("Invalid booking request.");
}

$booking_id = intval($_GET['booking_id']);
$message = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating = intval($_POST['rating']);
    $feedback = trim($_POST['feedback']);

    if ($rating >= 1 && $rating <= 5) {
        if ($booking->submitReview($booking_id, $rating, $feedback)) {
            $message = "<div class='alert alert-success'>Review submitted successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Failed to submit review. Please try again.</div>";
        }
    } else {
        $message = "<div class='alert alert-warning'>Please provide a valid rating between 1 and 5.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Submit Review</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">
        <div class="container mt-5">
            <div class="card shadow-lg p-4">
                <h3 class="mb-3">Submit Your Review</h3>
                <?= $message; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Rating (1-5)</label>
                        <select name="rating" class="form-select" required>
                            <option value="">-- Select Rating --</option>
                            <option value="5">⭐⭐⭐⭐⭐ (Excellent)</option>
                            <option value="4">⭐⭐⭐⭐ (Good)</option>
                            <option value="3">⭐⭐⭐ (Average)</option>
                            <option value="2">⭐⭐ (Poor)</option>
                            <option value="1">⭐ (Very Bad)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Feedback</label>
                        <textarea name="feedback" class="form-control" rows="4" placeholder="Write your feedback here..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit Review</button>
                    <a href="my_bookings.php" class="btn btn-secondary">Back</a>
                </form>
            </div>
        </div>
    </body>
</html>
