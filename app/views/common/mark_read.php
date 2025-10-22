<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

session_start();
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Notification.php';

$db = (new Database())->getConnection();
$notification = new Notification($db);

$user_id = $_SESSION['user_id'] ?? 0;
$role = $_SESSION['role'] ?? '';

$notification->markAsRead($user_id, $role);

echo json_encode(['success' => true]);

