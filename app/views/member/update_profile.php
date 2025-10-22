<?php
require_once "../../config/Database.php";
require_once "../../models/Member.php";

session_start();

// Check if member is logged in
if (!isset($_SESSION['member_id'])) {
    header("Location: ../../public/login.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();

$member = new Member($db);
$memberData = $member->getById($_SESSION['member_id']);

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'last_name' => $_POST['last_name'],
        'first_name' => $_POST['first_name'],
        'middle_name' => $_POST['middle_name'],
        'gender' => $_POST['gender'],
        'birthday' => $_POST['birthday'],
        'email' => $_POST['email'],
        'photo' => $memberData['photo'] // Keep existing photo if not updated
    ];

    // Handle photo upload if provided
    if (!empty($_FILES['photo']['name'])) {
        $targetDir = "../../uploads/members/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $photoName = time() . "_" . basename($_FILES['photo']['name']);
        $targetFile = $targetDir . $photoName;

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetFile)) {
            $data['photo'] = $photoName;
        }
    }

    if ($member->updateProfile($_SESSION['member_id'], $data)) {
        $_SESSION['success'] = "Profile updated successfully!";
        header("Location: update_profile.php");
        exit;
    } else {
        $error = "Failed to update profile. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Update Profile</title>
        <link rel="stylesheet" href="../../public/css/bootstrap.min.css">
    </head>
    <body class="bg-light">
        <div class="container mt-5">
            <h2 class="mb-4">Update Profile</h2>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <?php if (!empty($_SESSION['success'])): ?>
                <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="p-4 bg-white rounded shadow-sm">
                <div class="mb-3">
                    <label>Last Name</label>
                    <input type="text" name="last_name" class="form-control" value="<?= $memberData['last_name'] ?>" required>
                </div>
                <div class="mb-3">
                    <label>First Name</label>
                    <input type="text" name="first_name" class="form-control" value="<?= $memberData['first_name'] ?>" required>
                </div>
                <div class="mb-3">
                    <label>Middle Name</label>
                    <input type="text" name="middle_name" class="form-control" value="<?= $memberData['middle_name'] ?>">
                </div>
                <div class="mb-3">
                    <label>Gender</label>
                    <select name="gender" class="form-control" required>
                        <option value="Male" <?= $memberData['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= $memberData['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Birthday</label>
                    <input type="date" name="birthday" class="form-control" value="<?= $memberData['birthday'] ?>" required>
                </div>
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?= $memberData['email'] ?>" required>
                </div>
                <div class="mb-3">
                    <label>Profile Photo</label>
                    <input type="file" name="photo" class="form-control">
                    <?php if (!empty($memberData['photo'])): ?>
                        <p class="mt-2">Current Photo: <img src="../../uploads/members/<?= $memberData['photo'] ?>" width="100"></p>
                    <?php endif; ?>
                </div>
                <button type="submit" class="btn btn-primary">Update Profile</button>
            </form>
        </div>
    </body>
</html>
