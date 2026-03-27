<?php
require_once 'config/db.php';
require_once 'config/modal_helpers.php';

/**
 * Instructors Module - Teacher Load Management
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
            // Add New Instructor
            $name = sanitize($_POST['name'] ?? '');
            $email = sanitize($_POST['email'] ?? '');
            $phone = sanitize($_POST['phone'] ?? '');
            $max_load_hours = floatval($_POST['max_load_hours'] ?? 12);
            $department = sanitize($_POST['department'] ?? '');

            if (!empty($name) && (!empty($email) && validateEmail($email))) {
                try {
                    $query = "INSERT INTO instructors (name, email, phone, max_load_hours, department) 
                             VALUES (:name, :email, :phone, :max_load_hours, :department)";
                    $stmt = $conn->prepare($query);
                    $stmt->bindParam(':name', $name);
                    $stmt->bindParam(':email', $email);
                    $stmt->bindParam(':phone', $phone);
                    $stmt->bindParam(':max_load_hours', $max_load_hours);
                    $stmt->bindParam(':department', $department);

                    if ($stmt->execute()) {
                        $message = 'Instructor added successfully!';
                        $messageType = 'success';
                        echo '<script>setTimeout(function() { window.location.href = "index.php?module=instructors&t=" + Date.now(); }, 1500);</script>';
                    } else {
                        $message = 'Failed to add instructor.';
                        $messageType = 'danger';
                    }
                } catch (PDOException $e) {
                    if (strpos($e->getMessage(), 'Duplicate') !== false) {
                        $message = 'This email already exists.';
                    } else {
                        $message = 'Database error: ' . $e->getMessage();
                    }
                    $messageType = 'danger';
                }
            } else {
                $message = 'Please fill in all required fields with valid email.';
                $messageType = 'warning';
            }
        }

        if ($action_type === 'edit') {
            // Edit Instructor
            $instructor_id = intval($_POST['instructor_id'] ?? 0);
            $name = sanitize($_POST['name'] ?? '');
            $email = sanitize($_POST['email'] ?? '');
            $phone = sanitize($_POST['phone'] ?? '');
            $max_load_hours = floatval($_POST['max_load_hours'] ?? 12);
            $department = sanitize($_POST['department'] ?? '');

            if ($instructor_id > 0 && !empty($name)) {
                try {
                    $query = "UPDATE instructors SET name = :name, email = :email, phone = :phone, 
                             max_load_hours = :max_load_hours, department = :department 
                             WHERE id = :id";
                    $stmt = $conn->prepare($query);
                    $stmt->bindParam(':id', $instructor_id);
                    $stmt->bindParam(':name', $name);
                    $stmt->bindParam(':email', $email);
                    $stmt->bindParam(':phone', $phone);
                    $stmt->bindParam(':max_load_hours', $max_load_hours);
                    $stmt->bindParam(':department', $department);

                    if ($stmt->execute()) {
                        $message = 'Instructor updated successfully!';
                        $messageType = 'success';
                        echo '<script>setTimeout(function() { window.location.href = "index.php?module=instructors&t=" + Date.now(); }, 1500);</script>';
                    } else {
                        $message = 'Failed to update instructor.';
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
            // Delete Instructor
            $instructor_id = intval($_POST['instructor_id'] ?? 0);

            if ($instructor_id > 0) {
                try {
                    // Check if instructor has assigned subjects in sections
                    $check = $conn->prepare("SELECT COUNT(*) as count FROM section_subjects WHERE instructor_id = :id");
                    $check->bindParam(':id', $instructor_id);
                    $check->execute();
                    $hasAssignments = $check->fetch()['count'] > 0;

                    if ($hasAssignments) {
                        $message = 'Cannot delete instructor with assigned subjects. Unassign subjects first.';
                        $messageType = 'danger';
                    } else {
                        if (deleteById($conn, 'instructors', $instructor_id)) {
                            $message = 'Instructor deleted successfully!';
                            $messageType = 'success';
                        } else {
                            $message = 'Failed to delete instructor.';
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

/**
 * Calculate instructor workload
 */
