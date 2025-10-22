<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Account Status</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    </head>
    <body>
        <div class="container mt-5">
            <h2>Account Status</h2>
            <div class="alert alert-info">
                <strong>Your account is currently pending approval.</strong> Please wait while your application is being reviewed. Once approved, you will gain access to your dashboard.
            </div>
            <div class="alert alert-warning">
                <strong>Membership Renewal in Progress</strong> - Your membership renewal is still being processed. Please wait for further instructions.
            </div>
            <a href="index.php" class="btn btn-primary">Back to Home</a>
        </div>
    </body>
</html>
