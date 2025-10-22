<?php
$user_id = $_SESSION['user_id'] ?? 0;
$role = $_SESSION['role'] ?? 'Guest';
?>

<div class="dropdown mb-4">
    <button id="notifBtn" class="btn btn-info dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        🔔 Notifications <span id="notifCount" class="badge bg-danger">0</span>
    </button>
    <ul class="dropdown-menu" id="notifList" style="max-height: 300px; overflow-y: auto;"></ul>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function fetchNotifications() {
        $.ajax({
            url: "<?= BASE_URL ?>app/views/common/fetch_notifications.php",
            method: "GET",
            success: function (response) {
                $('#notifCount').text(response.count || 0);
                let list = '';
                if (response.notifications && response.notifications.length > 0) {
                    response.notifications.forEach(n => {
                        const time = new Date(n.created_at).toLocaleString();
                        list += `<a href="#" class="dropdown-item">
                                <strong>${n.message}</strong><br>
                                <small class="text-muted">${time}</small>
                             </a>`;
                    });
                } else {
                    list = `<li><span class="dropdown-item text-muted text-center">No new notifications</span></li>`;
                }
                $('#notifList').html(list);
            }
        });
    }

    setInterval(fetchNotifications, 5000);
    fetchNotifications();
</script>

