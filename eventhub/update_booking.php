<?php
// UPDATE booking: change the number of seats. Called by js/bookings.js.
require_once 'includes/auth.php';

if (!is_logged_in()) {
    send_json(['ok' => false, 'error' => 'Please log in first.']);
}

$bookingId = (int) ($_POST['id'] ?? 0);
$seats = (int) ($_POST['seats'] ?? 0);

if ($seats < 1 || $seats > 10) {
    send_json(['ok' => false, 'error' => 'Choose between 1 and 10 seats.']);
}

// Find the booking. "AND user_id = ?" means users can only change their own bookings.
$stmt = $pdo->prepare('SELECT * FROM bookings WHERE id = ? AND user_id = ?');
$stmt->execute([$bookingId, $_SESSION['user_id']]);
$booking = $stmt->fetch();

if (!$booking) {
    send_json(['ok' => false, 'error' => 'Booking not found.']);
}

// Free seats + the seats this booking already has.
$available = seats_left($pdo, $booking['event_id']) + $booking['seats'];
if ($seats > $available) {
    send_json(['ok' => false, 'error' => "Only $available seat(s) available."]);
}

$stmt = $pdo->prepare('UPDATE bookings SET seats = ? WHERE id = ?');
$stmt->execute([$seats, $bookingId]);

send_json(['ok' => true, 'message' => "Booking updated to $seats seat(s)."]);
