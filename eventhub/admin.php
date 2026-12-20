<?php
// Admin page: READ all events, with buttons to add, edit and delete.
require_once 'includes/auth.php';
require_admin();

$events = $pdo->query('SELECT * FROM events ORDER BY event_date')->fetchAll();

$pageTitle = 'Manage Events';
require 'includes/header.php';
?>
<div class="section-head">
    <h1>Manage events</h1>
    <a class="btn" href="event_form.php">+ New event</a>
</div>

<div class="table-wrap">
    <table class="table">
        <thead>
            <tr><th>Image</th><th>Title</th><th>Category</th><th>Date</th><th>Seats booked</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php foreach ($events as $event): ?>
            <tr>
                <td>
                    <?php if ($event['image']): ?>
                        <img class="thumb" src="uploads/<?= e($event['image']) ?>" alt="">
                    <?php else: ?>
                        <span class="muted">none</span>
                    <?php endif; ?>
                </td>
                <td><a href="event.php?id=<?= $event['id'] ?>"><?= e($event['title']) ?></a></td>
                <td><?= e($event['category']) ?></td>
                <td><?= nice_date($event['event_date']) ?></td>
                <td><?= $event['capacity'] - seats_left($pdo, $event['id']) ?> / <?= $event['capacity'] ?></td>
                <td class="actions">
                    <a class="btn btn-small" href="event_form.php?id=<?= $event['id'] ?>">Edit</a>
                    <form action="delete_event.php" method="post" class="inline-form"
                          onsubmit="return confirm('Delete this event and all its bookings?');">
                        <input type="hidden" name="id" value="<?= $event['id'] ?>">
                        <button type="submit" class="btn btn-small btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require 'includes/footer.php'; ?>
