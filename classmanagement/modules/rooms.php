<?php
require_once 'config/db.php';
require_once 'config/modal_helpers.php';

/**
 * Rooms Module - Room Management & Availability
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
            // Add New Room
            $room_name = sanitize($_POST['room_name'] ?? '');
            $capacity = intval($_POST['capacity'] ?? 0);
            $room_type = sanitize($_POST['room_type'] ?? '');
            $building = sanitize($_POST['building'] ?? '');
            $floor = intval($_POST['floor'] ?? 0);

            if (!empty($room_name) && $capacity > 0 && !empty($room_type)) {
                try {
                    $query = "INSERT INTO rooms (room_name, capacity, room_type, building, floor) 
                             VALUES (:room_name, :capacity, :room_type, :building, :floor)";
                    $stmt = $conn->prepare($query);
                    $stmt->bindParam(':room_name', $room_name);
                    $stmt->bindParam(':capacity', $capacity);
                    $stmt->bindParam(':room_type', $room_type);
                    $stmt->bindParam(':building', $building);
                    $stmt->bindParam(':floor', $floor);

                    if ($stmt->execute()) {
                        $message = 'Room created successfully!';
                        $messageType = 'success';
                        echo '<script>setTimeout(function() { window.location.href = "index.php?module=rooms&t=" + Date.now(); }, 1500);</script>';
                    } else {
                        $message = 'Failed to create room.';
                        $messageType = 'danger';
                    }
                } catch (PDOException $e) {
                    if (strpos($e->getMessage(), 'Duplicate') !== false) {
                        $message = 'Room name already exists.';
                    } else {
                        $message = 'Database error: ' . $e->getMessage();
                    }
                    $messageType = 'danger';
                }
            } else {
                $message = 'Please fill in all required fields.';
                $messageType = 'warning';
            }
        }

        if ($action_type === 'edit') {
            // Edit Room
            $room_id = intval($_POST['room_id'] ?? 0);
            $room_name = sanitize($_POST['room_name'] ?? '');
            $capacity = intval($_POST['capacity'] ?? 0);
            $room_type = sanitize($_POST['room_type'] ?? '');
            $building = sanitize($_POST['building'] ?? '');
            $floor = intval($_POST['floor'] ?? 0);

            if ($room_id > 0 && !empty($room_name) && $capacity > 0 && !empty($room_type)) {
                try {
                    $query = "UPDATE rooms SET room_name = :room_name, capacity = :capacity, 
                             room_type = :room_type, building = :building, floor = :floor 
                             WHERE id = :id";
                    $stmt = $conn->prepare($query);
                    $stmt->bindParam(':id', $room_id);
                    $stmt->bindParam(':room_name', $room_name);
                    $stmt->bindParam(':capacity', $capacity);
                    $stmt->bindParam(':room_type', $room_type);
                    $stmt->bindParam(':building', $building);
                    $stmt->bindParam(':floor', $floor);

                    if ($stmt->execute()) {
                        $message = 'Room updated successfully!';
                        $messageType = 'success';
                        echo '<script>setTimeout(function() { window.location.href = "index.php?module=rooms&t=" + Date.now(); }, 1500);</script>';
                    } else {
                        $message = 'Failed to update room.';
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
            // Delete Room
            $room_id = intval($_POST['room_id'] ?? 0);

            if ($room_id > 0) {
                try {
                    // Check if room has schedules
                    $check = $conn->prepare("SELECT COUNT(*) as count FROM schedules WHERE room_id = :id");
                    $check->bindParam(':id', $room_id);
                    $check->execute();
                    $hasSchedules = $check->fetch()['count'] > 0;

                    if ($hasSchedules) {
                        $message = 'Cannot delete room with existing schedules. Delete schedules first.';
                        $messageType = 'danger';
                    } else {
                        if (deleteById($conn, 'rooms', $room_id)) {
                            $message = 'Room deleted successfully!';
                            $messageType = 'success';
                        } else {
                            $message = 'Failed to delete room.';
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

// Get all rooms with schedule count
$query = "SELECT r.*, COUNT(sch.id) as schedule_count 
         FROM rooms r 
         LEFT JOIN schedules sch ON r.id = sch.room_id 
         GROUP BY r.id 
         ORDER BY r.room_name ASC";
$result = $conn->query($query);
$rooms = $result->fetchAll();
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

<!-- Add Room Button -->
<div class="mb-4">
    <button type="button" style="background-color: #16a34a; color: white; padding: 8px 16px; border-radius: 6px; font-weight: 600; border: none; cursor: pointer;" 
            data-bs-toggle="modal" data-bs-target="#addRoomModal">
        <i class="fas fa-plus me-2"></i>Add New Room
    </button>
</div>

<!-- Rooms Grid View -->
<div class="row mb-4">
    <?php
    if (empty($rooms)) {
        echo '<div class="col-12"><div class="alert alert-info">No rooms found</div></div>';
    } else {
        foreach ($rooms as $room) {
            $utilization = $room['schedule_count'] > 0 ? '✓ In Use' : '○ Available';
            $badgeColor = $room['schedule_count'] > 0 ? 'warning' : 'success';
            
            echo '<div class="col-md-4 mb-4">';
            echo '<div class="card border-0 shadow-sm h-100">';
            echo '<div class="card-body">';
            echo '<h5 class="card-title" style="color: var(--primary-green);">' . htmlspecialchars($room['room_name']) . '</h5>';
            echo '<p class="card-text mb-2"><small class="text-muted">Type: ' . htmlspecialchars($room['room_type']) . '</small></p>';
            echo '<p class="card-text mb-2"><i class="fas fa-users me-2"></i>Capacity: <strong>' . $room['capacity'] . ' students</strong></p>';
            echo '<p class="card-text mb-2"><i class="fas fa-building me-2"></i>' . htmlspecialchars($room['building']) . ' - Floor ' . $room['floor'] . '</p>';
            echo '<p class="card-text"><span class="badge bg-' . $badgeColor . '">' . $utilization . ' (' . $room['schedule_count'] . ' classes)</span></p>';
            echo '<div class="mt-3">';
            echo '<button type="button" class="btn btn-sm btn-warning me-2" data-bs-toggle="modal" 
                   data-bs-target="#editRoomModal" onclick="editRoom(' . $room['id'] . ')">
                   <i class="fas fa-edit"></i>Edit
                 </button>';
            echo '<form method="POST" id="deleteFormCard_' . $room['id'] . '" style="display:inline;" onsubmit="return confirmDelete(event)">';
            echo '<input type="hidden" name="action" value="delete">';
            echo '<input type="hidden" name="room_id" value="' . $room['id'] . '">';
            echo '<button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i>Delete</button>';
            echo '</form>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
        }
    }
    ?>
</div>

<!-- Rooms Table -->
<div class="enrollment-card" style="background: white; border: 3px solid #16a34a; border-radius: 16px; padding: 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">
    <div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background-color: var(--light-green);">
                    <tr>
                        <th style="color: var(--dark-green); font-weight: bold;">Room Name</th>
                        <th style="color: var(--dark-green); font-weight: bold;">Type</th>
                        <th style="color: var(--dark-green); font-weight: bold;">Capacity</th>
                        <th style="color: var(--dark-green); font-weight: bold;">Location</th>
                        <th style="color: var(--dark-green); font-weight: bold;">Schedules</th>
                        <th style="color: var(--dark-green); font-weight: bold;">Status</th>
                        <th style="color: var(--dark-green); font-weight: bold;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (empty($rooms)) {
                        echo '<tr><td colspan="7" class="text-center text-muted py-4">No rooms found</td></tr>';
                    } else {
                        foreach ($rooms as $room) {
                            $status = $room['schedule_count'] > 0 ? '<span class="badge bg-warning">In Use</span>' : '<span class="badge bg-success">Available</span>';
                            echo '<tr>';
                            echo '<td><strong>' . htmlspecialchars($room['room_name']) . '</strong></td>';
                            echo '<td>' . htmlspecialchars($room['room_type']) . '</td>';
                            echo '<td><span class="badge bg-info">' . $room['capacity'] . '</span></td>';
                            echo '<td>' . htmlspecialchars($room['building']) . ' - Floor ' . $room['floor'] . '</td>';
                            echo '<td>' . $room['schedule_count'] . '</td>';
                            echo '<td>' . $status . '</td>';
                            echo '<td>';
                            echo '<button type="button" class="btn btn-sm btn-warning me-2" data-bs-toggle="modal" 
                                   data-bs-target="#editRoomModal" onclick="editRoom(' . $room['id'] . ')">
                                   <i class="fas fa-edit"></i>Edit
                                 </button>';
                            echo '<form method="POST" id="deleteFormTable_' . $room['id'] . '" style="display:inline;" onsubmit="return confirmDelete(event)">';
                            echo '<input type="hidden" name="action" value="delete">';
                            echo '<input type="hidden" name="room_id" value="' . $room['id'] . '">';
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

<!-- Add Room Modal -->
<div class="modal fade" id="addRoomModal" tabindex="-1" aria-labelledby="addRoomLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color: var(--primary-green); color: white;">
                <h5 class="modal-title" id="addRoomLabel">Add New Room</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">

                    <div class="mb-3">
                        <label for="room_name" class="form-label">Room Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="room_name" name="room_name" 
                               placeholder="e.g., 101-A, Lab-1" required>
                    </div>

                    <div class="mb-3">
                        <label for="capacity" class="form-label">Capacity <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="capacity" name="capacity" 
                               min="1" placeholder="Number of students" required>
                    </div>

                    <div class="mb-3">
                        <label for="room_type" class="form-label">Room Type <span class="text-danger">*</span></label>
                        <select class="form-select" id="room_type" name="room_type" required>
                            <option value="">-- Select Type --</option>
                            <option value="Classroom">Classroom</option>
                            <option value="Laboratory">Laboratory</option>
                            <option value="Lecture Hall">Lecture Hall</option>
                            <option value="Seminar Room">Seminar Room</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="building" class="form-label">Building (Optional)</label>
                        <input type="text" class="form-control" id="building" name="building" 
                               placeholder="e.g., Building A">
                    </div>

                    <div class="mb-3">
                        <label for="floor" class="form-label">Floor (Optional)</label>
                        <input type="number" class="form-control" id="floor" name="floor" 
                               min="0" placeholder="Floor number">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn" style="background-color: #16a34a; color: white;">
                        <i class="fas fa-save me-1"></i>Add Room
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Room Modal -->
<div class="modal fade" id="editRoomModal" tabindex="-1" aria-labelledby="editRoomLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color: var(--primary-green); color: white;">
                <h5 class="modal-title" id="editRoomLabel">Edit Room</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" id="edit_room_id" name="room_id">

                    <div class="mb-3">
                        <label for="edit_room_name" class="form-label">Room Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_room_name" name="room_name" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_capacity" class="form-label">Capacity <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="edit_capacity" name="capacity" 
                              min="1" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_room_type" class="form-label">Room Type <span class="text-danger">*</span></label>
                        <select class="form-select" id="edit_room_type" name="room_type" required>
                            <option value="Classroom">Classroom</option>
                            <option value="Laboratory">Laboratory</option>
                            <option value="Lecture Hall">Lecture Hall</option>
                            <option value="Seminar Room">Seminar Room</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="edit_building" class="form-label">Building (Optional)</label>
                        <input type="text" class="form-control" id="edit_building" name="building">
                    </div>

                    <div class="mb-3">
                        <label for="edit_floor" class="form-label">Floor (Optional)</label>
                        <input type="number" class="form-control" id="edit_floor" name="floor" min="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn" style="background-color: #16a34a; color: white;">
                        <i class="fas fa-save me-1"></i>Update Room
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editRoom(roomId) {
    fetch('modules/get_room.php?id=' + roomId)
        .then(response => response.json())
        .then(data => {
            document.getElementById('edit_room_id').value = data.id;
            document.getElementById('edit_room_name').value = data.room_name;
            document.getElementById('edit_capacity').value = data.capacity;
            document.getElementById('edit_room_type').value = data.room_type;
            document.getElementById('edit_building').value = data.building || '';
            document.getElementById('edit_floor').value = data.floor || '';
        })
        .catch(error => console.error('Error:', error));
}

function confirmDelete(event) {
    event.preventDefault();
    
    // Disable all delete buttons to prevent multiple clicks
    document.querySelectorAll('form[id^="deleteForm"], form[id^="deleteFormCard"] button[type="submit"]').forEach(btn => {
        btn.disabled = true;
        btn.style.opacity = '0.5';
        btn.style.cursor = 'not-allowed';
    });
    
    window.formToDelete = event.target;
    const deleteModal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
    deleteModal.show();
    return false;
}

function openAddRoomModal() {
    const modal = new bootstrap.Modal(document.getElementById('addRoomModal'));
    modal.show();
}

function openAddRoomModal() {
    const modal = new bootstrap.Modal(document.getElementById('addRoomModal'));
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

<?php echo getConfirmDeleteModal('room_id', 'Room'); ?>
