<?php
if (session_status() === PHP_SESSION_NONE)
    session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Manager') {
    header("Location: ../../public/login.php");
    exit;
}

require_once __DIR__ . '/../../../partials/header.php';
require_once __DIR__ . '/../../../partials/sidebar_manager.php';
require_once __DIR__ . '/../../config/database.php';
include_once __DIR__ . '/../common/notifications.php';

$db = new Database();
$conn = $db->getConnection();
?>
<div class="sidebar bg-dark text-white position-fixed" style="width:250px; height:100vh; top:0; left:0;">
    <div class="p-3 border-bottom">
        <h4 class="mb-0 fw-bold">Manager Panel</h4>
    </div>
    <ul class="nav flex-column mt-3">
        <li class="nav-item">
            <a class="nav-link text-white" href="/manager/dashboard.php">
                🏠 Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="/manager/reports.php">
                📑 Reports
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="/manager/bookings.php">
                📅 View Bookings
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="/manager/ratings.php">
                ⭐ Ratings & Feedback
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="/manager/coaches.php">
                🧑‍🏫 Manage Coaches
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="/manager/members.php">
                👥 Manage Members
            </a>
        </li>
    </ul>
    <div class="p-3 border-top">
        <a href="/logout.php" class="btn btn-danger w-100">🚪 Logout</a>
    </div>
</div>


<?php require_once __DIR__ . '/../../../partials/footer.php'; ?>
