<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

session_start();
require_once __DIR__ . '/../../app/config/Database.php';
require_once __DIR__ . '/../../app/models/Booking.php';

// check manager
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Manager') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['action']) || !isset($_GET['id'])) {
    header("Location: bookings.php");
    exit;
}
// after $booking->updateStatus(...)
if ($action == 'confirm') {
    // insert into notifications table
    $stmt = $db->prepare("INSERT INTO notifications (user_id, role, member_id, message, status, created_at) VALUES (?, ?, ?, ?, 'unread', NOW())");
    $msg = "Your booking #{$id} has been confirmed by the manager.";
    // user_id can be null or manager id; role maybe 'Member'
    $stmt->execute([null, 'Member', $b['member_id'], $msg]);
    // optionally send email using PHP mail() or your Mailer class
}

$db = (new Database())->getConnection();
$booking = new Booking($db);

$action = $_GET['action'];
$id = intval($_GET['id']);

switch ($action) {
    case 'confirm':
        $booking->updateStatus($id, 'Confirmed');
        break;
    case 'reject':
        $booking->updateStatus($id, 'Cancelled');
        break;
    case 'complete':
        $booking->updateStatus($id, 'Completed');
        break;
}
header("Location: bookings.php");
exit;

