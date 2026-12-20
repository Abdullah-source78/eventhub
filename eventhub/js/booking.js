// Event page: sends the booking form with fetch() and updates the page
// (seats left + message) without reloading. validation.js runs first.

const bookingForm = document.getElementById('booking-form');

if (bookingForm) {
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const result = document.getElementById('booking-result');
    const seatsLeft = document.getElementById('seats-left');

    bookingForm.addEventListener('submit', async function (event) {
        event.preventDefault(); // we send it ourselves with fetch()

        const button = bookingForm.querySelector('button[type="submit"]');
        button.disabled = true;
        result.className = '';
        result.textContent = 'Booking...';

        try {
            const response = await fetch(bookingForm.action, {
                method: 'POST',
                headers: { 'X-CSRF-Token': csrf },
                body: new FormData(bookingForm)
            });
            const data = await response.json();

            if (data.ok) {
                result.className = 'alert alert-success';
                result.textContent = data.message;
                seatsLeft.textContent = data.seats_left;
                // A user can book an event only once, so hide the inputs.
                bookingForm.querySelectorAll('.field, button').forEach(function (el) { el.remove(); });
            } else {
                result.className = 'alert alert-error';
                result.textContent = data.error;
                button.disabled = false;
            }
        } catch (error) {
            result.className = 'alert alert-error';
            result.textContent = 'Network error. Please try again.';
            button.disabled = false;
        }
    });
}
