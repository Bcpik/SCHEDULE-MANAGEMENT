<?php
/**
 * Get Room Data by ID (AJAX Handler)
 */
require_once '../config/db.php';

$room_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($room_id > 0) {
    $room = getById($conn, 'rooms', $room_id);
    
    if ($room) {
        header('Content-Type: application/json');
        echo json_encode($room);
    } else {
        header('HTTP/1.1 404 Not Found');
        echo json_encode(['error' => 'Room not found']);
    }
} else {
    header('HTTP/1.1 400 Bad Request');
    echo json_encode(['error' => 'Invalid room ID']);
}
?>
