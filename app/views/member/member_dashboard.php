<?php
if (session_status() === PHP_SESSION_NONE)
    session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Member') {
    header("Location: ../../public/login.php");
    exit;
}

require_once "../../partials/header.php";
require_once "../../partials/sidebar_member.php";
include_once __DIR__ . '/../common/notifications.php';

?>
<div class="container mt-4">
    <h2 class="mb-4">Welcome, <?= htmlspecialchars($_SESSION['fullname']); ?>!</h2>

    <div class="row g-4">
        <!-- Book Appointment -->
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <i class="bi bi-calendar-plus display-4 text-primary"></i>
                    <h5 class="mt-3">Book Appointment</h5>
                    <a href="book_appointment.php" class="btn btn-sm btn-outline-primary mt-2">Go</a>
                </div>
            </div>
        </div>

        <!-- Notifications -->
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <i class="bi bi-bell display-4 text-warning"></i>
                    <h5 class="mt-3">Notifications</h5>
                    <a href="notifications.php" class="btn btn-sm btn-outline-warning mt-2">View</a>
                </div>
            </div>
        </div>

        <!-- Booking History -->
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <i class="bi bi-clock-history display-4 text-success"></i>
                    <h5 class="mt-3">Booking History</h5>
                    <a href="booking_history.php" class="btn btn-sm btn-outline-success mt-2">View</a>
                </div>
            </div>
        </div>

        <!-- Profile -->
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <i class="bi bi-person-circle display-4 text-info"></i>
                    <h5 class="mt-3">Update Profile</h5>
                    <a href="update_profile.php" class="btn btn-sm btn-outline-info mt-2">Edit</a>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    (function () {
        function refreshNotifications() {
            $.ajax({
                url: 'member/fetch_notifications.php', // adjust path relative to the page
                method: 'GET',
                dataType: 'json',
                success: function (res) {
                    if (res.error) {
                        console.log('Notif error', res.error);
                        return;
                    }
                    $('#notifCount').text(res.count || 0);

                    var list = $('#notifList');
                    list.empty();
                    if (res.appointments && res.appointments.length) {
                        res.appointments.forEach(function (a) {
                            var txt = '<a href="#" class="list-group-item list-group-item-action">' +
                                    '<strong>' + (a.coach_name || 'Coach') + '</strong><br/>' +
                                    a.appointment_date + ' ' + a.appointment_time +
                                    '<div class="small text-muted">' + a.status + '</div>' +
                                    '</a>';
                            list.append(txt);
                        });
                    } else {
                        list.append('<div class="dropdown-item text-muted">No notifications</div>');
                    }
                }
            });
        }

        // initial fetch + polling every 5 seconds
        refreshNotifications();
        setInterval(refreshNotifications, 5000);
    })();
</script>

<?php require_once "../../partials/footer.php"; ?>
