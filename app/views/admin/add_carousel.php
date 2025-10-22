<?php
session_start();
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/Carousel.php';

if ($_SESSION['role'] !== 'Admin') {
    header("Location: ../../public/login.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();
$carousel = new Carousel($db);

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Handle file upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $maxSize = 2 * 1024 * 1024; // 2MB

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
                $data = [
                    'image' => $dbPath,
                    'title' => $_POST['title'],
                    'caption' => $_POST['caption']
                ];
                if ($carousel->create($data)) {
                    header("Location: carousel_list.php?status=added");
                    exit;
                }
            } else {
                $error = "Failed to upload image.";
            }
        }
    } else {
        $error = "Please select an image file.";
    }
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Add Carousel Slide</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="container mt-4">
        <h2>Add Carousel Slide</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Carousel Image</label>
                <input type="file" name="image" id="imageInput" class="form-control" accept="image/*" required>
                <small class="text-muted">Allowed: JPG, PNG, GIF | Max size: 2MB</small>
                <div class="mt-3">
                    <img id="previewImage" src="#" alt="Image Preview" class="img-fluid d-none rounded border" style="max-height: 200px;">
                </div>
            </div>

            <div class="mb-3">
                <label>Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Caption</label>
                <textarea name="caption" class="form-control"></textarea>
            </div>
            <button type="submit" class="btn btn-success">Save</button>
            <a href="carousel_list.php" class="btn btn-secondary">Cancel</a>
        </form>

        <script>
            document.getElementById("imageInput").addEventListener("change", function (event) {
                const file = event.target.files[0];
                const preview = document.getElementById("previewImage");

                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        preview.src = e.target.result;
                        preview.classList.remove("d-none");
                    };
                    reader.readAsDataURL(file);
                } else {
                    preview.src = "#";
                    preview.classList.add("d-none");
                }
            });
        </script>

    </body>
</html>
