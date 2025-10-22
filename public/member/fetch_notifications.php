<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */


// public/member/fetch_notifications.php
session_start();

require_once __DIR__ . '/../../app/config/Database.php';
require_once __DIR__ . '/../../app/models/Appointment.php';

if (!isset($_SESSION['member_id']) || empty($_SESSION['member_id'])) {
    header('Content-Type: application/json');
    echo json_encode(array('error' => 'not_logged_in'));
    exit;
}

$member_id = (int) $_SESSION['member_id'];

$db = new Database();
$conn = $db->getConnection();

$appointment = new Appointment($conn);
$items = $appointment->getLatestByMember($member_id, 10);
$unread = $appointment->getUnreadCount($member_id);

header('Content-Type: application/json');
echo json_encode(array('count' => $unread, 'appointments' => $items));
