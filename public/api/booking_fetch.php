<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

// public/api/booking_fetch.php
session_start();
require_once __DIR__ . '/../../app/config/Database.php';
require_once __DIR__ . '/../../app/models/Booking.php';

$db = (new Database())->getConnection();
$booking = new Booking($db);

header('Content-Type: application/json');

// use role to decide data returned
if (isset($_SESSION['role']) && $_SESSION['role'] === 'Member') {
    $member_id = $_SESSION['member_id'];
    $data = $booking->getBookingsByMember($member_id);
    echo json_encode($data);
    exit;
} elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'Manager') {
    // manager: return today's bookings
    $data = $booking->getToday();
    echo json_encode($data);
    exit;
} else {
    echo json_encode([]);
    exit;
}

