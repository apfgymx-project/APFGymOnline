<?php
/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

session_start();
require_once __DIR__ . '/../app/config/Database.php';
require_once __DIR__ . '/../app/models/Booking.php';

if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit;
}

$db = (new Database())->getConnection();
$booking = new Booking($db);

if (!isset($_GET['booking_id'])) {
    header("Location: member/my_bookings.php?error=Missing booking id");
    exit;
}

$booking_id = intval($_GET['booking_id']);
$member_id = $_SESSION['member_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dt = $_POST['booking_datetime']; // datetime-local format
    $booking_date = str_replace('T', ' ', $dt) . ':00';
    if ($booking->reschedule($booking_id, $booking_date, $member_id)) {
        header("Location: member/my_bookings.php?success=Booking rescheduled");
    } else {
        header("Location: member/my_bookings.php?error=Unable to reschedule");
    }
    exit;
}

// GET: show form
$existing = $booking->getById($booking_id);
if (!$existing || $existing['member_id'] != $member_id) {
    header("Location: member/my_bookings.php?error=Booking not found");
    exit;
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Reschedule Booking</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="container mt-4">
        <h3>Reschedule Booking</h3>
        <form method="POST" class="w-50">
            <div class="mb-3">
                <label>New Date & Time</label>
                <?php
                $dt = date('Y-m-d\TH:i', strtotime($existing['booking_date']));
                ?>
                <input type="datetime-local" name="booking_datetime" class="form-control" value="<?= $dt ?>" required>
            </div>
            <button class="btn btn-primary">Update</button>
            <a href="member/my_bookings.php" class="btn btn-secondary">Cancel</a>
        </form>
    </body>
</html>

