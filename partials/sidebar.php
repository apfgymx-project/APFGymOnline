<?php
// sidebar.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$role = $_SESSION['role'] ?? 'Guest';
$fullname = $_SESSION['fullname'] ?? '';
?>
<!-- Sidebar toggle button (mobile) -->
<nav class="navbar navbar-dark bg-dark d-lg-none">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?= BASE_URL ?>index.php">APF Booking</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
    </div>
</nav>

<!-- Sidebar (offcanvas for mobile, fixed for desktop) -->
<div class="offcanvas-lg offcanvas-start bg-light" tabindex="-1" id="sidebarMenu" style="width:250px;">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">APF Booking</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column p-3">
        <!-- User Info -->
        <?php if ($role !== 'Guest'): ?>
            <div class="mb-3">
                <strong><?= htmlspecialchars($fullname) ?></strong><br>
                <small class="text-muted"><?= $role ?></small>
            </div>
        <?php endif; ?>

        <ul class="nav nav-pills flex-column mb-auto">
            <?php if ($role === 'Admin'): ?>
                <li><a href="<?= BASE_URL ?>app/views/admin/dashboard.php" class="nav-link">Dashboard</a></li>
                <li><a href="<?= BASE_URL ?>app/views/admin/carousel_list.php" class="nav-link">Carousel</a></li>
            <?php elseif ($role === 'Manager'): ?>
                <li><a href="<?= BASE_URL ?>app/views/manager/dashboard.php" class="nav-link">Dashboard</a></li>
                <li><a href="<?= BASE_URL ?>app/views/manager/member_management.php" class="nav-link">Members</a></li>
                <li><a href="<?= BASE_URL ?>app/views/manager/coach_list.php" class="nav-link">Coaches</a></li>
            <?php elseif ($role === 'Member'): ?>
                <li><a href="<?= BASE_URL ?>app/views/member/dashboard.php" class="nav-link">My Dashboard</a></li>
                <li><a href="<?= BASE_URL ?>app/views/member/bookings.php" class="nav-link">My Bookings</a></li>
            <?php endif; ?>
        </ul>

        <hr>
        <div>
            <?php if ($role !== 'Guest'): ?>
                <a href="<?= BASE_URL ?>public/logout.php" class="btn btn-outline-danger w-100">Logout</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>public/login.php" class="btn btn-outline-primary w-100">Login</a>
            <?php endif; ?>
        </div>
    </div>
</div>
