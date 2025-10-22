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
if (!$id) {
    header("Location: member_management.php");
    exit;
}

$data = $member->getById($id);
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Member Details</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="container mt-4">
        <h2>Member Details</h2>
        <table class="table table-bordered">
            <tr><th>ID</th><td><?= $data['id'] ?></td></tr>
            <tr><th>Full Name</th><td><?= $data['first_name'] . ' ' . $data['last_name'] ?></td></tr>
            <tr><th>Email</th><td><?= $data['email'] ?></td></tr>
            <tr><th>Gender</th><td><?= $data['gender'] ?></td></tr>
            <tr><th>Birthday</th><td><?= $data['birthday'] ?></td></tr>
            <tr><th>Status</th><td><?= $data['status'] ?></td></tr>
        </table>
        <a href="member_management.php" class="btn btn-secondary">Back</a>
    </body>
</html>
