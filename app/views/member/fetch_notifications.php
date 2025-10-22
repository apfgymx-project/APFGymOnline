<?php
require_once "../../app/config/Database.php";
require_once "../../app/models/Appointment.php";

// Start session to get member's ID
session_start();

// Check if the member is logged in
$member_id = $_SESSION['member_id'] ?? 0;
if ($member_id === 0) {
    echo json_encode(['error' => 'Member not logged in']);
    exit;
}

// Database connection
$db = new Database();
$conn = $db->getConnection();

// Appointment object
$appointment = new Appointment($conn);

// Fetch the latest appointments and the unread count
$appointments = $appointment->getLatestAppointments($member_id);
$unreadCount = $appointment->getUnreadCount($member_id);

// Response structure
$response = [
    "count" => $unreadCount, // Unread notifications count
    "appointments" => $appointments // Latest appointments
];

// Return JSON response
echo json_encode($response);
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Notifications</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    </head>
    <body>
        <div class="container mt-5">
            <h2>Appointment Notifications</h2>
            <!-- Notification Badge -->
            <div id="notifCount" class="badge bg-primary">0</div> 

            <!-- Notifications List -->
            <div id="notifList" class="list-group mt-3">
                <!-- Notifications will be dynamically inserted here -->
            </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
            // Function to fetch notifications and appointments
            function fetchNotifications() {
                $.ajax({
                    url: 'fetch_notifications.php', // This PHP file will return JSON
                    type: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        if (response.count > 0) {
                            // Update the notification badge count
                            $('#notifCount').text(response.count);

                            // Clear existing appointments and add new ones
                            $('#notifList').empty();
                            response.appointments.forEach(function (appointment) {
                                var notifItem = `
                                <a href="#" class="list-group-item list-group-item-action">
                                    <strong>${appointment.title}</strong><br>
                                    ${appointment.appointment_date}
                                </a>
                            `;
                                $('#notifList').prepend(notifItem); // Add new notifications at the top
                            });
                        }
                    },
                    error: function () {
                        console.error('Error fetching notifications');
                    }
                });
            }

            // Poll every 5 seconds for new notifications/appointments
            setInterval(fetchNotifications, 5000); // Poll every 5 seconds

            // Initial fetch on page load
            $(document).ready(function () {
                fetchNotifications();
            });
        </script>
    </body>
</html>
