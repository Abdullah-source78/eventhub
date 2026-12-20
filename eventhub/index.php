<?php
// Home page: welcome banner with audio + list of events.
// The event cards are loaded by js/events.js from search_events.php (no page reload).
require_once 'includes/auth.php';

// Categories for the drop-down filter.
$categories = $pdo->query('SELECT DISTINCT category FROM events ORDER BY category')->fetchAll(PDO::FETCH_COLUMN);

$pageTitle = 'Upcoming Events';
$pageScript = 'events.js';
require 'includes/header.php';
?>
<section class="hero">
    <div class="hero-text">
        <h1>Find and book campus events</h1>
        <p>Workshops, talks, concerts and matches. Reserve your seats in a few clicks.</p>
    </div>
    <figure class="hero-audio">
        <figcaption>Play our welcome jingle</figcaption>
        <!-- HTML5 multimedia: built-in audio player -->
        <audio controls preload="metadata">
            <source src="assets/media/welcome.wav" type="audio/wav">
            Your browser does not support the audio element.
        </audio>
    </figure>
</section>

<section>
    <div class="section-head">
        <h2>Upcoming events</h2>
        <form class="filters" id="filter-form">
            <label for="search" class="visually-hidden">Search events</label>
            <input type="search" id="search" placeholder="Search by title or venue...">
            <label for="category" class="visually-hidden">Category</label>
            <select id="category">
                <option value="">All categories</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= e($category) ?>"><?= e($category) ?></option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>
    <p id="events-status" class="muted">Loading events...</p>
    <div id="events-grid" class="card-grid"></div>
</section>
<?php require 'includes/footer.php'; ?>
