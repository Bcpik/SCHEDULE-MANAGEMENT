<?php
/**
 * API Endpoint: Get My Classes
 * Fetch faculty's assigned classes with optional year level filter
 * Uses new section_subjects structure
 */

require_once '../config/db.php';
require_once '../config/session_check.php';

header('Content-Type: application/json');

try {
    $userId = $_SESSION['user_id'] ?? 0;
    $yearLevel = isset($_GET['year']) ? intval($_GET['year']) : null;
    $academicYear = isset($_GET['academic_year']) ? $_GET['academic_year'] : null;

    if (!$userId) {
        throw new Exception('User not authenticated');
    }

    // Get instructor ID from user
    $userQuery = "SELECT instructor_id FROM users WHERE id = :user_id LIMIT 1";
    $userStmt = $conn->prepare($userQuery);
    $userStmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
    $userStmt->execute();
    $userResult = $userStmt->fetch();

    if (!$userResult || !$userResult['instructor_id']) {
        throw new Exception('Instructor not found');
    }

    $instructorId = $userResult['instructor_id'];

    // Build query - query through section_subjects now
    $query = "SELECT 
                ss.id as section_subject_id,
                sec.id as section_id,
                sec.section_name,
                sub.subject_name,
                sub.subject_code,
                sec.year_level,
                sec.academic_year,
                ss.max_students,
                COUNT(DISTINCT enr.student_id) as enrolled_count
            FROM section_subjects ss
            JOIN sections sec ON ss.section_id = sec.id
            JOIN subjects sub ON ss.subject_id = sub.id
            LEFT JOIN student_sections enr ON sec.id = enr.section_id
            WHERE ss.instructor_id = :instructor_id";

    if ($yearLevel !== null) {
        $query .= " AND sec.year_level = :year_level";
    }

    if ($academicYear !== null) {
        $query .= " AND sec.academic_year = :academic_year";
    }

    $query .= " GROUP BY ss.id, sec.id, sec.section_name, sub.subject_name, sub.subject_code, sec.year_level, sec.academic_year, ss.max_students
                ORDER BY sec.academic_year DESC, sec.year_level, sec.section_name";

    $stmt = $conn->prepare($query);
    $stmt->bindParam(':instructor_id', $instructorId, PDO::PARAM_INT);

    if ($yearLevel !== null) {
        $stmt->bindParam(':year_level', $yearLevel, PDO::PARAM_INT);
    }

    if ($academicYear !== null) {
        $stmt->bindParam(':academic_year', $academicYear, PDO::PARAM_STR);
    }

    $stmt->execute();
    $classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $classes,
        'count' => count($classes)
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
