<?php
require_once 'config/db.php';
require_once 'config/modal_helpers.php';

$message = '';
$messageType = '';

?>

<style>
    .modal-content {
        background: white;
        border: none;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15) !important;
    }

    .modal-header {
        background: linear-gradient(135deg, #16a34a 0%, #15803d 100%) !important;
        color: white !important;
        border: none !important;
        border-radius: 12px 12px 0 0 !important;
        padding: 20px !important;
    }

    .modal-title {
        font-weight: 700 !important;
        letter-spacing: -0.4px !important;
    }

    .btn-close-white {
        filter: brightness(0) invert(1) !important;
    }

    .modal-body {
        padding: 24px !important;
        color: #1f2937 !important;
    }

    .form-label {
        color: #1f2937 !important;
        font-weight: 600 !important;
        margin-bottom: 8px !important;
    }

    .form-control {
        border: 2px solid #e5e7eb !important;
        border-radius: 8px !important;
        padding: 10px 12px !important;
        color: #1f2937 !important;
        font-size: 14px !important;
        transition: all 0.2s ease !important;
    }

    .form-control:focus {
        border-color: #16a34a !important;
        box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.1) !important;
    }

    .form-select {
        border: 2px solid #e5e7eb !important;
        border-radius: 8px !important;
        padding: 10px 12px !important;
        color: #1f2937 !important;
        font-size: 14px !important;
    }

    .form-select:focus {
        border-color: #16a34a !important;
        box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.1) !important;
    }

    .form-text {
        color: #6b7280 !important;
        font-size: 13px !important;
    }

    .text-danger {
        color: #dc2626 !important;
    }

    .modal-footer {
        border-top: 1px solid #e5e7eb !important;
        padding: 16px 24px !important;
        background: #f9fafb !important;
        border-radius: 0 0 12px 12px !important;
    }

    .modal-footer .btn-secondary {
        background-color: #d1d5db !important;
        color: #1f2937 !important;
        border: none !important;
        padding: 8px 16px !important;
        border-radius: 6px !important;
        font-weight: 600 !important;
    }

    .modal-footer .btn-secondary:hover {
        background-color: #9ca3af !important;
    }

    .modal-footer .btn[type="submit"] {
        background-color: #16a34a !important;
        color: white !important;
        border: none !important;
        padding: 8px 16px !important;
        border-radius: 6px !important;
        font-weight: 600 !important;
        transition: all 0.2s ease !important;
    }

    .modal-footer .btn[type="submit"]:hover {
        background-color: #15803d !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(22, 163, 74, 0.3) !important;
    }

    /* Page Container & Card Styling */
    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 50%, #bbf7d0 100%) !important;
    }

    .enrollment-card {
        background: white !important;
        border: 3px solid #16a34a !important;
        border-radius: 16px !important;
        padding: 40px !important;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05) !important;
    }

    /* Page Title & Headings */
    .enrollment-card h2,
    .enrollment-card h3,
    .enrollment-card h4 {
        color: #14532d !important;
        font-weight: 700 !important;
        margin-bottom: 16px !important;
        letter-spacing: -0.8px !important;
    }

    /* Form Controls */
    .form-control,
    .form-select {
        border: 2px solid #e5e7eb !important;
        border-radius: 8px !important;
        padding: 12px 16px !important;
        color: #1f2937 !important;
        font-size: 14px !important;
        font-weight: 500 !important;
        font-family: 'Inter', sans-serif !important;
        transition: all 0.2s ease !important;
        background: white !important;
        min-height: 44px !important;
    }

    .form-control::placeholder {
        color: #9ca3af !important;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #16a34a !important;
        box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.1) !important;
        outline: none !important;
    }

    .form-label {
        color: #1f2937 !important;
        font-weight: 600 !important;
        font-size: 14px !important;
        margin-bottom: 8px !important;
        display: block !important;
        letter-spacing: -0.3px !important;
    }

    /* Table Styling */
    .table {
        border: 2px solid #16a34a !important;
        border-radius: 8px !important;
        overflow: hidden !important;
        font-family: 'Inter', sans-serif !important;
        margin-bottom: 0 !important;
    }

    .table thead {
        background: #dcfce7 !important;
    }

    .table thead th {
        color: #14532d !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        font-size: 13px !important;
        letter-spacing: 0.5px !important;
        padding: 16px !important;
        border: none !important;
    }

    .table tbody td {
        padding: 14px 16px !important;
        color: #374151 !important;
        border-bottom: 1px solid #bbf7d0 !important;
        font-size: 14px !important;
    }

    .table tbody tr:last-child td {
        border-bottom: none !important;
    }

    .table tbody tr:hover {
        background-color: #f0fdf4 !important;
    }

    /* Badges */
    .badge {
        font-weight: 600 !important;
        padding: 6px 12px !important;
        border-radius: 6px !important;
        font-size: 12px !important;
        letter-spacing: 0.3px !important;
    }

    /* Buttons in Table */
    .btn.btn-sm {
        padding: 8px 12px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        border-radius: 6px !important;
        border: none !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
    }

    .btn.btn-warning {
        background-color: #fef3c7 !important;
        color: #92400e !important;
        border: 2px solid #f59e0b !important;
    }

    .btn.btn-warning:hover {
        background-color: #fde68a !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2) !important;
    }

    .btn.btn-danger {
        background-color: #fee2e2 !important;
        color: #dc2626 !important;
        border: 2px solid #dc2626 !important;
    }

    .btn.btn-danger:hover {
        background-color: #fecaca !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.2) !important;
    }

    /* Back Button */
    .btn.btn-sm.btn-outline-secondary {
        color: #16a34a !important;
        border: 2px solid #16a34a !important;
        background: white !important;
        font-weight: 600 !important;
    }

    .btn.btn-sm.btn-outline-secondary:hover {
        background: #f0fdf4 !important;
        border-color: #15803d !important;
    }

    /* Alert Styling */
    .alert {
        border: none !important;
        border-radius: 8px !important;
        padding: 16px 16px !important;
        font-weight: 500 !important;
        font-size: 14px !important;
        font-family: 'Inter', sans-serif !important;
    }

    .alert.alert-success {
        background: #dcfce7 !important;
        color: #14532d !important;
        border-left: 4px solid #16a34a !important;
    }

    .alert.alert-danger {
        background: #fee2e2 !important;
        color: #7f1d1d !important;
        border-left: 4px solid #dc2626 !important;
    }

    .alert.alert-warning {
        background: #fef3c7 !important;
        color: #78350f !important;
        border-left: 4px solid #f59e0b !important;
    }
