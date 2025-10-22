<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../app/config/config.php';

// Check login
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit;
}

// Role-based dashboard loader
switch ($_SESSION['role']) {
    case 'Admin':
        require_once __DIR__ . '/../app/views/admin/dashboard.php';
        break;

    case 'Manager':
        require_once __DIR__ . '/../app/views/manager/dashboard.php';
        break;

    case 'Member':
        require_once __DIR__ . '/../app/views/member/dashboard.php';
        break;

    default:
        echo "<div style='text-align:center; margin-top:50px;'>
                <h2>Unauthorized Access</h2>
                <p>Please <a href='logout.php'>log out</a> and log in with a valid account.</p>
              </div>";
        break;
}
