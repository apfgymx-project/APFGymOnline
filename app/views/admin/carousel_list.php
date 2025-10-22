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

// Fetch all slides
$slides = $carousel->getAll();
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Carousel List</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="container mt-4">
        <h2>Carousel Slides</h2>

        <div class="mb-3">
            <a href="add_carousel.php" class="btn btn-success">+ Add New Slide</a>
        </div>

        <?php if (isset($_GET['status'])): ?>
            <?php if ($_GET['status'] === 'added'): ?>
                <div class="alert alert-success">Slide added successfully!</div>
            <?php elseif ($_GET['status'] === 'updated'): ?>
                <div class="alert alert-info">Slide updated successfully!</div>
            <?php elseif ($_GET['status'] === 'deleted'): ?>
                <div class="alert alert-danger">Slide deleted successfully!</div>
            <?php elseif ($_GET['status'] === 'notfound'): ?>
                <div class="alert alert-warning">Slide not found.</div>
            <?php elseif ($_GET['status'] === 'error'): ?>
                <div class="alert alert-danger">An error occurred.</div>
            <?php endif; ?>
        <?php endif; ?>

        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Caption</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($slides && count($slides) > 0): ?>
                    <?php foreach ($slides as $i => $slide): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td>
                                <img src="../../<?= htmlspecialchars($slide['image']) ?>" 
                                     alt="Slide Image" 
                                     class="img-thumbnail" 
                                     style="max-height: 100px;">
                            </td>
                            <td><?= htmlspecialchars($slide['title']) ?></td>
                            <td><?= htmlspecialchars($slide['caption']) ?></td>
                            <td>
                                <a href="edit_carousel.php?id=<?= $slide['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="delete_carousel.php?id=<?= $slide['id'] ?>" class="btn btn-sm btn-danger"
                                   onclick="return confirm('Are you sure you want to delete this slide?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">No carousel slides found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </body>
</html>