</style>

<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action_type = $_POST['action'];

        if ($action_type === 'add') {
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

            if (!validateTime($start_time) || !validateTime($end_time)) {
                $message = 'Invalid time format. Please use HH:MM or HH:MM:SS format.';
                $messageType = 'danger';
            } elseif (compareTime($start_time, $end_time) >= 0) {
                $message = 'End time must be after start time.';
                $messageType = 'danger';
            } elseif ($section_subject_id <= 0 || $room_id <= 0 || empty($day)) {
                $message = 'Please fill in all required fields.';
                $messageType = 'warning';
            } else {
                $conflicts = checkScheduleConflicts($conn, $section_subject_id, $room_id, $day, $start_time, $end_time);

                if (!empty($conflicts)) {
                    $message = 'Schedule conflict detected: ' . implode(', ', $conflicts);
                    $messageType = 'danger';
                } else {
                    // Double-check: Verify no room conflicts RIGHT before insert
                    $finalCheck = $conn->prepare("SELECT COUNT(*) as conflict_count 
                                                  FROM schedules 
                                                  WHERE room_id = :room_id 
                                                  AND day = :day 
                                                  AND start_time < :end_time 
                                                  AND end_time > :start_time");
                    $finalCheck->bindParam(':room_id', $room_id);
                    $finalCheck->bindParam(':day', $day);
                    $finalCheck->bindParam(':start_time', $start_time);
                    $finalCheck->bindParam(':end_time', $end_time);
                    $finalCheck->execute();
                    $conflictCount = $finalCheck->fetch()['conflict_count'];

                    if ($conflictCount > 0) {
                        $message = 'ERROR: Room conflict detected during save! This schedule overlaps with an existing schedule.';
                        $messageType = 'danger';
                    } else {
                        try {
                            $query = "INSERT INTO schedules (section_subject_id, room_id, day, start_time, end_time) 
                                     VALUES (:section_subject_id, :room_id, :day, :start_time, :end_time)";
                            $stmt = $conn->prepare($query);
                            $stmt->bindParam(':section_subject_id', $section_subject_id);
                            $stmt->bindParam(':room_id', $room_id);
                            $stmt->bindParam(':day', $day);
                            $stmt->bindParam(':start_time', $start_time);
                            $stmt->bindParam(':end_time', $end_time);

                            if ($stmt->execute()) {
                                $message = 'Schedule created successfully!';
                                $messageType = 'success';
                                // Use JavaScript to redirect after showing message
                                echo '<script>
                                    setTimeout(function() {
                                        window.location.href = "index.php?module=schedules&t=" + Date.now();
                                    }, 1500);
                                </script>';
                            } else {
                                $message = 'Failed to create schedule.';
                                $messageType = 'danger';
                            }
                        } catch (PDOException $e) {
                            $message = 'Database error: ' . $e->getMessage();
                            $messageType = 'danger';
                        }
                    }
                }
            }
        }

        if ($action_type === 'delete') {
            $schedule_id = intval($_POST['schedule_id'] ?? 0);

            if ($schedule_id > 0) {
                if (deleteById($conn, 'schedules', $schedule_id)) {
                    $message = 'Schedule deleted successfully!';
                    $messageType = 'success';
                } else {
                    $message = 'Failed to delete schedule.';
                    $messageType = 'danger';
                }
            }
        }
    }
}

