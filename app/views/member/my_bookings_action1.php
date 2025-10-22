<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

session_start();
include 'config.php';

if (!isset($_SESSION['member_id'])) {
    echo json_encode([]);
    exit;
}

$member_id = $_SESSION['member_id'];
$action = $_GET['action'] ?? '';

if ($action == 'fetch_calendar') {
    $stmt = $conn->prepare("SELECT b.id, b.booking_date, b.status, c.name AS coach_name 
                            FROM bookings b
                            JOIN coaches c ON b.coach_id = c.id
                            WHERE b.member_id = ?");
    $stmt->bind_param("i", $member_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $events = [];
    while ($row = $result->fetch_assoc()) {
        $color = "#0d6efd"; // default blue
        if ($row['status'] == 'Confirmed')
            $color = "#198754"; // green
        elseif ($row['status'] == 'Completed')
            $color = "#6c757d"; // gray
        elseif ($row['status'] == 'Cancelled')
            $color = "#dc3545"; // red

        $events[] = [
            'id' => $row['id'],
            'title' => "Coach: " . $row['coach_name'] . " (" . $row['status'] . ")",
            'start' => $row['booking_date'],
            'color' => $color
        ];
    }

    echo json_encode($events);
    exit;
}

if ($action == 'booking_details' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT b.*, c.name AS coach_name
                            FROM bookings b
                            JOIN coaches c ON b.coach_id = c.id
                            WHERE b.member_id = ? AND b.id = ?");
    $stmt->bind_param("ii", $member_id, $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row) {
        echo json_encode([
            "id" => $row['id'],
            "coach_name" => $row['coach_name'],
            "booking_date" => date("F j, Y, g:i a", strtotime($row['booking_date'])),
            "status" => $row['status'],
            "rating" => $row['rating'],
            "feedback" => $row['feedback']
        ]);
    } else {
        echo json_encode([]);
    }
    exit;
}
// Fetch available coaches for selected time
if ($action == 'get_available_coaches' && isset($_GET['date'])) {
    $booking_date = $_GET['date'];

    // Fetch all coaches who are NOT booked at this time
    $sql = "
        SELECT id, CONCAT(firstname, ' ', lastname) AS name 
        FROM coaches 
        WHERE id NOT IN (
            SELECT coach_id FROM bookings WHERE booking_date = ?
        )
        AND status = 'Active'
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $booking_date);
    $stmt->execute();
    $result = $stmt->get_result();

    $coaches = [];
    while ($row = $result->fetch_assoc()) {
        $coaches[] = $row;
    }

    echo json_encode($coaches);
    exit;
}

