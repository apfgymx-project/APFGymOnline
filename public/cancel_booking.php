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

if (!isset($_GET['booking_id'])) {
    header("Location: member/my_bookings.php?error=Invalid request");
    exit;
}

$db = (new Database())->getConnection();
$booking = new Booking($db);

$booking_id = intval($_GET['booking_id']);
$member_id = $_SESSION['member_id'];

// try cancel
if ($booking->cancelByMember($booking_id, $member_id)) {
    header("Location: member/my_bookings.php?success=Booking cancelled successfully");
} else {
    header("Location: member/my_bookings.php?error=Failed to cancel booking");
}
exit;

