<?php
/**
 * Check Available Subjects (AJAX Handler)
 * Returns count of subjects for given year_level, semester, and course
 */
require_once '../config/db.php';

$year_level = isset($_GET['year_level']) ? intval($_GET['year_level']) : 0;
$semester = isset($_GET['semester']) ? intval($_GET['semester']) : 0;
$course = isset($_GET['course']) ? trim($_GET['course']) : '';

if ($year_level > 0 && $semester > 0 && $course) {
    $query = "SELECT COUNT(*) as count FROM subjects 
              WHERE year_level = :year_level 
              AND semester = :semester 
              AND course = :course";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([
        ':year_level' => $year_level,
        ':semester' => $semester,
        ':course' => $course
    ]);
    
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    header('Content-Type: application/json');
    echo json_encode(['count' => intval($row['count'])]);
} else {
    header('HTTP/1.1 400 Bad Request');
    echo json_encode(['error' => 'Missing required parameters']);
}
?>
