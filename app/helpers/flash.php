<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Set a flash message
 */
function setFlash($key, $message, $type = 'success') {
    $_SESSION['flash'][$key] = [
        'message' => $message,
        'type' => $type
    ];
}

/**
 * Display and clear a flash message
 */
function showFlash($key) {
    if (!empty($_SESSION['flash'][$key])) {
        $flash = $_SESSION['flash'][$key];
        $type = $flash['type'] === 'error' ? 'danger' : $flash['type'];

        echo "<div class='alert alert-{$type} alert-dismissible fade show' role='alert'>
                {$flash['message']}
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
        unset($_SESSION['flash'][$key]);
    }
}
