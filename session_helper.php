<?php
// Flash message helper
// EXAMPLE: flash('register_success', 'You are registered')
function flash($name = '', $message = '', $class = 'alert alert-success') {
    if (!empty($name)) {
        if (!empty($message) && empty($_SESSION[$name])) {
            $_SESSION[$name]          = $message;
            $_SESSION[$name . '_class'] = $class;
        } elseif (empty($message) && !empty($_SESSION[$name])) {
            $class = !empty($_SESSION[$name . '_class']) ? $_SESSION[$name . '_class'] : '';
            echo '<div class="' . $class . '" id="msg-flash">' . $_SESSION[$name] . '</div>';
            unset($_SESSION[$name]);
            unset($_SESSION[$name . '_class']);
        }
    }
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Get current user type
function getUserType() {
    return $_SESSION['user_type'] ?? null;
}

// Redirect if NOT logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . URLROOT . '/auth/login');
        exit;
    }
}

// Redirect if already logged in
function redirectIfLoggedIn() {
    if (isLoggedIn()) {
        $type = getUserType();
        if ($type === 'admin') {
            header('Location: ' . URLROOT . '/admin');
        } elseif ($type === 'patient') {
            header('Location: ' . URLROOT . '/patient');
        } else {
            header('Location: ' . URLROOT . '/student');
        }
        exit;
    }
}