<?php

require_once 'core/Database.php';
require_once 'models/User.php';


$database = new Database();
$db = $database->getConnection();
$user = new User($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'username' => $_POST['username'],
        'password' => $_POST['password'],
        'firstname' => $_POST['firstname'],
        'lastname' => $_POST['lastname'],
        'role' => $_POST['role'],
        'status' => $_POST['status']
    ];

    $result = $user->insert($data);

    if ($result === 'duplicate') {
        header("Location: add_user.php?status=duplicate");
    } elseif ($result) {
        header("Location: add_user.php?status=success");
    } else {
        header("Location: add_user.php?status=error");
    }
}
