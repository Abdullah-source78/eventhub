<?php
// Top of every page. Set $pageTitle before including this file.
$base = base_url();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($pageTitle ?? 'EventHub') ?> | EventHub</title>
    <link rel="stylesheet" href="<?= $base ?>css/style.css">
</head>
<body>
<header class="site-header">
    <nav class="nav container">
        <a class="logo" href="<?= $base ?>index.php">Event<span>Hub</span></a>
        <ul class="nav-links">
            <li><a href="<?= $base ?>index.php">Events</a></li>
            <?php if (is_logged_in()): ?>
                <li><a href="<?= $base ?>my_bookings.php">My Bookings</a></li>
                <?php if (is_admin()): ?>
                    <li><a href="<?= $base ?>admin/index.php">Admin</a></li>
                <?php endif; ?>
                <li class="nav-user">Hi, <?= e($_SESSION['full_name']) ?></li>
                <li>
                    <form action="<?= $base ?>logout.php" method="post" class="inline-form">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <button type="submit" class="link-button">Log out</button>
                    </form>
                </li>
            <?php else: ?>
                <li><a href="<?= $base ?>login.php">Log in</a></li>
                <li><a class="btn btn-small" href="<?= $base ?>register.php">Sign up</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
<main class="container">
<?php show_flash(); ?>
