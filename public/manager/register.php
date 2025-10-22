<?php
session_start();
require_once __DIR__ . '/../../app/config/Database.php';
require_once __DIR__ . '/../../app/models/Member.php';

$database = new Database();
$db = $database->getConnection();
$member = new Member($db);

$message = "";

// Create uploads folder if not exists
$uploadDir = __DIR__ . "/../../uploads/members/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle file uploads
    $photoFile = "";
    $paymentFile = "";

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $photoFile = uniqid("photo_") . "." . $ext;
        move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . $photoFile);
    }

    if (isset($_FILES['payment_proof']) && $_FILES['payment_proof']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['payment_proof']['name'], PATHINFO_EXTENSION);
        $paymentFile = uniqid("pay_") . "." . $ext;
        move_uploaded_file($_FILES['payment_proof']['tmp_name'], $uploadDir . $paymentFile);
    }

    // Collect form data
    $data = [
        'last_name' => $_POST['last_name'],
        'first_name' => $_POST['first_name'],
        'middle_name' => $_POST['middle_name'],
        'gender' => $_POST['gender'],
        'birthday' => $_POST['birthday'],
        'email' => $_POST['email'],
        'password' => password_hash($_POST['password'], PASSWORD_BCRYPT),
        'photo' => $photoFile,
        'payment_proof' => $paymentFile
    ];

    // Register member
    if ($member->register($data)) {
        $message = "<div class='alert alert-success'>Registration successful! Please wait for manager approval.</div>";
    } else {
        $message = "<div class='alert alert-danger'>Registration failed. Try again.</div>";
    }
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Member Registration</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="container mt-5">
        <h2 class="mb-4 text-center">Member Registration</h2>
        <?= $message; ?>
        <form method="POST" enctype="multipart/form-data" class="w-75 mx-auto">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>First Name</label>
                    <input type="text" name="first_name" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Middle Name</label>
                    <input type="text" name="middle_name" class="form-control">
                </div>
                <div class="col-md-4 mb-3">
                    <label>Last Name</label>
                    <input type="text" name="last_name" class="form-control" required>
                </div>
            </div>
            <div class="mb-3">
                <label>Gender</label>
                <select name="gender" class="form-control" required>
                    <option value="">Select</option>
                    <option>Male</option>
                    <option>Female</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Birthday</label>
                <input type="date" name="birthday" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Upload Photo</label>
                <input type="file" name="photo" class="form-control" accept="image/*" required>
            </div>
            <div class="mb-3">
                <label>Upload Payment Proof</label>
                <input type="file" name="payment_proof" class="form-control" accept="image/*,application/pdf" required>
            </div>
            <button type="submit" class="btn btn-success w-100">Register</button>
            <div class="text-center mt-3">
                <a href="<?php echo BASE_URL; ?>/login.php">Already have an account? Login</a><br/>
                <a href="<?php echo BASE_URL; ?>/index.php">Back to Home</a><br/>
            </div>

        </form>
    </body>
</html>
