<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Member') {
    header("Location: ../../public/login.php");
    exit;
}

require_once "../../app/config/Database.php";
require_once "../../app/models/Booking.php";

$database = new Database();
$db = $database->getConnection();
$booking = new Booking($db);

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_id = $_POST['booking_id'];
    $rating = $_POST['rating'];
    $feedback = $_POST['feedback'];

    if ($booking->addRating($booking_id, $rating, $feedback)) {
        $message = "✅ Thank you! Your rating has been submitted.";
    } else {
        $message = "❌ Unable to submit rating. Please try again.";
    }
}

include "../partials/header.php";
?>

<div class="container mt-5">
    <h2>Rate Your Coach</h2>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label for="booking_id" class="form-label">Booking ID</label>
            <input type="number" class="form-control" id="booking_id" name="booking_id" required>
        </div>
        <div class="mb-3">
            <label for="rating" class="form-label">Rating (1-5 Stars)</label>
            <select class="form-select" id="rating" name="rating" required>
                <option value="">-- Select --</option>
                <option value="1">⭐ 1 - Poor</option>
                <option value="2">⭐ 2 - Fair</option>
                <option value="3">⭐ 3 - Good</option>
                <option value="4">⭐ 4 - Very Good</option>
                <option value="5">⭐ 5 - Excellent</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="feedback" class="form-label">Feedback</label>
            <textarea class="form-control" id="feedback" name="feedback" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Submit Rating</button>
    </form>
</div>

<?php include "../partials/footer.php"; ?>
