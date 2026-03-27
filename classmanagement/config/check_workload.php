<?php
require_once 'db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $section_id = intval($_POST['section_id'] ?? 0);
    $start_time = sanitize($_POST['start_time'] ?? '');
    $end_time = sanitize($_POST['end_time'] ?? '');

    $response = [
        'warning' => false,
        'message' => ''
    ];

    if ($section_id <= 0 || empty($start_time) || empty($end_time)) {
        echo json_encode($response);
        exit;
    }

    try {
        // Get section and instructor info
        $sectionQuery = "SELECT instructor_id, section_name FROM sections WHERE id = :section_id";
        $stmt = $conn->prepare($sectionQuery);
        $stmt->bindParam(':section_id', $section_id, PDO::PARAM_INT);
        $stmt->execute();
        $section = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$section || !$section['instructor_id']) {
            echo json_encode($response);
            exit;
        }

        $instructor_id = $section['instructor_id'];
        $section_name = $section['section_name'];

        // Get instructor's max load hours and current workload
        $hoursQuery = "SELECT i.name, i.max_load_hours, 
                              COALESCE(SUM(TIME_TO_SEC(TIMEDIFF(sch.end_time, sch.start_time)) / 3600), 0) as total_hours 
                       FROM instructors i 
                       LEFT JOIN section_subjects ss ON i.id = ss.instructor_id 
                       LEFT JOIN schedules sch ON ss.id = sch.section_subject_id 
                       WHERE i.id = :instructor_id 
                       GROUP BY i.id, i.name, i.max_load_hours";
        
        $stmt = $conn->prepare($hoursQuery);
        $stmt->bindParam(':instructor_id', $instructor_id, PDO::PARAM_INT);
        $stmt->execute();
        $workload = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($workload) {
            $current_hours = floatval($workload['total_hours'] ?? 0);
            $max_hours = floatval($workload['max_load_hours'] ?? 12);
            $instructor_name = $workload['name'];

            // Calculate new class hours
            $start_seconds = strtotime("1970-01-01 $start_time");
            $end_seconds = strtotime("1970-01-01 $end_time");
            
            if ($start_seconds === false || $end_seconds === false) {
                echo json_encode($response);
                exit;
            }

            $new_class_hours = ($end_seconds - $start_seconds) / 3600;
            $total_would_be = $current_hours + $new_class_hours;

            // Check if it exceeds max hours
            if ($total_would_be > $max_hours) {
                $response['warning'] = true;
                $response['message'] = sprintf(
                    '<strong>%s</strong> would exceed maximum work hours!<br>' .
                    'Current Hours: <strong>%.2f hours</strong><br>' .
                    'New Class Hours: <strong>%.2f hours</strong><br>' .
                    'Total Would Be: <strong>%.2f hours</strong><br>' .
                    'Maximum Allowed: <strong>%.2f hours</strong><br>' .
                    '<span style="color: #dc2626; font-weight: 600;">Exceeds by: %.2f hours</span>',
                    htmlspecialchars($instructor_name),
                    $current_hours,
                    $new_class_hours,
                    $total_would_be,
                    $max_hours,
                    $total_would_be - $max_hours
                );
            }
        }

    } catch (PDOException $e) {
        error_log("Workload Check Error: " . $e->getMessage());
    }

    echo json_encode($response);
    exit;
}

echo json_encode(['warning' => false, 'message' => '']);
?>
