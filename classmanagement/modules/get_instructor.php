<?php
/**
 * Get Instructor Data by ID (AJAX Handler)
 */
require_once '../config/db.php';

$instructor_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($instructor_id > 0) {
    $instructor = getById($conn, 'instructors', $instructor_id);
    
    if ($instructor) {
        header('Content-Type: application/json');
        echo json_encode($instructor);
    } else {
        header('HTTP/1.1 404 Not Found');
        echo json_encode(['error' => 'Instructor not found']);
    }
} else {
    header('HTTP/1.1 400 Bad Request');
    echo json_encode(['error' => 'Invalid instructor ID']);
}
?>
