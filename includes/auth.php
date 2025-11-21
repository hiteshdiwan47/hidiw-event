<?php
session_start();

function require_user() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . 'user/login.php');
        exit;
    }
}

function require_admin() {
    if (!isset($_SESSION['admin_id'])) {
        header('Location: ' . BASE_URL . 'admin/index.php');
        exit;
    }
}

function is_logged_in_user() {
    return isset($_SESSION['user_id']);
}

function is_logged_in_admin() {
    return isset($_SESSION['admin_id']);
}
