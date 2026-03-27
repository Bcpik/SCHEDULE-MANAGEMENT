<?php
require_once 'config/db.php';
require_once 'config/modal_helpers.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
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
    if (isset($_POST['action'])) {
        $action_type = $_POST['action'];

        if ($action_type === 'add') {
            $section_name = sanitize($_POST['section_name'] ?? '');
            $year_level = intval($_POST['year_level'] ?? 0);
            $semester = intval($_POST['semester'] ?? 0);
            $subject_id = intval($_POST['subject_id'] ?? 0);
            $instructor_id = intval($_POST['instructor_id'] ?? 0) ?: null;
            $max_students = intval($_POST['max_students'] ?? 50);

            if (!empty($section_name) && $year_level > 0 && $semester > 0 && $subject_id > 0) {
                try {
                    // Check for duplicate FIRST
                    $checkQuery = "SELECT COUNT(*) as count FROM sections 
                                  WHERE section_name = :section_name AND subject_id = :subject_id";
                    $checkStmt = $conn->prepare($checkQuery);
                    $checkStmt->bindParam(':section_name', $section_name);
                    $checkStmt->bindParam(':subject_id', $subject_id);
                    $checkStmt->execute();
                    $checkResult = $checkStmt->fetch();
                    
                    if ($checkResult['count'] > 0) {
                        $message = 'This section name already exists for this subject.';
                        $messageType = 'danger';
                    } else {
                        $query = "INSERT INTO sections (section_name, year_level, semester, subject_id, instructor_id, max_students) 
                                 VALUES (:section_name, :year_level, :semester, :subject_id, :instructor_id, :max_students)";
                        $stmt = $conn->prepare($query);
                        $stmt->bindParam(':section_name', $section_name);
                        $stmt->bindParam(':year_level', $year_level);
                        $stmt->bindParam(':semester', $semester);
                        $stmt->bindParam(':subject_id', $subject_id);
                        $stmt->bindParam(':instructor_id', $instructor_id);
                        $stmt->bindParam(':max_students', $max_students);

                        if ($stmt->execute()) {
                            $message = 'Section created successfully!';
                            $messageType = 'success';
                            echo '<script>
                                setTimeout(function() {
                                    window.location.href = "index.php?module=sections&t=" + Date.now();
                                }, 1500);
                            </script>';
                        } else {
                            $message = 'Failed to create section.';
                            $messageType = 'danger';
                        }
                    }
                } catch (PDOException $e) {
                    $message = 'Database error: ' . $e->getMessage();
                    $messageType = 'danger';
                }
            } else {
                $message = 'Please fill in all required fields.';
                $messageType = 'warning';
            }
        }

        if ($action_type === 'edit') {
            $section_id = intval($_POST['section_id'] ?? 0);
            $section_name = sanitize($_POST['section_name'] ?? '');
            $year_level = intval($_POST['year_level'] ?? 0);
            $semester = intval($_POST['semester'] ?? 0);
            $subject_id = intval($_POST['subject_id'] ?? 0);
            $instructor_id = intval($_POST['instructor_id'] ?? 0) ?: null;
            $max_students = intval($_POST['max_students'] ?? 50);

            if ($section_id > 0 && !empty($section_name) && $year_level > 0 && $semester > 0 && $subject_id > 0) {
                try {
                    $query = "UPDATE sections SET section_name = :section_name, year_level = :year_level, semester = :semester,
                             subject_id = :subject_id, instructor_id = :instructor_id, max_students = :max_students 
                             WHERE id = :id";
                    $stmt = $conn->prepare($query);
                    $stmt->bindParam(':id', $section_id);
                    $stmt->bindParam(':section_name', $section_name);
                    $stmt->bindParam(':year_level', $year_level);
                    $stmt->bindParam(':semester', $semester);
                    $stmt->bindParam(':subject_id', $subject_id);
                    $stmt->bindParam(':instructor_id', $instructor_id);
                    $stmt->bindParam(':max_students', $max_students);

                    if ($stmt->execute()) {
                        $message = 'Section updated successfully!';
                        $messageType = 'success';
                    } else {
                        $message = 'Failed to update section.';
                        $messageType = 'danger';
                    }
                } catch (PDOException $e) {
                    $message = 'Database error: ' . $e->getMessage();
                    $messageType = 'danger';
                }
            } else {
                $message = 'Please fill in all required fields.';
                $messageType = 'warning';
            }
        }

        if ($action_type === 'delete') {
            $section_id = intval($_POST['section_id'] ?? 0);

            if ($section_id > 0) {
                try {
                    $check = $conn->prepare("SELECT COUNT(*) as count FROM schedules WHERE section_id = :id");
                    $check->bindParam(':id', $section_id);
                    $check->execute();
                    $hasSchedules = $check->fetch()['count'] > 0;

                    if ($hasSchedules) {
                        $message = 'Cannot delete section with existing schedules. Delete schedules first.';
                        $messageType = 'danger';
                    } else {
                        if (deleteById($conn, 'sections', $section_id)) {
                            $message = 'Section deleted successfully!';
                            $messageType = 'success';
                        } else {
                            $message = 'Failed to delete section.';
                            $messageType = 'danger';
                        }
                    }
                } catch (PDOException $e) {
                    $message = 'Database error: ' . $e->getMessage();
                    $messageType = 'danger';
                }
            }
        }
    }

