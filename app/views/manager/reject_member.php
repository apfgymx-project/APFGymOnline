<?php

session_start();

// Check if logged in and is Manager
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Manager') {
    header("Location: ../../login.php");
    exit;
}

require_once __DIR__ . '/../../app/config/Database.php';
require_once __DIR__ . '/../../app/models/Member.php';

$database = new Database();
$db = $database->getConnection();
$member = new Member($db);

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Update status to Rejected
    if ($member->updateStatus($id, 'Rejected')) {
        $_SESSION['message'] = "Member rejected successfully!";
    } else {
        $_SESSION['message'] = "Failed to reject member.";
    }
}

header("Location: member_management.php");
exit;
?>
