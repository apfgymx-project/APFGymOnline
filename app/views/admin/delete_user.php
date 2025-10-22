<?php

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/User.php';


if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: user_list.php?status=error");
    exit();
}

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$userId = intval($_GET['id']);
if ($user->delete($userId)) {
    header("Location: user_list.php?status=deleted");
} else {
    header("Location: user_list.php?status=error");
}
exit();
?>
