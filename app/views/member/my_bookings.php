<?php
session_start();
$required_role = 'Dean';
require_once '../../config/db.php';
require_once '../../common/session_check.php';
require_once '../../controllers/dean/CurriculumController.php';

$db = (new Database())->getConnection();
$controller = new CurriculumController($db);
$curriculums = $controller->index();
$programs = $db->query("SELECT * FROM program ORDER BY program_name")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Curriculum Management - Dean</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body {
                background: #f8f9fa;
            }
            .sidebar {
                background-color: #343a40;
                height: 100vh;
                padding: 20px;
            }
            .sidebar a {
                color: white;
                display: block;
                margin: 10px 0;
                text-decoration: none;
            }
            .sidebar a:hover {
                background-color: #495057;
                padding-left: 10px;
            }
            .content {
                padding: 25px;
            }
            .badge-approved {
                background-color: #198754;
            }
            .badge-pending {
                background-color: #ffc107;
                color: #000;
            }
            .badge-rejected {
                background-color: #dc3545;
            }
            .badge-archived {
                background-color: #6c757d;
            }
        </style>
    </head>
    <body>
        <div class="container-fluid">
            <div class="row">
                <!-- Sidebar -->
                <aside class="col-md-2 sidebar">
                    <h5 class="text-white text-center mb-4">Dean Panel</h5>
                    <a href="dashboard_dean.php">🏠 Dashboard</a>
                    <a href="curriculum_list.php" class="fw-bold">📘 Curriculum</a>
                    <a href="programs.php">🎓 Programs</a>
                    <a href="../../logout.php" class="text-danger">🚪 Logout</a>
                </aside>

                <!-- Main -->
                <main class="col-md-10 content">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3>🎓 Curriculum Management</h3>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">➕ Add Curriculum</button>
                    </div>

                    <?php if (isset($_GET['msg'])): ?>
                        <div class="alert alert-info"><?= htmlspecialchars($_GET['msg']) ?></div>
                    <?php endif; ?>

                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Program</th>
                                <th>Version</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Approval</th>
                                <th>Archived</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($curriculums as $c): ?>
                                <tr>
                                    <td><?= $c['id'] ?></td>
                                    <td><?= htmlspecialchars($c['program_name']) ?></td>
                                    <td><?= htmlspecialchars($c['version']) ?></td>
                                    <td><?= htmlspecialchars($c['description']) ?></td>

                                    <td>
                                        <span class="badge <?= $c['status'] === 'active' ? 'bg-success' : 'bg-secondary' ?>">
                                            <?= ucfirst($c['status']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?php if ($c['approval_status'] === 'approved'): ?>
                                            <span class="badge badge-approved">Approved</span>
                                        <?php elseif ($c['approval_status'] === 'pending'): ?>
                                            <span class="badge badge-pending">Pending</span>
                                        <?php else: ?>
                                            <span class="badge badge-rejected">Rejected</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?= $c['archived'] ? '<span class="badge badge-archived">Yes</span>' : 'No' ?>
                                    </td>

                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                                data-bs-target="#editModal<?= $c['id'] ?>">✏️ Edit</button>

                                        <?php if (!$c['archived']): ?>
                                            <form method="POST" action="../../controllers/CurriculumController.php" class="d-inline">
                                                <input type="hidden" name="action" value="propose_archive">
                                                <input type="hidden" name="curriculum_id" value="<?= $c['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                        onclick="return confirm('Propose to archive this curriculum?')">🗂 Archive</button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>

                                <!-- Edit Modal -->
                            <div class="modal fade" id="editModal<?= $c['id'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <form method="POST" action="../../controllers/CurriculumController.php" class="modal-content">
                                        <input type="hidden" name="action" value="propose_edit">
                                        <input type="hidden" name="id" value="<?= $c['id'] ?>">

                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Curriculum</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label>Program</label>
                                                <input type="text" class="form-control"
                                                       value="<?= htmlspecialchars($c['program_name']) ?>" readonly>
                                            </div>
                                            <div class="mb-3">
                                                <label>Version</label>
                                                <input name="version" class="form-control"
                                                       value="<?= htmlspecialchars($c['version']) ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label>Description</label>
                                                <textarea name="description" class="form-control"
                                                          required><?= htmlspecialchars($c['description']) ?></textarea>
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-primary">Save Changes</button>
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </main>
            </div>
        </div>

        <!-- Add Modal -->
        <div class="modal fade" id="addModal" tabindex="-1">
            <div class="modal-dialog">
                <form method="POST" action="../../controllers/CurriculumController.php" class="modal-content">
                    <input type="hidden" name="action" value="add_curriculum">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Curriculum</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Program</label>
                            <select name="program_id" class="form-select" required>
                                <option value="">-- Select Program --</option>
                                <?php foreach ($programs as $p): ?>
                                    <option value="<?= $p['program_id'] ?>"><?= htmlspecialchars($p['program_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Version</label>
                            <input name="version" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Description</label>
                            <textarea name="description" class="form-control" required></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Add</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
