<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../app/config/config.php';

// Auth check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Manager') {
    header("Location: ../login.php");
    exit;
}

// include the internal manager view
require_once __DIR__ . '/../../app/views/manager/bookings.php';
