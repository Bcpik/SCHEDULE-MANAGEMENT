<?php
/**
 * Get Section Data by ID (AJAX Handler)
 */
require_once '../config/db.php';

$section_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($section_id > 0) {
    $section = getById($conn, 'sections', $section_id);
    
    if ($section) {
        header('Content-Type: application/json');
        echo json_encode($section);
    } else {
        header('HTTP/1.1 404 Not Found');
        echo json_encode(['error' => 'Section not found']);
    }
} else {
    header('HTTP/1.1 400 Bad Request');
    echo json_encode(['error' => 'Invalid section ID']);
}
?>
