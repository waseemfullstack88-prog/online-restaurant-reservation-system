<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return is_logged_in() && $_SESSION['role'] === 'admin';
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: ' . base_url('login.php'));
        exit;
    }
}

function require_admin() {
    if (!is_admin()) {
        header('Location: ' . base_url('login.php'));
        exit;
    }
}

// Resolve a path relative to the project root, regardless of which folder the script lives in
function base_url($path = '') {
    $root = dirname($_SERVER['SCRIPT_NAME']);
    // Strip a trailing /admin if we're inside the admin folder
    if (basename($root) === 'admin') {
        $root = dirname($root);
    }
    if ($root === '/' || $root === '\\') {
        $root = '';
    }
    return $root . '/' . $path;
}
