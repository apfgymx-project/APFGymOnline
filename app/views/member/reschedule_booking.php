<?php
/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

session_start();
require_once '../config/database.php';
require_once '../models/Booking.php';

if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['booking_id'])) {
    header("Location: my_bookings.php?error=Missing booking ID");
    exit;
}

$database = new Database();
$db = $database->getConnection();
$booking = new Booking($db);

$booking_id = (int) $_GET['booking_id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_date = $_POST['booking_date'];

    if ($booking->reschedule($booking_id, $new_date, $_SESSION['member_id'])) {
        header("Location: my_bookings.php?success=Booking rescheduled successfully");
    } else {
        header("Location: my_bookings.php?error=Unable to reschedule booking");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Reschedule Booking</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">
        <div class="container mt-5">
            <h3>Reschedule Booking</h3>
            <form method="POST">
                <div class="mb-3">
                    <label for="booking_date" class="form-label">New Booking Date & Time</label>
                    <input type="datetime-local" class="form-control" id="booking_date" name="booking_date" required>
                </div>
                <button type="submit" class="btn btn-primary">Update Booking</button>
                <a href="my_bookings.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </body>
</html>

