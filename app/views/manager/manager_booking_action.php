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

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Booking.php';

$db = (new Database())->getConnection();
$booking = new Booking($db);

// Validate inputs
if (!isset($_POST['booking_id'], $_POST['action'])) {
$_SESSION['error'] = "Invalid request.";
header("Location: manager_bookings.php");
exit;
}

$bookingId = intval($_POST['booking_id']);
$action = strtolower($_POST['action']); // approve | reject

if (!in_array($action, ['approve', 'reject'])) {
$_SESSION['error'] = "Invalid action.";
header("Location: manager_bookings.php");
exit;
}

$newStatus = ($action === 'approve') ? 'Confirmed' : 'Cancelled';

// Update in DB
if ($booking->updateStatus($bookingId, $newStatus)) {
$_SESSION['success'] = "Booking successfully " . ucfirst($action) . "d.";
} else {
$_SESSION['error'] = "Failed to update booking.";
}

header("Location: manager_booking_view.php?id=" . $bookingId);
exit;
