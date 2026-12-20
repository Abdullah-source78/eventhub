<?php
// Included at the top of every page: starts the session, connects to the
// database and logs the user out after 15 minutes without activity.
session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

$timeout = 15 * 60; // 15 minutes, in seconds

if (isset($_SESSION['user_id'])) {
    $secondsIdle = time() - $_SESSION['last_activity'];

    if ($secondsIdle > $timeout) {
        session_unset(); // forget who is logged in
        set_message('Your session expired. Please log in again.', 'error');
    } else {
        $_SESSION['last_activity'] = time(); // still active: restart the clock
    }
}

function is_logged_in()
{
    return isset($_SESSION['user_id']);
}

function is_admin()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Put this at the top of pages that need a logged-in user.
function require_login()
{
    if (!is_logged_in()) {
        if (!isset($_SESSION['message'])) {
            set_message('Please log in first.', 'error');
        }
        go_to('login.php');
    }
}

// Put this at the top of admin-only pages.
function require_admin()
{
    require_login();
    if (!is_admin()) {
        set_message('Only admins can open that page.', 'error');
        go_to('index.php');
    }
}

// Remember the user in the session after login or sign-up.
function log_in($user)
{
    session_regenerate_id(true); // new session id, so an old stolen id is useless
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['last_activity'] = time();
}
