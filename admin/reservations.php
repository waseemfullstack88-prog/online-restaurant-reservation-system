<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
release_expired_reservations($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_id'])) {
    $id = (int)$_POST['cancel_id'];
    $stmt = $conn->prepare("UPDATE reservations SET status = 'cancelled' WHERE id = ? AND status = 'active'");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    flash('success', 'Reservation cancelled and table freed.');
    header('Location: reservations.php');
    exit;
}

$filter = $_GET['status'] ?? 'active';
$allowed = ['active', 'completed', 'cancelled', 'all'];
if (!in_array($filter, $allowed)) $filter = 'active';

$sql = "SELECT r.*, t.table_number, t.location, u.email AS user_email FROM reservations r
        JOIN tables t ON t.id = r.table_id
        JOIN users u ON u.id = r.user_id";
if ($filter !== 'all') {
    $sql .= " WHERE r.status = '" . $conn->real_escape_string($filter) . "'";
}
$sql .= " ORDER BY r.reservation_date DESC, r.start_time DESC";
$reservations = $conn->query($sql);

$page_title = 'Manage Reservations';
require_once __DIR__ . '/../includes/header.php';
?>
<h1>Manage Reservations</h1>

<div class="filter-bar">
    <?php foreach ($allowed as $f): ?>
        <a href="?status=<?= $f ?>" class="btn-link <?= $filter === $f ? 'active' : '' ?>"><?= ucfirst($f) ?></a>
    <?php endforeach; ?>
</div>

<table class="data-table">
    <thead><tr><th>Table</th><th>Guest</th><th>Phone</th><th>Booked By</th><th>Date</th><th>Time</th><th>Party</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
        <?php while ($r = $reservations->fetch_assoc()): ?>
            <tr>
                <td><?= e($r['table_number']) ?> (<?= e($r['location']) ?>)</td>
                <td><?= e($r['guest_name']) ?></td>
                <td><?= e($r['guest_phone']) ?></td>
                <td><?= e($r['user_email']) ?><?= $r['created_by_admin'] ? ' <span class="hint">(by admin)</span>' : '' ?></td>
                <td><?= e($r['reservation_date']) ?></td>
                <td><?= e(substr($r['start_time'],0,5)) ?> - <?= e(substr($r['end_time'],0,5)) ?></td>
                <td><?= (int)$r['party_size'] ?></td>
                <td><span class="status-badge status-<?= e($r['status']) ?>"><?= e(ucfirst($r['status'])) ?></span></td>
                <td>
                    <?php if ($r['status'] === 'active'): ?>
                        <form method="post" onsubmit="return confirm('Cancel and free this reservation?');">
                            <input type="hidden" name="cancel_id" value="<?= (int)$r['id'] ?>">
                            <button type="submit" class="btn btn-small btn-danger">Cancel / Free</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        <?php if ($reservations->num_rows === 0): ?>
            <tr><td colspan="9">No reservations found.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
