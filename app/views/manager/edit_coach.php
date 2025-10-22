<?php
session_start();
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Coach.php';

// Check Manager role
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Manager') {
    header("Location: ../login.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();
$coach = new Coach($db);

$message = "";

// Get coach ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: coach_list.php");
    exit;
}
$coach_id = intval($_GET['id']);

// Fetch coach data
$current_coach = $coach->getById($coach_id);
if (!$current_coach) {
    header("Location: coach_list.php?error=notfound");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $specialty = trim($_POST['specialty']);
    $status = trim($_POST['status']);

    if (!empty($firstname) && !empty($lastname) && !empty($email) && !empty($phone) && !empty($specialty)) {
        if ($coach->update($coach_id, $firstname, $lastname, $email, $phone, $specialty, $status)) {
            header("Location: coach_list.php?updated=1");
            exit;
        } else {
            $message = "Error: Unable to update coach. Please try again.";
        }
    } else {
        $message = "All fields are required!";
    }
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Edit Coach</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="container mt-4">
        <h2>Edit Coach</h2>
        <?php if (!empty($message)): ?>
            <div class="alert alert-danger"><?= $message ?></div>
        <?php endif; ?>
        <form method="POST" class="border p-4 rounded shadow-sm bg-light">
            <div class="mb-3">
                <label class="form-label">First Name</label>
                <input type="text" name="firstname" class="form-control" value="<?= htmlspecialchars($current_coach['firstname']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Last Name</label>
                <input type="text" name="lastname" class="form-control" value="<?= htmlspecialchars($current_coach['lastname']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($current_coach['email']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($current_coach['phone']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Specialty</label>
                <input type="text" name="specialty" class="form-control" value="<?= htmlspecialchars($current_coach['specialty']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="Active" <?= $current_coach['status'] == 'Active' ? 'selected' : '' ?>>Active</option>
                    <option value="Inactive" <?= $current_coach['status'] == 'Inactive' ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success">Update Coach</button>
            <a href="coach_list.php" class="btn btn-secondary">Cancel</a>
        </form>
    </body>
</html>
