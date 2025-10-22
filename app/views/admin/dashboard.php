<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if Admin is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../../public/login.php");
    exit;
}

// Load config for BASE_URL constant
require_once __DIR__ . '/../../config/config.php';
include_once __DIR__ . '/../common/notifications.php';

// Include header (with navbar)
include ROOT_PATH . 'partials/header.php';
?>

<div class="container mt-5 mb-5">
    <h1 class="mb-4 text-center">Welcome, Admin</h1>

    <div class="row g-4">
        <!-- User Management Card -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100 dashboard-card text-center">
                <div class="card-body">
                    <h5 class="card-title">User Management</h5>
                    <p class="card-text">Add, edit, or delete users, and manage their roles.</p>
                    <a href="<?= BASE_URL ?>app/views/admin/user_list.php" class="btn btn-primary">Go to Users</a>
                </div>
            </div>
        </div>

        <!-- Booking Management (Placeholder) -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100 dashboard-card text-center">
                <div class="card-body">
                    <h5 class="card-title">Booking Management</h5>
                    <p class="card-text">View and manage gym bookings efficiently.</p>
                    <a href="#" class="btn btn-secondary disabled">Coming Soon</a>
                </div>
            </div>
        </div>

        <!-- Reports (Placeholder) -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100 dashboard-card text-center">
                <div class="card-body">
                    <h5 class="card-title">Reports</h5>
                    <p class="card-text">Generate activity and financial reports.</p>
                    <a href="#" class="btn btn-secondary disabled">Coming Soon</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include ROOT_PATH . 'partials/footer.php'; ?>
