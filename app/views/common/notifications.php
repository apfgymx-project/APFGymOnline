<?php
/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<div class="dropdown mb-3 text-end me-4">
    <button id="notifBtn" class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        🔔 Notifications <span id="notifCount" class="badge bg-danger">0</span>
    </button>
    <ul class="dropdown-menu" id="notifList" style="max-height: 300px; overflow-y: auto; min-width: 300px;">
        <li class="dropdown-item text-center text-muted">Loading...</li>
    </ul>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function loadNotifications() {
        $.get("<?= BASE_URL ?>app/views/common/fetch_notifications.php", function (res) {
            $('#notifCount').text(res.count ?? 0);
            let list = '';
            if (res.items && res.items.length > 0) {
                res.items.forEach(item => {
                    list += `<li><a href="#" class="dropdown-item">${item.message}<br><small class="text-muted">${item.created_at}</small></a></li>`;
                });
            } else {
                list = '<li class="dropdown-item text-center text-muted">No notifications</li>';
            }
            $('#notifList').html(list);
        }, 'json');
    }

// Mark notifications as read when opened
    $('#notifBtn').on('click', function () {
        $.post("<?= BASE_URL ?>app/views/common/mark_read.php", {}, () => $('#notifCount').text('0'));
    });

// Auto refresh
    setInterval(loadNotifications, 5000);
    loadNotifications();
</script>

