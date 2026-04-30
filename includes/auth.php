<?php
/**
 * Authentication Helper Functions
 */

function isLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function checkLogin() {
    if (!isLoggedIn()) {
        header("Location: /login.php");
        exit();
    }
}

function login($username, $password) {
    // Default admin credentials
    $admin_user = 'admin';
    $admin_pass = 'admin123'; // In a real app, use password_hash and verify

    if ($username === $admin_user && $password === $admin_pass) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['username'] = $admin_user;
        return true;
    }
    return false;
}

function logout() {
    session_unset();
    session_destroy();
    header("Location: /login.php");
    exit();
}
?>
