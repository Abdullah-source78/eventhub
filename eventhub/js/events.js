// Home page: gets the events from search_events.php with fetch()
// and shows them as cards. Searching updates the list without reloading the page.

const grid = document.getElementById('events-grid');
const statusText = document.getElementById('events-status');
const searchBox = document.getElementById('search');
const categoryBox = document.getElementById('category');

// Make the HTML for one event card.
// (The text was already made safe with htmlspecialchars() in PHP.)
function makeCard(event) {
    let picture = '<div class="placeholder-img">' + event.category + '</div>';
    if (event.image !== '') {
        picture = '<img src="' + event.image + '" alt="">';
    }

    let seats = '<span class="seats">' + event.seats_left + ' seats left</span>';
    if (event.seats_left <= 0) {
        seats = '<span class="seats sold-out">Sold out</span>';
    }

    return '<article class="card">' +
               '<a class="card-link" href="event.php?id=' + event.id + '">' +
                   '<div class="card-media">' + picture + '</div>' +
                   '<div class="card-body">' +
                       '<span class="tag">' + event.category + '</span>' +
                       '<h3>' + event.title + '</h3>' +
                       '<p class="muted">' + event.date + '</p>' +
                       '<p class="muted">' + event.venue + '</p>' +
                       '<p class="card-foot"><strong>' + event.price + '</strong>' + seats + '</p>' +
                   '</div>' +
               '</a>' +
           '</article>';
}

// Ask the server for events and put them on the page.
function loadEvents() {
    const url = 'search_events.php?search=' + encodeURIComponent(searchBox.value) +
                '&category=' + encodeURIComponent(categoryBox.value);

    fetch(url)
        .then(function (response) {
            return response.json();
        })
        .then(function (events) {
            let html = '';
            events.forEach(function (event) {
                html += makeCard(event);
            });
            grid.innerHTML = html;
            statusText.textContent = events.length + ' event(s) found.';
        })
        .catch(function () {
            statusText.textContent = 'Could not load events.';
        });
}

// Search while typing, and when the category changes.
searchBox.addEventListener('input', loadEvents);
categoryBox.addEventListener('change', loadEvents);

// Pressing Enter in the search box should not reload the page.
document.getElementById('filter-form').addEventListener('submit', function (event) {
    event.preventDefault();
});

loadEvents(); // first load
