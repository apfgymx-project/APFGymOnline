<?php
/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

session_start();
require_once '../config/Database.php';
require_once '../models/Booking.php';

if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();
$booking = new Booking($db);

$coach_id = $_GET['coach_id'] ?? null;
if (!$coach_id) {
    echo "<p>No coach selected.</p>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Book a Coach</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/main.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/main.min.js"></script>
    </head>
    <body class="bg-light">
        <div class="container mt-4">
            <h3 class="mb-4">Book a Session with Coach #<?= htmlspecialchars($coach_id); ?></h3>
            <div id="calendar"></div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const calendarEl = document.getElementById('calendar');
                const memberId = <?= json_encode($_SESSION['member_id']); ?>;
                const coachId = <?= json_encode($coach_id); ?>;

                const calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'timeGridWeek',
                    selectable: false,
                    height: 'auto',
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek,timeGridDay'
                    },
                    events: 'booking_action.php?coach_id=' + coachId,

                    eventClick: function (info) {
                        const event = info.event;

                        if (event.extendedProps.type === 'availability') {
                            if (confirm(`Book this slot?\n\n${event.start.toLocaleString()} - ${event.end.toLocaleString()}`)) {
                                fetch('booking_action.php', {
                                    method: 'POST',
                                    headers: {'Content-Type': 'application/json'},
                                    body: JSON.stringify({
                                        member_id: memberId,
                                        coach_id: coachId,
                                        start: event.startStr,
                                        end: event.endStr
                                    })
                                })
                                        .then(res => res.json())
                                        .then(data => {
                                            if (data.success) {
                                                alert("Booking confirmed!");
                                                calendar.refetchEvents();
                                            } else {
                                                alert(data.error || "Error creating booking.");
                                            }
                                        });
                            }
                        } else {
                            alert("This slot is already booked or unavailable.");
                        }
                    }
                });

                calendar.render();
            });
        </script>
    </body>
</html>

