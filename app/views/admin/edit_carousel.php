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
    $title = $_POST['title'];
    $caption = $_POST['caption'];
    $imagePath = $item['image']; // keep old image unless replaced
    // Handle file upload if new image selected
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $maxSize = 2 * 1024 * 1024;

        $fileType = mime_content_type($_FILES['image']['tmp_name']);
        $fileSize = $_FILES['image']['size'];

        if (!in_array($fileType, $allowedTypes)) {
            $error = "Only JPG, PNG, or GIF images are allowed.";
        } elseif ($fileSize > $maxSize) {
            $error = "File size must not exceed 2MB.";
        } else {
            $uploadDir = __DIR__ . '/../../uploads/carousel/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $fileName = time() . "_" . basename($_FILES['image']['name']);
            $filePath = $uploadDir . $fileName;
            $dbPath = "uploads/carousel/" . $fileName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $filePath)) {
                $imagePath = $dbPath;

                // Optional: delete old image from server
                if (file_exists(__DIR__ . '/../../' . $item['image'])) {
                    unlink(__DIR__ . '/../../' . $item['image']);
                }
            } else {
                $error = "Failed to upload image.";
            }
        }
    }

    // Update if no error
    if (!$error) {
        $data = [
            'id' => $id,
            'title' => $title,
            'caption' => $caption,
            'image' => $imagePath
        ];

        if ($carousel->update($data)) {
            header("Location: carousel_list.php?status=updated");
            exit;
        } else {
            $error = "Failed to update carousel item.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Edit Carousel Slide</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="container mt-4">
        <h2>Edit Carousel Slide</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Current Image</label><br>
                <img src="../../<?= htmlspecialchars($item['image']) ?>" alt="Current Image" class="img-fluid rounded border mb-2" style="max-height: 200px;">
            </div>

            <div class="mb-3">
                <label class="form-label">Replace Image (optional)</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>

            <div class="mb-3">
                <label>Title</label>
                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($item['title']) ?>" required>
            </div>
            <div class="mb-3">
                <label>Caption</label>
                <textarea name="caption" class="form-control"><?= htmlspecialchars($item['caption']) ?></textarea>
            </div>

            <button type="submit" class="btn btn-success">Update</button>
            <a href="carousel_list.php" class="btn btn-secondary">Cancel</a>
        </form>
    </body>
</html>
