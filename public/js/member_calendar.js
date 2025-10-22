/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Other/javascript.js to edit this template
 */
<!-- include FullCalendar scripts in header -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var currentCoachId = document.getElementById('coachSelect') ? document.getElementById('coachSelect').value : null;

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        selectable: true,
        events: {
            url: 'ajax/my_bookings_calendar_action.php',
            method: 'GET',
            extraParams: function() {
                return { coach_id: currentCoachId };
            }
        },
        select: function(info) {
            // when user picks a day/time to create booking
            var start = info.startStr; // iso
            if (!currentCoachId) { alert('Please select a coach first.'); return; }

            // Before showing create dialog, ask server whether coach is available at selected time
            axios.get('ajax/check_availability_slot.php', {
                params: { coach_id: currentCoachId, datetime: start }
            }).then(function(resp){
                if (resp.data.available) {
                    // show confirm dialog or booking form
                    if (confirm('Book this slot on ' + start + '?')) {
                        // simple POST to create
                        axios.post('ajax/create_booking.php', {
                            coach_id: currentCoachId,
                            datetime: start
                        }).then(function(r){
                            if (r.data.success) {
                                alert('Booking submitted');
                                calendar.refetchEvents();
                            } else {
                                alert(r.data.error || 'Failed');
                            }
                        });
                    }
                } else {
                    alert('Coach not available at this time or slot already booked.');
                }
            });
        }
    });

    calendar.render();

    // When coach selection changes, fetch businessHours and re-render
    var coachSelect = document.getElementById('coachSelect');
    if (coachSelect) {
        coachSelect.addEventListener('change', function() {
            currentCoachId = this.value;
            // fetch business hours for coach
            axios.get('ajax/fetch_availability.php', { params: { coach_id: currentCoachId } })
                .then(function(resp){
                    if (resp.data.businessHours) {
                        calendar.setOption('businessHours', resp.data.businessHours);
                    } else {
                        calendar.setOption('businessHours', false);
                    }
                    calendar.refetchEvents();
                });
        });
        // trigger initial load
        if (coachSelect.value) coachSelect.dispatchEvent(new Event('change'));
    }
});
</script>


