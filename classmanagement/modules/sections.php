<?php
require_once 'config/db.php';
require_once 'config/modal_helpers.php';

$message = '';
$messageType = '';

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Add new section
    if ($action === 'add_section') {
        $section_name = sanitize($_POST['section_name'] ?? '');
        $year_level = intval($_POST['year_level'] ?? 0);
        $semester = intval($_POST['semester'] ?? 0);
        $academic_year = sanitize($_POST['academic_year'] ?? '');
        $is_block_section = isset($_POST['is_block_section']) ? 1 : 0;

        if (!empty($section_name) && $year_level > 0 && $semester > 0 && !empty($academic_year)) {
            try {
                // Check if section already exists
                $checkQuery = "SELECT id FROM sections WHERE section_name = :name AND year_level = :year AND semester = :sem AND academic_year = :year_acad";
                $checkStmt = $conn->prepare($checkQuery);
                $checkStmt->bindParam(':name', $section_name);
                $checkStmt->bindParam(':year', $year_level);
                $checkStmt->bindParam(':sem', $semester);
                $checkStmt->bindParam(':year_acad', $academic_year);
                $checkStmt->execute();
                
                if ($checkStmt->rowCount() > 0) {
                    $message = 'This section already exists.';
                    $messageType = 'warning';
                } else {
                    $query = "INSERT INTO sections (section_name, year_level, semester, academic_year, is_block_section) 
                             VALUES (:section_name, :year_level, :semester, :academic_year, :is_block_section)";
                    $stmt = $conn->prepare($query);
                    $stmt->bindParam(':section_name', $section_name);
                    $stmt->bindParam(':year_level', $year_level);
                    $stmt->bindParam(':semester', $semester);
                    $stmt->bindParam(':academic_year', $academic_year);
                    $stmt->bindParam(':is_block_section', $is_block_section);

                    if ($stmt->execute()) {
                        $sectionType = $is_block_section ? 'Block Section' : 'Irregular Section';
                        $message = "$sectionType created successfully!";
                        $messageType = 'success';
                    } else {
                        $message = 'Failed to create section.';
                        $messageType = 'danger';
                    }
                }
            } catch (PDOException $e) {
                $message = 'Error: ' . $e->getMessage();
                $messageType = 'danger';
            }
        } else {
            $message = 'Please fill in all required fields.';
            $messageType = 'warning';
        }
    }

    // Add subject to section
    if ($action === 'add_subject') {
        $section_id = intval($_POST['section_id'] ?? 0);
        $subject_id = intval($_POST['subject_id'] ?? 0);
        $instructor_id = intval($_POST['instructor_id'] ?? 0) ?: null;
        $max_students = intval($_POST['max_students'] ?? 50);

        if ($section_id > 0 && $subject_id > 0) {
            try {
                // Check if subject already exists in this section
                $checkQuery = "SELECT id FROM section_subjects WHERE section_id = :section_id AND subject_id = :subject_id";
                $checkStmt = $conn->prepare($checkQuery);
                $checkStmt->bindParam(':section_id', $section_id);
                $checkStmt->bindParam(':subject_id', $subject_id);
                $checkStmt->execute();
                
                if ($checkStmt->rowCount() > 0) {
                    $message = 'This subject is already assigned to this section.';
                    $messageType = 'warning';
                } else {
                    $query = "INSERT INTO section_subjects (section_id, subject_id, instructor_id, max_students) 
                             VALUES (:section_id, :subject_id, :instructor_id, :max_students)";
                    $stmt = $conn->prepare($query);
                    $stmt->bindParam(':section_id', $section_id);
                    $stmt->bindParam(':subject_id', $subject_id);
                    $stmt->bindParam(':instructor_id', $instructor_id);
                    $stmt->bindParam(':max_students', $max_students);

                    if ($stmt->execute()) {
                        $message = 'Subject added to section successfully!';
                        $messageType = 'success';
                    } else {
                        $message = 'Failed to add subject to section.';
                        $messageType = 'danger';
                    }
                }
            } catch (PDOException $e) {
                $message = 'Error: ' . $e->getMessage();
                $messageType = 'danger';
            }
        } else {
            $message = 'Please select both section and subject.';
            $messageType = 'warning';
        }
    }

    // Add all subjects for a program/year/semester combination
    if ($action === 'add_all_subjects') {
        $section_id = intval($_POST['section_id'] ?? 0);
        $program_code = sanitize($_POST['program_code'] ?? '');
        $year_level = intval($_POST['year_level'] ?? 0);
        $semester = intval($_POST['semester'] ?? 0);

        if ($section_id > 0 && !empty($program_code) && $year_level > 0 && $semester > 0) {
            try {
                // Get all subjects matching the criteria
                $subjectsQuery = "SELECT id FROM subjects 
                                 WHERE program_code = :program_code 
                                 AND year_level = :year_level 
                                 AND semester = :semester
                                 ORDER BY id";
                $subjectsStmt = $conn->prepare($subjectsQuery);
                $subjectsStmt->bindParam(':program_code', $program_code);
                $subjectsStmt->bindParam(':year_level', $year_level);
                $subjectsStmt->bindParam(':semester', $semester);
                $subjectsStmt->execute();
                $subjects_to_add = $subjectsStmt->fetchAll(PDO::FETCH_ASSOC);

                if (count($subjects_to_add) > 0) {
                    $insertedCount = 0;
                    $skippedCount = 0;
                    
                    $insertQuery = "INSERT INTO section_subjects (section_id, subject_id, instructor_id, max_students) 
                                   VALUES (:section_id, :subject_id, :instructor_id, :max_students)";
                    $insertStmt = $conn->prepare($insertQuery);

                    foreach ($subjects_to_add as $subj) {
                        $insertStmt->bindParam(':section_id', $section_id);
                        $insertStmt->bindParam(':subject_id', $subj['id']);
                        $insertStmt->bindValue(':instructor_id', null);
                        $insertStmt->bindValue(':max_students', 50);

                        try {
                            if ($insertStmt->execute()) {
                                $insertedCount++;
                            }
                        } catch (PDOException $dupE) {
                            // Skip if duplicate (subject already in section)
                            if (strpos($dupE->getMessage(), 'unique_section_subject') !== false) {
                                $skippedCount++;
                            } else {
                                throw $dupE;
                            }
                        }
                    }

                    if ($insertedCount > 0) {
                        $message = "Added $insertedCount new subject" . ($insertedCount > 1 ? 's' : '') . ($skippedCount > 0 ? ", $skippedCount already assigned" : '') . "!";
                        $messageType = 'success';
                    } else {
                        $message = $skippedCount > 0 ? "All $skippedCount subjects were already assigned to this section." : 'No subjects to add.';
                        $messageType = $skippedCount > 0 ? 'info' : 'warning';
                    }
                } else {
                    $message = 'No subjects found for the selected program, year level, and semester.';
                    $messageType = 'warning';
                }
            } catch (PDOException $e) {
                $message = 'Error: ' . $e->getMessage();
                $messageType = 'danger';
            }
        } else {
            $message = 'Please fill in all required fields.';
            $messageType = 'warning';
        }
    }

    // Delete subject from section
    if ($action === 'delete_subject') {
        $section_subject_id = intval($_POST['section_subject_id'] ?? 0);

        if ($section_subject_id > 0) {
            try {
                // Check for schedules first
                $check = $conn->prepare("SELECT COUNT(*) as count FROM schedules WHERE section_subject_id = :id");
                $check->bindParam(':id', $section_subject_id);
                $check->execute();
                $hasSchedules = $check->fetch()['count'] > 0;

                if ($hasSchedules) {
                    $message = 'Cannot delete subject with existing schedules. Delete schedules first.';
                    $messageType = 'danger';
                } else {
                    $query = "DELETE FROM section_subjects WHERE id = :id";
                    $stmt = $conn->prepare($query);
                    $stmt->bindParam(':id', $section_subject_id);

                    if ($stmt->execute()) {
                        $message = 'Subject removed from section successfully!';
                        $messageType = 'success';
                    } else {
                        $message = 'Failed to remove subject.';
                        $messageType = 'danger';
                    }
                }
            } catch (PDOException $e) {
                $message = 'Error: ' . $e->getMessage();
                $messageType = 'danger';
            }
        }
    }

    // Delete section
    if ($action === 'delete_section') {
        $section_id = intval($_POST['section_id'] ?? 0);

        if ($section_id > 0) {
            try {
                $conn->beginTransaction();

                // Delete student enrollments for this section
                $deleteStudents = $conn->prepare("DELETE FROM student_sections WHERE section_id = :id");
                $deleteStudents->bindParam(':id', $section_id);
                $deleteStudents->execute();

                // Delete all section_subjects (subjects in this section)
                $deleteSubjects = $conn->prepare("DELETE FROM section_subjects WHERE section_id = :id");
                $deleteSubjects->bindParam(':id', $section_id);
                $deleteSubjects->execute();

                // Finally delete the section itself
                $deleteSection = $conn->prepare("DELETE FROM sections WHERE id = :id");
                $deleteSection->bindParam(':id', $section_id);
                $deleteSection->execute();

                $conn->commit();

                $message = 'Section and all related data deleted successfully!';
                $messageType = 'success';
            } catch (PDOException $e) {
                $conn->rollBack();
                $message = 'Error: ' . $e->getMessage();
                $messageType = 'danger';
            }
        }
    }

    // Update instructor for subject
    if ($action === 'update_instructor') {
        $section_subject_id = intval($_POST['section_subject_id'] ?? 0);
        $instructor_id = intval($_POST['instructor_id'] ?? 0) ?: null;

        if ($section_subject_id > 0) {
            try {
                $query = "UPDATE section_subjects SET instructor_id = :instructor_id WHERE id = :id";
                $stmt = $conn->prepare($query);
                $stmt->bindParam(':instructor_id', $instructor_id);
                $stmt->bindParam(':id', $section_subject_id);

                if ($stmt->execute()) {
                    $message = 'Instructor assigned successfully!';
                    $messageType = 'success';
                } else {
                    $message = 'Failed to assign instructor.';
                    $messageType = 'danger';
                }
            } catch (PDOException $e) {
                $message = 'Error: ' . $e->getMessage();
                $messageType = 'danger';
            }
        }
    }
}

