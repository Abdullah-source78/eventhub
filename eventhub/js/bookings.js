// My Bookings page: Update and Cancel buttons call the PHP API with fetch()
// and change the table in place (no page reload).

const table = document.getElementById('bookings-table');
const message = document.getElementById('bookings-msg');
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

function showMessage(text, ok) {
    message.className = ok ? 'alert alert-success' : 'alert alert-error';
    message.textContent = text;
}

// POST some fields to an API file and return the JSON answer.
async function postTo(url, fields) {
    const body = new FormData();
    for (const key in fields) {
        body.append(key, fields[key]);
    }
    const response = await fetch(url, {
        method: 'POST',
        headers: { 'X-CSRF-Token': csrfToken },
        body: body
    });
    return response.json();
}

if (table) {
    // One click listener for the whole table ("event delegation").
    table.addEventListener('click', async function (event) {
        const button = event.target.closest('button');
        if (!button) return;

        const row = button.closest('tr');
        const id = row.dataset.id;

        try {
            if (button.classList.contains('js-update')) {
                const seats = row.querySelector('.seats-input').value;
                if (!/^\d{1,2}$/.test(seats) || seats < 1 || seats > 10) {
                    showMessage('Choose between 1 and 10 seats.', false);
                    return;
                }
                const data = await postTo('api/booking_update.php', { id: id, seats: seats });
                showMessage(data.ok ? data.message : data.error, data.ok);
            }

            if (button.classList.contains('js-cancel')) {
                if (!confirm('Cancel this booking?')) return;
                const data = await postTo('api/booking_delete.php', { id: id });
                showMessage(data.ok ? data.message : data.error, data.ok);
                if (data.ok) {
                    row.remove();
                    if (table.querySelectorAll('tbody tr').length === 0) {
                        table.closest('.table-wrap').outerHTML =
                            '<p class="muted">You have no bookings left. <a href="index.php">Browse events</a>.</p>';
                    }
                }
            }
        } catch (error) {
            showMessage('Network error. Please try again.', false);
        }
    });
}
