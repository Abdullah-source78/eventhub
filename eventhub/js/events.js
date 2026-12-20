// Home page: loads event cards from api/events.php with fetch() and
// re-loads them while the user types in the search box (no page reload).

const grid      = document.getElementById('events-grid');
const statusBox = document.getElementById('events-status');
const search    = document.getElementById('search');
const category  = document.getElementById('category');

// Build the HTML for one event card.
// The text values were already escaped with htmlspecialchars() in PHP.
function eventCard(ev) {
    const image = ev.image
        ? '<img src="' + ev.image + '" alt="" loading="lazy">'
        : '<div class="placeholder-img">' + ev.category + '</div>';
    const seats = ev.seats_left > 0
        ? '<span class="seats">' + ev.seats_left + ' seats left</span>'
        : '<span class="seats sold-out">Sold out</span>';

    return '<article class="card">' +
        '<a href="event.php?id=' + ev.id + '" class="card-link">' +
            '<div class="card-media">' + image + '</div>' +
            '<div class="card-body">' +
                '<span class="tag">' + ev.category + '</span>' +
                '<h3>' + ev.title + '</h3>' +
                '<p class="muted">' + ev.date + '</p>' +
                '<p class="muted">' + ev.venue + '</p>' +
                '<p class="card-foot"><strong>' + ev.price + '</strong>' + seats + '</p>' +
            '</div>' +
        '</a>' +
    '</article>';
}

async function loadEvents() {
    const params = new URLSearchParams({ q: search.value, category: category.value });
    statusBox.textContent = 'Loading events...';

    try {
        const response = await fetch('api/events.php?' + params.toString());
        const data = await response.json();

        grid.innerHTML = data.events.map(eventCard).join('');
        statusBox.textContent = data.events.length === 0
            ? 'No events match your search.'
            : data.events.length + ' event(s) found.';
    } catch (error) {
        statusBox.textContent = 'Could not load events. Please try again.';
    }
}

// Wait until the user stops typing for 300 ms before searching.
let timer = null;
search.addEventListener('input', function () {
    clearTimeout(timer);
    timer = setTimeout(loadEvents, 300);
});
category.addEventListener('change', loadEvents);
document.getElementById('filter-form').addEventListener('submit', function (event) {
    event.preventDefault();
    loadEvents();
});

loadEvents();
