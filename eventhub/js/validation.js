// Form validation with regular expressions.
// Every input with data-rule="..." is checked with the matching rule below.
// The PHP files check everything again on the server.

const rules = {
    required:    { regex: /\S/,                                     message: 'This field is required.' },
    name:        { regex: /^[A-Za-z][A-Za-z .'-]{1,99}$/,           message: 'Use 2-100 letters.' },
    email:       { regex: /^[^\s@]+@[^\s@]+\.[A-Za-z]{2,}$/,        message: 'Enter a valid email, like name@example.com.' },
    password:    { regex: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/,  message: 'Use 8+ characters with upper and lower case letters and a digit.' },
    phone:       { regex: /^\+?\d{10,15}$/,                         message: 'Enter 10-15 digits, optionally starting with +.' },
    seats:       { regex: /^([1-9]|10)$/,                           message: 'Choose between 1 and 10 seats.' },
    text:        { regex: /^.{3,150}$/,                             message: 'Use 3-150 characters.' },
    description: { regex: /^[\s\S]{10,}$/,                          message: 'Write at least 10 characters.' },
    datetime:    { regex: /^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/,        message: 'Pick a date and time.' },
    capacity:    { regex: /^[1-9]\d{0,4}$/,                         message: 'Enter a whole number from 1 to 99999.' },
    price:       { regex: /^\d{1,6}(\.\d{1,2})?$/,                  message: 'Enter a price like 0 or 15.50.' }
};

// Checks all fields of a form. Shows messages and returns true if everything is valid.
function validateForm(form) {
    let allValid = true;
    const inputs = form.querySelectorAll('[data-rule]');

    inputs.forEach(function (input) {
        const rule = rules[input.dataset.rule];
        const errorBox = input.parentElement.querySelector('.error-msg');
        let message = '';

        if (!rule.regex.test(input.value.trim())) {
            message = rule.message;
        }

        // "Confirm password" must be the same as "Password".
        if (input.id === 'confirm_password' && input.value !== document.getElementById('password').value) {
            message = 'Passwords do not match.';
        }

        errorBox.textContent = message;
        if (message !== '') {
            input.classList.add('invalid');
            allValid = false;
        } else {
            input.classList.remove('invalid');
        }
    });

    return allValid;
}

// Forms with class="validate" are checked before they are sent.
const formsToCheck = document.querySelectorAll('form.validate');

formsToCheck.forEach(function (form) {
    form.addEventListener('submit', function (event) {
        if (!validateForm(form)) {
            event.preventDefault(); // stop sending the form
        }
    });
});
