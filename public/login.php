<?php
session_start();

// Load config & model
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/config/Database.php';
require_once __DIR__ . '/../app/models/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$message = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $userData = $user->getByUsername($username);

    if ($userData && password_verify($password, $userData['password'])) {
        if ($userData['status'] === 'Active') {
            $_SESSION['user_id'] = $userData['id'];
            $_SESSION['username'] = $userData['username'];
            $_SESSION['role'] = $userData['role'];
            $_SESSION['fullname'] = $userData['fullname'];

            // ✅ Redirect to dashboard loader
            header("Location: " . BASE_URL . "dashboard.php");
            exit;
        } else {
            $message = "<div class='alert alert-warning text-center'>Your account is currently {$userData['status']}. Please contact admin.</div>";
        }
    } else {
        $message = "<div class='alert alert-danger text-center'>Invalid username or password!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login - APF Booking</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body {
                height: 100vh;
                display: flex;
                flex-direction: column;
                background-color: #f8f9fa;
            }
            .login-container {
                flex: 1;
                display: flex;
                justify-content: center;
                align-items: center;
            }
            .login-card {
                max-width: 400px;
                width: 100%;
            }
            .logo-placeholder {
                width: 100px;
                height: 100px;
                background-color: #ddd;
                border-radius: 50%;
                margin: 0 auto 20px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: bold;
                color: #555;
            }
            footer {
                background: #212529;
                color: #fff;
                text-align: center;
                padding: 12px;
            }
        </style>
    </head>
    <body>

        <div class="login-container">
            <div class="card login-card shadow-sm p-4">
                <!-- Logo Placeholder -->
                <div class="logo-placeholder">
                    Logo
                </div>
                <h4 class="text-center mb-4">Login</h4>

                <?= $message; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 mb-3">Login</button>
                    <a href="<?= BASE_URL ?>index.php" class="btn btn-secondary w-100">Back to Home</a>
                </form>

                <div class="mt-3 text-center">
                    <a href="javascript:void(0);" onclick="alert('Please contact the System Administrator to reset your password.')">Forgot Password?</a>
                </div>
            </div>
        </div>

        <footer>
            <small>&copy; <?= date('Y') ?> APF Booking System. All rights reserved.</small>
        </footer>

    </body>
</html>