function calculateInstructorWorkload($conn, $instructor_id) {
    try {
        $query = "SELECT 
                    i.max_load_hours,
                    COUNT(DISTINCT ss.section_id) as total_sections,
                    COALESCE(SUM(TIME_TO_SEC(TIMEDIFF(sch.end_time, sch.start_time)) / 3600), 0) as total_hours
                  FROM instructors i
                  LEFT JOIN section_subjects ss ON i.id = ss.instructor_id
                  LEFT JOIN schedules sch ON ss.id = sch.section_subject_id
                  WHERE i.id = :instructor_id
                  GROUP BY i.id, i.max_load_hours";
        
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':instructor_id', $instructor_id);
        $stmt->execute();
        
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Workload Calculation Error: " . $e->getMessage());
        return null;
    }
}

// Get all instructors with workload
$query = "SELECT 
            i.*,
            COUNT(DISTINCT ss.section_id) as total_sections,
            COALESCE(SUM(TIME_TO_SEC(TIMEDIFF(sch.end_time, sch.start_time)) / 3600), 0) as total_hours
          FROM instructors i
          LEFT JOIN section_subjects ss ON i.id = ss.instructor_id
          LEFT JOIN schedules sch ON ss.id = sch.section_subject_id
          GROUP BY i.id
          ORDER BY i.name ASC";
$result = $conn->query($query);
$instructors = $result->fetchAll();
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

<!-- Add Instructor Button -->
<div class="mb-4">
    <button type="button" style="background-color: #16a34a; color: white; padding: 8px 16px; border-radius: 6px; font-weight: 600; border: none; cursor: pointer;" 
            data-bs-toggle="modal" data-bs-target="#addInstructorModal">
        <i class="fas fa-plus me-2"></i>Add New Instructor
    </button>
</div>

<!-- Teacher Load Summary -->
<div class="row mb-4">
    <?php
    $totalInstructors = count($instructors);
    $overloadedCount = 0;
    $totalLoadedHours = 0;

    foreach ($instructors as $instructor) {
        if (floatval($instructor['total_hours']) > floatval($instructor['max_load_hours'])) {
            $overloadedCount++;
        }
        $totalLoadedHours += floatval($instructor['total_hours']);
    }

    $avgLoad = $totalInstructors > 0 ? ($totalLoadedHours / $totalInstructors) : 0;
    ?>

    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm" style="border-top: 4px solid var(--primary-green);">
            <div class="card-body">
                <p class="text-muted mb-1">Total Instructors</p>
                <h3 class="fw-bold" style="color: var(--primary-green);"><?php echo $totalInstructors; ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm" style="border-top: 4px solid var(--accent-green);">
            <div class="card-body">
                <p class="text-muted mb-1">Overloaded</p>
                <h3 class="fw-bold" style="color: var(--accent-green);"><?php echo $overloadedCount; ?></h3>
                <small class="text-danger">Over max hours</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm" style="border-top: 4px solid var(--primary-green);">
            <div class="card-body">
                <p class="text-muted mb-1">Avg Load/Instructor</p>
                <h3 class="fw-bold" style="color: var(--primary-green);"><?php echo number_format($avgLoad, 1); ?> hrs</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm" style="border-top: 4px solid var(--accent-green);">
            <div class="card-body">
                <p class="text-muted mb-1">Total Load Hours</p>
                <h3 class="fw-bold" style="color: var(--accent-green);"><?php echo number_format($totalLoadedHours, 1); ?> hrs</h3>
            </div>
        </div>
    </div>
</div>

