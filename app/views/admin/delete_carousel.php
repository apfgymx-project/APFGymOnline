<?php
session_start();
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Carousel.php';

// Allow only Admin
if ($_SESSION['role'] !== 'Admin') {
    header("Location: ../../public/login.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();
$carousel = new Carousel($db);

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: carousel_list.php?status=error");
    exit;
}

$id = intval($_GET['id']);
$item = $carousel->getById($id);

if (!$item) {
    header("Location: carousel_list.php?status=notfound");
    exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // delete DB record
    if ($carousel->delete($id)) {
        // delete image from server
        $filePath = __DIR__ . '/../../' . $item['image'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
        header("Location: carousel_list.php?status=deleted");
        exit;
    } else {
        $error = "Failed to delete carousel item.";
    }
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Delete Carousel Slide</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="container mt-4">
        <h2>Delete Carousel Slide</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="alert alert-warning">
            <strong>Are you sure you want to delete this carousel slide?</strong>
        </div>

        <div class="mb-3">
            <img src="../../<?= htmlspecialchars($item['image']) ?>" alt="Carousel Image" class="img-fluid rounded border mb-3" style="max-height: 200px;">
            <p><strong>Title:</strong> <?= htmlspecialchars($item['title']) ?></p>
            <p><strong>Caption:</strong> <?= htmlspecialchars($item['caption']) ?></p>
        </div>

        <form method="POST">
            <button type="submit" class="btn btn-danger">Yes, Delete</button>
            <a href="carousel_list.php" class="btn btn-secondary">Cancel</a>
        </form>
    </body>
</html>
