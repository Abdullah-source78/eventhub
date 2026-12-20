<?php
// DELETE booking: cancel a booking. Called by js/bookings.js.
require_once 'includes/auth.php';

if (!is_logged_in()) {
    send_json(['ok' => false, 'error' => 'Please log in first.']);
}

$bookingId = (int) ($_POST['id'] ?? 0);

// "AND user_id = ?" means users can only cancel their own bookings.
$stmt = $pdo->prepare('DELETE FROM bookings WHERE id = ? AND user_id = ?');
$stmt->execute([$bookingId, $_SESSION['user_id']]);

if ($stmt->rowCount() === 0) {
    send_json(['ok' => false, 'error' => 'Booking not found.']);
}

send_json(['ok' => true, 'message' => 'Booking cancelled.']);
