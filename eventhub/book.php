<?php
// CREATE booking: called by js/booking.js, answers with JSON.
require_once 'includes/auth.php';

if (!is_logged_in()) {
    send_json(['ok' => false, 'error' => 'Please log in first.']);
}

$userId = $_SESSION['user_id'];
$eventId = (int) ($_POST['event_id'] ?? 0);
$seats = (int) ($_POST['seats'] ?? 0);
$phone = trim($_POST['phone'] ?? '');

// Check the input again on the server (JavaScript can be turned off).
if ($seats < 1 || $seats > 10) {
    send_json(['ok' => false, 'error' => 'Choose between 1 and 10 seats.']);
}
if (!preg_match(PHONE_REGEX, $phone)) {
    send_json(['ok' => false, 'error' => 'Phone must be 10-15 digits, optionally starting with +.']);
}

// Only one booking per user per event.
$stmt = $pdo->prepare('SELECT id FROM bookings WHERE user_id = ? AND event_id = ?');
$stmt->execute([$userId, $eventId]);
if ($stmt->fetch()) {
    send_json(['ok' => false, 'error' => 'You already booked this event.']);
}

$seatsLeft = seats_left($pdo, $eventId);
if ($seats > $seatsLeft) {
    send_json(['ok' => false, 'error' => "Only $seatsLeft seat(s) left."]);
}

$stmt = $pdo->prepare('INSERT INTO bookings (user_id, event_id, seats, phone) VALUES (?, ?, ?, ?)');
$stmt->execute([$userId, $eventId, $seats, $phone]);

send_json([
    'ok' => true,
    'message' => "Booked $seats seat(s)! See them in My Bookings.",
    'seats_left' => $seatsLeft - $seats,
]);
