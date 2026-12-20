<?php
// READ bookings: shows the logged-in user's bookings.
// The Update and Cancel buttons are handled by js/bookings.js.
require_once 'includes/auth.php';
require_login();

$stmt = $pdo->prepare(
    'SELECT bookings.id, bookings.seats, bookings.phone,
            events.id AS event_id, events.title, events.event_date, events.venue
     FROM bookings
     JOIN events ON events.id = bookings.event_id
     WHERE bookings.user_id = ?
     ORDER BY events.event_date'
);
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll();

$pageTitle = 'My Bookings';
$pageScript = 'bookings.js';
require 'includes/header.php';
?>
<h1>My bookings</h1>
<p id="bookings-msg"></p>

<?php if (count($bookings) === 0): ?>
    <p class="muted">You have no bookings yet. <a href="index.php">Browse events</a>.</p>
<?php else: ?>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>Event</th><th>Date</th><th>Venue</th><th>Phone</th><th>Seats</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php foreach ($bookings as $booking): ?>
                <tr id="booking-<?= $booking['id'] ?>">
                    <td><a href="event.php?id=<?= $booking['event_id'] ?>"><?= e($booking['title']) ?></a></td>
                    <td><?= nice_date($booking['event_date']) ?></td>
                    <td><?= e($booking['venue']) ?></td>
                    <td><?= e($booking['phone']) ?></td>
                    <td>
                        <label class="visually-hidden" for="seats-<?= $booking['id'] ?>">Seats</label>
                        <input class="seats-input" type="number" id="seats-<?= $booking['id'] ?>" min="1" max="10" value="<?= $booking['seats'] ?>">
                    </td>
                    <td class="actions">
                        <button type="button" class="btn btn-small update-btn" data-id="<?= $booking['id'] ?>">Update</button>
                        <button type="button" class="btn btn-small btn-danger cancel-btn" data-id="<?= $booking['id'] ?>">Cancel</button>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>
