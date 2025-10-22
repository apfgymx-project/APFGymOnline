<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?= BASE_URL ?>app/views/member/dashboard.php">Member Panel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#memberNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="memberNavbar">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>app/views/member/book_appointment.php">Book Appointment</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>app/views/member/notifications.php">Notifications</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>app/views/member/booking_history.php">Booking History</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>app/views/member/update_profile.php">Update Profile</a></li>
                <li><a class="dropdown-item" href="<?= BASE_URL ?>app/views/member/my_bookings_calendar.php">📅 My Bookings Calendar</a></li>
                <li class="nav-item"><a class="nav-link text-danger" href="<?= BASE_URL ?>public/logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>
