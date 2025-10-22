<?php

session_start();
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Coach.php';

// Check Manager role
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Manager') {
    header("Location: ../login.php");
    exit;
}

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: coach_list.php?error=missing_id");
    exit;
}

$coach_id = intval($_GET['id']);

$database = new Database();
$db = $database->getConnection();
$coach = new Coach($db);

// Attempt to delete the coach
if ($coach->delete($coach_id)) {
    header("Location: coach_list.php?deleted=1");
} else {
    header("Location: coach_list.php?error=delete_failed");
}
exit;