// Get all sections with their subjects and program
$sectionsQuery = "SELECT s.id, s.section_name, s.year_level, s.semester, s.academic_year, s.is_block_section,
                        COUNT(ss.id) as subject_count,
                        GROUP_CONCAT(DISTINCT sb.program_code) as program_codes
                 FROM sections s
                 LEFT JOIN section_subjects ss ON s.id = ss.section_id
                 LEFT JOIN subjects sb ON ss.subject_id = sb.id
                 GROUP BY s.id, s.section_name, s.year_level, s.semester, s.academic_year, s.is_block_section
                 ORDER BY s.academic_year DESC, s.year_level, s.semester, s.section_name";
$sectionsResult = $conn->query($sectionsQuery);
$sections = $sectionsResult->fetchAll();

// Get all subjects and instructors for dropdowns
$subjects = getAll($conn, 'subjects');
$instructors = getAll($conn, 'instructors');
?>

<style>
    .section-card {
        background: white;
        border: 2px solid #16a34a;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .section-card:hover {
        box-shadow: 0 8px 20px rgba(22, 163, 74, 0.15);
        transform: translateY(-2px);
        transition: all 0.3s ease;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 2px solid #dcfce7;
    }

    .section-title {
        font-size: 18px;
        font-weight: 700;
        color: #14532d;
    }

    .section-badges {
        display: flex;
        gap: 8px;
    }

    .subject-list {
        margin-top: 15px;
        display: none;
        max-height: 500px;
        overflow-y: auto;
    }

    .subject-list.show {
        display: block;
    }

    .subject-toggle-btn {
        background-color: #e0f2fe;
        color: #0369a1;
        padding: 8px 12px;
        border-radius: 6px;
        font-weight: 600;
        border: 1px solid #0ea5e9;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .subject-toggle-btn:hover {
        background-color: #0ea5e9;
        color: white;
    }

    .subject-item {
        background: #f0fdf4;
        border-left: 4px solid #16a34a;
        padding: 12px;
        margin-bottom: 10px;
        border-radius: 6px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .subject-info {
        flex: 1;
    }

    .subject-name {
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 4px;
    }

    .subject-instructor {
        font-size: 13px;
        color: #6b7280;
    }

    .modal-content {
        background: white;
        border: none;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
    }

    .modal-header {
        background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
        color: white;
        border: none;
        border-radius: 12px 12px 0 0;
        padding: 20px;
    }

    .modal-title {
        font-weight: 700;
        letter-spacing: -0.4px;
    }

    .form-label {
        color: #1f2937;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-control, .form-select {
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        padding: 10px 12px;
        color: #1f2937;
        font-size: 14px;
    }

    .form-control:focus, .form-select:focus {
        border-color: #16a34a;
        box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.1);
    }

    .alert {
        border: none;
        border-radius: 8px;
        border-left: 4px solid;
        padding: 16px;
        margin-bottom: 20px;
    }

    .alert-success {
        background: #dcfce7;
        color: #14532d;
        border-left-color: #16a34a;
    }

    .alert-danger {
        background: #fee2e2;
        color: #7f1d1d;
        border-left-color: #dc2626;
    }

    .alert-warning {
        background: #fef3c7;
        color: #78350f;
        border-left-color: #f59e0b;
    }
