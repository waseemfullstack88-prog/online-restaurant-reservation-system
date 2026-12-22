<?php
// Marks reservations as completed once their end_time has passed, freeing the table
function release_expired_reservations($conn) {
    $conn->query("UPDATE reservations SET status = 'completed'
        WHERE status = 'active'
        AND (reservation_date < CURDATE()
             OR (reservation_date = CURDATE() AND end_time <= CURTIME()))");
}

// Returns true if the table is free for the given date/time range (optionally excluding a reservation id)
function is_table_available($conn, $table_id, $date, $start_time, $end_time, $exclude_reservation_id = null) {
    $sql = "SELECT id FROM reservations
            WHERE table_id = ? AND reservation_date = ? AND status = 'active'
            AND start_time < ? AND end_time > ?";
    $params = [$table_id, $date, $end_time, $start_time];
    $types = 'isss';

    if ($exclude_reservation_id) {
        $sql .= " AND id != ?";
        $params[] = $exclude_reservation_id;
        $types .= 'i';
    }

    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->num_rows === 0;
}

function flash($key, $value = null) {
    if ($value !== null) {
        $_SESSION['flash'][$key] = $value;
        return;
    }
    if (isset($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    return null;
}

function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}
