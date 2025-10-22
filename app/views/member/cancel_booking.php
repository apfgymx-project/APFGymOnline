<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */


session_start();
require_once '../config/database.php';
require_once '../models/Booking.php';

// Ensure member is logged in
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['booking_id'])) {
    header("Location: my_bookings.php?error=Invalid request");
    exit;
}

$booking_id = (int) $_GET['booking_id'];
$member_id = $_SESSION['member_id'];

$database = new Database();
$db = $database->getConnection();
$booking = new Booking($db);

// 1. Fetch booking and validate ownership
$currentBooking = $booking->getById($booking_id);

if (!$currentBooking || $currentBooking['member_id'] != $member_id) {
    header("Location: my_bookings.php?error=Booking not found");
    exit;
}

// 2. Allow cancel only if Pending or Confirmed
if (!in_array($currentBooking['status'], ['Pending', 'Confirmed'])) {
    header("Location: my_bookings.php?error=Booking cannot be cancelled");
    exit;
}

// 3. Cancel booking
$success = $booking->updateStatus($booking_id, 'Cancelled');

if ($success) {
    header("Location: my_bookings.php?success=Booking cancelled successfully");
} else {
    header("Location: my_bookings.php?error=Failed to cancel booking");
}
exit;
