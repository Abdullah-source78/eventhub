<?php // Top part of every page. Set $pageTitle before including this file. ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | EventHub</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
    <nav class="nav container">
        <a class="logo" href="index.php">Event<span>Hub</span></a>
        <ul class="nav-links">
            <li><a href="index.php">Events</a></li>
            <?php if (is_logged_in()): ?>
                <li><a href="my_bookings.php">My Bookings</a></li>
                <?php if (is_admin()): ?>
                    <li><a href="admin.php">Admin</a></li>
                <?php endif; ?>
                <li class="nav-user">Hi, <?= e($_SESSION['full_name']) ?></li>
                <li><a href="logout.php">Log out</a></li>
            <?php else: ?>
                <li><a href="login.php">Log in</a></li>
                <li><a class="btn btn-small" href="register.php">Sign up</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
<main class="container">
<?php show_message(); ?>
