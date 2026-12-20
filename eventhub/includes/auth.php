<?php
// Session start, inactivity timeout and login checks. Included by every page.
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

// Safer session cookie: not readable from JavaScript, not sent cross-site.
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

// Inactivity timeout: if a logged-in user has been idle too long, log them out.
if (isset($_SESSION['user_id'])) {
    $idle = time() - ($_SESSION['last_activity'] ?? 0);
    if ($idle > SESSION_TIMEOUT) {
        $_SESSION = [];
        session_regenerate_id(true);
        $_SESSION['flash'] = ['message' => 'Your session expired. Please log in again.', 'type' => 'error'];
    } else {
        $_SESSION['last_activity'] = time();
    }
}

function is_logged_in()
{
    return isset($_SESSION['user_id']);
}

function is_admin()
{
    return ($_SESSION['role'] ?? '') === 'admin';
}

// Store the user in the session after a successful login/registration.
function log_in_user($user)
{
    session_regenerate_id(true); // new session id prevents session fixation
    $_SESSION['user_id']       = (int) $user['id'];
    $_SESSION['full_name']     = $user['full_name'];
    $_SESSION['role']          = $user['role'];
    $_SESSION['last_activity'] = time();
}

// For normal pages: send guests to the login page.
function require_login()
{
    if (!is_logged_in()) {
        if (empty($_SESSION['flash'])) { // keep "session expired" if it is already set
            flash('Please log in first.', 'error');
        }
        redirect(base_url() . 'login.php');
    }
}

function require_admin()
{
    require_login();
    if (!is_admin()) {
        flash('Admins only.', 'error');
        redirect(base_url() . 'index.php');
    }
}

// For API endpoints: answer with JSON errors instead of redirects.
function api_require_login()
{
    if (!is_logged_in()) {
        json_response(['ok' => false, 'error' => 'Please log in again.'], 401);
    }
}

function api_require_post()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        json_response(['ok' => false, 'error' => 'POST required.'], 405);
    }
    if (!csrf_valid()) {
        json_response(['ok' => false, 'error' => 'Invalid form token. Reload the page.'], 403);
    }
}

// Path from the current page back to the site root ("" or "../").
function base_url()
{
    $dir = basename(dirname($_SERVER['SCRIPT_NAME']));
    return in_array($dir, ['admin', 'api'], true) ? '../' : '';
}
