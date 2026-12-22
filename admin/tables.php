<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
release_expired_reservations($conn);

$errors = [];

// Add new table
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $table_number = trim($_POST['table_number'] ?? '');
    $capacity = (int)($_POST['capacity'] ?? 0);
    $location = trim($_POST['location'] ?? 'Main Hall');

    if ($table_number === '') $errors[] = 'Table number is required.';
    if ($capacity < 1) $errors[] = 'Capacity must be at least 1.';

    if (empty($errors)) {
        $stmt = $conn->prepare('INSERT INTO tables (table_number, capacity, location) VALUES (?, ?, ?)');
        $stmt->bind_param('sis', $table_number, $capacity, $location);
        if ($stmt->execute()) {
            flash('success', 'Table added.');
            header('Location: tables.php');
            exit;
        } else {
            $errors[] = 'Table number must be unique.';
        }
    }
}

// Delete table
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = (int)$_POST['table_id'];
    $stmt = $conn->prepare('DELETE FROM tables WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    flash('success', 'Table removed.');
    header('Location: tables.php');
    exit;
}

// Admin manually frees a table: cancel its currently active reservation right now
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'free') {
    $id = (int)$_POST['table_id'];
    $stmt = $conn->prepare("UPDATE reservations SET status = 'cancelled'
        WHERE table_id = ? AND status = 'active'
        AND reservation_date = CURDATE() AND start_time <= CURTIME() AND end_time > CURTIME()");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    flash('success', 'Table has been freed.');
    header('Location: tables.php');
    exit;
}

$sql = "SELECT t.*,
        (SELECT r.id FROM reservations r WHERE r.table_id = t.id AND r.status = 'active'
         AND r.reservation_date = CURDATE() AND r.start_time <= CURTIME() AND r.end_time > CURTIME() LIMIT 1) AS active_reservation_id,
        (SELECT r.guest_name FROM reservations r WHERE r.table_id = t.id AND r.status = 'active'
         AND r.reservation_date = CURDATE() AND r.start_time <= CURTIME() AND r.end_time > CURTIME() LIMIT 1) AS current_guest
        FROM tables t ORDER BY t.table_number";
$tables = $conn->query($sql);

$page_title = 'Manage Tables';
require_once __DIR__ . '/../includes/header.php';
?>
<h1>Manage Tables</h1>

<?php if ($errors): ?>
    <div class="alert alert-error"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<details class="form-card" open>
    <summary><strong>Add New Table</strong></summary>
    <form method="post">
        <input type="hidden" name="action" value="add">
        <label>Table Number <input type="text" name="table_number" required></label>
        <label>Capacity <input type="number" name="capacity" min="1" max="20" required></label>
        <label>Location
            <select name="location">
                <option>Main Hall</option>
                <option>Garden</option>
                <option>Balcony</option>
                <option>VIP Room</option>
            </select>
        </label>
        <button type="submit" class="btn btn-primary">Add Table</button>
    </form>
</details>

<table class="data-table">
    <thead><tr><th>Table</th><th>Capacity</th><th>Location</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
        <?php while ($t = $tables->fetch_assoc()): ?>
            <tr>
                <td><?= e($t['table_number']) ?></td>
                <td><?= (int)$t['capacity'] ?></td>
                <td><?= e($t['location']) ?></td>
                <td>
                    <?php if ($t['active_reservation_id']): ?>
                        <span class="status-badge status-active">Occupied by <?= e($t['current_guest']) ?></span>
                    <?php else: ?>
                        <span class="status-badge status-completed">Available</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($t['active_reservation_id']): ?>
                        <form method="post" style="display:inline" onsubmit="return confirm('Free this table now?');">
                            <input type="hidden" name="action" value="free">
                            <input type="hidden" name="table_id" value="<?= (int)$t['id'] ?>">
                            <button type="submit" class="btn btn-small btn-outline">Free Table</button>
                        </form>
                    <?php endif; ?>
                    <form method="post" style="display:inline" onsubmit="return confirm('Delete this table? This also removes its reservation history.');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="table_id" value="<?= (int)$t['id'] ?>">
                        <button type="submit" class="btn btn-small btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
