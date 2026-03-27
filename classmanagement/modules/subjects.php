<?php
require_once 'config/db.php';
require_once 'config/modal_helpers.php';

/**
 * Subjects Module - Subject Management
 * Class Scheduling & Section Management Sub-system
 */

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

// Handle CRUD Operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action_type = $_POST['action'];

        if ($action_type === 'add') {
            // Year/Semester configuration only - no subject creation
            // This is just a placeholder for future functionality
        }

        if ($action_type === 'edit') {
            // Edit Subject
            $subject_id = intval($_POST['subject_id'] ?? 0);
            $subject_code = sanitize($_POST['subject_code'] ?? '');
            $subject_name = sanitize($_POST['subject_name'] ?? '');
            $units = floatval($_POST['units'] ?? 0);
            $category = sanitize($_POST['category'] ?? '');
            $description = sanitize($_POST['description'] ?? '');

            if ($subject_id > 0 && !empty($subject_code) && !empty($subject_name) && $units > 0) {
                try {
                    $query = "UPDATE subjects SET subject_code = :subject_code, subject_name = :subject_name, 
                             units = :units, category = :category, description = :description 
                             WHERE id = :id";
                    $stmt = $conn->prepare($query);
                    $stmt->bindParam(':id', $subject_id);
                    $stmt->bindParam(':subject_code', $subject_code);
                    $stmt->bindParam(':subject_name', $subject_name);
                    $stmt->bindParam(':units', $units);
                    $stmt->bindParam(':category', $category);
                    $stmt->bindParam(':description', $description);

                    if ($stmt->execute()) {
                        $message = 'Subject updated successfully!';
                        $messageType = 'success';
                        echo '<script>setTimeout(function() { location.reload(); }, 1500);</script>';
                    } else {
                        $message = 'Failed to update subject.';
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
            // Delete Subject
            $subject_id = intval($_POST['subject_id'] ?? 0);

            if ($subject_id > 0) {
                try {
                    // Check if subject is used in section_subjects
                    $check = $conn->prepare("SELECT COUNT(*) as count FROM section_subjects WHERE subject_id = :id");
                    $check->bindParam(':id', $subject_id);
                    $check->execute();
                    $hasSections = $check->fetch()['count'] > 0;

                    if ($hasSections) {
                        $message = 'Cannot delete subject with existing section assignments. Remove from sections first.';
                        $messageType = 'danger';
                    } else {
                        if (deleteById($conn, 'subjects', $subject_id)) {
                            $message = 'Subject deleted successfully!';
                            $messageType = 'success';
                            // Show success message but DON'T auto-reload
                        } else {
                            $message = 'Failed to delete subject.';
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
}

// Get all subjects with section details (through section_subjects)
$query = "SELECT s.id, s.subject_code, s.subject_name, s.units, s.year_level, s.semester, s.category, s.program_code,
                 GROUP_CONCAT(CONCAT(sec.section_name, ' - Y', sec.year_level) SEPARATOR ' | ') as section_list,
                 COUNT(ss.id) as section_count 
         FROM subjects s 
         LEFT JOIN section_subjects ss ON s.id = ss.subject_id 
         LEFT JOIN sections sec ON ss.section_id = sec.id
         GROUP BY s.id 
         ORDER BY s.subject_code ASC";
$result = $conn->query($query);
$subjects = $result->fetchAll();
?>

<!-- Alert Messages -->
<?php if (!empty($message)): ?>
    <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
        <?php echo $message; ?>
        <?php if ($messageType === 'success'): ?>
            <button type="button" class="btn btn-sm btn-outline-success ms-2" onclick="location.reload()">
                <i class="fas fa-sync me-1"></i>Refresh
            </button>
        <?php endif; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Add Subject Button -->
<div class="mb-4">
    <button type="button" style="background-color: #16a34a; color: white; padding: 8px 16px; border-radius: 6px; font-weight: 600; border: none; cursor: pointer;" 
            data-bs-toggle="modal" data-bs-target="#addSubjectModal">
        <i class="fas fa-plus me-2"></i>Manage Subject
    </button>
</div>

<!-- Search Box -->
<div class="mb-4">
    <input type="text" id="subjectSearch" class="form-control" placeholder="🔍 Search by Code, Name, Category, or Year..." 
           style="border: 2px solid #16a34a; border-radius: 8px; padding: 10px 12px; font-size: 14px;">
</div>

<!-- Subjects Table -->
<div class="enrollment-card" style="background: white; border: 3px solid #16a34a; border-radius: 16px; padding: 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">
    <div>
        <div class="table-responsive">
            <table class="table table-hover mb-0" style="border: 2px solid #16a34a; border-radius: 8px; overflow: hidden;">
                <thead style="background: #dcfce7;">
                    <tr>
                        <th style="color: #14532d; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; padding: 16px;">Subject Code</th>
                        <th style="color: #14532d; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; padding: 16px;">Subject Name</th>
                        <th style="color: #14532d; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; padding: 16px;">Credits</th>
                        <th style="color: #14532d; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; padding: 16px;">Year</th>
                        <th style="color: #14532d; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; padding: 16px;">Semester</th>
                        <th style="color: #14532d; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; padding: 16px;">Category</th>
                        <th style="color: #14532d; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; padding: 16px;">Sections</th>
                        <th style="color: #14532d; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; padding: 16px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (empty($subjects)) {
                        echo '<tr><td colspan="8" class="text-center text-muted py-4">No subjects found</td></tr>';
                    } else {
                        foreach ($subjects as $subject) {
                            echo '<tr>';
                            echo '<td><strong>' . htmlspecialchars($subject['subject_code']) . '</strong></td>';
                            echo '<td>' . htmlspecialchars($subject['subject_name']) . '</td>';
                            echo '<td><span class="badge bg-info">' . $subject['units'] . '</span></td>';
                            echo '<td><span class="badge" style="background-color: var(--accent-green);">Year ' . $subject['year_level'] . '</span></td>';
                            echo '<td><span class="badge" style="background-color: #3b82f6; color: white;">Sem ' . $subject['semester'] . '</span></td>';
                            echo '<td><span class="badge" style="background-color: var(--accent-green);">' . $subject['category'] . '</span></td>';
                            echo '<td>';
                            if (!empty($subject['section_list'])) {
                                $sections = explode(' | ', $subject['section_list']);
                                foreach ($sections as $section) {
                                    echo '<div style="margin-bottom: 4px;"><span class="badge" style="background-color: #f59e0b; color: white; font-size: 11px; padding: 4px 8px;">' . htmlspecialchars($section) . '</span></div>';
                                }
                            } else {
                                echo '<span class="text-muted">None</span>';
                            }
                            echo '</td>';
                            echo '<td>';
                            echo '<button type="button" class="btn btn-sm btn-warning me-2" data-bs-toggle="modal" 
                                   data-bs-target="#editSubjectModal" onclick="editSubject(' . $subject['id'] . ')">
                                   <i class="fas fa-edit"></i>Edit
                                 </button>';
                            echo '<form method="POST" id="deleteForm_' . $subject['id'] . '" style="display:inline;" onsubmit="return confirmDelete(event)">';
                            echo '<input type="hidden" name="action" value="delete">';
                            echo '<input type="hidden" name="subject_id" value="' . $subject['id'] . '">';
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




<!-- Add Subject Modal -->
<div class="modal fade" id="addSubjectModal" tabindex="-1" aria-labelledby="addSubjectLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color: var(--primary-green); color: white;">
                <h5 class="modal-title" id="addSubjectLabel">Subject Configuration</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" id="addSubjectForm">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">

                    <div class="mb-3">
                        <label for="year_level" class="form-label">Year Level <span class="text-danger">*</span></label>
                        <select class="form-select" id="year_level" name="year_level" required>
                            <option value="">-- Select Year Level --</option>
                            <option value="1">1st Year</option>
                            <option value="2">2nd Year</option>
                            <option value="3">3rd Year</option>
                            <option value="4">4th Year</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="semester" class="form-label">Semester <span class="text-danger">*</span></label>
                        <select class="form-select" id="semester" name="semester" required>
                            <option value="">-- Select Semester --</option>
                            <option value="1">1st Semester</option>
                            <option value="2">2nd Semester</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="course" class="form-label">Course/Program <span class="text-danger">*</span></label>
                        <select class="form-select" id="course" name="course" required>
                            <option value="">-- Select Course --</option>
                            <option value="BSIT">BSIT (Bachelor of Science in Information Technology)</option>
                            <option value="CRIM">CRIM (Bachelor of Science in Criminology)</option>
                        </select>
                    </div>

                    <div id="noSubjectsWarning" class="alert alert-warning" style="display: none; margin-bottom: 0;">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>No subjects available</strong> for the selected course, year level, and semester combination.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn" style="background-color: #16a34a; color: white;">
                        <i class="fas fa-save me-1"></i>Confirm
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Subject Modal -->
<div class="modal fade" id="editSubjectModal" tabindex="-1" aria-labelledby="editSubjectLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color: var(--primary-green); color: white;">
                <h5 class="modal-title" id="editSubjectLabel">Edit Subject</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" id="editSubjectForm" onsubmit="return validateEditSubjectForm()">
                <div class="modal-body">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" id="edit_subject_id" name="subject_id">

                    <div class="mb-3">
                        <label for="edit_subject_code" class="form-label">Subject Code <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_subject_code" name="subject_code" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_subject_name" class="form-label">Subject Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_subject_name" name="subject_name" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_units" class="form-label">Units <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="edit_units" name="units" 
                               step="0.5" min="0.5" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_year_level" class="form-label">Year Level <span class="text-danger">*</span></label>
                        <select class="form-select" id="edit_year_level" name="year_level" required>
                            <option value="1">1st Year</option>
                            <option value="2">2nd Year</option>
                            <option value="3">3rd Year</option>
                            <option value="4">4th Year</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="edit_semester" class="form-label">Semester <span class="text-danger">*</span></label>
                        <select class="form-select" id="edit_semester" name="semester" required>
                            <option value="1">1st Semester</option>
                            <option value="2">2nd Semester</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="edit_category" class="form-label">Category <span class="text-danger">*</span></label>
                        <select class="form-select" id="edit_category" name="category" required>
                            <option value="Core">Core</option>
                            <option value="Elective">Elective</option>
                            <option value="GE">General Education (GE)</option>
                            <option value="Major">Major</option>
                            <option value="Minor">Minor</option>
                            <option value="Laboratory">Laboratory</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="edit_course" class="form-label">Course/Program <span class="text-danger">*</span></label>
                        <select class="form-select" id="edit_course" name="course" required>
                            <option value="">-- Select Course --</option>
                            <option value="BSIT">BSIT (Bachelor of Science in Information Technology)</option>
                            <option value="CRIM">CRIM (Bachelor of Science in Criminology)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="edit_description" class="form-label">Description</label>
                        <textarea class="form-control" id="edit_description" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn" style="background-color: #16a34a; color: white;">
                        <i class="fas fa-save me-1"></i>Update Subject
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editSubject(subjectId) {
    fetch('modules/get_subject.php?id=' + subjectId)
        .then(response => response.json())
        .then(data => {
            document.getElementById('edit_subject_id').value = data.id;
            document.getElementById('edit_subject_code').value = data.subject_code;
            document.getElementById('edit_subject_name').value = data.subject_name;
            document.getElementById('edit_units').value = data.units;
            document.getElementById('edit_year_level').value = data.year_level;
            document.getElementById('edit_semester').value = data.semester;
            document.getElementById('edit_category').value = data.category;
            document.getElementById('edit_course').value = data.course || '';
            document.getElementById('edit_description').value = data.description || '';
        })
        .catch(error => console.error('Error:', error));
}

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

function openAddSubjectModal() {
    const modal = new bootstrap.Modal(document.getElementById('addSubjectModal'));
    modal.show();
}

function validateEditSubjectForm() {
    const category = document.getElementById('edit_category').value;
    if (!category || category === '') {
        alert('Please select a Category!');
        return false;
    }
    return true;
}

function checkAvailableSubjects() {
    const yearLevel = document.getElementById('year_level')?.value;
    const semester = document.getElementById('semester')?.value;
    const course = document.getElementById('course')?.value;
    const warningDiv = document.getElementById('noSubjectsWarning');

    // If warningDiv doesn't exist, exit
    if (!warningDiv) {
        return;
    }

    // If all fields are selected, fetch to check if subjects exist
    if (yearLevel && semester && course) {
        fetch(`modules/check_available_subjects.php?year_level=${yearLevel}&semester=${semester}&course=${course}`)
            .then(response => response.json())
            .then(data => {
                if (data.count === 0) {
                    warningDiv.style.display = 'block';
                } else {
                    warningDiv.style.display = 'none';
                }
            })
            .catch(error => {
                console.error('Error checking subjects:', error);
                warningDiv.style.display = 'none';
            });
    } else {
        warningDiv.style.display = 'none';
    }
}

// Search/Filter Functionality
function filterSubjectsTable() {
    const searchInput = document.getElementById('subjectSearch');
    const searchTerm = searchInput.value.toLowerCase().trim();
    const tableRows = document.querySelectorAll('#subjectsTable tbody tr');
    
    tableRows.forEach(row => {
        const code = row.cells[0]?.textContent || '';
        const name = row.cells[1]?.textContent || '';
        const category = row.cells[5]?.textContent || '';
        const year = row.cells[3]?.textContent || '';
        
        const text = (code + ' ' + name + ' ' + category + ' ' + year).toLowerCase();
        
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
    const subjectSearch = document.getElementById('subjectSearch');
    if (subjectSearch) {
        subjectSearch.addEventListener('keyup', filterSubjectsTable);
        subjectSearch.addEventListener('change', filterSubjectsTable);
    }

    // Add listeners for subject availability check
    const yearLevelSelect = document.getElementById('year_level');
    const semesterSelect = document.getElementById('semester');
    const courseSelect = document.getElementById('course');

    if (yearLevelSelect) yearLevelSelect.addEventListener('change', checkAvailableSubjects);
    if (semesterSelect) semesterSelect.addEventListener('change', checkAvailableSubjects);
    if (courseSelect) courseSelect.addEventListener('change', checkAvailableSubjects);
});
</script>

<?php echo getConfirmDeleteModal('subject_id', 'Subject'); ?>
