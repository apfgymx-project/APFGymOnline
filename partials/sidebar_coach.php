<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?= BASE_URL ?>app/views/coach/dashboard.php">Coach Panel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#coachNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="coachNavbar">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>app/views/coach/bookings.php">Bookings</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>app/views/coach/ratings.php">Ratings</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>app/views/coach/update_profile.php">Update Profile</a></li>
                <li class="nav-item"><a class="nav-link text-danger" href="<?= BASE_URL ?>public/logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>
