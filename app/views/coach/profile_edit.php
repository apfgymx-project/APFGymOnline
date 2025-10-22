<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure logged in as coach
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Coach') {
    header("Location: ../../public/login.php");
    exit;
}

require_once "../../app/config/Database.php";
require_once "../../app/models/User.php";

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$coach_id = $_SESSION['user_id'];
$coach = $user->getById($coach_id);
$message = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $specialization = trim($_POST['specialization']);
    $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;

    if ($user->updateProfile($coach_id, $fullname, $email, $specialization, $password)) {
        $message = "<div class='alert alert-success text-center'>Profile updated successfully!</div>";
        $coach = $user->getById($coach_id); // refresh
    } else {
        $message = "<div class='alert alert-danger text-center'>Failed to update profile. Try again.</div>";
    }
}
?>


<?php include "../../app/views/partials/header.php"; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">Edit Profile</div>
                <div class="card-body">

                    <?= $message; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="fullname" class="form-control" 
                                   value="<?= htmlspecialchars($coach['fullname']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" 
                                   value="<?= htmlspecialchars($coach['email']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Specialization</label>
                            <input type="text" name="specialization" class="form-control" 
                                   value="<?= htmlspecialchars($coach['specialization'] ?? ''); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Password (leave blank to keep current)</label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="dashboard.php" class="btn btn-secondary">Back</a>
                            <button type="submit" class="btn btn-success">Update</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<?php include "../../app/views/partials/footer.php"; ?>
