<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

require_once __DIR__ . '/../../app/config/Database.php';
require_once __DIR__ . '/../../app/models/Notification.php';

header('Content-Type: application/json');
session_start();

$db = (new Database())->getConnection();
$notif = new Notification($db);

// adapt to session: if member logged in, pass member_id
$role = $_SESSION['role'] ?? null;
$member_id = $_SESSION['member_id'] ?? null;

$data = $notif->fetchForUser($role, $member_id);
$count = $notif->getUnreadCount($role, $member_id);

echo json_encode(['count' => $count, 'items' => $data]);

