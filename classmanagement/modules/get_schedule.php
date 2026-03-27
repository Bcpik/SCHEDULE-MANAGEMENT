<?php
/**
 * API Endpoint: Get Schedule
 * Fetch user's schedule (Faculty or Student) with optional academic year filter
 * Uses new section_subject_id structure
 */

require_once '../config/db.php';
require_once '../config/session_check.php';

header('Content-Type: application/json');

try {
    $userRole = $_SESSION['user_role'] ?? 'Student';
    $userId = $_SESSION['user_id'] ?? 0;
    $academicYear = isset($_GET['academic_year']) ? $_GET['academic_year'] : null;

    if (!$userId) {
        throw new Exception('User not authenticated');
    }

    if ($userRole === 'Faculty') {
        // Get Faculty's assigned schedules (through section_subjects)
        $instructorId = null;
        $instrStmt = $conn->prepare("SELECT instructor_id FROM users WHERE id = :user_id LIMIT 1");
        $instrStmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $instrStmt->execute();
        $result = $instrStmt->fetch();
        $instructorId = $result['instructor_id'] ?? null;

        if (!$instructorId) {
            throw new Exception('Instructor not found');
        }

        $query = "SELECT 
                    sch.id,
                    sec.section_name,
                    sub.subject_name,
                    sch.day,
                    sch.start_time,
                    sch.end_time,
                    r.room_name,
                    r.building,
                    sec.academic_year
                FROM schedules sch
                JOIN section_subjects ss ON sch.section_subject_id = ss.id
                JOIN sections sec ON ss.section_id = sec.id
                JOIN subjects sub ON ss.subject_id = sub.id
                JOIN rooms r ON sch.room_id = r.id
                WHERE ss.instructor_id = :instructor_id";

        if ($academicYear) {
            $query .= " AND sec.academic_year = :academic_year";
        }

        $query .= " ORDER BY 
                    CASE WHEN sch.day = 'Monday' THEN 1
                         WHEN sch.day = 'Tuesday' THEN 2
                         WHEN sch.day = 'Wednesday' THEN 3
                         WHEN sch.day = 'Thursday' THEN 4
                         WHEN sch.day = 'Friday' THEN 5
                         WHEN sch.day = 'Saturday' THEN 6
                         ELSE 7 END,
                    sch.start_time";

        $stmt = $conn->prepare($query);
        $stmt->bindParam(':instructor_id', $instructorId, PDO::PARAM_INT);

    } else {
        // Get Student's enrolled schedules (through section_subjects)
        $query = "SELECT 
                    sch.id,
                    sec.section_name,
                    sub.subject_name,
                    sch.day,
                    sch.start_time,
                    sch.end_time,
                    r.room_name,
                    r.building,
                    i.name as instructor_name,
                    sec.academic_year
                FROM schedules sch
                JOIN section_subjects ss ON sch.section_subject_id = ss.id
                JOIN sections sec ON ss.section_id = sec.id
                JOIN subjects sub ON ss.subject_id = sub.id
                JOIN rooms r ON sch.room_id = r.id
                JOIN instructors i ON ss.instructor_id = i.id
                JOIN student_sections st ON sec.id = st.section_id
                WHERE st.student_id = :user_id";

        if ($academicYear) {
            $query .= " AND sec.academic_year = :academic_year";
        }

        $query .= " ORDER BY 
                    CASE WHEN sch.day = 'Monday' THEN 1
                         WHEN sch.day = 'Tuesday' THEN 2
                         WHEN sch.day = 'Wednesday' THEN 3
                         WHEN sch.day = 'Thursday' THEN 4
                         WHEN sch.day = 'Friday' THEN 5
                         WHEN sch.day = 'Saturday' THEN 6
                         ELSE 7 END,
                    sch.start_time";

        $stmt = $conn->prepare($query);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
    }

    if ($academicYear) {
        $stmt->bindParam(':academic_year', $academicYear, PDO::PARAM_STR);
    }

    $stmt->execute();
    $schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $schedules,
        'count' => count($schedules),
        'role' => $userRole
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
