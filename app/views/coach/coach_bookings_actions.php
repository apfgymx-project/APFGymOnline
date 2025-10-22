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

    $query = "SELECT b.id, b.booking_date, b.status, m.name AS member_name
              FROM bookings b
              JOIN members m ON b.member_id = m.id
              WHERE b.coach_id = :coach_id";
    $stmt = $db->prepare($query);
    $stmt->execute(['coach_id' => $coach_id]);
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $events = [];
    foreach ($bookings as $b) {
        $color = match ($b['status']) {
            'Pending' => '#ffc107',
            'Confirmed' => '#0d6efd',
            'Completed' => '#198754',
            'Cancelled' => '#dc3545',
            default => '#6c757d',
        };

        $events[] = [
            'id' => $b['id'],
            'title' => "{$b['member_name']} ({$b['status']})",
            'start' => $b['booking_date'],
            'backgroundColor' => $color,
            'borderColor' => $color,
            'textColor' => '#fff',
            'status' => $b['status'],
            'member_name' => $b['member_name']
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($events);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if ($data['action'] === 'complete' && !empty($data['booking_id'])) {
        $query = "UPDATE bookings SET status = 'Completed' 
                  WHERE id = :id AND status = 'Confirmed'";
        $stmt = $db->prepare($query);
        $success = $stmt->execute(['id' => $data['booking_id']]);

        echo json_encode(['success' => $success]);
        exit;
    }

    echo json_encode(['error' => 'Invalid action.']);
}
