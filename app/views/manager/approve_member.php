<?php

session_start();

// Check if logged in and is Manager
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Manager') {
    header("Location: ../../login.php");
    exit;
}

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Member.php';

$database = new Database();
$db = $database->getConnection();
$member = new Member($db);

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Update status to Active
    if ($member->updateStatus($id, 'Active')) {
        $_SESSION['message'] = "Member approved successfully!";
    } else {
        $_SESSION['message'] = "Failed to approve member.";
    }
}

header("Location: member_management.php");
exit;
?>
