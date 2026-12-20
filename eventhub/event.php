<?php
// Shows one event and its booking form. The form is sent by js/booking.js.
require_once 'includes/auth.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM events WHERE id = ?');
$stmt->execute([$id]);
$event = $stmt->fetch();

if (!$event) {
    set_message('Event not found.', 'error');
    go_to('index.php');
}

// Did the logged-in user already book this event?
$myBooking = false;
if (is_logged_in()) {
    $stmt = $pdo->prepare('SELECT seats FROM bookings WHERE user_id = ? AND event_id = ?');
    $stmt->execute([$_SESSION['user_id'], $id]);
    $myBooking = $stmt->fetch();
}

$seatsLeft = seats_left($pdo, $id);

$pageTitle = $event['title'];
$pageScript = 'booking.js';
require 'includes/header.php';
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
            <li><strong>When:</strong> <?= nice_date($event['event_date']) ?></li>
            <li><strong>Where:</strong> <?= e($event['venue']) ?></li>
            <li><strong>Price:</strong> <?= nice_price($event['price']) ?> per seat</li>
            <li><strong>Seats left:</strong> <span id="seats-left"><?= $seatsLeft ?></span> of <?= $event['capacity'] ?></li>
        </ul>
        <p><?= nl2br(e($event['description'])) ?></p>

        <section class="booking-box">
            <h2>Book seats</h2>
            <?php if (!is_logged_in()): ?>
                <p><a href="login.php">Log in</a> or <a href="register.php">sign up</a> to book.</p>
            <?php elseif ($myBooking): ?>
                <p class="alert alert-success">You booked <?= $myBooking['seats'] ?> seat(s).
                    Change it in <a href="my_bookings.php">My Bookings</a>.</p>
            <?php elseif ($seatsLeft <= 0): ?>
                <p class="alert alert-error">Sorry, this event is sold out.</p>
            <?php else: ?>
                <form id="booking-form" class="form" novalidate>
                    <input type="hidden" name="event_id" value="<?= $event['id'] ?>">
                    <div class="field">
                        <label for="seats">Number of seats (1-10)</label>
                        <input type="number" id="seats" name="seats" min="1" max="10" value="1" data-rule="seats">
                        <small class="error-msg"></small>
                    </div>
                    <div class="field">
                        <label for="phone">Phone number</label>
                        <input type="tel" id="phone" name="phone" placeholder="03001234567" data-rule="phone">
                        <small class="error-msg"></small>
                    </div>
                    <button type="submit" class="btn">Book now</button>
                    <p id="booking-result"></p>
                </form>
            <?php endif; ?>
        </section>
    </div>
</article>
<?php require 'includes/footer.php'; ?>
