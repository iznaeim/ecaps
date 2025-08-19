<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * ✅ Pastikan user login
 */
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php"); 
        exit();
    }
}

/**
 * ✅ Semak role
 */
function is_admin() {
    return (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
}

function is_user() {
    return (isset($_SESSION['role']) && $_SESSION['role'] === 'user');
}

/**
 * ✅ Require admin role
 */
function require_admin() {
    require_login();
    if (!is_admin()) {
        header("Location: ../admin/admin_dashboard.php"); // kalau bukan admin, redirect ke user dashboard
        exit();
    }
}

/**
 * ✅ Require user role
 */
function require_user() {
    require_login();
    if (!is_user()) {
        header("Location: user_dashboard.php"); // kalau bukan user, redirect ke admin dashboard
        exit();
    }
}

/**
 * ✅ Redirect kalau user dah login
 * (contohnya untuk elak user login page bila dah login)
 */
function redirect_if_logged_in() {
    if (isset($_SESSION['user_id'])) {
        if (is_admin()) {
            header("Location: ../admin/admin_dashboard.php");
        } else {
            header("Location: user_dashboard.php");
        }
        exit();
    }
}

/**
 * ✅ Helper untuk escape output (elak XSS)
 */
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
