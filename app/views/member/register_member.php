<?php
require_once "../../app/config/Database.php";
require_once "../../app/models/Member.php";

// Initialize the database connection
$database = new Database();
$db = $database->getConnection();
$member = new Member($db);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $data = [
        'last_name' => $_POST['last_name'],
        'first_name' => $_POST['first_name'],
        'middle_name' => $_POST['middle_name'],
        'gender' => $_POST['gender'],
        'birthday' => $_POST['birthday'],
        'email' => $_POST['email'],
        'password' => $_POST['password'],
        'confirm_password' => $_POST['confirm_password'],
        'photo' => '',
        'payment_proof' => ''
    ];

    // Validate if the password and confirm password match
    if ($data['password'] !== $data['confirm_password']) {
        echo "<div class='alert alert-danger'>Passwords do not match. Please try again.</div>";
        exit;
    }

    // Hash the password if they match
    $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

    // Handle file uploads for the photo
    if (!empty($_FILES['photo']['name'])) {
        $photoPath = "uploads/photos/" . time() . "_" . $_FILES['photo']['name'];
        if (move_uploaded_file($_FILES['photo']['tmp_name'], "../../" . $photoPath)) {
            $data['photo'] = $photoPath;
        } else {
            echo "<div class='alert alert-danger'>Failed to upload photo.</div>";
            exit;
        }
    }

    // Handle file uploads for the proof of payment
    if (!empty($_FILES['payment_proof']['name'])) {
        $proofPath = "uploads/payments/" . time() . "_" . $_FILES['payment_proof']['name'];
        if (move_uploaded_file($_FILES['payment_proof']['tmp_name'], "../../" . $proofPath)) {
            $data['payment_proof'] = $proofPath;
        } else {
            echo "<div class='alert alert-danger'>Failed to upload payment proof.</div>";
            exit;
        }
    }

    // Register the member
    if ($member->register($data)) {
        echo "<div class='alert alert-success'>Registration submitted! Please wait for approval.</div>";
    } else {
        echo "<div class='alert alert-danger'>Registration failed. Please try again.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Member Registration</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    </head>
    <body>
        <div class="container mt-4">
            <h2>Member Registration</h2>
            <p>Payment Instructions: Please send ₱500 to GCash number 0912-345-6789 and upload proof below.</p>

            <!-- Registration Form -->
            <form method="POST" enctype="multipart/form-data">
                <div class="row mb-3">
                    <label>Name</label>
                    <div class="col"><input type="text" name="last_name" class="form-control" placeholder="Last Name" required></div>
                    <div class="col"><input type="text" name="first_name" class="form-control" placeholder="First Name" required></div>
                    <div class="col"><input type="text" name="middle_name" class="form-control" placeholder="Middle Name"></div>
                </div>
                <div class="mb-3">
                    <label>Gender</label>
                    <select name="gender" class="form-control" required>
                        <option value="">Select</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Birthday</label>
                    <input type="date" name="birthday" class="form-control" required>
                </div>
                <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" placeholder="Email" required></div>
                <div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" placeholder="Password" required></div>
                <div class="mb-3"><label>Confirm Password</label><input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password" required></div> <!-- Confirm Password Field -->

                <!-- File Uploads -->
                <div class="mb-3">
                    <label>Upload Photo</label>
                    <input type="file" name="photo" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Upload Proof of Payment</label>
                    <input type="file" name="payment_proof" class="form-control">
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary">Register</button>
            </form>
        </div>
    </body>
</html>
