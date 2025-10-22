<?php
session_start();
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Member.php';

if ($_SESSION['role'] !== 'Manager') {
    header("Location: ../login.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();
$member = new Member($db);

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: member_management.php");
    exit;
}

$data = $member->getById($id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $updateData = [
        'last_name' => $_POST['last_name'],
        'first_name' => $_POST['first_name'],
        'middle_name' => $_POST['middle_name'],
        'gender' => $_POST['gender'],
        'birthday' => $_POST['birthday'],
        'email' => $_POST['email'],
        'photo' => $data['photo'] // keep old photo for now
    ];

    if ($member->updateProfile($id, $updateData)) {
        header("Location: member_management.php?success=1");
        exit;
    } else {
        $error = "Failed to update member.";
    }
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Edit Member</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="container mt-4">
        <h2>Edit Member</h2>
        <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="POST">
            <div class="mb-3">
                <label>First Name</label>
                <input type="text" name="first_name" value="<?= $data['first_name'] ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Last Name</label>
                <input type="text" name="last_name" value="<?= $data['last_name'] ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Middle Name</label>
                <input type="text" name="middle_name" value="<?= $data['middle_name'] ?>" class="form-control">
            </div>
            <div class="mb-3">
                <label>Gender</label>
                <select name="gender" class="form-control">
                    <option value="Male" <?= $data['gender'] == "Male" ? "selected" : "" ?>>Male</option>
                    <option value="Female" <?= $data['gender'] == "Female" ? "selected" : "" ?>>Female</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Birthday</label>
                <input type="date" name="birthday" value="<?= $data['birthday'] ?>" class="form-control">
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" value="<?= $data['email'] ?>" class="form-control">
            </div>
            <button type="submit" class="btn btn-success">Update</button>
            <a href="member_management.php" class="btn btn-secondary">Cancel</a>
        </form>
    </body>
</html>
