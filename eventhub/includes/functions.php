<?php
// Small helper functions used by many pages.

// Regular expressions used to check form input (the same ones are in js/validation.js).
const NAME_REGEX     = '/^[A-Za-z][A-Za-z .\'-]{1,99}$/';
const EMAIL_REGEX    = '/^[^\s@]+@[^\s@]+\.[A-Za-z]{2,}$/';
const PASSWORD_REGEX = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/'; // 8+ chars, lower, upper, digit
const PHONE_REGEX    = '/^\+?\d{10,15}$/';

// Make text safe to print in HTML (stops <script> tags from running).
function e($text)
{
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

// Send the browser to another page.
function go_to($page)
{
    header("Location: $page");
    exit;
}

// Save a message to show on the next page, e.g. "Event saved".
function set_message($text, $type = 'success')
{
    $_SESSION['message'] = $text;
    $_SESSION['message_type'] = $type;
}

// Print the saved message once, then forget it.
function show_message()
{
    if (isset($_SESSION['message'])) {
        echo '<p class="alert alert-' . e($_SESSION['message_type']) . '">' . e($_SESSION['message']) . '</p>';
        unset($_SESSION['message'], $_SESSION['message_type']);
    }
}

// Answer a JavaScript fetch() request with JSON and stop.
function send_json($data)
{
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// How many seats are still free for an event.
function seats_left($pdo, $eventId)
{
    $stmt = $pdo->prepare('SELECT capacity FROM events WHERE id = ?');
    $stmt->execute([$eventId]);
    $capacity = (int) $stmt->fetchColumn();

    $stmt = $pdo->prepare('SELECT SUM(seats) FROM bookings WHERE event_id = ?');
    $stmt->execute([$eventId]);
    $booked = (int) $stmt->fetchColumn();

    return $capacity - $booked;
}

// "2027-02-14 09:00:00"  ->  "Sun, 14 Feb 2027 at 9:00 AM"
function nice_date($date)
{
    return date('D, d M Y \a\t g:i A', strtotime($date));
}

// 0 -> "Free", 15 -> "Rs. 15.00"
function nice_price($price)
{
    if ($price == 0) {
        return 'Free';
    }
    return 'Rs. ' . number_format($price, 2);
}
