<?php
// CREATE (users): sign-up form. Passwords are stored with password_hash().
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect('index.php');
}

$errors = [];
$old = ['full_name' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['full_name'] = trim($_POST['full_name'] ?? '');
    $old['email']     = trim($_POST['email'] ?? '');
    $password         = $_POST['password'] ?? '';
    $confirm          = $_POST['confirm_password'] ?? '';

    // Server-side validation (never trust only the JavaScript checks).
    if (!csrf_valid()) {
        $errors[] = 'Invalid form token. Please try again.';
    }
    if (!preg_match(RE_NAME, $old['full_name'])) {
        $errors[] = 'Name must be 2-100 letters (spaces, dots, hyphens allowed).';
    }
    if (!preg_match(RE_EMAIL, $old['email'])) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (!preg_match(RE_PASSWORD, $password)) {
        $errors[] = 'Password needs 8+ characters with an uppercase letter, a lowercase letter and a digit.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (!$errors) {
        $stmt = db()->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$old['email']]);
        if ($stmt->fetch()) {
            $errors[] = 'An account with this email already exists.';
        }
    }

    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)');
        $stmt->execute([$old['full_name'], $old['email'], password_hash($password, PASSWORD_DEFAULT)]);

        log_in_user([
            'id'        => db()->lastInsertId(),
            'full_name' => $old['full_name'],
            'role'      => 'user',
        ]);
        flash('Welcome to EventHub, ' . $old['full_name'] . '!');
        redirect('index.php');
    }
}

$pageTitle = 'Sign up';
require __DIR__ . '/includes/header.php';
?>
<section class="form-card">
    <h1>Create an account</h1>
    <?php foreach ($errors as $err): ?>
        <p class="alert alert-error"><?= e($err) ?></p>
    <?php endforeach; ?>

    <form class="form" method="post" action="register.php" novalidate data-validate>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <div class="field">
            <label for="full_name">Full name</label>
            <input type="text" id="full_name" name="full_name" value="<?= e($old['full_name']) ?>" data-rule="name" autocomplete="name">
            <small class="error-msg"></small>
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($old['email']) ?>" data-rule="email" autocomplete="email">
            <small class="error-msg"></small>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" data-rule="password" autocomplete="new-password">
            <small class="hint">At least 8 characters, with upper and lower case letters and a digit.</small>
            <small class="error-msg"></small>
        </div>
        <div class="field">
            <label for="confirm_password">Confirm password</label>
            <input type="password" id="confirm_password" name="confirm_password" data-rule="match" data-match="password" autocomplete="new-password">
            <small class="error-msg"></small>
        </div>
        <button type="submit" class="btn btn-block">Sign up</button>
    </form>
    <p class="muted">Already registered? <a href="login.php">Log in</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
