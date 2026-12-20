<?php
// READ: returns events as JSON for the home page search (called by js/events.js).
// GET parameters: q (search text), category.
require_once __DIR__ . '/../includes/auth.php';

$q        = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');

$sql = 'SELECT e.id, e.title, e.category, e.venue, e.event_date, e.price, e.image,
               e.capacity - COALESCE(SUM(b.seats), 0) AS seats_left
        FROM events e LEFT JOIN bookings b ON b.event_id = e.id
        WHERE (e.title LIKE :q1 OR e.venue LIKE :q2)';
$params = [':q1' => "%$q%", ':q2' => "%$q%"];

if ($category !== '') {
    $sql .= ' AND e.category = :category';
    $params[':category'] = $category;
}
$sql .= ' GROUP BY e.id ORDER BY e.event_date';

$stmt = db()->prepare($sql);
$stmt->execute($params);

// Escape every text value with htmlspecialchars() before sending it,
// so the JavaScript can safely put it into the page.
$events = [];
foreach ($stmt->fetchAll() as $row) {
    $events[] = [
        'id'         => (int) $row['id'],
        'title'      => e($row['title']),
        'category'   => e($row['category']),
        'venue'      => e($row['venue']),
        'date'       => e(format_date($row['event_date'])),
        'price'      => e(format_price($row['price'])),
        'image'      => $row['image'] ? 'uploads/' . e($row['image']) : null,
        'seats_left' => (int) $row['seats_left'],
    ];
}

json_response(['ok' => true, 'events' => $events]);
