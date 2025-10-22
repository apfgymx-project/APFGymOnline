<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

require_once '../config/config.php';
require_once ROOT_PATH . 'app/models/Availability.php';

$availability = new Availability($db);
$coach_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $availability->save($coach_id, $_POST['day'], $_POST['start_time'], $_POST['end_time']);
}

$records = $availability->getByCoach($coach_id);
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Availability</title>
</head>
<body>
<h2>Set Your Weekly Availability</h2>
<form method="POST">
    <select name="day">
        <option>Monday</option><option>Tuesday</option><option>Wednesday</option>
        <option>Thursday</option><option>Friday</option><option>Saturday</option><option>Sunday</option>
    </select>
    <input type="time" name="start_time" required>
    <input type="time" name="end_time" required>
    <button type="submit">Add Slot</button>
</form>

<table border="1" cellpadding="5">
    <tr><th>Day</th><th>Start</th><th>End</th><th>Action</th></tr>
    <?php foreach ($records as $r): ?>
    <tr>
        <td><?= $r['day_of_week'] ?></td>
        <td><?= $r['start_time'] ?></td>
        <td><?= $r['end_time'] ?></td>
        <td>
            <form method="POST" action="coach_availability_delete.php" style="display:inline;">
                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                <button type="submit">Delete</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>

