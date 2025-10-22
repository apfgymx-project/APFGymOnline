<?php

session_start();
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Member.php';

if ($_SESSION['role'] !== 'Manager') {
    header("Location: ../login.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();
$member = new Member($db);

$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $db->prepare("DELETE FROM members WHERE id = :id");
    $stmt->bindParam(":id", $id);
    $stmt->execute();
}

header("Location: member_management.php");
exit;
