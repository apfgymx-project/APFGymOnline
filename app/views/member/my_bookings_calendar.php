<?php
/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

session_start();
require_once '../config/Database.php';

// Ensure the member is logged in
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit;
}

$member_id = $_SESSION['member_id'];

$database = new Database();
$db = $database->getConnection();

// Fetch all active coaches for dropdown
$stmt = $db->query("SELECT id, fullname FROM coaches WHERE status = 'Active'");
$coaches = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Book a Session - Calendar View</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
        <style>
            body {
                background-color: #f8f9fa;
            }
            #calendar {
                max-width: 900px;
                margin: 30px auto;
                background: #fff;
                border-radius: 8px;
                padding: 15px;
                box-shadow: 0 0 10px rgba(0,0,0,0.1);
            }
            .fc-toolbar-title {
                font-size: 1.3rem !important;
                color: #212529;
            }
        </style>
    </head>
    <body>
        <div class="container mt-4">
            <h3 class="mb-4 text-center">🗓 Book a Session</h3>

            <!-- Coach Selector -->
            <div class="row mb-3 justify-content-center">
                <div class="col-md-6">
                    <label for="coach" class="form-label">Select Coach:</label>
                    <select id="coach" class="form-select">
                        <option value="">-- Select a Coach --</option>
                        <?php foreach ($coaches as $coach): ?>
                            <option value="<?= htmlspecialchars($coach['id']); ?>">
                                <?= htmlspecialchars($coach['fullname']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Calendar -->
            <div id="calendar"></div>

            <div class="text-center mt-3">
                <a href="my_bookings.php" class="btn btn-secondary">⬅ Back to My Bookings</a>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const calendarEl = document.getElementById('calendar');
                let calendar;
                let currentCoach = null;

                const memberId = <?= json_encode($member_id) ?>;

                function initCalendar(events = []) {
                    if (calendar)
                        calendar.destroy(); // Reset previous instance

                    calendar = new FullCalendar.Calendar(calendarEl, {
                        initialView: 'timeGridWeek',
                        selectable: true,
                        height: 'auto',
                        nowIndicator: true,
                        allDaySlot: false,
                        headerToolbar: {
                            left: 'prev,next today',
                            center: 'title',
                            right: 'dayGridMonth,timeGridWeek,timeGridDay'
                        },
                        events: events,
                        dateClick: function (info) {
                            if (!currentCoach) {
                                alert('Please select a coach first.');
                                return;
                            }
                            const selectedDate = new Date(info.date);
                            const isoStart = selectedDate.toISOString().slice(0, 19).replace('T', ' ');
                            const isoEnd = new Date(selectedDate.getTime() + 60 * 60 * 1000)
                                    .toISOString().slice(0, 19).replace('T', ' ');

                            if (confirm(`Confirm booking on ${selectedDate.toLocaleString()}?`)) {
                                bookSession(currentCoach, isoStart, isoEnd);
                            }
                        },
                        eventClick: function (info) {
                            if (info.event.extendedProps.available === false) {
                                alert('This slot is already booked.');
                            }
                        }
                    });
                    calendar.render();
                }

                async function fetchEvents(coachId) {
                    try {
                        const response = await axios.get('../views/members/my_bookings_action.php', {
                            params: {coach_id: coachId}
                        });
                        initCalendar(response.data);
                    } catch (err) {
                        console.error(err);
                        alert('Error loading coach availability.');
                    }
                }

                async function bookSession(coachId, start, end) {
                    try {
                        const response = await axios.post('../views/members/my_bookings_action.php', {
                            action: 'book',
                            member_id: memberId,
                            coach_id: coachId,
                            start: start,
                            end: end
                        });

                        if (response.data.success) {
                            alert('✅ Booking successful!');
                            fetchEvents(coachId); // refresh
                        } else {
                            alert(response.data.error || 'Booking failed.');
                        }
                    } catch (err) {
                        console.error(err);
                        alert('Error booking session.');
                    }
                }

                document.getElementById('coach').addEventListener('change', function () {
                    currentCoach = this.value;
                    if (currentCoach) {
                        fetchEvents(currentCoach);
                    } else {
                        initCalendar([]);
                    }
                });

                initCalendar(); // initialize empty
            });
        </script>
    </body>
</html>
