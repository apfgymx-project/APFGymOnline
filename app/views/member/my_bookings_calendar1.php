<?php
/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

session_start();
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit;
}
$member_id = $_SESSION['member_id'];
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>My Bookings Calendar</title>
        <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/index.global.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/index.global.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="p-3">
        <div class="container">
            <h3 class="mb-3">📅 My Bookings Calendar</h3>
            <div id="calendar"></div>
        </div>

        <!-- Booking Details Modal -->
        <div class="modal fade" id="bookingModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-dark text-white">
                        <h5 class="modal-title">Booking Details</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p><strong>Coach:</strong> <span id="modalCoach"></span></p>
                        <p><strong>Date:</strong> <span id="modalDate"></span></p>
                        <p><strong>Status:</strong> <span id="modalStatus"></span></p>
                        <p><strong>Review:</strong> <span id="modalReview"></span></p>
                    </div>
                    <div class="modal-footer">
                        <a id="reviewLink" class="btn btn-primary btn-sm d-none">Leave Review</a>
                        <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            dateClick: function (info) {
                const selectedDate = info.dateStr + " 09:00:00"; // default 9AM
                document.getElementById("bookingDateInput").value = selectedDate;

                // Clear dropdown
                const coachSelect = document.getElementById("coach_id");
                coachSelect.innerHTML = "<option value=''>-- Loading available coaches... --</option>";

                // Fetch available coaches
                fetch("my_bookings_action.php?action=get_available_coaches&date=" + encodeURIComponent(selectedDate))
                        .then(response => response.json())
                        .then(coaches => {
                            coachSelect.innerHTML = "<option value=''>-- Choose Coach --</option>";
                            if (coaches.length > 0) {
                                coaches.forEach(c => {
                                    const opt = document.createElement("option");
                                    opt.value = c.id;
                                    opt.textContent = c.name;
                                    coachSelect.appendChild(opt);
                                });
                            } else {
                                coachSelect.innerHTML = "<option value=''>No available coaches at this time</option>";
                            }
                        });

                new bootstrap.Modal(document.getElementById("createBookingModal")).show();
            }

        </script>
    </body>
</html>
