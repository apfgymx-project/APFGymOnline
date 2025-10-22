<?php require_once __DIR__ . '/../app/config/config.php'; ?>

<nav id="sidebar" class="bg-dark text-white p-3 position-fixed vh-100" style="width:250px;">
    <h4 class="mb-4">Manager Panel</h4>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="<?= BASE_URL ?>public/dashboard.php" class="nav-link text-white">🏠 Dashboard</a>
        </li>
        <li class="nav-item">
            <a href="<?= BASE_URL ?>public/manager/reports.php" class="nav-link text-white">📊 Reports</a>
        </li>
        <li class="nav-item">
            <a href="<?= BASE_URL ?>public/manager/bookings.php" class="nav-link text-white">📅 View Bookings</a>
        </li>
        <li class="nav-item">
            <a href="<?= BASE_URL ?>public/manager/ratings.php" class="nav-link text-white">⭐ Ratings & Feedback</a>
        </li>
        <li class="nav-item">
            <a href="<?= BASE_URL ?>public/manager/coaches.php" class="nav-link text-white">👨‍🏫 Manage Coaches</a>
        </li>
        <li class="nav-item">
            <a href="<?= BASE_URL ?>public/manager/members.php" class="nav-link text-white">👥 Manage Members</a>
        </li>
        <li class="nav-item mt-3">
            <a href="<?= BASE_URL ?>logout.php" class="btn btn-danger w-100">🚪 Logout</a>
        </li>
    </ul>


</nav>


<!-- Toggle Button for Mobile -->
<button class="btn btn-dark d-md-none m-2" id="sidebarToggle">☰ Menu</button>

<script>
    const sidebar = document.getElementById("sidebar");
    const toggle = document.getElementById("sidebarToggle");

    toggle.addEventListener("click", () => {
        sidebar.classList.toggle("d-none");
    });
</script>
