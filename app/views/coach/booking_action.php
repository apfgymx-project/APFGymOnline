<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

session_start();
require_once '../config/Database.php';
require_once '../models/Booking.php';

$db = (new Database())->getConnection();
$booking = new Booking($db);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $coach_id = $_GET['coach_id'];
    $stmt = $db->prepare("
        SELECT a.id, a.start_time, a.end_time
        FROM coach_availability a
        WHERE a.coach_id = :coach_id
          AND NOT EXISTS (
              SELECT 1 FROM bookings b
              WHERE b.coach_id = a.coach_id
                AND b.booking_date BETWEEN a.start_time AND a.end_time
                AND b.status != 'Cancelled'
          )
    ");
    $stmt->execute(['coach_id' => $coach_id]);
    $availabilities = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $events = [];
    foreach ($availabilities as $a) {
        $events[] = [
            'id' => 'avail_' . $a['id'],
            'title' => 'Available Slot',
            'start' => $a['start_time'],
            'end' => $a['end_time'],
            'backgroundColor' => '#28a745',
            'textColor' => '#fff',
            'type' => 'availability'
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($events);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $member_id = $data['member_id'];
    $coach_id = $data['coach_id'];
    $start = $data['start'];

    if ($booking->hasConflict($member_id, $start)) {
        echo json_encode(['error' => 'You already have a booking at this time.']);
        exit;
    }

    if ($booking->create($member_id, $coach_id, $start)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['error' => 'Booking failed.']);
    }
}