</style>

<?php if (!empty($message)): ?>
    <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="mb-4 d-flex gap-2">
    <button type="button" class="btn" style="background-color: #16a34a; color: white; padding: 10px 20px; border-radius: 6px; font-weight: 600; border: none; cursor: pointer;" 
            data-bs-toggle="modal" data-bs-target="#addSectionModal">
        <i class="fas fa-plus me-2"></i>Add New Section
    </button>
</div>

<div class="mb-4">
    <input type="text" id="sectionSearch" class="form-control" placeholder="🔍 Search sections..." 
           style="border: 2px solid #16a34a; border-radius: 8px; padding: 10px 12px; font-size: 14px;">
</div>

<?php if (empty($sections)): ?>
    <div class="alert alert-info">
        <i class="fas fa-info-circle me-2"></i>No sections found. Create a section first!
    </div>
<?php else: ?>
    <?php foreach ($sections as $section): ?>
        <?php
        // Get subjects for this section
        $subjectsQuery = "SELECT ss.id, ss.instructor_id, ss.max_students, sub.subject_name, sub.subject_code, i.name as instructor_name
                         FROM section_subjects ss
                         JOIN subjects sub ON ss.subject_id = sub.id
                         LEFT JOIN instructors i ON ss.instructor_id = i.id
                         WHERE ss.section_id = :section_id
                         ORDER BY sub.subject_name";
        $subjectsStmt = $conn->prepare($subjectsQuery);
        $subjectsStmt->bindParam(':section_id', $section['id']);
        $subjectsStmt->execute();
        $sectionSubjects = $subjectsStmt->fetchAll();
        ?>
        <div class="section-card">
            <div class="section-header">
                <div>
                    <div class="section-title"><?php echo htmlspecialchars($section['section_name']); ?></div>
                    <div class="section-badges">
                        <span class="badge" style="background-color: #2563eb; color: white;">
                            <?php echo $section['program_codes'] ? htmlspecialchars($section['program_codes']) : 'No Program'; ?>
                        </span>
                        <span class="badge" style="background-color: #16a34a; color: white;">
                            Year <?php echo $section['year_level']; ?>
                        </span>
                        <span class="badge" style="background-color: #f59e0b; color: white;">
                            Sem <?php echo $section['semester']; ?>
                        </span>
                        <span class="badge" style="background-color: #3b82f6; color: white;">
                            <?php echo htmlspecialchars($section['academic_year']); ?>
                        </span>
                        <span class="badge" style="background-color: #6b7280; color: white;">
                            <?php echo $section['subject_count']; ?> Subject<?php echo $section['subject_count'] !== 1 ? 's' : ''; ?>
                        </span>
                        <span class="badge" style="background-color: <?php echo $section['is_block_section'] ? '#8b5cf6' : '#ec4899'; ?>; color: white;">
                            <?php echo $section['is_block_section'] ? '📚 Block Section' : '🎯 Irregular Section'; ?>
                        </span>
                    </div>
                </div>
                <div style="display: flex; gap: 8px;">
                    <button type="button" class="btn btn-sm" style="background-color: #16a34a; color: white; padding: 8px 12px; border-radius: 6px; font-weight: 600; border: none;" 
                            data-bs-toggle="modal" data-bs-target="#addSubjectModal<?php echo $section['id']; ?>">
                        <i class="fas fa-plus me-1"></i>Add Subject
                    </button>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="action" value="delete_section">
                        <input type="hidden" name="section_id" value="<?php echo $section['id']; ?>">
                        <button type="submit" class="btn btn-sm" style="background-color: #dc2626; color: white; padding: 8px 12px; border-radius: 6px; font-weight: 600; border: none; cursor: pointer;" 
                                onclick="return confirm('Delete this section? This cannot be undone.');">
                            <i class="fas fa-trash me-1"></i>Delete
                        </button>
                    </form>
                </div>
            </div>

            <?php if (empty($sectionSubjects)): ?>
                <p class="text-muted mb-0">No subjects assigned yet.</p>
            <?php else: ?>
                <button type="button" class="subject-toggle-btn" onclick="toggleSubjectList(this)">
                    <i class="fas fa-chevron-down me-1"></i>Show <?php echo count($sectionSubjects); ?> Subject<?php echo count($sectionSubjects) !== 1 ? 's' : ''; ?>
                </button>
                <div class="subject-list">
                    <?php foreach ($sectionSubjects as $subject): ?>
                        <div class="subject-item">
                            <div class="subject-info">
                                <div class="subject-name"><?php echo htmlspecialchars($subject['subject_name']); ?> (<?php echo htmlspecialchars($subject['subject_code']); ?>)</div>
                                <div class="subject-instructor">
                                    <i class="fas fa-user me-1"></i><?php echo $subject['instructor_name'] ?? 'No instructor assigned'; ?>
                                    • Max: <?php echo $subject['max_students']; ?> students
                                </div>
                            </div>
                            <div style="display: flex; gap: 8px;">
                                <button type="button" class="btn btn-sm" style="background-color: #dbeafe; color: #0369a1; padding: 6px 10px; border-radius: 6px; font-weight: 600; border: none; cursor: pointer;" 
                                        data-bs-toggle="modal" data-bs-target="#assignInstructorModal<?php echo $subject['id']; ?>">
                                    <i class="fas fa-edit me-1"></i>Assign Prof
                                </button>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="delete_subject">
                                    <input type="hidden" name="section_subject_id" value="<?php echo $subject['id']; ?>">
                                    <button type="submit" class="btn btn-sm" style="background-color: #fee2e2; color: #dc2626; padding: 6px 10px; border-radius: 6px; font-weight: 600; border: none; cursor: pointer;" 
                                            onclick="return confirm('Remove this subject?');">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Assign Instructor Modals -->
        <?php foreach ($sectionSubjects as $subject): ?>
            <div class="modal fade" id="assignInstructorModal<?php echo $subject['id']; ?>" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Assign Professor - <?php echo htmlspecialchars($subject['subject_code']); ?></h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <form method="POST">
                            <div class="modal-body">
                                <input type="hidden" name="action" value="update_instructor">
                                <input type="hidden" name="section_subject_id" value="<?php echo $subject['id']; ?>">

                                <div class="mb-3">
                                    <label class="form-label">Select Professor</label>
                                    <select name="instructor_id" class="form-select" required>
                                        <option value="" <?php echo empty($subject['instructor_id']) ? 'selected' : ''; ?>>-- No Instructor (Unassigned) --</option>
                                        <?php foreach ($instructors as $instr): ?>
                                            <option value="<?php echo $instr['id']; ?>" <?php echo $subject['instructor_id'] == $instr['id'] ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($instr['name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn" style="background-color: #16a34a; color: white; padding: 8px 16px; border-radius: 6px; font-weight: 600; border: none;">
                                    <i class="fas fa-check me-1"></i>Assign
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- Add Subjects to Section Modal (Bulk) -->
        <div class="modal fade" id="addSubjectModal<?php echo $section['id']; ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Subjects to <?php echo htmlspecialchars($section['section_name']); ?></h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="POST">
                        <div class="modal-body">
                            <input type="hidden" name="action" value="add_all_subjects">
                            <input type="hidden" name="section_id" value="<?php echo $section['id']; ?>">

                            <p class="text-muted small mb-3">Select a program, year level, and semester to add all subjects at once.</p>

                            <div class="mb-3">
                                <label class="form-label">Program</label>
                                <select name="program_code" class="form-select" required>
                                    <option value="">-- Select Program --</option>
                                    <option value="BSIT">BSIT - Bachelor of Science in Information Technology</option>
                                    <option value="CRIM">CRIM - Bachelor of Science in Criminology</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Year Level</label>
                                <select name="year_level" class="form-select" required>
                                    <option value="">-- Select Year Level --</option>
                                    <option value="1">1st Year</option>
                                    <option value="2">2nd Year</option>
                                    <option value="3">3rd Year</option>
                                    <option value="4">4th Year</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Semester</label>
                                <select name="semester" class="form-select" required>
                                    <option value="">-- Select Semester --</option>
                                    <option value="1">1st Semester</option>
                                    <option value="2">2nd Semester</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn" style="background-color: #16a34a; color: white; padding: 8px 16px; border-radius: 6px; font-weight: 600; border: none;">
                                <i class="fas fa-plus me-1"></i>Add All Subjects
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<!-- Add Section Modal -->
<div class="modal fade" id="addSectionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Section</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add_section">

                    <div class="mb-3">
                        <label class="form-label">Section Name</label>
                        <input type="text" name="section_name" class="form-control" placeholder="e.g., First Year A" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Year Level</label>
                        <select name="year_level" class="form-select" required>
                            <option value="">-- Select Year --</option>
                            <option value="1">1st Year</option>
                            <option value="2">2nd Year</option>
                            <option value="3">3rd Year</option>
                            <option value="4">4th Year</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Semester</label>
                        <select name="semester" class="form-select" required>
                            <option value="">-- Select Semester --</option>
                            <option value="1">1st Semester</option>
                            <option value="2">2nd Semester</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Academic Year</label>
                        <select name="academic_year" class="form-select" required>
                            <option value="">-- Select Year --</option>
                            <option value="2025-2026">2025-2026</option>
                            <option value="2024-2025">2024-2025</option>
                            <option value="2023-2024">2023-2024</option>
                            <option value="2022-2023">2022-2023</option>
                            <option value="2021-2022">2021-2022</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="is_block_section" class="form-check-input" id="isBlockSection" checked>
                            <label class="form-check-label" for="isBlockSection">
                                <strong>Block Section 📚</strong>
                                <small class="d-block text-muted mt-1">Fixed group with same subjects & schedule. Uncheck for Irregular section (flexible subject selection).</small>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn" style="background-color: #16a34a; color: white; padding: 8px 16px; border-radius: 6px; font-weight: 600; border: none;">
                        <i class="fas fa-save me-1"></i>Create Section
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Toggle subject list visibility
function toggleSubjectList(btn) {
    const subjectList = btn.nextElementSibling;
    const isOpen = subjectList.classList.contains('show');
    
    if (isOpen) {
        subjectList.classList.remove('show');
        btn.innerHTML = '<i class="fas fa-chevron-down me-1"></i>Show ' + subjectList.children.length + ' Subject' + (subjectList.children.length !== 1 ? 's' : '');
    } else {
        subjectList.classList.add('show');
        btn.innerHTML = '<i class="fas fa-chevron-up me-1"></i>Hide ' + subjectList.children.length + ' Subject' + (subjectList.children.length !== 1 ? 's' : '');
    }
}

// Search functionality
document.getElementById('sectionSearch').addEventListener('keyup', function() {
    const searchTerm = this.value.toLowerCase();
    const cards = document.querySelectorAll('.section-card');
    
    cards.forEach(card => {
        const text = card.textContent.toLowerCase();
        card.style.display = text.includes(searchTerm) ? 'block' : 'none';
    });
});
</script>
