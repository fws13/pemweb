<?php
// Auth guard (works for both included pages and controllers)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// === AUTH GUARD SWITCH ===
// Set to true to enforce login again.
$AUTH_GUARD_ENABLED = true;

if (!$AUTH_GUARD_ENABLED) {
    return;
}

// Allow caller to override redirect target.
// Example in controller: $redirect = '../index.php?hal=login'; include_once '../auth.php';
$redirect = $redirect ?? 'index.php?hal=login';

if (!isset($_SESSION['MEMBER'])) {
    header('Location: ' . $redirect);
    exit;
}
?>
