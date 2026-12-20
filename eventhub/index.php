<?php
// Home page: welcome banner with audio, then a live-searchable list of events.
// The event cards are loaded by js/events.js from api/events.php (no page reload).
require_once __DIR__ . '/includes/auth.php';

// Category list for the filter drop-down.
$categories = db()->query('SELECT DISTINCT category FROM events ORDER BY category')->fetchAll(PDO::FETCH_COLUMN);

$pageTitle = 'Upcoming Events';
$scripts = ['events.js'];
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="hero-text">
        <h1>Find and book campus events</h1>
        <p>Workshops, talks, concerts and matches. Reserve your seats in a few clicks.</p>
    </div>
    <figure class="hero-audio">
        <figcaption>Play our welcome jingle</figcaption>
        <!-- HTML5 multimedia: native audio player -->
        <audio controls preload="metadata">
            <source src="assets/media/welcome.wav" type="audio/wav">
            Your browser does not support the audio element.
        </audio>
    </figure>
</section>

<section aria-labelledby="events-heading">
    <div class="section-head">
        <h2 id="events-heading">Upcoming events</h2>
        <form class="filters" id="filter-form" role="search">
            <label for="search" class="visually-hidden">Search events</label>
            <input type="search" id="search" name="q" placeholder="Search by title or venue...">
            <label for="category" class="visually-hidden">Category</label>
            <select id="category" name="category">
                <option value="">All categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= e($cat) ?>"><?= e($cat) ?></option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>
    <p id="events-status" class="muted" aria-live="polite">Loading events...</p>
    <div id="events-grid" class="card-grid"></div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
