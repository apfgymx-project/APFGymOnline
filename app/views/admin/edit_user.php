<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/User.php';

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

// Validate and fetch user ID
$id = isset($_GET['id']) && is_numeric($_GET['id']) ? intval($_GET['id']) : null;
if (!$id) {
    header("Location: user_list.php?error=NoUserId");
    exit;
}

// Get current user data
$currentUser = $user->getUserById($id);
if (!$currentUser) {
    header("Location: user_list.php?error=UserNotFound");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'id' => $id,
        'username' => trim($_POST['username']),
        'firstname' => trim($_POST['firstname']),
        'lastname' => trim($_POST['lastname']),
        'role' => $_POST['role'],
        'status' => $_POST['status'],
        'password' => !empty($_POST['password']) ? $_POST['password'] : null
    ];

    if ($user->update($data)) {
        header("Location: user_list.php?status=updated");
        exit;
    } else {
        $error = "Error updating user. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Edit User</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    </head>
    <body>
        <div class="container mt-4">
            <h2 class="mb-4">Edit User</h2>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label>Username</label>
                    <input type="text" name="username" value="<?= htmlspecialchars($currentUser['username']) ?>" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>First Name</label>
                    <input type="text" name="firstname" value="<?= htmlspecialchars($currentUser['firstname']) ?>" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Last Name</label>
                    <input type="text" name="lastname" value="<?= htmlspecialchars($currentUser['lastname']) ?>" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Role</label>
                    <select name="role" class="form-control">
                        <?php
                        $roles = ['Admin', 'Staff', 'Trainer', 'Member'];
                        foreach ($roles as $role) {
                            $selected = ($currentUser['role'] == $role) ? 'selected' : '';
                            echo "<option value='$role' $selected>$role</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="Active" <?= $currentUser['status'] == 'Active' ? 'selected' : '' ?>>Active</option>
                        <option value="Inactive" <?= $currentUser['status'] == 'Inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>New Password (leave blank to keep existing)</label>
                    <input type="password" name="password" class="form-control">
                </div>
                <button type="submit" class="btn btn-success">Update</button>
                <a href="user_list.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </body>
</html>
