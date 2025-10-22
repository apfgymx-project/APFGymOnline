<?php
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

<!-- Main Content -->
<div class="container-fluid" style="margin-left:250px; padding:20px;">
    <h2 class="mb-4">⭐ Ratings & Feedback</h2>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            Latest Member Feedback
        </div>
        <div class="card-body table-responsive">
            <table class="table table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Coach</th>
                        <th>Rating</th>
                        <th>Feedback</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT c.fullname AS coach_name, r.rating, r.comment, r.created_at 
                            FROM ratings r
                            JOIN coaches c ON r.coach_id = c.id
                            ORDER BY r.created_at DESC
                            LIMIT 20";
                    $stmt = $conn->query($sql);

                    if ($stmt->rowCount() > 0) {
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            echo "<tr>
                                    <td>{$row['coach_name']}</td>
                                    <td>{$row['rating']} ⭐</td>
                                    <td>" . (!empty($row['comment']) ? htmlspecialchars($row['comment']) : 'No comment') . "</td>
                                    <td>{$row['created_at']}</td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' class='text-center text-muted'>No ratings available</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../../partials/footer.php'; ?>
