<?php

session_start();

function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}

function checkRole($roles = []) {
    checkLogin();
    if (!in_array($_SESSION['role'], $roles)) {
        header("Location: unauthorized.php");
        exit;
    }
}
