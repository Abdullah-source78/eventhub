<?php
// CREATE user: the sign-up page. Passwords are saved with password_hash().
require_once 'includes/auth.php';

$errors = [];
$fullName = '';
$email = '';

// The form was submitted.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    // Check the input again on the server (JavaScript can be turned off).
    if (!preg_match(NAME_REGEX, $fullName)) {
        $errors[] = 'Name must be 2-100 letters.';
    }
    if (!preg_match(EMAIL_REGEX, $email)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (!preg_match(PASSWORD_REGEX, $password)) {
        $errors[] = 'Password needs 8+ characters with an uppercase letter, a lowercase letter and a digit.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    // Is the email already used?
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $errors[] = 'An account with this email already exists.';
    }

    // No errors: save the user and log them in.
    if (count($errors) === 0) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)');
        $stmt->execute([$fullName, $email, $hash]);

        log_in(['id' => $pdo->lastInsertId(), 'full_name' => $fullName, 'role' => 'user']);
        set_message("Welcome to EventHub, $fullName!");
        go_to('index.php');
    }
}

$pageTitle = 'Sign up';
require 'includes/header.php';
?>
<section class="form-card">
    <h1>Create an account</h1>
    <?php foreach ($errors as $error): ?>
        <p class="alert alert-error"><?= e($error) ?></p>
    <?php endforeach; ?>

    <form class="form validate" method="post" action="register.php" novalidate>
        <div class="field">
            <label for="full_name">Full name</label>
            <input type="text" id="full_name" name="full_name" value="<?= e($fullName) ?>" data-rule="name">
            <small class="error-msg"></small>
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" data-rule="email">
            <small class="error-msg"></small>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" data-rule="password">
            <small class="hint">At least 8 characters, with upper and lower case letters and a digit.</small>
            <small class="error-msg"></small>
        </div>
        <div class="field">
            <label for="confirm_password">Confirm password</label>
            <input type="password" id="confirm_password" name="confirm_password" data-rule="required">
            <small class="error-msg"></small>
        </div>
        <button type="submit" class="btn btn-block">Sign up</button>
    </form>
    <p class="muted">Already registered? <a href="login.php">Log in</a></p>
</section>
<?php require 'includes/footer.php'; ?>
