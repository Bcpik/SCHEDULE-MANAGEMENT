<?php
/**
 * Enrolled Sections Module
 * Display Student's enrolled sections/classes
 */

$userId = $_SESSION['user_id'] ?? 0;

?>

<div class="row">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <?php
                try {
                    $query = "SELECT 
                                sec.id,
                                sec.section_name,
                                sub.subject_name,
                                sub.subject_code,
                                sec.year_level,
                                i.name as instructor_name,
                                i.email as instructor_email,
                                COUNT(DISTINCT sch.id) as total_hours
                            FROM student_sections ss
                            JOIN sections sec ON ss.section_id = sec.id
                            JOIN section_subjects sj ON sec.id = sj.section_id
                            JOIN subjects sub ON sj.subject_id = sub.id
                            JOIN instructors i ON sj.instructor_id = i.id
                            LEFT JOIN schedules sch ON sj.id = sch.section_subject_id
                            WHERE ss.student_id = :user_id
                            GROUP BY sec.id, sec.section_name, sub.subject_name, sub.subject_code, sec.year_level, i.name, i.email
                            ORDER BY sec.section_name";
                    
                    $stmt = $conn->prepare($query);
                    $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
                    $stmt->execute();
                    $sections = $stmt->fetchAll();
                    
                    if (empty($sections)) {
                        echo '<p class="text-muted">You are not enrolled in any sections yet.</p>';
                    } else {
                        ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Section</th>
                                        <th>Subject Code</th>
                                        <th>Subject Name</th>
                                        <th>Year Level</th>
                                        <th>Instructor</th>
                                        <th>Contact</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($sections as $section): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($section['section_name']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($section['subject_code']); ?></td>
                                        <td><?php echo htmlspecialchars($section['subject_name']); ?></td>
                                        <td><?php echo htmlspecialchars($section['year_level']); ?></td>
                                        <td><?php echo htmlspecialchars($section['instructor_name']); ?></td>
                                        <td>
                                            <a href="mailto:<?php echo htmlspecialchars($section['instructor_email']); ?>" class="text-decoration-none">
                                                <i class="fas fa-envelope"></i>
                                            </a>
                                        </td>
                                        <td>
                                            <a href="index.php?module=my_schedule" class="btn btn-sm btn-outline-primary">View Schedule</a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php
                    }
                } catch (PDOException $e) {
                    echo '<div class="alert alert-danger">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
                }
                ?>
            </div>
        </div>
    </div>
</div>
