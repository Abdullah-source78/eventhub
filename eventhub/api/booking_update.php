<?php
// UPDATE (bookings): change the number of seats. Called by js/bookings.js.
require_once __DIR__ . '/../includes/auth.php';
api_require_login();
api_require_post();

$id    = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$seats = filter_input(INPUT_POST, 'seats', FILTER_VALIDATE_INT);

if (!$id) {
    json_response(['ok' => false, 'error' => 'Unknown booking.'], 422);
}
if ($seats === false || $seats === null || $seats < 1 || $seats > 10) {
    json_response(['ok' => false, 'error' => 'Choose between 1 and 10 seats.'], 422);
}

$pdo = db();
$pdo->beginTransaction();

// Only the owner of the booking may change it ("AND user_id = ?").
$stmt = $pdo->prepare(
    'SELECT b.seats, b.event_id FROM bookings b
     JOIN events e ON e.id = b.event_id
     WHERE b.id = ? AND b.user_id = ? FOR UPDATE'
);
$stmt->execute([$id, $_SESSION['user_id']]);
$booking = $stmt->fetch();
if (!$booking) {
    $pdo->rollBack();
    json_response(['ok' => false, 'error' => 'Booking not found.'], 404);
}

// Seats this booking could have = free seats + the seats it already holds.
$available = seats_left($booking['event_id']) + (int) $booking['seats'];
if ($seats > $available) {
    $pdo->rollBack();
    json_response(['ok' => false, 'error' => "Only $available seat(s) available for this event."], 409);
}

$stmt = $pdo->prepare('UPDATE bookings SET seats = ? WHERE id = ? AND user_id = ?');
$stmt->execute([$seats, $id, $_SESSION['user_id']]);
$pdo->commit();

json_response(['ok' => true, 'message' => "Booking updated to $seats seat(s).", 'seats' => $seats]);
