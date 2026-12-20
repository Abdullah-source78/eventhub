<?php
// READ (bookings): the logged-in user's bookings.
// Update and Cancel buttons are handled by js/bookings.js with fetch().
require_once __DIR__ . '/includes/auth.php';
require_login();

$stmt = db()->prepare(
    'SELECT b.id, b.seats, b.phone, b.created_at, e.id AS event_id, e.title, e.event_date, e.venue
     FROM bookings b JOIN events e ON e.id = b.event_id
     WHERE b.user_id = ?
     ORDER BY e.event_date'
);
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll();

$pageTitle = 'My Bookings';
$scripts = ['bookings.js'];
require __DIR__ . '/includes/header.php';
?>
<h1>My bookings</h1>
<p id="bookings-msg" aria-live="polite"></p>

<?php if (!$bookings): ?>
    <p class="muted">You have no bookings yet. <a href="index.php">Browse events</a>.</p>
<?php else: ?>
    <div class="table-wrap">
        <table class="table" id="bookings-table">
            <thead>
                <tr><th>Event</th><th>Date</th><th>Venue</th><th>Phone</th><th>Seats</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php foreach ($bookings as $b): ?>
                <tr data-id="<?= (int) $b['id'] ?>">
                    <td><a href="event.php?id=<?= (int) $b['event_id'] ?>"><?= e($b['title']) ?></a></td>
                    <td><?= e(format_date($b['event_date'])) ?></td>
                    <td><?= e($b['venue']) ?></td>
                    <td><?= e($b['phone']) ?></td>
                    <td>
                        <label class="visually-hidden" for="seats-<?= (int) $b['id'] ?>">Seats</label>
                        <input class="seats-input" type="number" id="seats-<?= (int) $b['id'] ?>" min="1" max="10" value="<?= (int) $b['seats'] ?>">
                    </td>
                    <td class="actions">
                        <button type="button" class="btn btn-small js-update">Update</button>
                        <button type="button" class="btn btn-small btn-danger js-cancel">Cancel</button>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
