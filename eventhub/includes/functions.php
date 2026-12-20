<?php
// Small helper functions used on every page.

// Escape any value before printing it into HTML (prevents XSS).
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect($path)
{
    header('Location: ' . $path);
    exit;
}

// --- CSRF protection: every form/AJAX POST must send this token back. ---
function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_valid()
{
    // Forms send it as a hidden field, fetch() sends it as a header.
    $sent = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    return is_string($sent) && hash_equals(csrf_token(), $sent);
}

// --- One-time messages shown on the next page ("Event saved", ...). ---
function flash($message, $type = 'success')
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function show_flash()
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<p class="alert alert-' . e($f['type']) . '">' . e($f['message']) . '</p>';
    }
}

// Send a JSON answer to a fetch() request and stop.
function json_response($data, $status = 200)
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

// --- Server-side validation rules (same regexes as js/validation.js). ---
const RE_NAME     = '/^[A-Za-z][A-Za-z .\'-]{1,99}$/';
const RE_EMAIL    = '/^[^\s@]+@[^\s@]+\.[A-Za-z]{2,}$/';
const RE_PASSWORD = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/';
const RE_PHONE    = '/^\+?\d{10,15}$/';

// Free seats left for an event = capacity - seats already booked.
function seats_left($eventId)
{
    $stmt = db()->prepare(
        'SELECT e.capacity - COALESCE(SUM(b.seats), 0) AS seats_left
         FROM events e LEFT JOIN bookings b ON b.event_id = e.id
         WHERE e.id = ? GROUP BY e.id'
    );
    $stmt->execute([$eventId]);
    $row = $stmt->fetch();
    return $row ? (int) $row['seats_left'] : 0;
}

function format_date($datetime)
{
    return date('D, d M Y \a\t g:i A', strtotime($datetime));
}

function format_price($price)
{
    return $price > 0 ? 'Rs. ' . number_format($price, 2) : 'Free';
}
