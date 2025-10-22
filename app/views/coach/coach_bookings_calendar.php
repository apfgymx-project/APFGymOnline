<?php
/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

session_start();
require_once '../config/Database.php';
require_once '../models/Booking.php';

if (!isset($_SESSION['coach_id'])) {
    header("Location: login.php");
    exit;
}

$coach_id = $_SESSION['coach_id'];
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>My Coaching Calendar</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/main.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/main.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    </head>
    <body class="bg-light">
        <div class="container mt-4">
            <h3 class="mb-4">📅 My Coaching Calendar</h3>
            <div id="calendar"></div>
            <a href="dashboard.php" class="btn btn-secondary mt-4">Back to Dashboard</a>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const calendarEl = document.getElementById('calendar');
                const coachId = <?= json_encode($coach_id); ?>;

                const calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'timeGridWeek',
                    height: 'auto',
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek,timeGridDay'
                    },
                    eventSources: [{
                            url: 'coach_bookings_action.php?coach_id=' + coachId,
                            failure: function () {
                                alert('Failed to load your bookings.');
                            }
                        }],
                    eventClick: function (info) {
                        const event = info.event;
                        const details = `
                        Member: ${event.extendedProps.member_name}\n
                        Date: ${new Date(event.start).toLocaleString()}\n
                        Status: ${event.extendedProps.status}
                    `;

                        if (event.extendedProps.status === 'Confirmed') {
                            if (confirm(details + "\n\nMark this session as completed?")) {
                                axios.post('coach_bookings_action.php', {
                                    action: 'complete',
                                    booking_id: event.id
                                })
                                        .then(response => {
                                            if (response.data.success) {
                                                alert('Booking marked as completed.');
                                                calendar.refetchEvents();
                                            } else {
                                                alert(response.data.error || 'Failed to update booking.');
                                            }
                                        });
                            }
                        } else {
                            alert(details);
                        }
                    }
                });

                calendar.render();
            });
        </script>
    </body>
</html>

