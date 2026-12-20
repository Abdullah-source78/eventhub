<?php
// DELETE (events): removes the event, its bookings (ON DELETE CASCADE) and its image.
require_once __DIR__ . '/../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
    flash('Invalid request.', 'error');
    redirect('index.php');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

$stmt = db()->prepare('SELECT image FROM events WHERE id = ?');
$stmt->execute([$id ?: 0]);
$event = $stmt->fetch();

if ($event) {
    $stmt = db()->prepare('DELETE FROM events WHERE id = ?');
    $stmt->execute([$id]);

    if ($event['image'] && is_file(UPLOAD_DIR . $event['image'])) {
        unlink(UPLOAD_DIR . $event['image']);
    }
    flash('Event deleted.');
} else {
    flash('Event not found.', 'error');
}
redirect('index.php');
