<?php

// Define project root directory (for includes/requires)
define('ROOT_PATH', dirname(__DIR__, 2) . '/');

// Define base URL for links
// Works with Laragon virtual host like http://apf_booking.test/
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

// If your project runs directly in the domain root (like apf_booking.test),
// then BASE_URL should just be host + "/"
define('BASE_URL', $protocol . $host . '/');