<!-- Instructors Table -->
<div class="enrollment-card" style="background: white; border: 3px solid #16a34a; border-radius: 16px; padding: 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">
    <div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background-color: var(--light-green);">
                    <tr>
                        <th style="color: var(--dark-green); font-weight: bold;">Name</th>
                        <th style="color: var(--dark-green); font-weight: bold;">Email</th>
                        <th style="color: var(--dark-green); font-weight: bold;">Department</th>
                        <th style="color: var(--dark-green); font-weight: bold;">Sections</th>
                        <th style="color: var(--dark-green); font-weight: bold;">Total Hours / Max</th>
                        <th style="color: var(--dark-green); font-weight: bold;">Status</th>
                        <th style="color: var(--dark-green); font-weight: bold;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (empty($instructors)) {
                        echo '<tr><td colspan="7" class="text-center text-muted py-4">No instructors found</td></tr>';
                    } else {
                        foreach ($instructors as $instructor) {
                            $total_hours = floatval($instructor['total_hours']);
                            $max_hours = floatval($instructor['max_load_hours']);
                            $overloaded = $total_hours > $max_hours;
                            $percentage = $max_hours > 0 ? ($total_hours / $max_hours) * 100 : 0;

                            $statusBadge = $overloaded ? 
                                '<span class="badge bg-danger">⚠ Overloaded</span>' : 
                                '<span class="badge bg-success">✓ OK</span>';

                            echo '<tr>';
                            echo '<td><strong>' . htmlspecialchars($instructor['name']) . '</strong></td>';
                            echo '<td>' . htmlspecialchars($instructor['email'] ?? 'N/A') . '</td>';
                            echo '<td>' . htmlspecialchars($instructor['department'] ?? 'N/A') . '</td>';
                            echo '<td><span class="badge bg-info">' . $instructor['total_sections'] . '</span></td>';
                            echo '<td>';
                            echo '<div><strong>' . number_format($total_hours, 1) . '/' . number_format($max_hours, 1) . ' hrs</strong></div>';
                            echo '<small class="text-muted">' . number_format($percentage, 0) . '% loaded</small>';
                            echo '</td>';
                            echo '<td>' . $statusBadge . '</td>';
                            echo '<td>';
                            echo '<button type="button" class="btn btn-sm btn-warning me-2" data-bs-toggle="modal" 
                                   data-bs-target="#editInstructorModal" onclick="editInstructor(' . $instructor['id'] . ')">
                                   <i class="fas fa-edit"></i>Edit
                                 </button>';
                            echo '<form method="POST" id="deleteForm_' . $instructor['id'] . '" style="display:inline;" onsubmit="return confirmDelete(event)">';
                            echo '<input type="hidden" name="action" value="delete">';
                            echo '<input type="hidden" name="instructor_id" value="' . $instructor['id'] . '">';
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

<!-- Add Instructor Modal -->
<div class="modal fade" id="addInstructorModal" tabindex="-1" aria-labelledby="addInstructorLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color: var(--primary-green); color: white;">
                <h5 class="modal-title" id="addInstructorLabel">Add New Instructor</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">

                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone">
                    </div>

                    <div class="mb-3">
                        <label for="department" class="form-label">Department</label>
                        <input type="text" class="form-control" id="department" name="department">
                    </div>

                    <div class="mb-3">
                        <label for="max_load_hours" class="form-label">Max Load Hours</label>
                        <input type="number" class="form-control" id="max_load_hours" name="max_load_hours" 
                               value="12" min="0.5" step="0.5" required>
                        <small class="form-text text-muted">Maximum teaching hours per week</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn" style="background-color: #16a34a; color: white;">
                        <i class="fas fa-save me-1"></i>Add Instructor
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Instructor Modal -->
<div class="modal fade" id="editInstructorModal" tabindex="-1" aria-labelledby="editInstructorLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color: var(--primary-green); color: white;">
                <h5 class="modal-title" id="editInstructorLabel">Edit Instructor</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" id="edit_instructor_id" name="instructor_id">

                    <div class="mb-3">
                        <label for="edit_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="edit_email" name="email" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="edit_phone" name="phone">
                    </div>

                    <div class="mb-3">
                        <label for="edit_department" class="form-label">Department</label>
                        <input type="text" class="form-control" id="edit_department" name="department">
                    </div>

                    <div class="mb-3">
                        <label for="edit_max_load_hours" class="form-label">Max Load Hours</label>
                        <input type="number" class="form-control" id="edit_max_load_hours" name="max_load_hours" 
                               min="0.5" step="0.5" required>
                        <small class="form-text text-muted">Maximum teaching hours per week</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn" style="background-color: #16a34a; color: white;">
                        <i class="fas fa-save me-1"></i>Update Instructor
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editInstructor(instructorId) {
    fetch('modules/get_instructor.php?id=' + instructorId)
        .then(response => response.json())
        .then(data => {
            document.getElementById('edit_instructor_id').value = data.id;
            document.getElementById('edit_name').value = data.name;
            document.getElementById('edit_email').value = data.email;
            document.getElementById('edit_phone').value = data.phone || '';
            document.getElementById('edit_department').value = data.department || '';
            document.getElementById('edit_max_load_hours').value = data.max_load_hours;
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

function openAddInstructorModal() {
    const modal = new bootstrap.Modal(document.getElementById('addInstructorModal'));
    modal.show();
}

function openAddInstructorModal() {
    const modal = new bootstrap.Modal(document.getElementById('addInstructorModal'));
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
});
</script>

<?php echo getConfirmDeleteModal('instructor_id', 'Instructor'); ?>