$query = "SELECT s.*, sub.subject_name, sub.category, i.name as instructor_name 
         FROM sections s 
         LEFT JOIN subjects sub ON s.subject_id = sub.id 
         LEFT JOIN instructors i ON s.instructor_id = i.id 
         ORDER BY s.created_at DESC";
$result = $conn->query($query);
$sections = $result->fetchAll();

$instructors = getAll($conn, 'instructors');

$subjects = getAll($conn, 'subjects');
?>


<?php if (!empty($message)): ?>
    <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="mb-4">
    <button type="button" style="background-color: #16a34a; color: white; padding: 8px 16px; border-radius: 6px; font-weight: 600; border: none; cursor: pointer;" 
            id="addNewSectionBtn" onclick="openAddSectionModal()">
        <i class="fas fa-plus me-2"></i>Add New Section
    </button>
</div>

<!-- Search Box -->
<div class="mb-4">
    <input type="text" id="sectionSearch" class="form-control" placeholder="🔍 Search by Name, Code, Instructor, or Year..." 
           style="border: 2px solid #16a34a; border-radius: 8px; padding: 10px 12px; font-size: 14px;">
</div>

<div class="enrollment-card" style="background: white; border: 3px solid #16a34a; border-radius: 16px; padding: 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">
    <div>
        <div class="table-responsive">
            <table id="sectionsTable" class="table table-hover mb-0" style="border: 2px solid #16a34a; border-radius: 8px; overflow: hidden;">
                <thead style="background: #dcfce7;">
                    <tr>
                        <th style="color: #14532d; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; padding: 16px;">Section Name</th>
                        <th style="color: #14532d; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; padding: 16px;">Year</th>
                        <th style="color: #14532d; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; padding: 16px;">Semester</th>
                        <th style="color: #14532d; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; padding: 16px;">Subject</th>
                        <th style="color: #14532d; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; padding: 16px;">Category</th>
                        <th style="color: #14532d; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; padding: 16px;">Instructor</th>
                        <th style="color: #14532d; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; padding: 16px;">Max Students</th>
                        <th style="color: #14532d; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; padding: 16px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (empty($sections)) {
                        echo '<tr><td colspan="8" class="text-center text-muted py-4">No sections found</td></tr>';
                    } else {
                        foreach ($sections as $section) {
                            echo '<tr>';
                            echo '<td>' . htmlspecialchars($section['section_name']) . '</td>';
                            echo '<td><span class="badge" style="background-color: var(--accent-green);">Year ' . $section['year_level'] . '</span></td>';
                            echo '<td><span class="badge" style="background-color: #3b82f6; color: white;">Sem ' . $section['semester'] . '</span></td>';
                            echo '<td>' . htmlspecialchars($section['subject_name'] ?? 'N/A') . '</td>';
                            
                            $categoryBgColor = '';
                            $categoryText = $section['category'] ?? 'N/A';
                            switch($categoryText) {
                                case 'Core': $categoryBgColor = '#4a8b6f'; break;
                                case 'Elective': $categoryBgColor = '#6fa87a'; break;
                                case 'General Education (GE)': 
                                case 'GE': $categoryBgColor = '#9cb3a8'; break;
                                case 'Major': $categoryBgColor = '#4a8b6f'; break;
                                case 'Minor': $categoryBgColor = '#9cb3a8'; break;
                                case 'Laboratory': $categoryBgColor = '#8b7355'; break;
                                default: $categoryBgColor = '#ccc';
                            }
                            echo '<td><span class="badge" style="background-color: ' . $categoryBgColor . '; color: white;">' . htmlspecialchars($categoryText) . '</span></td>';
                            
                            echo '<td>' . htmlspecialchars($section['instructor_name'] ?? 'Unassigned') . '</td>';
                            echo '<td><span class="badge bg-info">' . $section['max_students'] . '</span></td>';
                                                        echo '<td>';
                                                        echo '<div style="display: flex; gap: 8px; align-items: center;">';
                                                        echo '<button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editSectionModal" onclick="editSection(' . $section['id'] . ')"><i class="fas fa-edit"></i>Edit</button>';
                                                        echo '<form method="POST" id="deleteForm_' . $section['id'] . '" style="display:inline;" onsubmit="return confirmDelete(event)">';
                                                        echo '<input type="hidden" name="action" value="delete">';
                                                        echo '<input type="hidden" name="section_id" value="' . $section['id'] . '">';
                                                        echo '<button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i>Delete</button>';
                                                        echo '</form>';
                                                        echo '</div>';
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

<div class="modal fade" id="addSectionModal" tabindex="-1" aria-labelledby="addSectionLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color: var(--primary-green); color: white;">
                <h5 class="modal-title" id="addSectionLabel">Add New Section</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">

                    <div class="mb-3">
                        <label for="year_level" class="form-label">Year Level <span class="text-danger">*</span></label>
                        <select class="form-select" id="year_level" name="year_level" required onchange="updateSectionNameSuggestion(); filterSubjects()">
                            <option value="">-- Select Year Level --</option>
                            <option value="1">1st Year</option>
                            <option value="2">2nd Year</option>
                            <option value="3">3rd Year</option>
                            <option value="4">4th Year</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="semester" class="form-label">Semester <span class="text-danger">*</span></label>
                        <select class="form-select" id="semester" name="semester" required onchange="filterSubjects()">
                            <option value="">-- Select Semester --</option>
                            <option value="1">1st Semester</option>
                            <option value="2">2nd Semester</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="section_name" class="form-label">Section Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="section_name" name="section_name" 
                               placeholder="e.g., 1A, 1B, 1C..." required>
                        <small class="form-text text-muted mt-2" id="sectionNameHint"></small>
                    </div>

                    <div class="mb-3">
                        <label for="subject_id" class="form-label">Subject <span class="text-danger">*</span></label>
                        <select class="form-select" id="subject_id" name="subject_id" required>
                            <option value="">-- Select Subject (Choose Year & Semester First) --</option>
                            <?php foreach ($subjects as $subject): ?>
                                <option value="<?php echo $subject['id']; ?>" 
                                        data-year="<?php echo $subject['year_level']; ?>"
                                        data-semester="<?php echo $subject['semester']; ?>"
                                        data-category="<?php echo htmlspecialchars($subject['category']); ?>"
                                        style="display: none;">
                                    <?php echo htmlspecialchars($subject['subject_code']) . ' - ' . htmlspecialchars($subject['subject_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="category" class="form-label">Category</label>
                        <input type="text" class="form-control" id="category" name="category" readonly style="background-color: #f5f5f5;">
                    </div>

                    <div class="mb-3">
                        <label for="instructor_id" class="form-label">Instructor (Optional)</label>
                        <select class="form-select" id="instructor_id" name="instructor_id">
                            <option value="">-- Select Instructor --</option>
                            <?php foreach ($instructors as $instructor): ?>
                                <option value="<?php echo $instructor['id']; ?>">
                                    <?php echo htmlspecialchars($instructor['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="max_students" class="form-label">Max Students</label>
                        <input type="number" class="form-control" id="max_students" name="max_students" 
                               value="50" min="1" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn" style="background-color: #16a34a; color: white;">
                        <i class="fas fa-save me-1"></i>Add Section
                    </button>
                </div>
            </form>
                        <input type="number" class="form-control" id="max_students" name="max_students" 
                               value="50" min="1" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn" style="background-color: #16a34a; color: white;">
                        <i class="fas fa-save me-1"></i>Add Section
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editSectionModal" tabindex="-1" aria-labelledby="editSectionLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color: var(--primary-green); color: white;">
                <h5 class="modal-title" id="editSectionLabel">Edit Section</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" id="edit_section_id" name="section_id">

                    <div class="mb-3">
                        <label for="edit_section_name" class="form-label">Section Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_section_name" name="section_name" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_year_level" class="form-label">Year Level <span class="text-danger">*</span></label>
                        <select class="form-select" id="edit_year_level" name="year_level" required onchange="filterEditSubjects()">
                            <option value="1">1st Year</option>
                            <option value="2">2nd Year</option>
                            <option value="3">3rd Year</option>
                            <option value="4">4th Year</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="edit_semester" class="form-label">Semester <span class="text-danger">*</span></label>
                        <select class="form-select" id="edit_semester" name="semester" required onchange="filterEditSubjects()">
                            <option value="1">1st Semester</option>
                            <option value="2">2nd Semester</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="edit_subject_id" class="form-label">Subject <span class="text-danger">*</span></label>
                        <select class="form-select" id="edit_subject_id" name="subject_id" required>
                            <?php foreach ($subjects as $subject): ?>
                                <option value="<?php echo $subject['id']; ?>" 
                                        data-year="<?php echo $subject['year_level']; ?>"
                                        data-semester="<?php echo $subject['semester']; ?>"
                                        data-category="<?php echo htmlspecialchars($subject['category']); ?>">
                                    <?php echo htmlspecialchars($subject['subject_code']) . ' - ' . htmlspecialchars($subject['subject_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="edit_category" class="form-label">Category</label>
                        <input type="text" class="form-control" id="edit_category" name="category" readonly style="background-color: #f5f5f5;">
                    </div>

                    <div class="mb-3">
                        <label for="edit_instructor_id" class="form-label">Instructor (Optional)</label>
                        <select class="form-select" id="edit_instructor_id" name="instructor_id">
                            <option value="">-- Select Instructor --</option>
                            <?php foreach ($instructors as $instructor): ?>
                                <option value="<?php echo $instructor['id']; ?>">
                                    <?php echo htmlspecialchars($instructor['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="edit_max_students" class="form-label">Max Students</label>
                        <input type="number" class="form-control" id="edit_max_students" name="max_students" min="1" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn" style="background-color: #16a34a; color: white;">
                        <i class="fas fa-save me-1"></i>Update Section
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editSection(sectionId) {
    document.getElementById('edit_section_id').value = sectionId;
    fetch('modules/get_section.php?id=' + sectionId)
        .then(response => response.json())
        .then(data => {
            document.getElementById('edit_section_name').value = data.section_name;
            document.getElementById('edit_year_level').value = data.year_level;
            document.getElementById('edit_semester').value = data.semester;
            document.getElementById('edit_subject_id').value = data.subject_id;
            document.getElementById('edit_instructor_id').value = data.instructor_id || '';
            document.getElementById('edit_max_students').value = data.max_students;
            updateCategoryField('edit_subject_id', 'edit_category');
            filterEditSubjects();
        })
        .catch(error => console.error('Error:', error));
}

function updateCategoryField(selectId, categoryId) {
    const selectElem = document.getElementById(selectId);
    const categoryElem = document.getElementById(categoryId);
    const selectedOption = selectElem.options[selectElem.selectedIndex];
    const category = selectedOption.getAttribute('data-category') || '';
    categoryElem.value = category;
}

function filterSubjects() {
    const yearLevel = document.getElementById('year_level')?.value;
    const semester = document.getElementById('semester')?.value;
    const subjectSelect = document.getElementById('subject_id');
    
    if (!subjectSelect) return;
    
    const options = subjectSelect.querySelectorAll('option');
    let visibleCount = 0;
    
    options.forEach(option => {
        const optionYear = option.getAttribute('data-year');
        const optionSemester = option.getAttribute('data-semester');
        
        if (!option.value) {
            option.style.display = 'block'; // Always show placeholder
            return;
        }
        
        if (yearLevel && semester && optionYear == yearLevel && optionSemester == semester) {
            option.style.display = 'block';
            visibleCount++;
        } else {
            option.style.display = 'none';
        }
    });
    
    // Reset subject select
    subjectSelect.value = '';
    updateCategoryField('subject_id', 'category');
    
    if (visibleCount === 0 && yearLevel && semester) {
        const placeholderOption = subjectSelect.querySelector('option[value=""]');
        if (placeholderOption) {
            placeholderOption.textContent = '-- No subjects for this year/semester --';
        }
    }
}

function filterEditSubjects() {
    const yearLevel = document.getElementById('edit_year_level')?.value;
    const semester = document.getElementById('edit_semester')?.value;
    const subjectSelect = document.getElementById('edit_subject_id');
    
    if (!subjectSelect) return;
    
    const options = subjectSelect.querySelectorAll('option');
    
    options.forEach(option => {
        const optionYear = option.getAttribute('data-year');
        const optionSemester = option.getAttribute('data-semester');
        
        if (yearLevel && semester && optionYear == yearLevel && optionSemester == semester) {
            option.style.display = 'block';
        } else {
            option.style.display = 'none';
        }
    });
    
    // Reset subject select
    subjectSelect.value = '';
    updateCategoryField('edit_subject_id', 'edit_category');
}

// Update section name suggestion based on year level
function updateSectionNameSuggestion() {
    const yearLevel = document.getElementById('year_level')?.value;
    const hint = document.getElementById('sectionNameHint');
    const sectionNameInput = document.getElementById('section_name');
    
    if (!yearLevel || !hint || !sectionNameInput) return;
    
    const yearText = ['', '1st', '2nd', '3rd', '4th'][yearLevel];
    const suggestions = ['A', 'B', 'C', 'D'].map(letter => yearLevel + letter).join(', ');
    hint.textContent = `💡 Suggested format: ${suggestions}`;
    sectionNameInput.placeholder = `e.g., ${yearLevel}A, ${yearLevel}B, ${yearLevel}C...`;
}

document.addEventListener('DOMContentLoaded', function() {
    const subjectSelect = document.getElementById('subject_id');
    const editSubjectSelect = document.getElementById('edit_subject_id');
    
    if (subjectSelect) {
        subjectSelect.addEventListener('change', function() {
            updateCategoryField('subject_id', 'category');
        });
    }
    
    if (editSubjectSelect) {
        editSubjectSelect.addEventListener('change', function() {
            updateCategoryField('edit_subject_id', 'edit_category');
        });
    }
    
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    if (confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener('click', function() {
            if (window.formToDelete) {
                window.formToDelete.submit();
            }
        });
    }
});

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

function openAddSectionModal() {
    const modal = new bootstrap.Modal(document.getElementById('addSectionModal'));
    modal.show();
}



// Search/Filter Functionality
function filterSectionsTable() {
    const searchInput = document.getElementById('sectionSearch');
    const searchTerm = searchInput.value.toLowerCase().trim();
    const tableRows = document.querySelectorAll('#sectionsTable tbody tr');
    
    tableRows.forEach(row => {
        const name = row.cells[0]?.textContent || '';
        const subject = row.cells[3]?.textContent || '';
        const instructor = row.cells[5]?.textContent || '';
        const year = row.cells[1]?.textContent || '';
        
        const text = (name + ' ' + subject + ' ' + instructor + ' ' + year).toLowerCase();
        
        if (text.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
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
    
    // Add search event listener
    const sectionSearch = document.getElementById('sectionSearch');
    if (sectionSearch) {
        sectionSearch.addEventListener('keyup', filterSectionsTable);
        sectionSearch.addEventListener('change', filterSectionsTable);
    }
});</script>

<?php echo getConfirmDeleteModal('section_id', 'Section'); ?>