<?php
// Logout: clear the session completely. Only accepts POST with a valid token.
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    $_SESSION = [];
    session_regenerate_id(true);
    flash('You have been logged out.');
}
redirect('index.php');
