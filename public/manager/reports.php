<?php
// Manager Reports entry point
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../app/config/config.php';

// Auth check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Manager') {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . '/../../app/views/manager/reports.php';
