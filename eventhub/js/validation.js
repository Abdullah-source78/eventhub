// Client-side form validation with regular expressions.
// Any <form data-validate> is checked before it is submitted.
// Each input says which rule to use with data-rule="email", data-rule="phone", ...
// The server checks everything again in PHP (JavaScript can be switched off).

const patterns = {
    name:     /^[A-Za-z][A-Za-z .'-]{1,99}$/,
    email:    /^[^\s@]+@[^\s@]+\.[A-Za-z]{2,}$/,
    password: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/,
    phone:    /^\+?\d{10,15}$/,
    integer:  /^\d{1,5}$/,
    price:    /^\d{1,6}(\.\d{1,2})?$/,
    datetime: /^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/,
    imageExt: /\.(jpe?g|png|gif|webp)$/i
};

// Returns an error message, or "" when the field is valid.
function checkField(input) {
    const value = input.value.trim();

    switch (input.dataset.rule) {
        case 'required':
            return value === '' ? 'This field is required.' : '';
        case 'name':
            return patterns.name.test(value) ? '' : 'Use 2-100 letters (spaces, dots and hyphens are fine).';
        case 'email':
            return patterns.email.test(value) ? '' : 'Enter a valid email, like name@example.com.';
        case 'password':
            return patterns.password.test(input.value) ? '' : 'Use 8+ characters with upper and lower case letters and a digit.';
        case 'match': {
            const other = document.getElementById(input.dataset.match);
            return input.value !== '' && input.value === other.value ? '' : 'Passwords do not match.';
        }
        case 'phone':
            return patterns.phone.test(value) ? '' : 'Enter 10-15 digits, optionally starting with +.';
        case 'seats': {
            const max = Number(input.dataset.max);
            const n = Number(value);
            return patterns.integer.test(value) && n >= 1 && n <= max ? '' : 'Choose between 1 and ' + max + ' seats.';
        }
        case 'title':
            return value.length >= 3 && value.length <= 150 ? '' : 'Use 3-150 characters.';
        case 'description':
            return value.length >= 10 ? '' : 'Write at least 10 characters.';
        case 'datetime':
            return patterns.datetime.test(value) ? '' : 'Pick a date and time.';
        case 'integer':
            return patterns.integer.test(value) && Number(value) >= 1 ? '' : 'Enter a whole number from 1 to 99999.';
        case 'price':
            return patterns.price.test(value) ? '' : 'Enter a price like 0 or 15.50.';
        case 'image': {
            const file = input.files[0];
            if (!file) return ''; // image is optional
            if (!patterns.imageExt.test(file.name)) return 'Only JPG, PNG, GIF or WEBP images.';
            if (file.size > 2 * 1024 * 1024) return 'Image must be 2 MB or smaller.';
            return '';
        }
        default:
            return '';
    }
}

// Show or clear the message under one field. Returns true if valid.
function showFieldResult(input) {
    const message = checkField(input);
    const box = input.closest('.field').querySelector('.error-msg');
    box.textContent = message;
    input.classList.toggle('invalid', message !== '');
    input.setAttribute('aria-invalid', message !== '' ? 'true' : 'false');
    return message === '';
}

// Check every field of a form. Returns true if the whole form is valid.
function validateForm(form) {
    let firstBad = null;
    form.querySelectorAll('[data-rule]').forEach(function (input) {
        if (!showFieldResult(input) && !firstBad) {
            firstBad = input;
        }
    });
    if (firstBad) firstBad.focus();
    return firstBad === null;
}

document.querySelectorAll('form[data-validate]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
        if (!validateForm(form)) {
            event.preventDefault();
            // Stop other submit handlers (e.g. the AJAX booking) from running.
            event.stopImmediatePropagation();
        }
    });

    // Re-check a field when the user leaves it, and while fixing an error.
    form.querySelectorAll('[data-rule]').forEach(function (input) {
        input.addEventListener('blur', function () { showFieldResult(input); });
        input.addEventListener('input', function () {
            if (input.classList.contains('invalid')) showFieldResult(input);
        });
    });
});
