<?php
// header.php (app/partials/header.php)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../app/models/Notification.php';
$notif = new Notification($db);
$unreadCount = $notif->countUnread($_SESSION['user_id'], $_SESSION['role']);
?>

<a href="/views/notifications.php" class="btn btn-outline-secondary position-relative">
    🔔
    <?php if ($unreadCount > 0): ?>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
            <?= $unreadCount ?>
        </span>
    <?php endif; ?>
</a>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width,initial-scale=1" />
        <title>APF Booking</title>

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- Layout CSS: keep footer at bottom -->
        <style>
            html, body {
                height: 100%;
            }
            /* Make body a column flex container so footer can be pushed down */
            body {
                display: flex;
                flex-direction: column;
                min-height: 100vh;
            }
            /* main must be direct child of body and will grow to fill space */
            main {
                flex: 1 0 auto; /* grow and take remaining space */
            }
            /* Footer styling (kept simple) */
            footer.site-footer {
                background: #212529;
                color: #fff;
                text-align: center;
                padding: 12px 0;
            }
        </style>
    </head>
    <body>
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand" href="<?= defined('BASE_URL') ? BASE_URL . 'index.php' : 'index.php' ?>">APF Booking</a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                    <ul class="navbar-nav">
                        <?php if (isset($_SESSION['role'])): ?>
                            <li class="nav-item">
                                <a class="nav-link text-danger" href="<?= BASE_URL ?>logout.php">Logout</a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= BASE_URL ?>login.php">Login</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>

                <li class="nav-item dropdown">
                    <a id="notifToggle" class="nav-link" href="javascript:void(0);" role="button">
                        🔔 <span id="notifCount" class="badge bg-danger">0</span>
                    </a>
                    <div id="notifMenu" class="dropdown-menu dropdown-menu-end p-2" style="min-width:300px;">
                        <div id="notifList">Loading...</div>
                        <div class="text-center mt-2"><a href="<?= BASE_URL ?>notifications.php">View all</a></div>
                    </div>
                </li>

                <script>
                    function loadNotifs() {
                        fetch('ajax/fetch_notifications.php')
                                .then(r => r.json())
                                .then(data => {
                                    document.getElementById('notifCount').textContent = data.count;
                                    var list = document.getElementById('notifList');
                                    list.innerHTML = '';
                                    if (!data.items.length) {
                                        list.innerHTML = '<div class="small text-muted">No notifications</div>';
                                        return;
                                    }
                                    data.items.forEach(function (n) {
                                        var div = document.createElement('div');
                                        div.className = 'dropdown-item';
                                        div.innerHTML = '<div class="small text-muted">' + n.created_at + '</div><div>' + n.message + '</div>';
                                        div.onclick = function () {
                                            fetch('ajax/mark_notification_read.php', {method: 'POST', body: new URLSearchParams({id: n.id})})
                                                    .then(() => loadNotifs());
                                        };
                                        list.appendChild(div);
                                    });
                                });
                    }
                    loadNotifs();
                    setInterval(loadNotifs, 5000); // every 5s poll (as requested)
                </script>


            </div>
        </nav>
        <!-- header.php ends; page content should start with <main> as a direct child of body -->
