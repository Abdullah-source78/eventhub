<?php
// Login page. Checks the password with password_verify().
require_once 'includes/auth.php';

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Find the user by email.
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // password_verify() compares the typed password with the saved hash.
    if ($user && password_verify($password, $user['password_hash'])) {
        log_in($user);
        set_message('Welcome back, ' . $user['full_name'] . '!');

        if ($user['role'] === 'admin') {
            go_to('admin.php');
        }
        go_to('index.php');
    }

    $error = 'Email or password is incorrect.';
}

$pageTitle = 'Log in';
require 'includes/header.php';
?>
<section class="form-card">
    <h1>Log in</h1>
    <?php if ($error): ?>
        <p class="alert alert-error"><?= e($error) ?></p>
    <?php endif; ?>

    <form class="form validate" method="post" action="login.php" novalidate>
        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" data-rule="email">
            <small class="error-msg"></small>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" data-rule="required">
            <small class="error-msg"></small>
        </div>
        <button type="submit" class="btn btn-block">Log in</button>
    </form>
    <p class="muted">New here? <a href="register.php">Create an account</a></p>
</section>
<?php require 'includes/footer.php'; ?>
