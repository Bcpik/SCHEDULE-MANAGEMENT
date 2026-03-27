<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'classmanagement_db');
define('DB_PORT', 3306);

try {
    $conn = new PDO(
        "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    error_log("Database Connection Error: " . $e->getMessage());
    die("Database connection failed. Please check your configuration.");
}

function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validateTime($time) {
    return preg_match('/^([0-1]?[0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$/', $time);
}

function compareTime($time1, $time2) {
    $seconds1 = timeToSeconds($time1);
    $seconds2 = timeToSeconds($time2);
    
    if ($seconds1 < $seconds2) return -1;
    if ($seconds1 > $seconds2) return 1;
    return 0;
}

function timeToSeconds($time) {
    $time = normalizeTime($time);
    $parts = explode(':', $time);
    $hours = intval($parts[0]);
    $minutes = intval($parts[1]);
    $seconds = intval($parts[2]);
    return $hours * 3600 + $minutes * 60 + $seconds;
}

function normalizeTime($time) {
    $parts = explode(':', $time);
    $hours = str_pad($parts[0], 2, '0', STR_PAD_LEFT);
    $minutes = str_pad($parts[1], 2, '0', STR_PAD_LEFT);
    $seconds = isset($parts[2]) ? str_pad($parts[2], 2, '0', STR_PAD_LEFT) : '00';
    return "$hours:$minutes:$seconds";
}

function getAll($conn, $table, $orderBy = 'id DESC') {
    try {
        $query = "SELECT * FROM $table ORDER BY $orderBy";
        $stmt = $conn->query($query);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Query Error: " . $e->getMessage());
        return [];
    }
}

function getById($conn, $table, $id) {
    try {
        $query = "SELECT * FROM $table WHERE id = :id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Query Error: " . $e->getMessage());
        return null;
    }
}

function deleteById($conn, $table, $id) {
    try {
        $query = "DELETE FROM $table WHERE id = :id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Delete Error: " . $e->getMessage());
        return false;
    }
}

function formatTime($time) {
    return date('h:i A', strtotime($time));
}

function isTimeOverlap($start1, $end1, $start2, $end2) {
    $start1_sec = strtotime("1970-01-01 $start1");
    $end1_sec = strtotime("1970-01-01 $end1");
    $start2_sec = strtotime("1970-01-01 $start2");
    $end2_sec = strtotime("1970-01-01 $end2");

    return !($end1_sec <= $start2_sec || $start1_sec >= $end2_sec);
}
?>
