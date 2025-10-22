<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

// public/ajax/fetch_availability.php
require_once __DIR__ . '/../../app/config/Database.php';
require_once __DIR__ . '/../../app/models/Availability.php';

header('Content-Type: application/json');

$coach_id = isset($_GET['coach_id']) ? (int) $_GET['coach_id'] : 0;
if (!$coach_id) {
    echo json_encode(['error' => 'Missing coach_id']);
    exit;
}

$db = (new Database())->getConnection();
$avail = new Availability($db);
$rows = $avail->getByCoach($coach_id);

// return FullCalendar-ready businessHours + raw
echo json_encode([
    'businessHours' => $avail->getBusinessHoursForCoach($coach_id),
    'raw' => $rows
]);

