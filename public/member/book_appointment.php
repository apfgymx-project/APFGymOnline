<?php
/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

session_start();
require_once __DIR__ . '/../../app/config/Database.php';
require_once __DIR__ . '/../../app/models/Booking.php';
require_once __DIR__ . '/../../app/models/Coach.php';

// Ensure member
if (!isset($_SESSION['member_id'])) {
    header("Location: ../login.php");
    exit;
}

$db = (new Database())->getConnection();
$booking = new Booking($db);
$coachModel = new Coach($db);

$message = '';
$coaches = $coachModel->getAll(); // implement getAll() in Coach model if not present

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $coach_id = intval($_POST['coach_id']);
    $datetime = trim($_POST['booking_datetime']); // expect 'YYYY-MM-DDTHH:MM' from datetime-local
    // convert to MySQL datetime
    $booking_date = str_replace('T', ' ', $datetime) . ':00';
    $member_id = $_SESSION['member_id'];

    if ($booking->create($member_id, $coach_id, $booking_date)) {
        $message = "<div class='alert alert-success'>Booking request submitted. Please wait for approval.</div>";
    } else {
        $message = "<div class='alert alert-danger'>Unable to submit booking. Try again.</div>";
    }
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Book Appointment</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="container mt-4">
        <h3>Book Appointment</h3>
        <?= $message ?>
        <form method="POST" class="w-50">
            <div class="mb-3">
                <label>Choose Coach</label>
                <select name="coach_id" class="form-control" required>
                    <option value="">Select Coach</option>
                    <?php foreach ($coaches as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['fullname']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label>Booking Date & Time</label>
                <input type="datetime-local" name="booking_datetime" class="form-control" required>
                <small class="text-muted">Choose preferred date & time.</small>
            </div>
            <button class="btn btn-primary">Request Booking</button>
            <a href="../member/my_bookings.php" class="btn btn-secondary">My Bookings</a>
        </form>
    </body>
</html>