function checkScheduleConflicts($conn, $section_subject_id, $room_id, $day, $start_time, $end_time) {
    $conflicts = [];

    try {
        // Get instructor from section_subjects
        $sectionSubjectQuery = "SELECT ss.instructor_id, ss.section_id FROM section_subjects WHERE id = :section_subject_id";
        $stmt = $conn->prepare($sectionSubjectQuery);
        $stmt->bindParam(':section_subject_id', $section_subject_id);
        $stmt->execute();
        $sectionSubject = $stmt->fetch();
        $instructor_id = $sectionSubject['instructor_id'] ?? null;
        $section_id = $sectionSubject['section_id'] ?? null;

        // Check room conflicts
        $roomQuery = "SELECT s.section_name 
                     FROM schedules sch 
                     JOIN section_subjects ss ON sch.section_subject_id = ss.id
                     JOIN sections s ON ss.section_id = s.id 
                     WHERE sch.room_id = :room_id 
                     AND sch.day = :day 
                     AND (
                        (sch.start_time < :end_time AND sch.end_time > :start_time)
                     )";
        $stmt = $conn->prepare($roomQuery);
        $stmt->bindParam(':room_id', $room_id);
        $stmt->bindParam(':day', $day);
        $stmt->bindParam(':start_time', $start_time);
        $stmt->bindParam(':end_time', $end_time);
        $stmt->execute();
        $roomConflicts = $stmt->fetchAll();

        if (!empty($roomConflicts)) {
            $conflictSections = array_map(fn($r) => $r['section_name'], $roomConflicts);
            $conflicts[] = 'Room is already booked for ' . implode(', ', $conflictSections);
        }

        // Check instructor conflicts
        if ($instructor_id) {
            $instructorQuery = "SELECT s.section_name 
                               FROM schedules sch 
                               JOIN section_subjects ss ON sch.section_subject_id = ss.id
                               JOIN sections s ON ss.section_id = s.id 
                               WHERE ss.instructor_id = :instructor_id 
                               AND sch.day = :day 
                               AND (
                                  (sch.start_time < :end_time AND sch.end_time > :start_time)
                               )";
            $stmt = $conn->prepare($instructorQuery);
            $stmt->bindParam(':instructor_id', $instructor_id);
            $stmt->bindParam(':day', $day);
            $stmt->bindParam(':start_time', $start_time);
            $stmt->bindParam(':end_time', $end_time);
            $stmt->execute();
            $instructorConflicts = $stmt->fetchAll();

            if (!empty($instructorConflicts)) {
                $conflictSections = array_map(fn($r) => $r['section_name'], $instructorConflicts);
                $conflicts[] = 'Instructor already scheduled for ' . implode(', ', $conflictSections);
            }

            $hoursQuery = "SELECT i.max_load_hours, 
                          SUM(TIME_TO_SEC(TIMEDIFF(sch.end_time, sch.start_time)) / 3600) as total_hours 
                          FROM instructors i 
                          LEFT JOIN section_subjects ss ON i.id = ss.instructor_id 
                          LEFT JOIN schedules sch ON ss.id = sch.section_subject_id 
                          WHERE i.id = :instructor_id 
                          GROUP BY i.id, i.max_load_hours";
            $stmt = $conn->prepare($hoursQuery);
            $stmt->bindParam(':instructor_id', $instructor_id);
            $stmt->execute();
            $workload = $stmt->fetch();

            if ($workload) {
                $current_hours = floatval($workload['total_hours'] ?? 0);
                $max_hours = floatval($workload['max_load_hours'] ?? 12);
                $new_class_hours = (strtotime("1970-01-01 $end_time") - strtotime("1970-01-01 $start_time")) / 3600;

                if (($current_hours + $new_class_hours) > $max_hours) {
                    $conflicts[] = 'Instructor workload would exceed maximum (' . $max_hours . ' hours)';
                }
            }
        }

        $sectionQuery = "SELECT id FROM schedules 
                        WHERE section_subject_id IN (
                            SELECT id FROM section_subjects WHERE section_id = (
                                SELECT section_id FROM section_subjects WHERE id = :section_subject_id
                            )
                        )
                        AND day = :day 
                        AND (
                           (start_time < :end_time AND end_time > :start_time)
                        )";
        $stmt = $conn->prepare($sectionQuery);
        $stmt->bindParam(':section_subject_id', $section_subject_id);
        $stmt->bindParam(':day', $day);
        $stmt->bindParam(':start_time', $start_time);
        $stmt->bindParam(':end_time', $end_time);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $conflicts[] = 'Section already has another subject scheduled at this time';
        }

        $studentQuery = "SELECT DISTINCT u.name, s.section_name
                        FROM student_sections st
                        JOIN users u ON st.student_id IN (SELECT user_id FROM users)
                        JOIN sections s ON st.section_id = s.id
                        JOIN schedules sch ON sch.section_subject_id IN (
                            SELECT id FROM section_subjects WHERE section_id = (
                                SELECT section_id FROM section_subjects WHERE id = :section_subject_id
                            )
                        )
                        WHERE st.section_id = (
                            SELECT section_id FROM section_subjects WHERE id = :section_subject_id
                        )
                        AND sch.day = :day
                        AND (sch.start_time < :end_time AND sch.end_time > :start_time)
                        AND st.status = 'Active'";
        $stmt = $conn->prepare($studentQuery);
        $stmt->bindParam(':section_subject_id', $section_subject_id);
        $stmt->bindParam(':day', $day);
        $stmt->bindParam(':start_time', $start_time);
        $stmt->bindParam(':end_time', $end_time);
        $stmt->execute();
        $studentConflicts = $stmt->fetchAll();

        if (!empty($studentConflicts)) {
            $conflictDetails = [];
            foreach ($studentConflicts as $conflict) {
                $conflictDetails[] = htmlspecialchars($conflict['name']) . ' (enrolled in ' . htmlspecialchars($conflict['section_name']) . ')';
            }
            $conflicts[] = 'Student(s) already scheduled: ' . implode(', ', $conflictDetails);
        }

    } catch (PDOException $e) {
        error_log("Conflict Check Error: " . $e->getMessage());
    }

    return $conflicts;
}
// Get all schedules with details
$viewType = 'class';
if (isset($_GET['view']) && $_GET['view'] === 'instructor') {
    $viewType = 'instructor';
}

