<?php
require_once __DIR__ . '/session.php';
$is_admin_area = strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false;
$asset_base = $is_admin_area ? '..' : '.';
$link_base = $is_admin_area ? '..' : '.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($page_title) ? e($page_title) . ' - ' : '' ?>Restaurant Reservation System</title>
<link rel="stylesheet" href="<?= $asset_base ?>/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="<?= $is_admin_area ? '../index.php' : 'index.php' ?>">🍽️ TableReserve</a>
        <nav class="main-nav">
            <?php if (is_logged_in()): ?>
                <?php if (is_admin()): ?>
                    <a href="<?= $is_admin_area ? 'index.php' : 'admin/index.php' ?>">Admin Dashboard</a>
                    <a href="<?= $is_admin_area ? 'tables.php' : 'admin/tables.php' ?>">Tables</a>
                    <a href="<?= $is_admin_area ? 'reservations.php' : 'admin/reservations.php' ?>">Reservations</a>
                    <a href="<?= $is_admin_area ? 'book.php' : 'admin/book.php' ?>">New Booking</a>
                <?php else: ?>
                    <a href="<?= $is_admin_area ? '../index.php' : 'index.php' ?>">Home</a>
                    <a href="<?= $is_admin_area ? '../book.php' : 'book.php' ?>">Book a Table</a>
                    <a href="<?= $is_admin_area ? '../my_bookings.php' : 'my_bookings.php' ?>">My Bookings</a>
                <?php endif; ?>
                <span class="user-pill">Hi, <?= e($_SESSION['name']) ?></span>
                <a href="<?= $is_admin_area ? '../logout.php' : 'logout.php' ?>" class="btn-link">Logout</a>
            <?php else: ?>
                <a href="<?= $is_admin_area ? '../index.php' : 'index.php' ?>">Home</a>
                <a href="<?= $is_admin_area ? '../login.php' : 'login.php' ?>">Login</a>
                <a href="<?= $is_admin_area ? '../register.php' : 'register.php' ?>" class="btn-link">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
<?php if ($msg = flash('success')): ?>
    <div class="alert alert-success"><?= e($msg) ?></div>
<?php endif; ?>
<?php if ($msg = flash('error')): ?>
    <div class="alert alert-error"><?= e($msg) ?></div>
<?php endif; ?>
