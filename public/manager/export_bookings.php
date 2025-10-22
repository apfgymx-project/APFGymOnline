<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

session_start();
require_once __DIR__ . '/../../app/config/Database.php';
require_once __DIR__ . '/../../app/models/Booking.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Manager') {
    header("Location: ../login.php");
    exit;
}

$db = (new Database())->getConnection();
$book = new Booking($db);

$rows = $book->getAll(); // all bookings

$filename = "bookings_export_" . date('Ymd_His') . ".csv";
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="' . $filename . '";');

$out = fopen('php://output', 'w');
fputcsv($out, ['ID', 'Member', 'Coach', 'Booking Date', 'Status', 'Rating', 'Feedback', 'Created At']);
foreach ($rows as $r) {
    fputcsv($out, [
        $r['id'],
        $r['member_name'],
        $r['coach_name'],
        $r['booking_date'],
        $r['status'],
        isset($r['rating']) ? $r['rating'] : '',
        isset($r['feedback']) ? $r['feedback'] : '',
        isset($r['created_at']) ? $r['created_at'] : ''
    ]);
}
fclose($out);
exit;

