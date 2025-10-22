<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

require_once __DIR__ . '/../../../config/Database.php';
require_once __DIR__ . '/../../../models/Notification.php';
session_start();

$db = (new Database())->getConnection();
$notif = new Notification($db);

$id = $_POST['id'] ?? 0;
$notif->markAsRead($id);
echo json_encode(['success' => true]);

