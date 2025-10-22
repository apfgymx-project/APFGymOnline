<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
//my_bookings_action
session_start();
require_once '../config/Database.php';
$db = (new Database())->getConnection();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
$coach_id = $_GET['coach_id'] ?? null;
$date = $_GET['date'] ?? null;

if (!$coach_id ||!$date) {
echo json_encode([]);
exit;
}

// Get day name (e.g. Monday)
$dayOfWeek = date('l', strtotime($date));

// Fetch coach availability for that day
$availQuery = "SELECT start_time, end_time 
                   FROM coach_availability 
                   WHERE coach_id = :coach_id 
                     AND day_of_week = :day";
$stmtAvail = $db->prepare($availQuery);
$stmtAvail->execute(['coach_id' => $coach_id, 'day' => $dayOfWeek]);
$availabilities = $stmtAvail->fetchAll(PDO::FETCH_ASSOC);

// Fetch booked sessions for that date
$bookQuery = "SELECT booking_date 
                  FROM bookings 
                  WHERE coach_id = :coach_id 
                    AND DATE(booking_date) = :booking_date";
$stmtBook = $db->prepare($bookQuery);
$stmtBook->execute(['coach_id' => $coach_id, 'booking_date' => $date]);
$booked = $stmtBook->fetchAll(PDO::FETCH_ASSOC);

$events = [];

foreach ($availabilities as $a) {
$start = "{$date} {$a['start_time']}";
$end = "{$date} {$a['end_time']}";
$events[] = [
'title' => 'Available',
 'start' => $start,
 'end' => $end,
 'backgroundColor' => '#198754',
 'borderColor' => '#198754',
 'textColor' => '#fff',
 'available' => true
];
}

foreach ($booked as $b) {
$start = $b['booking_date'];
$events[] = [
'title' => 'Booked',
 'start' => $start,
 'backgroundColor' => '#dc3545',
 'borderColor' => '#dc3545',
 'textColor' => '#fff',
 'available' => false
];
}

echo json_encode($events);
exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$data = json_decode(file_get_contents('php://input'), true);

if ($data['action'] === 'book') {
$member_id = $_SESSION['member_id'] ?? null;
$coach_id = $data['coach_id'] ?? null;
$datetime = $data['datetime'] ?? null;

if (!$member_id ||!$coach_id ||!$datetime) {
echo json_encode(['error' => 'Missing required data.']);
exit;
}

// Check conflict
$check = $db->prepare("
            SELECT COUNT(*) FROM bookings
            WHERE coach_id = :coach_id
              AND ABS(TIMESTAMPDIFF(MINUTE, booking_date, :datetime)) < 60
        ");
$check->execute(['coach_id' => $coach_id, 'datetime' => $datetime]);
if ($check->fetchColumn() > 0) {
echo json_encode(['error' => 'This time is already booked.']);
exit;
}

// Verify coach availability for that time
$dayOfWeek = date('l', strtotime($datetime));
$time = date('H:i:s', strtotime($datetime));
$avail = $db->prepare("
            SELECT COUNT(*) FROM coach_availability
            WHERE coach_id = :coach_id
              AND day_of_week = :day
              AND start_time <= :time
              AND end_time >= :time
        ");
$avail->execute(['coach_id' => $coach_id, 'day' => $dayOfWeek, 'time' => $time]);
if ($avail->fetchColumn() == 0) {
echo json_encode(['error' => 'Selected time is outside coach availability.']);
exit;
}

// Insert booking
$insert = $db->prepare("
            INSERT INTO bookings (member_id, coach_id, booking_date, status)
            VALUES (:member_id, :coach_id, :booking_date, 'Pending')
        ");
$success = $insert->execute([
'member_id' => $member_id,
 'coach_id' => $coach_id,
 'booking_date' => $datetime
]);

echo json_encode(['success' => $success]);
exit;
}
}
