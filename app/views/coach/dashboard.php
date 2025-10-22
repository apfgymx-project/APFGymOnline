<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Require login as Coach
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Coach') {
    header("Location: ../../public/login.php");
    exit;
}

require_once "../../partials/header.php";
include_once __DIR__ . '/../common/notifications.php';

?>

<div class="container mt-5">
    <h2 class="mb-4 text-center">Coach Dashboard</h2>

    <div class="row g-4">
        <!-- Manage Bookings -->
        <div class="col-md-6">
            <div class="card shadow-sm h-100 text-center">
                <div class="card-body">
                    <h5 class="card-title">Manage Bookings</h5>
                    <p class="card-text">View all your upcoming and past appointments.</p>
                    <a href="bookings.php" class="btn btn-primary">Go to Bookings</a>
                </div>
            </div>
        </div>

        <!-- Ratings & Feedback -->
        <div class="col-md-6">
            <div class="card shadow-sm h-100 text-center">
                <div class="card-body">
                    <h5 class="card-title">Ratings & Feedback</h5>
                    <p class="card-text">See feedback from members (names hidden).</p>
                    <a href="ratings.php" class="btn btn-success">View Reviews</a>
                </div>
            </div>
        </div>

        <!-- Profile Settings -->
        <div class="col-md-6">
            <div class="card shadow-sm h-100 text-center">
                <div class="card-body">
                    <h5 class="card-title">Profile</h5>
                    <p class="card-text">Update your profile information and availability.</p>
                    <a href="update_profile.php" class="btn btn-warning">Edit Profile</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once "../../partials/footer.php"; ?>
