<?php
/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

if (session_status() === PHP_SESSION_NONE)
    session_start();

if (!isset($_SESSION['coach_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . '/../../partials/header.php';
require_once __DIR__ . '/../../partials/sidebar_coach.php';
?>

<div class="container mt-4" style="margin-left: 260px;">
    <h2 class="mb-4">📅 My Coaching Schedule</h2>
    <p class="text-muted">Green = Available | Blue = Confirmed Booking | Red = Completed | Gray = Cancelled</p>
    <div id="calendar"></div>
</div>

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const calendarEl = document.getElementById('calendar');
        const coachId = <?= json_encode($_SESSION['coach_id']) ?>;

        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'timeGridWeek',
            selectable: true,
            editable: true,
            height: 'auto',
            nowIndicator: true,
            allDaySlot: false,
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            events: {
                url: 'coach_calendar_action.php',
                method: 'GET',
                extraParams: {coach_id: coachId}
            },

            select: async function (info) {
                if (confirm(`Mark this slot as available?\n\n${info.startStr} - ${info.endStr}`)) {
                    try {
                        const res = await axios.post('coach_calendar_action.php', {
                            action: 'add',
                            coach_id: coachId,
                            start: info.startStr,
                            end: info.endStr
                        });

                        if (res.data.success) {
                            alert('✅ Availability added!');
                            calendar.refetchEvents();
                        } else {
                            alert(res.data.error || 'Failed to add availability.');
                        }
                    } catch (err) {
                        alert('Error saving availability.');
                    }
                }
            },

            eventClick: async function (info) {
                const event = info.event;
                if (event.extendedProps.type === 'availability') {
                    if (confirm('Delete this availability slot?')) {
                        try {
                            const res = await axios.post('coach_calendar_action.php', {
                                action: 'delete',
                                id: event.id
                            });
                            if (res.data.success) {
                                alert('✅ Availability deleted!');
                                calendar.refetchEvents();
                            } else {
                                alert('Failed to delete slot.');
                            }
                        } catch (err) {
                            alert('Error deleting availability.');
                        }
                    }
                } else {
                    const bookingInfo = `
📅 Booking with: ${event.title}
Status: ${event.extendedProps.status}
Time: ${event.start.toLocaleString()} - ${event.end.toLocaleString()}
                `;
                    alert(bookingInfo);
                }
            }
        });

        calendar.render();
    });
</script>

<?php require_once __DIR__ . '/../../partials/footer.php'; ?>

