<?php
require_once 'config/db.php';

$conflicting_schedules = [];

// Find all room conflicts in the database
$conflictQuery = "SELECT DISTINCT 
                    sch1.id as schedule1_id, sch2.id as schedule2_id,
                    sch1.room_id, sch1.day, sch1.start_time, sch1.end_time,
                    sch2.start_time as sch2_start, sch2.end_time as sch2_end,
                    r.room_name,
                    s1.section_name as section1, sb1.subject_code as subj1, sb1.subject_name as subj1_name,
                    s2.section_name as section2, sb2.subject_code as subj2, sb2.subject_name as subj2_name
                 FROM schedules sch1
                 JOIN schedules sch2 ON sch1.room_id = sch2.room_id 
                                    AND sch1.day = sch2.day
                                    AND sch1.id < sch2.id
                                    AND sch1.start_time < sch2.end_time 
                                    AND sch1.end_time > sch2.start_time
                 JOIN rooms r ON sch1.room_id = r.id
                 JOIN section_subjects ss1 ON sch1.section_subject_id = ss1.id
                 JOIN sections s1 ON ss1.section_id = s1.id
                 JOIN subjects sb1 ON ss1.subject_id = sb1.id
                 JOIN section_subjects ss2 ON sch2.section_subject_id = ss2.id
                 JOIN sections s2 ON ss2.section_id = s2.id
                 JOIN subjects sb2 ON ss2.subject_id = sb2.id
                 ORDER BY r.room_name, sch1.day, sch1.start_time";

$result = $conn->query(conflictQuery);
$conflicts = $result->fetchAll();
?>

<div style="padding: 20px;">
    <h3>Schedule Conflicts Report</h3>
    
    <?php if (empty($conflicts)): ?>
        <div class="alert alert-success">
            ✅ No schedule conflicts found! All schedules are valid.
        </div>
    <?php else: ?>
        <div class="alert alert-danger">
            ⚠️ Found <strong><?php echo count($conflicts); ?></strong> conflicts
        </div>
        
        <table class="table table-striped table-bordered">
            <thead style="background-color: #dc2626; color: white;">
                <tr>
                    <th>Room</th>
                    <th>Day</th>
                    <th>Subject 1</th>
                    <th>Time 1</th>
                    <th>Subject 2</th>
                    <th>Time 2</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($conflicts as $conflict): ?>
                    <tr style="background-color: #fee2e2;">
                        <td><strong><?php echo htmlspecialchars($conflict['room_name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($conflict['day']); ?></td>
                        <td>
                            <?php echo htmlspecialchars($conflict['subj1']); ?> 
                            (<?php echo htmlspecialchars($conflict['section1']); ?>)
                        </td>
                        <td><?php echo htmlspecialchars($conflict['start_time']); ?> - <?php echo htmlspecialchars($conflict['end_time']); ?></td>
                        <td>
                            <?php echo htmlspecialchars($conflict['subj2']); ?> 
                            (<?php echo htmlspecialchars($conflict['section2']); ?>)
                        </td>
                        <td><?php echo htmlspecialchars($conflict['sch2_start']); ?> - <?php echo htmlspecialchars($conflict['sch2_end']); ?></td>
                        <td>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="delete_schedule" value="<?php echo $conflict['schedule2_id']; ?>">
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this conflicting schedule?')">
                                    Delete Schedule 2
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    
    <a href="index.php?module=schedules" class="btn btn-secondary mt-3">Back to Schedules</a>
</div>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_schedule'])) {
    $schedule_id = intval($_POST['delete_schedule']);
    $deleteStmt = $conn->prepare("DELETE FROM schedules WHERE id = :id");
    $deleteStmt->bindParam(':id', $schedule_id);
    if ($deleteStmt->execute()) {
        echo '<script>alert("Conflicting schedule deleted. Please refresh."); window.location.href = "index.php?module=schedule_conflicts";</script>';
    }
}
?>
