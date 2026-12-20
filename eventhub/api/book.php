<?php
// CREATE (bookings): book seats for an event. Called by js/booking.js.
require_once __DIR__ . '/../includes/auth.php';
api_require_login();
api_require_post();

$eventId = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);
$seats   = filter_input(INPUT_POST, 'seats', FILTER_VALIDATE_INT);
$phone   = trim($_POST['phone'] ?? '');

// Server-side validation.
if (!$eventId) {
    json_response(['ok' => false, 'error' => 'Unknown event.'], 422);
}
if ($seats === false || $seats === null || $seats < 1 || $seats > 10) {
    json_response(['ok' => false, 'error' => 'Choose between 1 and 10 seats.'], 422);
}
if (!preg_match(RE_PHONE, $phone)) {
    json_response(['ok' => false, 'error' => 'Phone must be 10-15 digits, optionally starting with +.'], 422);
}

$pdo = db();
$pdo->beginTransaction();

// Lock the event row so two people cannot take the last seats at the same time.
$stmt = $pdo->prepare('SELECT id FROM events WHERE id = ? FOR UPDATE');
$stmt->execute([$eventId]);
if (!$stmt->fetch()) {
    $pdo->rollBack();
    json_response(['ok' => false, 'error' => 'Unknown event.'], 404);
}

$stmt = $pdo->prepare('SELECT id FROM bookings WHERE user_id = ? AND event_id = ?');
$stmt->execute([$_SESSION['user_id'], $eventId]);
if ($stmt->fetch()) {
    $pdo->rollBack();
    json_response(['ok' => false, 'error' => 'You already booked this event. Edit it in My Bookings.'], 409);
}

$left = seats_left($eventId);
if ($seats > $left) {
    $pdo->rollBack();
    json_response(['ok' => false, 'error' => "Only $left seat(s) left."], 409);
}

$stmt = $pdo->prepare('INSERT INTO bookings (user_id, event_id, seats, phone) VALUES (?, ?, ?, ?)');
$stmt->execute([$_SESSION['user_id'], $eventId, $seats, $phone]);
$pdo->commit();

json_response([
    'ok'         => true,
    'message'    => "Booked $seats seat(s)! See them in My Bookings.",
    'seats_left' => $left - $seats,
]);
