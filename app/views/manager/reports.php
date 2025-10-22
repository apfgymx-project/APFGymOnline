<?php
if (session_status() === PHP_SESSION_NONE)
    session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Manager') {
    header("Location: ../../public/login.php");
    exit;
}

require_once __DIR__ . '/../../../partials/header.php';
require_once __DIR__ . '/../../../partials/sidebar_manager.php';
require_once __DIR__ . '/../../config/database.php';

$db = new Database();
$conn = $db->getConnection();
?>

<div class="container mt-4">
    <h2 class="mb-4">📊 Manager Reports & Statistics</h2>

    <!-- Bookings per Coach -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            Bookings per Coach (Monthly, Semi-Annual, Annual)
        </div>
        <div class="card-body">
            <canvas id="bookingsChart" height="100"></canvas>
        </div>
    </div>

    <!-- Top Coaches by Rating -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-success text-white">
            Top Rated Coaches
        </div>
        <div class="card-body">
            <canvas id="ratingsChart" height="100"></canvas>
        </div>
    </div>

    <!-- Feedback Table -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-warning text-dark">
            Member Feedback (Anonymous)
        </div>
        <div class="card-body table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Coach</th>
                        <th>Rating</th>
                        <th>Feedback</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT c.fullname AS coach_name, 
               r.rating, 
               r.comment, 
               r.created_at 
        FROM ratings r
        JOIN coaches c ON r.coach_id = c.id
        ORDER BY r.created_at DESC
        LIMIT 20";
                    $stmt = $conn->query($sql);

                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>
            <td>{$row['coach_name']}</td>
            <td>{$row['rating']} ⭐</td>
            <td>{$row['comment']}</td>
            <td>{$row['created_at']}</td>
          </tr>";
                    }
                    ?>

                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../../partials/footer.php'; ?>

<!-- Charts JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Example data for Bookings Chart
        const bookingsCtx = document.getElementById('bookingsChart').getContext('2d');
        new Chart(bookingsCtx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                        label: 'Bookings',
                        data: [12, 19, 3, 5, 2, 3], // Replace with PHP query results
                        backgroundColor: 'rgba(54, 162, 235, 0.7)'
                    }]
            }
        });

        // Example data for Ratings Chart
        const ratingsCtx = document.getElementById('ratingsChart').getContext('2d');
        new Chart(ratingsCtx, {
            type: 'pie',
            data: {
                labels: ['Coach A', 'Coach B', 'Coach C'],
                datasets: [{
                        data: [4.5, 4.2, 3.9], // Replace with PHP query results
                        backgroundColor: ['#28a745', '#ffc107', '#dc3545']
                    }]
            }
        });
    });
</script>
