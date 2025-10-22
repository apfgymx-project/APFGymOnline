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

// Connect DB
$database = new Database();
$db = $database->getConnection();
$booking = new Booking($db);

$message = "";

// If form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $member_id = $_SESSION['member_id'];
    $coach_id = $_POST['coach_id'];
    $date = $_POST['booking_date'];
    $time = $_POST['booking_time'];

    if ($booking->createBooking($member_id, $coach_id, $date, $time)) {
        $message = "✅ Appointment booked successfully! Awaiting coach confirmation.";
    } else {
        $message = "❌ Failed to book appointment. Please try again.";
    }
}

// Fetch available coaches
$stmt = $db->query("SELECT id, name FROM coaches");
$coaches = $stmt->fetchAll(PDO::FETCH_ASSOC);

include "../partials/header.php";
?>

<div class="container mt-5">
    <h2 class="mb-4">Book an Appointment</h2>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label for="coach_id" class="form-label">Select Coach</label>
            <select class="form-select" id="coach_id" name="coach_id" required>
                <option value="">-- Choose Coach --</option>
                <?php foreach ($coaches as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="booking_date" class="form-label">Select Date</label>
            <input type="date" class="form-control" id="booking_date" name="booking_date" required>
        </div>

        <div class="mb-3">
            <label for="booking_time" class="form-label">Select Time</label>
            <input type="time" class="form-control" id="booking_time" name="booking_time" required>
        </div>

        <button type="submit" class="btn btn-success">Book Appointment</button>
    </form>
</div>

<?php include "../partials/footer.php"; ?>
