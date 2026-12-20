<?php
// DELETE (bookings): cancel a booking. Called by js/bookings.js.
require_once __DIR__ . '/../includes/auth.php';
api_require_login();
api_require_post();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

// "AND user_id = ?" makes sure users can only cancel their own bookings.
$stmt = db()->prepare('DELETE FROM bookings WHERE id = ? AND user_id = ?');
$stmt->execute([$id ?: 0, $_SESSION['user_id']]);

if ($stmt->rowCount() === 0) {
    json_response(['ok' => false, 'error' => 'Booking not found.'], 404);
}
json_response(['ok' => true, 'message' => 'Booking cancelled.']);
