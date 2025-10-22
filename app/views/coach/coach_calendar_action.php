<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../../app/config/Database.php';
require_once __DIR__ . '/../../app/models/Booking.php';

if (!isset($_SESSION['coach_id'])) {
echo json_encode(['error' => 'Unauthorized']);
exit;
}

$db = (new Database())->getConnection();
$booking = new Booking($db);
$coach_id = $_SESSION['coach_id'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
$bookings = $booking->getByCoach($coach_id);

// Fetch availability slots
$stmt = $db->prepare("SELECT id, start_time, end_time FROM coach_availability WHERE coach_id = ?");
$stmt->execute([$coach_id]);
$availability = $stmt->fetchAll(PDO::FETCH_ASSOC);

$events = [];

// Add booked sessions
foreach ($bookings as $b) {
$events[] = [
'id' => 'booking_' . $b['id'],
 'title' => 'Session with ' . $b['member_name'],
 'start' => $b['booking_date'],
 'end' => date('Y-m-d H:i:s', strtotime($b['booking_date'] . ' +1 hour')),
 'status' => $b['status'],
 'backgroundColor' => match ($b['status']) {
'Confirmed' => '#007bff',
 'Pending' => '#ffc107',
 'Completed' => '#28a745',
 default => '#dc3545',
 },
 'editable' => false
];
}

// Add availability slots
foreach ($availability as $a) {
$events[] = [
'id' => 'avail_' . $a['id'],
 'title' => 'Available Slot',
 'start' => $a['start_time'],
 'end' => $a['end_time'],
 'backgroundColor' => '#17a2b8',
 'borderColor' => '#117a8b',
 'textColor' => '#fff',
 'editable' => true
];
}

header('Content-Type: application/json');
echo json_encode($events);
exit;
}

// Handle POST — add new availability
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$data = json_decode(file_get_contents('php://input'), true);
$start = $data['start'];
$end = $data['end'];

$stmt = $db->prepare("INSERT INTO coach_availability (coach_id, start_time, end_time) VALUES (?, ?, ?)");
$stmt->execute([$coach_id, $start, $end]);

echo json_encode(['success' => true]);
exit;
}
