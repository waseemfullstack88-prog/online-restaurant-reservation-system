<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();
release_expired_reservations($conn);

$errors = [];
$date = $_REQUEST['date'] ?? date('Y-m-d');
$start_time = $_REQUEST['start_time'] ?? date('H:i');
$end_time = $_REQUEST['end_time'] ?? date('H:i', strtotime('+2 hours'));
$party_size = (int)($_REQUEST['party_size'] ?? 2);

$customers = $conn->query("SELECT id, name, email FROM users WHERE role = 'customer' ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['table_id'])) {
    $table_id = (int)$_POST['table_id'];
    $user_id = (int)$_POST['user_id'];
    $guest_name = trim($_POST['guest_name'] ?? '');
    $guest_phone = trim($_POST['guest_phone'] ?? '');

    if ($user_id < 1) $errors[] = 'Please select a customer (or the Walk-in Guest option).';
    if ($guest_name === '') $errors[] = 'Guest name is required.';
    if ($guest_phone === '' || !preg_match('/^[0-9+\-\s]{7,20}$/', $guest_phone)) $errors[] = 'A valid phone is required.';
    if ($start_time >= $end_time) $errors[] = 'End time must be after start time.';

    if (empty($errors) && !is_table_available($conn, $table_id, $date, $start_time, $end_time)) {
        $errors[] = 'This table is no longer available for that time slot.';
    }

    if (empty($errors)) {
        $stmt = $conn->prepare('INSERT INTO reservations (table_id, user_id, guest_name, guest_phone, party_size, reservation_date, start_time, end_time, status, created_by_admin)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, "active", 1)');
        $stmt->bind_param('iississs', $table_id, $user_id, $guest_name, $guest_phone, $party_size, $date, $start_time, $end_time);
        $stmt->execute();
        flash('success', 'Reservation created for ' . $guest_name . '.');
        header('Location: reservations.php');
        exit;
    }
}

$sql = "SELECT * FROM tables WHERE capacity >= ? AND id NOT IN (
            SELECT table_id FROM reservations
            WHERE status = 'active' AND reservation_date = ?
            AND start_time < ? AND end_time > ?
        ) ORDER BY capacity ASC, table_number";
$stmt = $conn->prepare($sql);
$stmt->bind_param('isss', $party_size, $date, $end_time, $start_time);
$stmt->execute();
$available_tables = $stmt->get_result();

$page_title = 'New Booking (Admin)';
require_once __DIR__ . '/../includes/header.php';
?>
<h1>Book a Table for a Customer</h1>
<p class="hint">As admin you can reserve any available table on behalf of a registered customer or a walk-in guest.</p>

<?php if ($errors): ?>
    <div class="alert alert-error"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<form method="get" class="search-form">
    <label>Date <input type="date" name="date" value="<?= e($date) ?>" required></label>
    <label>Start Time <input type="time" name="start_time" value="<?= e($start_time) ?>" required></label>
    <label>End Time <input type="time" name="end_time" value="<?= e($end_time) ?>" required></label>
    <label>Party Size <input type="number" name="party_size" value="<?= (int)$party_size ?>" min="1" max="20" required></label>
    <button type="submit" class="btn btn-primary">Search Tables</button>
</form>

<h2>Available Tables</h2>
<div class="table-grid">
    <?php if ($available_tables->num_rows === 0): ?>
        <p>No tables available for this time slot.</p>
    <?php endif; ?>
    <?php while ($t = $available_tables->fetch_assoc()): ?>
        <div class="table-card free">
            <h3><?= e($t['table_number']) ?></h3>
            <p><?= (int)$t['capacity'] ?> seats &middot; <?= e($t['location']) ?></p>
            <button type="button" class="btn btn-outline" onclick="openBookingModal(<?= (int)$t['id'] ?>, '<?= e($t['table_number']) ?>')">Reserve</button>
        </div>
    <?php endwhile; ?>
</div>

<div id="bookingModal" class="modal hidden">
    <div class="modal-content">
        <h3>Confirm Reservation for <span id="modalTableName"></span></h3>
        <form method="post">
            <input type="hidden" name="table_id" id="modalTableId">
            <input type="hidden" name="date" value="<?= e($date) ?>">
            <input type="hidden" name="start_time" value="<?= e($start_time) ?>">
            <input type="hidden" name="end_time" value="<?= e($end_time) ?>">
            <input type="hidden" name="party_size" value="<?= (int)$party_size ?>">
            <label>Customer Account
                <select name="user_id" required>
                    <option value="">-- Select --</option>
                    <option value="<?= (int)$_SESSION['user_id'] ?>">Walk-in Guest (book under my admin account)</option>
                    <?php while ($c = $customers->fetch_assoc()): ?>
                        <option value="<?= (int)$c['id'] ?>"><?= e($c['name']) ?> (<?= e($c['email']) ?>)</option>
                    <?php endwhile; ?>
                </select>
            </label>
            <label>Guest Name <input type="text" name="guest_name" required></label>
            <label>Contact Phone <input type="text" name="guest_phone" placeholder="03001234567" required></label>
            <p class="hint"><?= e($date) ?>, <?= e($start_time) ?> - <?= e($end_time) ?> &middot; <?= (int)$party_size ?> guests</p>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" onclick="closeBookingModal()">Cancel</button>
                <button type="submit" class="btn btn-primary">Confirm Booking</button>
            </div>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
