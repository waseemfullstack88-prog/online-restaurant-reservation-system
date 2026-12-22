<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_login();
release_expired_reservations($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_id'])) {
    $cancel_id = (int)$_POST['cancel_id'];
    $stmt = $conn->prepare("UPDATE reservations SET status = 'cancelled' WHERE id = ? AND user_id = ? AND status = 'active'");
    $stmt->bind_param('ii', $cancel_id, $_SESSION['user_id']);
    $stmt->execute();
    flash('success', 'Reservation cancelled. The table is now free.');
    header('Location: my_bookings.php');
    exit;
}

$stmt = $conn->prepare("SELECT r.*, t.table_number, t.location FROM reservations r
    JOIN tables t ON t.id = r.table_id
    WHERE r.user_id = ? ORDER BY r.reservation_date DESC, r.start_time DESC");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$bookings = $stmt->get_result();

$page_title = 'My Bookings';
require_once __DIR__ . '/includes/header.php';
?>
<h1>My Bookings</h1>
<table class="data-table">
    <thead>
        <tr><th>Table</th><th>Location</th><th>Date</th><th>Time</th><th>Guests</th><th>Status</th><th></th></tr>
    </thead>
    <tbody>
        <?php while ($b = $bookings->fetch_assoc()): ?>
            <tr>
                <td><?= e($b['table_number']) ?></td>
                <td><?= e($b['location']) ?></td>
                <td><?= e($b['reservation_date']) ?></td>
                <td><?= e(substr($b['start_time'], 0, 5)) ?> - <?= e(substr($b['end_time'], 0, 5)) ?></td>
                <td><?= (int)$b['party_size'] ?></td>
                <td><span class="status-badge status-<?= e($b['status']) ?>"><?= e(ucfirst($b['status'])) ?></span></td>
                <td>
                    <?php if ($b['status'] === 'active'): ?>
                        <form method="post" onsubmit="return confirm('Cancel this reservation?');">
                            <input type="hidden" name="cancel_id" value="<?= (int)$b['id'] ?>">
                            <button type="submit" class="btn btn-small btn-danger">Cancel</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
        <?php if ($bookings->num_rows === 0): ?>
            <tr><td colspan="7">You have no bookings yet. <a href="book.php">Book a table</a>.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
