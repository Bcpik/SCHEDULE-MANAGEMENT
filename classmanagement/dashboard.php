<?php
require_once 'config/db.php';

$userRole = $_SESSION['user_role'] ?? 'Student';
$userId = $_SESSION['user_id'] ?? 0;
?>

<style>
    * { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; }

    body {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 50%, #bbf7d0 100%) !important;
    }

    .dashboard-welcome {
        margin-bottom: 32px;
        animation: slideUp 0.6s ease-out;
    }

    .dashboard-welcome h2 {
        font-size: 28px;
        font-weight: 800;
        color: #1f2937;
        margin: 0 0 8px 0;
        letter-spacing: -0.8px;
    }

    .dashboard-welcome p {
        font-size: 15px;
        color: #6b7280;
        margin: 0;
    }

    .stat-card {
        background: white;
        border: 2px solid #16a34a;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        margin-bottom: 16px;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(22, 163, 74, 0.15);
    }

    .stat-number {
        font-size: 36px;
        font-weight: 800;
        margin-bottom: 8px;
        letter-spacing: -0.8px;
    }

    .stat-label {
        font-size: 13px;
        color: #6b7280;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .module-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 16px;
        margin-bottom: 32px;
    }

    .module-btn {
        background: white;
        border: 2px solid #16a34a;
        border-radius: 12px;
        padding: 24px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        color: #1f2937;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 150px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .module-btn:hover {
        background: #16a34a;
        color: white;
        transform: translateY(-6px);
        box-shadow: 0 12px 28px rgba(22, 163, 74, 0.25);
    }

    .module-btn i {
        font-size: 32px;
        margin-bottom: 12px;
        color: #16a34a;
    }

    .module-btn:hover i {
        color: white;
    }

    .module-btn span {
        font-size: 14px;
        font-weight: 700;
        letter-spacing: -0.3px;
    }

    .data-table {
        background: white;
        border: 2px solid #16a34a;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        margin-bottom: 24px;
    }

    .table-header {
        background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
        color: white;
        padding: 16px 20px;
        font-weight: 700;
        font-size: 14px;
        display: flex;
        align-items: center;
    }

    .table-header i {
        margin-right: 8px;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<?php if ($userRole === 'Student'): ?>
    <div class="dashboard-welcome">
        <h2>Welcome back, Student!</h2>
        <p>Manage your enrolled sections and schedule</p>
    </div>

    <div class="row">
        <!-- Stats Column -->
        <div class="col-md-3">
            <?php
            $enrolledCount = $conn->query("SELECT COUNT(*) as count FROM student_sections WHERE student_id = $userId AND status = 'Active'")->fetch()['count'];
            $classesCount = $conn->query("SELECT COUNT(DISTINCT sch.id) as count FROM schedules sch JOIN section_subjects ss ON sch.section_subject_id = ss.id JOIN sections sec ON ss.section_id = sec.id JOIN student_sections st ON sec.id = st.section_id WHERE st.student_id = $userId AND st.status = 'Active'")->fetch()['count'];
            ?>
            <div class="stat-card">
                <div class="stat-number" style="color: #16a34a;"><?php echo $enrolledCount; ?></div>
                <div class="stat-label">Enrolled Sections</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" style="color: #4ade80;"><?php echo $classesCount; ?></div>
                <div class="stat-label">Classes This Week</div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9">
            <div class="module-grid">
                <a href="index.php?module=enrolled_sections" class="module-btn">
                    <i class="fas fa-book" style="color: #16a34a;"></i>
                    <span>My Sections</span>
                </a>
                <a href="index.php?module=my_schedule" class="module-btn">
                    <i class="fas fa-calendar-alt" style="color: #16a34a;"></i>
                    <span>My Schedule</span>
                </a>
            </div>

            <div class="data-table">
                <div class="table-header">
                    <i class="fas fa-list"></i>My Enrolled Sections
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead style="background: #f3f4f6;">
                            <tr>
                                <th style="padding: 12px 16px; font-weight: 700; color: #374151;">Subject Code</th>
                                <th style="padding: 12px 16px; font-weight: 700; color: #374151;">Instructor</th>
                                <th style="padding: 12px 16px; font-weight: 700; color: #374151; text-align: center;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT DISTINCT s.id, s.section_name, sub.subject_code, i.name as instructor_name, ss.status
                                     FROM student_sections ss
                                     JOIN sections s ON ss.section_id = s.id
                                     JOIN section_subjects sj ON s.id = sj.section_id
                                     JOIN subjects sub ON sj.subject_id = sub.id
                                     JOIN instructors i ON sj.instructor_id = i.id
                                     WHERE ss.student_id = $userId
                                     ORDER BY s.section_name LIMIT 8";
                            $result = $conn->query($query);
                            $sections = $result->fetchAll();
                            
                            if (empty($sections)) {
                                echo '<tr><td colspan="3" style="text-align: center; padding: 24px; color: #9ca3af;">No enrolled sections yet</td></tr>';
                            } else {
                                foreach ($sections as $section) {
                                    echo '<tr style="border-bottom: 1px solid #e5e7eb;">';
                                    echo '<td style="padding: 12px 16px;"><strong style="color: #1f2937;">' . htmlspecialchars($section['subject_code']) . '</strong></td>';
                                    echo '<td style="padding: 12px 16px; color: #6b7280;">' . htmlspecialchars($section['instructor_name']) . '</td>';
                                    echo '<td style="padding: 12px 16px; text-align: center;"><span style="background: linear-gradient(135deg, #16a34a, #15803d); color: white; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 700;">' . $section['status'] . '</span></td>';
                                    echo '</tr>';
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

<?php elseif ($userRole === 'Faculty'): ?>
    <div class="dashboard-welcome">
        <h2>Welcome back, Faculty!</h2>
        <p>Manage your assigned classes and schedule</p>
    </div>

    <div class="row">
        <!-- Stats Column -->
        <div class="col-md-3">
            <?php
            $classesCount = $conn->query("SELECT COUNT(DISTINCT ss.section_id) as count FROM section_subjects ss WHERE ss.instructor_id = (SELECT instructor_id FROM users WHERE id = $userId)")->fetch()['count'];
            $studentsCount = $conn->query("SELECT COUNT(DISTINCT st.student_id) as count FROM student_sections st JOIN sections s ON st.section_id = s.id JOIN section_subjects ss ON s.id = ss.section_id WHERE ss.instructor_id = (SELECT instructor_id FROM users WHERE id = $userId)")->fetch()['count'];
            ?>
            <div class="stat-card">
                <div class="stat-number" style="color: #16a34a;"><?php echo $classesCount; ?></div>
                <div class="stat-label">My Classes</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" style="color: #4ade80;"><?php echo $studentsCount; ?></div>
                <div class="stat-label">Total Students</div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9">
            <div class="module-grid">
                <a href="index.php?module=my_classes" class="module-btn">
                    <i class="fas fa-layer-group" style="color: #16a34a;"></i>
                    <span>My Classes</span>
                </a>
                <a href="index.php?module=my_schedule" class="module-btn">
                    <i class="fas fa-calendar-alt" style="color: #16a34a;"></i>
                    <span>My Schedule</span>
                </a>
            </div>

            <div class="data-table">
                <div class="table-header">
                    <i class="fas fa-layer-group"></i>My Assigned Classes
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead style="background: #f3f4f6;">
                            <tr>
                                <th style="padding: 12px 16px; font-weight: 700; color: #374151;">Section</th>
                                <th style="padding: 12px 16px; font-weight: 700; color: #374151;">Subject</th>
                                <th style="padding: 12px 16px; font-weight: 700; color: #374151; text-align: center;">Students</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT DISTINCT s.id, s.section_name, sub.subject_name, COUNT(DISTINCT ss.student_id) as enrolled_count
                                     FROM sections s
                                     JOIN section_subjects sj ON s.id = sj.section_id
                                     JOIN subjects sub ON sj.subject_id = sub.id
                                     LEFT JOIN student_sections ss ON s.id = ss.section_id AND ss.status = 'Active'
                                     WHERE sj.instructor_id = (SELECT instructor_id FROM users WHERE id = $userId)
                                     GROUP BY s.id, s.section_name, sub.subject_name
                                     ORDER BY s.section_name LIMIT 8";
                            $result = $conn->query($query);
                            $classes = $result->fetchAll();
                            
                            if (empty($classes)) {
                                echo '<tr><td colspan="3" style="text-align: center; padding: 24px; color: #9ca3af;">No assigned classes</td></tr>';
                            } else {
                                foreach ($classes as $class) {
                                    echo '<tr style="border-bottom: 1px solid #e5e7eb;">';
                                    echo '<td style="padding: 12px 16px;"><strong style="color: #1f2937;">' . htmlspecialchars($class['section_name']) . '</strong></td>';
                                    echo '<td style="padding: 12px 16px; color: #6b7280;">' . htmlspecialchars($class['subject_name']) . '</td>';
                                    echo '<td style="padding: 12px 16px; text-align: center;"><span style="background: linear-gradient(135deg, #4ade80, #22c55e); color: white; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 700;">' . $class['enrolled_count'] . ' students</span></td>';
                                    echo '</tr>';
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

<?php else: ?>
    <!-- Admin Dashboard -->
    <div class="dashboard-welcome">
        <h2>Welcome back, Administrator!</h2>
        <p>Manage all system modules and resources</p>
    </div>

    <!-- Statistics Grid -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stat-card" style="border-left: 4px solid #16a34a;">
                <div class="stat-number" style="color: #16a34a;">
                    <?php echo $conn->query("SELECT COUNT(*) as count FROM sections")->fetch()['count']; ?>
                </div>
                <div class="stat-label">Total Sections</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="border-left: 4px solid #4ade80;">
                <div class="stat-number" style="color: #4ade80;">
                    <?php echo $conn->query("SELECT COUNT(*) as count FROM instructors")->fetch()['count']; ?>
                </div>
                <div class="stat-label">Total Instructors</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="border-left: 4px solid #16a34a;">
                <div class="stat-number" style="color: #16a34a;">
                    <?php echo $conn->query("SELECT COUNT(*) as count FROM rooms")->fetch()['count']; ?>
                </div>
                <div class="stat-label">Total Rooms</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="border-left: 4px solid #4ade80;">
                <div class="stat-number" style="color: #4ade80;">
                    <?php echo $conn->query("SELECT COUNT(*) as count FROM subjects")->fetch()['count']; ?>
                </div>
                <div class="stat-label">Total Subjects</div>
            </div>
        </div>
    </div>

    <!-- Module Cards -->
    <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 20px; color: #1f2937;">
        <i class="fas fa-cogs" style="color: #16a34a; margin-right: 8px;"></i>Management Modules
    </h3>
    
    <div class="module-grid" style="grid-template-columns: repeat(5, 1fr);">
        <a href="index.php?module=sections" class="module-btn">
            <i class="fas fa-layer-group" style="color: #16a34a;"></i>
            <span>Sections</span>
        </a>
        <a href="index.php?module=schedules" class="module-btn">
            <i class="fas fa-calendar-days" style="color: #16a34a;"></i>
            <span>Schedules</span>
        </a>
        <a href="index.php?module=rooms" class="module-btn">
            <i class="fas fa-door-open" style="color: #16a34a;"></i>
            <span>Rooms</span>
        </a>
        <a href="index.php?module=instructors" class="module-btn">
            <i class="fas fa-chalkboard-user" style="color: #16a34a;"></i>
            <span>Instructors</span>
        </a>
        <a href="index.php?module=subjects" class="module-btn">
            <i class="fas fa-book" style="color: #16a34a;"></i>
            <span>Subjects</span>
        </a>
    </div>

    <!-- Recent Data Tables -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="data-table">
                <div class="table-header">
                    <i class="fas fa-layer-group"></i>Recent Sections
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead style="background: #f3f4f6;">
                            <tr>
                                <th style="padding: 12px 16px; font-weight: 700; color: #374151;">Section</th>
                                <th style="padding: 12px 16px; font-weight: 700; color: #374151;">Subject</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT DISTINCT s.id, s.section_name FROM sections s ORDER BY s.created_at DESC LIMIT 8";
                            $result = $conn->query($query);
                            $sections = $result->fetchAll();
                            
                            if (empty($sections)) {
                                echo '<tr><td colspan="2" style="text-align: center; padding: 24px; color: #9ca3af;">No sections yet</td></tr>';
                            } else {
                                foreach ($sections as $section) {
                                    echo '<tr style="border-bottom: 1px solid #e5e7eb;">';
                                    echo '<td style="padding: 12px 16px;"><strong style="color: #1f2937;">' . htmlspecialchars($section['section_name']) . '</strong></td>';
                                    echo '<td style="padding: 12px 16px; color: #6b7280;">' . htmlspecialchars($section['subject_name'] ?? 'N/A') . '</td>';
                                    echo '</tr>';
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="data-table">
                <div class="table-header">
                    <i class="fas fa-calendar-days"></i>Recent Schedules
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead style="background: #f3f4f6;">
                            <tr>
                                <th style="padding: 12px 16px; font-weight: 700; color: #374151;">Section</th>
                                <th style="padding: 12px 16px; font-weight: 700; color: #374151;">Room</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT sch.id, s.section_name, r.room_name FROM schedules sch LEFT JOIN section_subjects ss ON sch.section_subject_id = ss.id LEFT JOIN sections s ON ss.section_id = s.id LEFT JOIN rooms r ON sch.room_id = r.id ORDER BY sch.created_at DESC LIMIT 8";
                            $result = $conn->query($query);
                            $schedules = $result->fetchAll();
                            
                            if (empty($schedules)) {
                                echo '<tr><td colspan="2" style="text-align: center; padding: 24px; color: #9ca3af;">No schedules yet</td></tr>';
                            } else {
                                foreach ($schedules as $schedule) {
                                    echo '<tr style="border-bottom: 1px solid #e5e7eb;">';
                                    echo '<td style="padding: 12px 16px;"><strong style="color: #1f2937;">' . htmlspecialchars($schedule['section_name']) . '</strong></td>';
                                    echo '<td style="padding: 12px 16px; color: #6b7280;">' . htmlspecialchars($schedule['room_name'] ?? 'N/A') . '</td>';
                                    echo '</tr>';
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

<?php endif; ?>



