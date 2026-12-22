<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
release_expired_reservations($conn);

if (is_admin()) {
    header('Location: admin/index.php');
    exit;
}

// Check availability for "right now" on the homepage as a quick preview
$today = date('Y-m-d');
$now = date('H:i:s');
$soon = date('H:i:s', strtotime('+2 hours'));

$sql = "SELECT t.*,
        (SELECT COUNT(*) FROM reservations r
         WHERE r.table_id = t.id AND r.status = 'active'
         AND r.reservation_date = ?
         AND r.start_time < ? AND r.end_time > ?) AS is_booked
        FROM tables t ORDER BY t.table_number";
$stmt = $conn->prepare($sql);
$stmt->bind_param('sss', $today, $soon, $now);
$stmt->execute();
$tables = $stmt->get_result();

$page_title = 'Home';
require_once __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <h1>Reserve Your Table Online</h1>
    <p>Skip the phone calls. Book instantly, anytime, from any device.</p>
    <?php if (is_logged_in()): ?>
        <a href="book.php" class="btn btn-primary">Book a Table Now</a>
    <?php else: ?>
        <a href="register.php" class="btn btn-primary">Get Started</a>
        <a href="login.php" class="btn btn-outline">Login</a>
    <?php endif; ?>
</section>

<section>
    <h2>Current Table Status</h2>
    <p class="hint">Showing availability for today, next 2 hours.</p>
    <div class="table-grid">
        <?php while ($t = $tables->fetch_assoc()): ?>
            <div class="table-card <?= $t['is_booked'] ? 'occupied' : 'free' ?>">
                <h3><?= e($t['table_number']) ?></h3>
                <p><?= (int)$t['capacity'] ?> seats &middot; <?= e($t['location']) ?></p>
                <span class="status-badge"><?= $t['is_booked'] ? 'Reserved' : 'Available' ?></span>
            </div>
        <?php endwhile; ?>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
