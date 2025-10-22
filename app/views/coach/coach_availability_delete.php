<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

if (session_status() === PHP_SESSION_NONE)
    session_start();

require_once __DIR__ . '/../../app/config/Database.php';

if (!isset($_SESSION['coach_id'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$db = (new Database())->getConnection();
$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'];

$stmt = $db->prepare("DELETE FROM coach_availability WHERE id = ? AND coach_id = ?");
$stmt->execute([$id, $_SESSION['coach_id']]);

echo json_encode(['success' => true]);

