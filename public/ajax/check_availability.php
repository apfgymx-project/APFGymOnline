<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

require_once __DIR__ . '/../../app/config/Database.php';
require_once __DIR__ . '/../../app/models/Availability.php';
require_once __DIR__ . '/../../app/models/Booking.php';

header('Content-Type: application/json');

$coach_id = isset($_GET['coach_id']) ? (int) $_GET['coach_id'] : 0;
$datetime = isset($_GET['datetime']) ? $_GET['datetime'] : '';

$db = (new Database())->getConnection();
$avail = new Availability($db);
$booking = new Booking($db);

$ok = $avail->isAvailableAt($coach_id, $datetime) && !$booking->hasConflict($coach_id, $datetime);

echo json_encode(['available' => $ok]);

