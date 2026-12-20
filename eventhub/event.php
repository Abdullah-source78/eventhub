<?php
// Event details + booking form. The form is sent with fetch() by js/booking.js.
require_once __DIR__ . '/includes/auth.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = db()->prepare('SELECT * FROM events WHERE id = ?');
$stmt->execute([$id ?: 0]);
$event = $stmt->fetch();

if (!$event) {
    http_response_code(404);
    $pageTitle = 'Event not found';
    require __DIR__ . '/includes/header.php';
    echo '<h1>Event not found</h1><p><a href="index.php">Back to events</a></p>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

// Has the logged-in user already booked this event?
$existing = null;
if (is_logged_in()) {
    $stmt = db()->prepare('SELECT id, seats FROM bookings WHERE user_id = ? AND event_id = ?');
    $stmt->execute([$_SESSION['user_id'], $event['id']]);
    $existing = $stmt->fetch();
}

$left = seats_left($event['id']);
$pageTitle = $event['title'];
$scripts = ['booking.js'];
require __DIR__ . '/includes/header.php';
?>
<article class="event-detail">
    <div class="event-media">
        <?php if ($event['image']): ?>
            <img src="uploads/<?= e($event['image']) ?>" alt="<?= e($event['title']) ?>">
        <?php else: ?>
            <div class="placeholder-img"><?= e($event['category']) ?></div>
        <?php endif; ?>
    </div>
    <div class="event-info">
        <span class="tag"><?= e($event['category']) ?></span>
        <h1><?= e($event['title']) ?></h1>
        <ul class="meta-list">
            <li><strong>When:</strong> <time datetime="<?= e($event['event_date']) ?>"><?= e(format_date($event['event_date'])) ?></time></li>
            <li><strong>Where:</strong> <?= e($event['venue']) ?></li>
            <li><strong>Price:</strong> <?= e(format_price($event['price'])) ?> per seat</li>
            <li><strong>Seats left:</strong> <span id="seats-left"><?= $left ?></span> of <?= (int) $event['capacity'] ?></li>
        </ul>
        <p><?= nl2br(e($event['description'])) ?></p>

        <section class="booking-box">
            <h2>Book seats</h2>
            <?php if (!is_logged_in()): ?>
                <p><a href="login.php">Log in</a> or <a href="register.php">create an account</a> to book.</p>
            <?php elseif ($existing): ?>
                <p class="alert alert-success">You have booked <?= (int) $existing['seats'] ?> seat(s).
                    Change or cancel it in <a href="my_bookings.php">My Bookings</a>.</p>
            <?php elseif ($left <= 0): ?>
                <p class="alert alert-error">Sorry, this event is sold out.</p>
            <?php else: ?>
                <form id="booking-form" class="form" action="api/book.php" method="post" novalidate data-validate>
                    <input type="hidden" name="event_id" value="<?= (int) $event['id'] ?>">
                    <div class="field">
                        <label for="seats">Number of seats</label>
                        <input type="number" id="seats" name="seats" min="1" max="<?= min(10, $left) ?>" value="1"
                               data-rule="seats" data-max="<?= min(10, $left) ?>">
                        <small class="error-msg"></small>
                    </div>
                    <div class="field">
                        <label for="phone">Phone number</label>
                        <input type="tel" id="phone" name="phone" placeholder="03001234567" data-rule="phone">
                        <small class="error-msg"></small>
                    </div>
                    <button type="submit" class="btn">Book now</button>
                    <p id="booking-result" aria-live="polite"></p>
                </form>
            <?php endif; ?>
        </section>
    </div>
</article>
<?php require __DIR__ . '/includes/footer.php'; ?>
