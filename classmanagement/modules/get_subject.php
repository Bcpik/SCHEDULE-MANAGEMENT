<?php
/**
 * Get Subject Data by ID (AJAX Handler)
 */
require_once '../config/db.php';

$subject_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($subject_id > 0) {
    $subject = getById($conn, 'subjects', $subject_id);
    
    if ($subject) {
        header('Content-Type: application/json');
        echo json_encode($subject);
    } else {
        header('HTTP/1.1 404 Not Found');
        echo json_encode(['error' => 'Subject not found']);
    }
} else {
    header('HTTP/1.1 400 Bad Request');
    echo json_encode(['error' => 'Invalid subject ID']);
}
?>
