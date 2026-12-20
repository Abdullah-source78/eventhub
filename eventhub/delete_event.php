<?php
// DELETE event (admin only). Its bookings are deleted too (ON DELETE CASCADE in the database).
require_once 'includes/auth.php';
require_admin();

$id = (int) ($_POST['id'] ?? 0);

// Find the event first, so we know which image file to delete.
$stmt = $pdo->prepare('SELECT image FROM events WHERE id = ?');
$stmt->execute([$id]);
$event = $stmt->fetch();

if ($event) {
    $stmt = $pdo->prepare('DELETE FROM events WHERE id = ?');
    $stmt->execute([$id]);

    if ($event['image'] && file_exists('uploads/' . $event['image'])) {
        unlink('uploads/' . $event['image']);
    }
    set_message('Event deleted.');
}

go_to('admin.php');
