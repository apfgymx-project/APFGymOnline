<?php
// app/views/manager/bookings.php
if (session_status() === PHP_SESSION_NONE)
    session_start();

// requires
require_once __DIR__ . '/../../../app/config/Database.php';
require_once __DIR__ . '/../../../app/models/Booking.php';

$db = (new Database())->getConnection();
$bookingModel = new Booking($db);

// optional status filter
$status = isset($_GET['status']) ? $_GET['status'] : null;
$bookings = $bookingModel->getAll($status);
?>
<?php require_once __DIR__ . '/../partials/header.php'; ?>
<?php require_once __DIR__ . '/../partials/sidebar_manager.php'; ?>

<div class="container" style="margin-left:250px; margin-top:20px;">
    <h3>Bookings Management</h3>

    <form method="get" class="mb-3">
        <select name="status" class="form-select w-auto d-inline-block">
            <option value="">All statuses</option>
            <option value="Pending" <?= $status === 'Pending' ? 'selected' : '' ?>>Pending</option>
            <option value="Confirmed" <?= $status === 'Confirmed' ? 'selected' : '' ?>>Confirmed</option>
            <option value="Completed" <?= $status === 'Completed' ? 'selected' : '' ?>>Completed</option>
            <option value="Cancelled" <?= $status === 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
        </select>
        <button class="btn btn-primary">Filter</button>
    </form>

    <div class="table-responsive">
        <table class="table table-striped">
            <thead><tr><th>ID</th><th>Member</th><th>Coach</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
<?php foreach ($bookings as $b): ?>
                    <tr>
                        <td><?= $b['id'] ?></td>
                        <td><?= htmlspecialchars($b['member_name']) ?></td>
                        <td><?= htmlspecialchars($b['coach_name']) ?></td>
                        <td><?= htmlspecialchars($b['booking_date']) ?></td>
                        <td><?= htmlspecialchars($b['status']) ?></td>
                        <td>
    <?php if ($b['status'] === 'Pending'): ?>
                                <a href="booking_manager_action.php?action=confirm&id=<?= $b['id'] ?>" class="btn btn-sm btn-success">Confirm</a>
                                <a href="booking_manager_action.php?action=reject&id=<?= $b['id'] ?>" class="btn btn-sm btn-danger">Reject</a>
                            <?php elseif ($b['status'] === 'Confirmed'): ?>
                                <a href="booking_manager_action.php?action=complete&id=<?= $b['id'] ?>" class="btn btn-sm btn-success">Mark Completed</a>
    <?php endif; ?>
                            <a href="booking_manager_view.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-secondary">View</a>
                        </td>
                    </tr>
<?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
