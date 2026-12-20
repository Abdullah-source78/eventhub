<?php
// Admin dashboard: READ all events with their booking totals.
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$events = db()->query(
    'SELECT e.id, e.title, e.category, e.event_date, e.capacity, e.image,
            COALESCE(SUM(b.seats), 0) AS booked, COUNT(b.id) AS booking_count
     FROM events e LEFT JOIN bookings b ON b.event_id = e.id
     GROUP BY e.id ORDER BY e.event_date'
)->fetchAll();

$pageTitle = 'Admin - Events';
$scripts = ['admin.js'];
require __DIR__ . '/../includes/header.php';
?>
<div class="section-head">
    <h1>Manage events</h1>
    <a class="btn" href="event_form.php">+ New event</a>
</div>

<div class="table-wrap">
    <table class="table">
        <thead>
            <tr><th>Image</th><th>Title</th><th>Category</th><th>Date</th><th>Seats booked</th><th>Bookings</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php foreach ($events as $ev): ?>
            <tr>
                <td>
                    <?php if ($ev['image']): ?>
                        <img class="thumb" src="../uploads/<?= e($ev['image']) ?>" alt="">
                    <?php else: ?>
                        <span class="muted">none</span>
                    <?php endif; ?>
                </td>
                <td><a href="../event.php?id=<?= (int) $ev['id'] ?>"><?= e($ev['title']) ?></a></td>
                <td><?= e($ev['category']) ?></td>
                <td><?= e(format_date($ev['event_date'])) ?></td>
                <td><?= (int) $ev['booked'] ?> / <?= (int) $ev['capacity'] ?></td>
                <td><?= (int) $ev['booking_count'] ?></td>
                <td class="actions">
                    <a class="btn btn-small" href="event_form.php?id=<?= (int) $ev['id'] ?>">Edit</a>
                    <form action="event_delete.php" method="post" class="inline-form js-confirm"
                          data-confirm="Delete &quot;<?= e($ev['title']) ?>&quot; and all its bookings?">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="id" value="<?= (int) $ev['id'] ?>">
                        <button type="submit" class="btn btn-small btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$events): ?>
            <tr><td colspan="7" class="muted">No events yet.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
