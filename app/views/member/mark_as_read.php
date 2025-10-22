<?php

require_once "../app/config/Database.php";
require_once "../app/models/Notification.php";

$database = new Database();
$db = $database->connect();
$notification = new Notification($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $notification_id = $_POST['id'];
    if ($notification->markAsRead($notification_id)) {
        echo "Success";
    } else {
        echo "Error";
    }
}
?>
