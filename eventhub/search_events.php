<?php
// READ events: sends the events as JSON to js/events.js.
// Example: search_events.php?search=music&category=Music
require_once 'includes/auth.php';

$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';

// "%" means "anything", so "%music%" finds titles or venues containing "music".
$sql = 'SELECT * FROM events WHERE (title LIKE ? OR venue LIKE ?)';
$values = ["%$search%", "%$search%"];

if ($category !== '') {
    $sql .= ' AND category = ?';
    $values[] = $category;
}
$sql .= ' ORDER BY event_date';

$stmt = $pdo->prepare($sql);
$stmt->execute($values);
$rows = $stmt->fetchAll();

// Escape the text with htmlspecialchars() here, so JavaScript can safely show it.
$events = [];
foreach ($rows as $row) {
    $events[] = [
        'id'         => $row['id'],
        'title'      => e($row['title']),
        'category'   => e($row['category']),
        'venue'      => e($row['venue']),
        'date'       => nice_date($row['event_date']),
        'price'      => nice_price($row['price']),
        'image'      => $row['image'] ? 'uploads/' . e($row['image']) : '',
        'seats_left' => seats_left($pdo, $row['id']),
    ];
}

send_json($events);
