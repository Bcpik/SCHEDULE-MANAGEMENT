<?php
/**
 * My Schedule Module
 * Display user's assigned/enrolled schedule with academic year filter
 */

$userRole = $_SESSION['user_role'] ?? 'Student';
$userId = $_SESSION['user_id'] ?? 0;

// Get all available academic years
$academicYears = [];
try {
    $yearQuery = "SELECT DISTINCT sec.academic_year FROM sections sec
                  WHERE sec.academic_year IS NOT NULL
                  ORDER BY sec.academic_year DESC";
    $yearStmt = $conn->prepare($yearQuery);
    $yearStmt->execute();
    $academicYears = $yearStmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $academicYears = [];
}

// Always generate fallback years
$currentYear = date('Y');
$fallbackYears = [];
for ($i = 0; $i < 5; $i++) {
    $year = $currentYear - $i;
    $fallbackYears[] = ($year - 1) . '-' . $year;
}

// Merge and remove duplicates
$academicYears = array_unique(array_merge($academicYears, $fallbackYears));
sort($academicYears);
$academicYears = array_reverse($academicYears);

?>

<style>
    .filter-section {
        margin-bottom: 20px;
        display: flex;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
    }

    .filter-section label {
        font-weight: 600;
        margin: 0;
        color: #374151;
    }

    .filter-section select {
        min-width: 200px;
    }

    .loading-spinner {
        display: none;
        color: #16a34a;
        font-size: 14px;
        font-weight: 500;
    }

    .loading-spinner.active {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .spinner {
        display: inline-block;
        width: 16px;
        height: 16px;
        border: 2px solid #e5e7eb;
        border-top-color: #16a34a;
        border-radius: 50%;
        animation: spin 0.6s linear infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }
</style>

<div class="row">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <!-- Schedule Table Container -->
                <div id="scheduleTableContainer">
                    <?php
                    if ($userRole === 'Faculty') {
                        // Get Faculty's assigned schedules (through section_subjects)
                        try {
                            $instructorId = null;
                            $instrStmt = $conn->prepare("SELECT instructor_id FROM users WHERE id = :user_id LIMIT 1");
                            $instrStmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
                            $instrStmt->execute();
                            $result = $instrStmt->fetch();
                            $instructorId = $result['instructor_id'] ?? null;

                            if (!$instructorId) {
                                echo '<p class="text-muted">No instructor assignment found.</p>';
                            } else {
                                $query = "SELECT 
                                            sch.id,
                                            sec.section_name,
                                            sub.subject_name,
                                            sch.day,
                                            sch.start_time,
                                            sch.end_time,
                                            r.room_name,
                                            r.building
                                        FROM schedules sch
                                        JOIN section_subjects ss ON sch.section_subject_id = ss.id
                                        JOIN sections sec ON ss.section_id = sec.id
                                        JOIN subjects sub ON ss.subject_id = sub.id
                                        JOIN rooms r ON sch.room_id = r.id
                                        WHERE ss.instructor_id = :instructor_id
                                        ORDER BY 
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
                                $stmt->execute();
                                $schedules = $stmt->fetchAll();
                                
                                if (empty($schedules)) {
                                    echo '<p class="text-muted">No scheduled classes found.</p>';
                                } else {
                                    renderFacultyScheduleTable($schedules);
                                }
                            }
                        } catch (PDOException $e) {
                            echo '<div class="alert alert-danger">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
                        }
                    } elseif ($userRole === 'Student') {
                        // Get Student's enrolled schedules (through section_subjects)
                        try {
                            $query = "SELECT 
                                        sch.id,
                                        sec.section_name,
                                        sub.subject_name,
                                        sch.day,
                                        sch.start_time,
                                        sch.end_time,
                                        r.room_name,
                                        r.building,
                                        i.name as instructor_name
                                    FROM schedules sch
                                    JOIN section_subjects ss ON sch.section_subject_id = ss.id
                                    JOIN sections sec ON ss.section_id = sec.id
                                    JOIN subjects sub ON ss.subject_id = sub.id
                                    JOIN rooms r ON sch.room_id = r.id
                                    JOIN instructors i ON ss.instructor_id = i.id
                                    JOIN student_sections st ON sec.id = st.section_id
                                    WHERE st.student_id = :user_id
                                    ORDER BY 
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
                            $stmt->execute();
                            $schedules = $stmt->fetchAll();
                            
                            if (empty($schedules)) {
                                echo '<p class="text-muted">No enrolled sections found.</p>';
                            } else {
                                renderStudentScheduleTable($schedules);
                            }
                        } catch (PDOException $e) {
                            echo '<div class="alert alert-danger">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Helper function to render Faculty schedule table
function renderFacultyScheduleTable($schedules) {
    ?>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Section</th>
                    <th>Subject</th>
                    <th>Day</th>
                    <th>Time</th>
                    <th>Room</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($schedules as $schedule): ?>
                <tr>
                    <td><?php echo htmlspecialchars($schedule['section_name']); ?></td>
                    <td><?php echo htmlspecialchars($schedule['subject_name']); ?></td>
                    <td><?php echo htmlspecialchars($schedule['day']); ?></td>
                    <td><?php echo htmlspecialchars($schedule['start_time'] . ' - ' . $schedule['end_time']); ?></td>
                    <td><?php echo htmlspecialchars($schedule['room_name'] . ' (' . $schedule['building'] . ')'); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
}

// Helper function to render Student schedule table
function renderStudentScheduleTable($schedules) {
    ?>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Section</th>
                    <th>Subject</th>
                    <th>Instructor</th>
                    <th>Day</th>
                    <th>Time</th>
                    <th>Room</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($schedules as $schedule): ?>
                <tr>
                    <td><?php echo htmlspecialchars($schedule['section_name']); ?></td>
                    <td><?php echo htmlspecialchars($schedule['subject_name']); ?></td>
                    <td><?php echo htmlspecialchars($schedule['instructor_name']); ?></td>
                    <td><?php echo htmlspecialchars($schedule['day']); ?></td>
                    <td><?php echo htmlspecialchars($schedule['start_time'] . ' - ' . $schedule['end_time']); ?></td>
                    <td><?php echo htmlspecialchars($schedule['room_name'] . ' (' . $schedule['building'] . ')'); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
}
?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const academicYearFilter = document.getElementById('academicYearFilter');
        const searchBtn = document.getElementById('searchBtn');
        const loadingSpinner = document.getElementById('loadingSpinner');
        const tableContainer = document.getElementById('scheduleTableContainer');
        const userRole = '<?php echo $userRole; ?>';

        function performSearch() {
            const academicYear = academicYearFilter.value;
            
            loadingSpinner.classList.add('active');

            const params = new URLSearchParams();
            if (academicYear) {
                params.append('academic_year', academicYear);
            }

            fetch('modules/get_schedule.php?' + params.toString())
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(result => {
                    loadingSpinner.classList.remove('active');
                    
                    if (result.success) {
                        if (result.data.length === 0) {
                            tableContainer.innerHTML = '<p class="text-muted">No schedules found for the selected academic year.</p>';
                        } else {
                            // Render appropriate table based on user role
                            let tableHTML = '<div class="table-responsive"><table class="table table-hover"><thead><tr>';
                            
                            if (userRole === 'Faculty') {
                                tableHTML += '<th>Section</th><th>Subject</th><th>Day</th><th>Time</th><th>Room</th>';
                            } else {
                                tableHTML += '<th>Section</th><th>Subject</th><th>Instructor</th><th>Day</th><th>Time</th><th>Room</th>';
                            }
                            
                            tableHTML += '</tr></thead><tbody>';
                            
                            result.data.forEach(schedule => {
                                tableHTML += '<tr>';
                                tableHTML += '<td>' + escapeHtml(schedule.section_name) + '</td>';
                                tableHTML += '<td>' + escapeHtml(schedule.subject_name) + '</td>';
                                
                                if (userRole === 'Student') {
                                    tableHTML += '<td>' + escapeHtml(schedule.instructor_name) + '</td>';
                                }
                                
                                tableHTML += '<td>' + escapeHtml(schedule.day) + '</td>';
                                tableHTML += '<td>' + escapeHtml(schedule.start_time + ' - ' + schedule.end_time) + '</td>';
                                tableHTML += '<td>' + escapeHtml(schedule.room_name + ' (' + schedule.building + ')') + '</td>';
                                tableHTML += '</tr>';
                            });
                            
                            tableHTML += '</tbody></table></div>';
                            tableContainer.innerHTML = tableHTML;
                        }
                    } else {
                        tableContainer.innerHTML = '<div class="alert alert-danger">Error: ' + escapeHtml(result.error) + '</div>';
                    }
                })
                .catch(error => {
                    loadingSpinner.classList.remove('active');
                    console.error('Error:', error);
                    tableContainer.innerHTML = '<div class="alert alert-danger">Error loading schedule. Please try again.</div>';
                });
        }

        // Search button click only
        searchBtn.addEventListener('click', performSearch);

        // Also allow Enter key in dropdown
        academicYearFilter.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                performSearch();
            }
        });

        function escapeHtml(unsafe) {
            return unsafe
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }
    });
</script>
