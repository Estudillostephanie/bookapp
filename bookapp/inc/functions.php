<?php
session_start();

// Flash message function
function flash($name = '', $message = '') {
    if ($message) {
        $_SESSION['flash'][$name] = $message;
    } else {
        if (!empty($_SESSION['flash'][$name])) {
            $msg = $_SESSION['flash'][$name];
            unset($_SESSION['flash'][$name]);
            return $msg;
        }
    }
    return null;
}

// Check if user is logged in
function is_logged_in() {
    return !empty($_SESSION['user_id']);
}

// Redirect function
function redirect($url) {
    header("Location: $url");
    exit;
}
?>