if ($viewType === 'instructor') {
    $query = "SELECT sch.*, ss.id as section_subject_id, s.section_name, s.year_level, s.academic_year, sb.subject_code, sb.subject_name, sb.program_code, sb.units, i.id as instructor_id, i.name as instructor_name, r.room_name
             FROM schedules sch 
             INNER JOIN section_subjects ss ON sch.section_subject_id = ss.id
             INNER JOIN sections s ON ss.section_id = s.id 
             INNER JOIN subjects sb ON ss.subject_id = sb.id
             INNER JOIN instructors i ON ss.instructor_id = i.id 
             LEFT JOIN rooms r ON sch.room_id = r.id 
             ORDER BY i.name, FIELD(sch.day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'), 
                      sch.start_time ASC";
} else {
    $query = "SELECT sch.*, ss.id as section_subject_id, s.section_name, s.year_level, s.academic_year, sb.subject_code, sb.subject_name, sb.program_code, sb.units, i.id as instructor_id, i.name as instructor_name, r.room_name
             FROM schedules sch 
             INNER JOIN section_subjects ss ON sch.section_subject_id = ss.id
             INNER JOIN sections s ON ss.section_id = s.id 
             INNER JOIN subjects sb ON ss.subject_id = sb.id
             INNER JOIN instructors i ON ss.instructor_id = i.id
             LEFT JOIN rooms r ON sch.room_id = r.id 
             ORDER BY FIELD(sch.day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'), 
                      sch.start_time ASC";
}

$result = $conn->query($query);
$schedules = $result->fetchAll();

// Get section_subjects with details for the dropdown
$sectionSubjectsQuery = "SELECT ss.id, s.section_name, sb.subject_name, sb.subject_code, s.year_level, s.academic_year, i.name as instructor_name
                        FROM section_subjects ss
                        JOIN sections s ON ss.section_id = s.id
                        JOIN subjects sb ON ss.subject_id = sb.id
                        LEFT JOIN instructors i ON ss.instructor_id = i.id
                        ORDER BY s.section_name, sb.subject_code";
$sectionSubjectsResult = $conn->query($sectionSubjectsQuery);
$sectionSubjects = $sectionSubjectsResult->fetchAll();

$rooms = getAll($conn, 'rooms');
?>


<?php if (!empty($message)): ?>
    <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert" id="autoAlert">
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <script>
        // Auto-dismiss alert after 5 seconds
        setTimeout(function() {
            const alert = document.getElementById('autoAlert');
            if (alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        }, 5000);
    </script>
<?php endif; ?>

<!-- Search and Filter Section -->
<div class="card border-0 shadow-sm mb-4" style="background-color: #f0fdf4; border-left: 4px solid #16a34a;">
    <div class="card-body p-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-2">
                <label class="form-label fw-bold" style="color: #14532d;">Search Section</label>
                <input type="text" id="sectionSearch" class="form-control" placeholder="e.g., CS-1A, BSIT 1A" style="border: 2px solid #16a34a;">
            </div>

            <div class="col-md-2">
                <label class="form-label fw-bold" style="color: #14532d;">Course/Program</label>
                <select id="courseSearch" class="form-select" style="border: 2px solid #16a34a;">
                    <option value="">-- Select Program --</option>
                    <option value="BSIT">BSIT (Bachelor of Science in Information Technology)</option>
                    <option value="CRIM">CRIM (Bachelor of Science in Criminology)</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label fw-bold" style="color: #14532d;">Academic Year</label>
                <select id="academicYearSearch" class="form-select" style="border: 2px solid #16a34a;">
                    <option value="2025-2026">2025-2026</option>
                    <option value="2024-2025">2024-2025</option>
                    <option value="2023-2024">2023-2024</option>
                    <option value="2022-2023">2022-2023</option>
                    <option value="2021-2022">2021-2022</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label fw-bold" style="color: #14532d;">Year Level</label>
                <select id="yearLevelSearch" class="form-select" style="border: 2px solid #16a34a;">
                    <option value="1">1st Year</option>
                    <option value="2">2nd Year</option>
                    <option value="3">3rd Year</option>
                    <option value="4">4th Year</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label fw-bold" style="color: #14532d;">Semester</label>
                <select id="semesterSearch" class="form-select" style="border: 2px solid #16a34a;">
                    <option value="1">1st Semester</option>
                    <option value="2">2nd Semester</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label fw-bold" style="color: #14532d;">Units</label>
                <select id="unitsSearch" class="form-select" style="border: 2px solid #16a34a;">
                    <option value="1.0">1.0 Unit</option>
                    <option value="2.0">2.0 Units</option>
                    <option value="3.0">3.0 Units</option>
                    <option value="4.0">4.0 Units</option>
                    <option value="5.0">5.0 Units</option>
                    <option value="6.0">6.0 Units</option>
                </select>
            </div>

            <div class="col-md-2">
                <button type="button" id="searchScheduleBtn" class="btn w-100" style="background-color: #16a34a; color: white; font-weight: 600; border: none;">
                    <i class="fas fa-search me-2"></i>Search
                </button>
            </div>
        </div>
        <small class="text-muted mt-3 d-block">💡 Select filters to view schedules for specific programs and year levels</small>
    </div>
</div>

<div class="mb-4 d-flex gap-2 align-items-center">
    <button type="button" style="background-color: #16a34a; color: white; padding: 8px 16px; border-radius: 6px; font-weight: 600; border: none; cursor: pointer;" 
            data-bs-toggle="modal" data-bs-target="#addScheduleModal">
        <i class="fas fa-plus me-2"></i>Add Schedule
    </button>
    
    <div class="ms-3">
        <label class="form-label mb-0 me-2" style="display: inline-block; color: var(--dark-green); font-weight: 500;">View: </label>
        <div class="btn-group" role="group">
            <a href="index.php?module=schedules&view=class" class="btn btn-sm" style="<?php echo $viewType === 'class' ? 'background-color: #16a34a; color: white; border-color: #16a34a;' : 'background-color: white; color: #16a34a; border: 2px solid #16a34a;'; ?> font-weight: 600; padding: 6px 12px;>
                <i class="fas fa-book me-1"></i>By Class
            </a>
            <a href="index.php?module=schedules&view=instructor" class="btn btn-sm" style="<?php echo $viewType === 'instructor' ? 'background-color: #16a34a; color: white; border-color: #16a34a;' : 'background-color: white; color: #16a34a; border: 2px solid #16a34a;'; ?> font-weight: 600; padding: 6px 12px;">
                <i class="fas fa-chalkboard-user me-1"></i>By Instructor
            </a>
        </div>
    </div>

</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header" style="background-color: var(--primary-green); color: white;">
                <h5 class="mb-0">
                    <i class="fas fa-table me-2"></i>Weekly Timetable - <?php echo $viewType === 'class' ? 'By Class' : 'By Instructor'; ?>
                </h5>
            </div>
            <div class="card-body" style="overflow-x: auto;">
                <table class="table table-bordered table-sm" style="width: 100%; min-width: 900px;">
                    <thead style="background-color: var(--primary-green); color: white;">
                        <tr>
                            <th style="width: 100px;">Time Slot</th>
                            <th>Monday</th>
                                <th>Tuesday</th>
                                <th>Wednesday</th>
                                <th>Thursday</th>
                                <th>Friday</th>
                                <th>Saturday</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Extract unique time slots from actual schedules
                            $timeSlots = [];
                            foreach ($schedules as $sch) {
                                $timeSlots[$sch['start_time']] = true;
                            }
                            
                            // Sort time slots chronologically
                            $timeSlots = array_keys($timeSlots);
                            sort($timeSlots);

                            // Organize schedules by day and time
                            $schedulesByDayTime = [];
                            foreach ($schedules as $sch) {
                                $key = $sch['day'] . '_' . $sch['start_time'];
                                if (!isset($schedulesByDayTime[$key])) {
                                    $schedulesByDayTime[$key] = [];
                                }
                                $schedulesByDayTime[$key][] = $sch;
                            }

                            foreach ($timeSlots as $time) {
                                echo '<tr>';
                                echo '<td style="background-color: var(--light-green);"><strong>' . formatTime($time) . '</strong></td>';

                                $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                                foreach ($days as $day) {
                                    $cellContent = '';
                                    $key = $day . '_' . $time;

                                    if (isset($schedulesByDayTime[$key])) {
                                        foreach ($schedulesByDayTime[$key] as $sch) {
                                            $yearLevel = $sch['year_level'] ?? 'N/A';
                                            $semester = $sch['semester'] ?? '1';
                                            $units = number_format(floatval($sch['units'] ?? 0), 1);
                                            $sectionName = strtolower($sch['section_name'] ?? '');
                                            $programCode = $sch['program_code'] ?? '';
                                            $cellContent .= '<div class="schedule-badge badge" style="background-color: var(--accent-green); display: block; margin: 3px 0;" data-year-level="' . htmlspecialchars($yearLevel) . '" data-semester="' . htmlspecialchars($semester) . '" data-units="' . htmlspecialchars($units) . '" data-section="' . htmlspecialchars($sectionName) . '" data-program="' . htmlspecialchars($programCode) . '">';
                                            
                                            if ($viewType === 'instructor') {
                                                $cellContent .= '<small><strong>' . htmlspecialchars($sch['instructor_name'] ?? 'Unassigned') . '</strong><br>';
                                                $cellContent .= '<span style="background-color: #2563eb; color: white; padding: 2px 6px; border-radius: 3px; font-size: 10px; font-weight: bold;">' . htmlspecialchars($sch['program_code'] ?? 'N/A') . '</span> ' . htmlspecialchars($sch['subject_code'] ?? 'N/A') . ' - ' . htmlspecialchars($sch['section_name'] ?? 'N/A') . '<br>';
                                            } else {
                                                $cellContent .= '<small><span style="background-color: #2563eb; color: white; padding: 2px 6px; border-radius: 3px; font-size: 10px; font-weight: bold;">' . htmlspecialchars($sch['program_code'] ?? 'N/A') . '</span> <strong>' . htmlspecialchars($sch['subject_code'] ?? 'N/A') . '</strong><br>';
                                                $cellContent .= htmlspecialchars($sch['section_name'] ?? 'N/A') . ' <span class="badge bg-info" style="font-size: 10px;">Yr ' . htmlspecialchars($yearLevel) . ' S' . htmlspecialchars($semester) . '</span><br>';
                                            }
                                            
                                            $cellContent .= formatTime($sch['start_time']) . ' - ' . formatTime($sch['end_time']) . '<br>';
                                            $cellContent .= htmlspecialchars($sch['room_name'] ?? 'Room TBA') . '</small>';
                                            $cellContent .= '</div>';
                                        }
                                    }

                                    echo '<td>' . $cellContent . '</td>';
                                }

                                echo '</tr>';
                            }
                            ?>
                        </tbody>
                    </table>
            </div>
        </div>
    </div>
</div>

<!-- Schedules List -->
<div class="enrollment-card" style="background: white; border: 3px solid #16a34a; border-radius: 16px; padding: 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">
    <div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background-color: var(--light-green);">
                    <tr>
                        <th style="color: var(--dark-green); font-weight: bold;">Section</th>
                        <th style="color: var(--dark-green); font-weight: bold;">Subject</th>
                        <th style="color: var(--dark-green); font-weight: bold;">Instructor</th>
                        <th style="color: var(--dark-green); font-weight: bold;">Room</th>
                        <th style="color: var(--dark-green); font-weight: bold;">Day</th>
                        <th style="color: var(--dark-green); font-weight: bold;">Time</th>
                        <th style="color: var(--dark-green); font-weight: bold;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (empty($schedules)) {
                        echo '<tr><td colspan="7" class="text-center text-muted py-4">No schedules found</td></tr>';
                    } else {
                        foreach ($schedules as $schedule) {
                            $yearLevel = $schedule['year_level'] ?? 'N/A';
                            $semester = $schedule['semester'] ?? '1';
                            $units = number_format(floatval($schedule['units'] ?? 0), 1);
                            $rowId = 'schedule-row-' . $schedule['id'];
                            $programCode = $schedule['program_code'] ?? '';
                            echo '<tr class="schedule-table-row" id="' . $rowId . '" data-year-level="' . htmlspecialchars($yearLevel) . '" data-semester="' . htmlspecialchars($semester) . '" data-section="' . strtolower(htmlspecialchars($schedule['section_name'] ?? '')) . '" data-units="' . htmlspecialchars($units) . '" data-program="' . htmlspecialchars($programCode) . '">';
                            echo '<td>' . htmlspecialchars($schedule['section_name'] ?? 'N/A') . '</td>';
                            echo '<td><span class="badge" style="background-color: #2563eb; color: white; margin-right: 5px; font-weight: 600;">' . htmlspecialchars($schedule['program_code'] ?? 'N/A') . '</span> <strong>' . htmlspecialchars($schedule['subject_code'] ?? 'N/A') . '</strong> - ' . htmlspecialchars($schedule['subject_name'] ?? 'N/A') . ' <span class="badge bg-secondary" style="font-size: 11px;">(' . $units . ' unit' . ($units != 1 ? 's' : '') . ')</span></td>';
                            echo '<td>' . htmlspecialchars($schedule['instructor_name'] ?? 'Unassigned') . '</td>';
                            echo '<td>' . htmlspecialchars($schedule['room_name'] ?? 'Room TBA') . '</td>';
                            echo '<td><span class="badge" style="background-color: var(--accent-green);">' . $schedule['day'] . '</span></td>';
                            echo '<td>' . formatTime($schedule['start_time']) . ' - ' . formatTime($schedule['end_time']) . '</td>';
                            echo '<td>';
                            echo '<form method="POST" id="deleteForm_' . $schedule['id'] . '" style="display:inline;" onsubmit="return confirmDelete(event)">';
                            echo '<input type="hidden" name="action" value="delete">';
                            echo '<input type="hidden" name="schedule_id" value="' . $schedule['id'] . '">';
                            echo '<button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i>Delete</button>';
                            echo '</form>';
                            echo '</td>';
                            echo '</tr>';
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Schedule Modal -->
<div class="modal fade" id="addScheduleModal" tabindex="-1" aria-labelledby="addScheduleLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color: var(--primary-green); color: white;">
                <h5 class="modal-title" id="addScheduleLabel">Add New Schedule</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">

                    <div class="alert alert-info" role="alert">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Conflict Detection Active:</strong> The system will automatically check for room, instructor, section, and workload conflicts before saving.
                    </div>

                    <!-- Warning Alert for Conflicts -->
                    <div id="workloadWarning" class="alert alert-danger alert-dismissible fade show" role="alert" style="display: none;">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>⚠️ Conflict Detected!</strong>
                        <div id="workloadWarningText"></div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>

                    <div class="mb-3">
                        <label for="section_subject_id" class="form-label">Section - Subject <span class="text-danger">*</span></label>
                        <select class="form-select" id="section_subject_id" name="section_subject_id" required>
                            <option value="">-- Select Section & Subject --</option>
                            <?php foreach ($sectionSubjects as $ss): ?>
                                <option value="<?php echo $ss['id']; ?>">
                                    <?php echo htmlspecialchars($ss['section_name']) . ' - ' . htmlspecialchars($ss['subject_code']) . ' (' . htmlspecialchars($ss['subject_name']) . ') - ' . ($ss['instructor_name'] ? htmlspecialchars($ss['instructor_name']) : 'Unassigned'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="room_id" class="form-label">Room <span class="text-danger">*</span></label>
                        <select class="form-select" id="room_id" name="room_id" required>
                            <option value="">-- Select Room --</option>
                            <?php foreach ($rooms as $room): ?>
                                <option value="<?php echo $room['id']; ?>">
                                    <?php echo htmlspecialchars($room['room_name']) . ' (Capacity: ' . $room['capacity'] . ')'; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="day" class="form-label">Day <span class="text-danger">*</span></label>
                        <select class="form-select" id="day" name="day" required>
                            <option value="">-- Select Day --</option>
                            <option value="Monday">Monday</option>
                            <option value="Tuesday">Tuesday</option>
                            <option value="Wednesday">Wednesday</option>
                            <option value="Thursday">Thursday</option>
                            <option value="Friday">Friday</option>
                            <option value="Saturday">Saturday</option>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_time" class="form-label">Start Time <span class="text-danger">*</span></label>
                            <input type="time" class="form-control" id="start_time" name="start_time" required>
                            <small class="form-text text-muted">Format: HH:MM</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="end_time" class="form-label">End Time <span class="text-danger">*</span></label>
                            <input type="time" class="form-control" id="end_time" name="end_time" required>
                            <small class="form-text text-muted">Format: HH:MM</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn" style="background-color: #16a34a; color: white;">
                        <i class="fas fa-save me-1"></i>Add Schedule
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
function confirmDelete(event) {
    event.preventDefault();
    
    // Disable all delete buttons to prevent multiple clicks
    document.querySelectorAll('form[id^="deleteForm"] button[type="submit"]').forEach(btn => {
        btn.disabled = true;
        btn.style.opacity = '0.5';
        btn.style.cursor = 'not-allowed';
    });
    
    window.formToDelete = event.target;
    const deleteModal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
    deleteModal.show();
    return false;
}

function openAddScheduleModal() {
    const modal = new bootstrap.Modal(document.getElementById('addScheduleModal'));
    modal.show();
}

function openAddScheduleModal() {
    const modal = new bootstrap.Modal(document.getElementById('addScheduleModal'));
    modal.show();
}

document.addEventListener('DOMContentLoaded', function() {
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    if (confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener('click', function() {
            if (window.formToDelete) {
                window.formToDelete.submit();
            }
        });
    }

    // Real-time conflict detection
    const sectionSubjectSelect = document.getElementById('section_subject_id');
    const roomSelect = document.getElementById('room_id');
    const daySelect = document.getElementById('day');
    const startTimeInput = document.getElementById('start_time');
    const endTimeInput = document.getElementById('end_time');
    const workloadWarning = document.getElementById('workloadWarning');
    const workloadWarningText = document.getElementById('workloadWarningText');
    const submitBtn = document.querySelector('form button[type="submit"]');

    const validateScheduleConflicts = async function() {
        const sectionSubjectId = sectionSubjectSelect ? sectionSubjectSelect.value : '';
        const roomId = roomSelect ? roomSelect.value : '';
        const day = daySelect ? daySelect.value : '';
        const startTime = startTimeInput ? startTimeInput.value : '';
        const endTime = endTimeInput ? endTimeInput.value : '';

        // Hide warning if any field is empty
        if (!sectionSubjectId || !roomId || !day || !startTime || !endTime) {
            workloadWarning.style.display = 'none';
            if (submitBtn) submitBtn.disabled = false;
            return;
        }

        try {
            // Make AJAX call to check conflicts
            const response = await fetch('../config/check_schedule_conflicts.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'section_subject_id=' + encodeURIComponent(sectionSubjectId) + 
                      '&room_id=' + encodeURIComponent(roomId) + 
                      '&day=' + encodeURIComponent(day) + 
                      '&start_time=' + encodeURIComponent(startTime) + 
                      '&end_time=' + encodeURIComponent(endTime)
            });

            const data = await response.json();

            if (data.hasConflict && data.conflicts.length > 0) {
                workloadWarningText.innerHTML = '<ul style="margin: 0; padding-left: 20px;">' + 
                    data.conflicts.map(c => '<li>' + c + '</li>').join('') + 
                    '</ul>';
                workloadWarning.style.display = 'block';
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.style.opacity = '0.5';
                    submitBtn.style.cursor = 'not-allowed';
                }
            } else {
                workloadWarning.style.display = 'none';
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.style.opacity = '1';
                    submitBtn.style.cursor = 'pointer';
                }
            }
        } catch (error) {
            console.error('Error checking conflicts:', error);
        }
    };

    // Add event listeners for conflict detection
    if (sectionSubjectSelect) sectionSubjectSelect.addEventListener('change', validateScheduleConflicts);
    if (roomSelect) roomSelect.addEventListener('change', validateScheduleConflicts);
    if (daySelect) daySelect.addEventListener('change', validateScheduleConflicts);
    if (startTimeInput) startTimeInput.addEventListener('change', validateScheduleConflicts);
    if (endTimeInput) endTimeInput.addEventListener('change', validateScheduleConflicts);

    // Search Schedule Functionality
    const searchBtn = document.getElementById('searchScheduleBtn');
    if (searchBtn) {
        searchBtn.addEventListener('click', function() {
            const course = document.getElementById('courseSearch').value;
            const academicYear = document.getElementById('academicYearSearch').value;
            const yearLevel = document.getElementById('yearLevelSearch').value;
            const semester = document.getElementById('semesterSearch').value;
            const sectionKeyword = document.getElementById('sectionSearch').value.toLowerCase();
            const units = document.getElementById('unitsSearch').value;

            // Filter grid view schedules by year level and semester
            const badges = document.querySelectorAll('.schedule-badge');
            let visibleCountGrid = 0;

            badges.forEach(badge => {
                const badgeYear = badge.getAttribute('data-year-level');
                const badgeSemester = badge.getAttribute('data-semester');
                const badgeUnits = badge.getAttribute('data-units');
                const badgeSection = badge.getAttribute('data-section') || '';
                const badgeProgram = badge.getAttribute('data-program') || '';
                let hasMatch = true;

                // Apply course/program filter
                if (course && badgeProgram !== course) {
                    hasMatch = false;
                }

                // Apply year level filter
                if (yearLevel && hasMatch && badgeYear !== yearLevel) {
                    hasMatch = false;
                }

                // Apply semester filter
                if (semester && hasMatch && badgeSemester !== semester) {
                    hasMatch = false;
                }

                // Apply SECTION ONLY search filter (not subject)
                if (sectionKeyword && hasMatch) {
                    if (!badgeSection.includes(sectionKeyword)) {
                        hasMatch = false;
                    }
                }

                // Apply units filter
                if (units && hasMatch && badgeUnits !== units) {
                    hasMatch = false;
                }

                if (hasMatch) {
                    badge.style.display = 'block';
                    visibleCountGrid++;
                } else {
                    badge.style.display = 'none';
                }
            });

            // Filter table view schedules
            const tableRows = document.querySelectorAll('.schedule-table-row');
            let visibleCountTable = 0;

            tableRows.forEach(row => {
                const rowYear = row.getAttribute('data-year-level');
                const rowSemester = row.getAttribute('data-semester');
                const rowSection = row.getAttribute('data-section') || '';
                const rowUnits = row.getAttribute('data-units') || '';
                const rowProgram = row.getAttribute('data-program') || '';
                let hasMatch = true;

                // Apply course/program filter
                if (course && rowProgram !== course) {
                    hasMatch = false;
                }

                // Apply year level filter
                if (yearLevel && hasMatch && rowYear !== yearLevel) {
                    hasMatch = false;
                }

                // Apply semester filter
                if (semester && hasMatch && rowSemester !== semester) {
                    hasMatch = false;
                }

                // Apply SECTION ONLY search filter (not subject)
                if (sectionKeyword && hasMatch) {
                    if (!rowSection.includes(sectionKeyword)) {
                        hasMatch = false;
                    }
                }

                // Apply units filter
                if (units && hasMatch && rowUnits !== units) {
                    hasMatch = false;
                }

                if (hasMatch) {
                    row.style.display = 'table-row';
                    visibleCountTable++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Show feedback message
            let message = 'Schedule filtered for ';
            if (yearLevel) message += ['', '1st', '2nd', '3rd', '4th'][yearLevel] + ' Year';
            if (semester) message += (yearLevel ? ' - ' : '') + ['', '1st', '2nd'][semester] + ' Semester';
            if (course) message += ' (' + course + ')';
            if (sectionKeyword) message += (yearLevel || semester || course ? ' - ' : '') + 'Section: "' + sectionKeyword + '"';
            if (units) message += (yearLevel || semester || course || sectionKeyword ? ' - ' : '') + 'Units: ' + units;
            if (!yearLevel && !semester && !course && !sectionKeyword && !units) {
                message = 'Showing all schedules';
            }
            
            const totalVisible = Math.max(visibleCountGrid, visibleCountTable);
            showAlert(message + ' - ' + totalVisible + ' classes found', 'success');
        });
    }

    // Allow Enter key for section search
    const sectionSearchInput = document.getElementById('sectionSearch');
    if (sectionSearchInput) {
        sectionSearchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                document.getElementById('searchScheduleBtn').click();
            }
        });
    }

    // Helper function to show alert
    function showAlert(message, type) {
        const alertDiv = document.createElement('div');
        alertDiv.className = 'alert alert-' + type + ' alert-dismissible fade show mt-3';
        alertDiv.style.position = 'fixed';
        alertDiv.style.top = '100px';
        alertDiv.style.right = '20px';
        alertDiv.style.zIndex = '9999';
        alertDiv.style.minWidth = '300px';
        alertDiv.innerHTML = '<i class="fas fa-info-circle me-2"></i>' + message + 
                             '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
        document.body.appendChild(alertDiv);
        setTimeout(() => alertDiv.remove(), 3000);
    }
});
</script>

<?php echo getConfirmDeleteModal('schedule_id', 'Schedule'); ?>