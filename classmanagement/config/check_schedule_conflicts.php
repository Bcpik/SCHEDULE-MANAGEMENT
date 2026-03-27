<?php
require_once 'db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $section_subject_id = intval($_POST['section_subject_id'] ?? 0);
    $room_id = intval($_POST['room_id'] ?? 0);
    $day = sanitize($_POST['day'] ?? '');
    $start_time = sanitize($_POST['start_time'] ?? '');
    $end_time = sanitize($_POST['end_time'] ?? '');

    // Normalize times to HH:MM:SS format
    if (strlen($start_time) === 5) { // HH:MM format
        $start_time = $start_time . ':00';
    }
    if (strlen($end_time) === 5) { // HH:MM format
        $end_time = $end_time . ':00';
    }

    $response = [
        'conflicts' => [],
        'hasConflict' => false
    ];

    if ($section_subject_id <= 0 || $room_id <= 0 || empty($day) || empty($start_time) || empty($end_time)) {
        echo json_encode($response);
        exit;
    }

    try {
        // Get instructor from section_subjects
        $sectionSubjectQuery = "SELECT ss.instructor_id, ss.section_id FROM section_subjects WHERE id = :section_subject_id";
        $stmt = $conn->prepare($sectionSubjectQuery);
        $stmt->bindParam(':section_subject_id', $section_subject_id);
        $stmt->execute();
        $sectionSubject = $stmt->fetch();
        $instructor_id = $sectionSubject['instructor_id'] ?? null;

        // Check room conflicts
        $roomQuery = "SELECT s.section_name, sb.subject_code, sb.program_code, sch.start_time, sch.end_time
                     FROM schedules sch 
                     JOIN section_subjects ss ON sch.section_subject_id = ss.id
                     JOIN sections s ON ss.section_id = s.id 
                     JOIN subjects sb ON ss.subject_id = sb.id
                     WHERE sch.room_id = :room_id 
                     AND sch.day = :day 
                     AND (sch.start_time < :end_time AND sch.end_time > :start_time)";
        $stmt = $conn->prepare($roomQuery);
        $stmt->bindParam(':room_id', $room_id);
        $stmt->bindParam(':day', $day);
        $stmt->bindParam(':start_time', $start_time);
        $stmt->bindParam(':end_time', $end_time);
        $stmt->execute();
        $roomConflicts = $stmt->fetchAll();

        if (!empty($roomConflicts)) {
            foreach ($roomConflicts as $conflict) {
                $response['conflicts'][] = 'Room already booked: [' . htmlspecialchars($conflict['program_code']) . '] ' . htmlspecialchars($conflict['section_name']) . ' - ' . htmlspecialchars($conflict['subject_code']) . ' (' . $conflict['start_time'] . ' - ' . $conflict['end_time'] . ')';
            }
            $response['hasConflict'] = true;
        }

        // Check instructor conflicts
        if ($instructor_id) {
            $instructorQuery = "SELECT s.section_name, sb.subject_code, sb.program_code, sch.start_time, sch.end_time
                               FROM schedules sch 
                               JOIN section_subjects ss ON sch.section_subject_id = ss.id
                               JOIN sections s ON ss.section_id = s.id 
                               JOIN subjects sb ON ss.subject_id = sb.id
                               WHERE ss.instructor_id = :instructor_id 
                               AND sch.day = :day 
                               AND (sch.start_time < :end_time AND sch.end_time > :start_time)";
            $stmt = $conn->prepare($instructorQuery);
            $stmt->bindParam(':instructor_id', $instructor_id);
            $stmt->bindParam(':day', $day);
            $stmt->bindParam(':start_time', $start_time);
            $stmt->bindParam(':end_time', $end_time);
            $stmt->execute();
            $instructorConflicts = $stmt->fetchAll();

            if (!empty($instructorConflicts)) {
                foreach ($instructorConflicts as $conflict) {
                    $response['conflicts'][] = 'Instructor already teaching: [' . htmlspecialchars($conflict['program_code']) . '] ' . htmlspecialchars($conflict['section_name']) . ' - ' . htmlspecialchars($conflict['subject_code']) . ' (' . $conflict['start_time'] . ' - ' . $conflict['end_time'] . ')';
                }
                $response['hasConflict'] = true;
            }
        }

        // Check section conflicts - a section cannot have two subjects at overlapping times
        $sectionQuery = "SELECT sb.subject_code, sb.program_code, sch.start_time, sch.end_time, s.section_name
                        FROM schedules sch 
                        JOIN section_subjects ss ON sch.section_subject_id = ss.id
                        JOIN sections s ON ss.section_id = s.id 
                        JOIN subjects sb ON ss.subject_id = sb.id
                        WHERE ss.section_id = (SELECT section_id FROM section_subjects WHERE id = :section_subject_id)
                        AND sch.day = :day 
                        AND (sch.start_time < :end_time AND sch.end_time > :start_time)";
        $stmt = $conn->prepare($sectionQuery);
        $stmt->bindParam(':section_subject_id', $section_subject_id);
        $stmt->bindParam(':day', $day);
        $stmt->bindParam(':start_time', $start_time);
        $stmt->bindParam(':end_time', $end_time);
        $stmt->execute();
        $sectionConflicts = $stmt->fetchAll();

        if (!empty($sectionConflicts)) {
            foreach ($sectionConflicts as $conflict) {
                $response['conflicts'][] = 'Section already has another subject scheduled: [' . htmlspecialchars($conflict['program_code']) . '] ' . htmlspecialchars($conflict['subject_code']) . ' (' . $conflict['start_time'] . ' - ' . $conflict['end_time'] . ')';
            }
            $response['hasConflict'] = true;
        }

        echo json_encode($response);
    } catch (PDOException $e) {
        $response['conflicts'][] = 'Error checking conflicts: ' . $e->getMessage();
        $response['hasConflict'] = true;
        echo json_encode($response);
    }
} else {
    echo json_encode(['conflicts' => [], 'hasConflict' => false]);
}
?>
