<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
release_expired_reservations($conn);

$total_tables = $conn->query("SELECT COUNT(*) c FROM tables")->fetch_assoc()['c'];
$active_now = $conn->query("SELECT COUNT(*) c FROM reservations WHERE status='active' AND reservation_date = CURDATE() AND start_time <= CURTIME() AND end_time > CURTIME()")->fetch_assoc()['c'];
$today_total = $conn->query("SELECT COUNT(*) c FROM reservations WHERE reservation_date = CURDATE() AND status != 'cancelled'")->fetch_assoc()['c'];
$total_customers = $conn->query("SELECT COUNT(*) c FROM users WHERE role='customer'")->fetch_assoc()['c'];

$upcoming = $conn->query("SELECT r.*, t.table_number FROM reservations r JOIN tables t ON t.id = r.table_id
    WHERE r.status = 'active' AND r.reservation_date >= CURDATE()
    ORDER BY r.reservation_date ASC, r.start_time ASC LIMIT 10");

$page_title = 'Admin Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>
<h1>Admin Dashboard</h1>
<div class="stat-grid">
    <div class="stat-card"><h3><?= (int)$total_tables ?></h3><p>Total Tables</p></div>
    <div class="stat-card"><h3><?= (int)$active_now ?></h3><p>Occupied Right Now</p></div>
    <div class="stat-card"><h3><?= (int)$today_total ?></h3><p>Today's Reservations</p></div>
    <div class="stat-card"><h3><?= (int)$total_customers ?></h3><p>Registered Customers</p></div>
</div>

<h2>Upcoming Reservations</h2>
<table class="data-table">
    <thead><tr><th>Table</th><th>Guest</th><th>Phone</th><th>Date</th><th>Time</th><th>Party</th></tr></thead>
    <tbody>
        <?php while ($r = $upcoming->fetch_assoc()): ?>
            <tr>
                <td><?= e($r['table_number']) ?></td>
                <td><?= e($r['guest_name']) ?></td>
                <td><?= e($r['guest_phone']) ?></td>
                <td><?= e($r['reservation_date']) ?></td>
                <td><?= e(substr($r['start_time'],0,5)) ?> - <?= e(substr($r['end_time'],0,5)) ?></td>
                <td><?= (int)$r['party_size'] ?></td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
