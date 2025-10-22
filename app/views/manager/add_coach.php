<?php
session_start();
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Coach.php';

// Check Manager role
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Manager') {
    header("Location: ../login.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();
$coach = new Coach($db);

$message = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $specialty = trim($_POST['specialty']);
    $status = trim($_POST['status']);

    if (!empty($firstname) && !empty($lastname) && !empty($email) && !empty($phone) && !empty($specialty)) {
        if ($coach->create($firstname, $lastname, $email, $phone, $specialty, $status)) {
            header("Location: coach_list.php?success=1");
            exit;
        } else {
            $message = "Error: Unable to add coach. Please try again.";
        }
    } else {
        $message = "All fields are required!";
    }
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Add Coach</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="container mt-4">
        <h2>Add New Coach</h2>
        <?php if (!empty($message)): ?>
            <div class="alert alert-danger"><?= $message ?></div>
        <?php endif; ?>
        <form method="POST" class="border p-4 rounded shadow-sm bg-light">
            <div class="mb-3">
                <label class="form-label">First Name</label>
                <input type="text" name="firstname" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Last Name</label>
                <input type="text" name="lastname" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Specialty</label>
                <input type="text" name="specialty" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Add Coach</button>
            <a href="coach_list.php" class="btn btn-secondary">Cancel</a>
        </form>
    </body>
</html>
