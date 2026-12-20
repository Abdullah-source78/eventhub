// My Bookings page: the Update and Cancel buttons talk to PHP with fetch()
// and change the table without reloading the page.

const messageBox = document.getElementById('bookings-msg');

function showMessage(data) {
    if (data.ok) {
        messageBox.className = 'alert alert-success';
        messageBox.textContent = data.message;
    } else {
        messageBox.className = 'alert alert-error';
        messageBox.textContent = data.error;
    }
}

// Update buttons: send the new number of seats to update_booking.php.
document.querySelectorAll('.update-btn').forEach(function (button) {
    button.addEventListener('click', function () {
        const id = button.dataset.id;
        const seats = document.getElementById('seats-' + id).value;

        const formData = new FormData();
        formData.append('id', id);
        formData.append('seats', seats);

        fetch('update_booking.php', { method: 'POST', body: formData })
            .then(function (response) {
                return response.json();
            })
            .then(showMessage);
    });
});

// Cancel buttons: ask first, then delete with delete_booking.php.
document.querySelectorAll('.cancel-btn').forEach(function (button) {
    button.addEventListener('click', function () {
        if (!confirm('Cancel this booking?')) {
            return;
        }
        const id = button.dataset.id;

        const formData = new FormData();
        formData.append('id', id);

        fetch('delete_booking.php', { method: 'POST', body: formData })
            .then(function (response) {
                return response.json();
            })
            .then(function (data) {
                showMessage(data);
                if (data.ok) {
                    document.getElementById('booking-' + id).remove(); // remove the table row
                }
            });
    });
});
