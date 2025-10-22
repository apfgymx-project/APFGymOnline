<?php

// app/api/fetch_notifications.php

header('Content-Type: application/json');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Notification.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    echo json_encode(array('count' => 0, 'notifications' => array()));
    exit;
}

try {
    $database = new Database();
    $db = $database->getConnection();
    $notification = new Notification($db);

    $user_id = (int) $_SESSION['user_id'];
    $role = (string) $_SESSION['role'];

    $data = $notification->getNotifications($user_id, $role);
    if (!is_array($data)) {
        $data = array();
    }

    // Count unread (compatible with older PHP)
    $unreadCount = 0;
    foreach ($data as $n) {
        if (isset($n['status']) && $n['status'] === 'unread') {
            $unreadCount++;
        }
    }

    echo json_encode(array(
        'count' => $unreadCount,
        'notifications' => $data
    ));
    exit;
} catch (Exception $e) {
    // On error return empty structure (don't expose internal error by default)
    echo json_encode(array('count' => 0, 'notifications' => array()));
    exit;
}
