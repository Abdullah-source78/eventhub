// Event page: sends the booking form to book.php with fetch()
// and shows the answer without reloading the page.

const bookingForm = document.getElementById('booking-form');

// The form only exists when the user is logged in and seats are left.
if (bookingForm) {
    bookingForm.addEventListener('submit', function (event) {
        event.preventDefault(); // we send the form ourselves

        // Check the fields first (function from validation.js).
        if (!validateForm(bookingForm)) {
            return;
        }

        const result = document.getElementById('booking-result');

        fetch('book.php', { method: 'POST', body: new FormData(bookingForm) })
            .then(function (response) {
                return response.json();
            })
            .then(function (data) {
                if (data.ok) {
                    result.className = 'alert alert-success';
                    result.textContent = data.message;
                    document.getElementById('seats-left').textContent = data.seats_left;
                    bookingForm.querySelector('button').remove(); // can only book once
                } else {
                    result.className = 'alert alert-error';
                    result.textContent = data.error;
                }
            });
    });
}
