<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$userRole = $_SESSION['user_role'] ?? 'Student';
?>
<aside id="sidebarNav" class="sidebar" style="background-color: #2a3a32; color: white;">
    <div class="sidebar-content" style="padding: 20px 0; flex: 1;">
        <h6 class="text-white fw-bold mb-3" style="font-size: 0.75rem; padding: 0 18px; margin-top: 0; text-transform: uppercase; letter-spacing: 0.4px; opacity: 0.7; color: #a8c7b0;">
            <i class="fas fa-bars me-2" style="font-size: 0.70rem;"></i>Navigation
        </h6>
        <nav class="nav flex-column" style="gap: 0.35rem;">
            <a href="index.php" class="nav-link text-white" style="padding: 0.75rem 18px; border-radius: 8px; transition: all 0.25s; font-size: 0.93rem; margin: 4px 10px; border-left: 3px solid transparent;">
                <i class="fas fa-home me-2" style="font-size: 0.90rem; width: 18px; color: #6fa87a;"></i><span>Dashboard</span>
            </a>

            <?php if (in_array($userRole, ['Academic Head', 'Registrar'])): ?>
                <a href="index.php?module=course_management" class="nav-link text-white" style="padding: 0.6rem 15px; border-radius: 6px; transition: all 0.2s; font-size: 0.95rem; margin: 0;">
                    <i class="fas fa-book-open me-2" style="font-size: 0.90rem; width: 20px;"></i><span>Course Management</span>
                </a>
                <a href="index.php?module=schedules" class="nav-link text-white" style="padding: 0.6rem 15px; border-radius: 6px; transition: all 0.2s; font-size: 0.95rem; margin: 0;">
                    <i class="fas fa-calendar-days me-2" style="font-size: 0.90rem; width: 20px;"></i><span>Schedules</span>
                </a>
                <a href="index.php?module=rooms" class="nav-link text-white" style="padding: 0.6rem 15px; border-radius: 6px; transition: all 0.2s; font-size: 0.95rem; margin: 0;">
                    <i class="fas fa-door-open me-2" style="font-size: 0.90rem; width: 20px;"></i><span>Rooms</span>
                </a>
            <?php endif; ?>

            <hr class="my-1 border-white-50" style="opacity: 0.3; margin-left: 15px; margin-right: 15px;">

            <?php if ($userRole === 'Faculty'): ?>
                <a href="index.php?module=my_schedule" class="nav-link text-white" style="padding: 0.65rem 16px; margin: 2px 10px; border-radius: 6px; transition: all 0.2s; font-size: 0.92rem; border-left: 2px solid transparent;">
                    <i class="fas fa-calendar me-2" style="font-size: 0.90rem; width: 18px;"></i><span>My Schedule</span>
                </a>
                <a href="index.php?module=my_classes" class="nav-link text-white" style="padding: 0.65rem 16px; margin: 2px 10px; border-radius: 6px; transition: all 0.2s; font-size: 0.92rem; border-left: 2px solid transparent;">
                    <i class="fas fa-layer-group me-2" style="font-size: 0.90rem; width: 18px;"></i><span>My Classes</span>
                </a>
            <?php elseif ($userRole === 'Student'): ?>
                <a href="index.php?module=enrolled_sections" class="nav-link text-white" style="padding: 0.65rem 16px; margin: 2px 10px; border-radius: 6px; transition: all 0.2s; font-size: 0.92rem; border-left: 2px solid transparent;">
                    <i class="fas fa-book me-2" style="font-size: 0.90rem; width: 18px;"></i><span>Enrolled</span>
                </a>
                <a href="index.php?module=my_schedule" class="nav-link text-white" style="padding: 0.65rem 16px; margin: 2px 10px; border-radius: 6px; transition: all 0.2s; font-size: 0.92rem; border-left: 2px solid transparent;">
                    <i class="fas fa-calendar me-2" style="font-size: 0.90rem; width: 18px;"></i><span>My Schedule</span>
                </a>
            <?php endif; ?>

            <hr class="my-1 border-white-50" style="opacity: 0.3; margin-left: 15px; margin-right: 15px;">
            <a href="#helpModal" class="nav-link text-white" style="padding: 0.6rem 15px; border-radius: 6px; transition: all 0.2s; font-size: 0.95rem; margin: 0;" data-bs-toggle="modal">
                <i class="fas fa-question-circle me-2" style="font-size: 0.90rem; width: 20px;"></i><span>Help</span>
            </a>
        </nav>
    </div>

    <div style="position: sticky; bottom: 0; left: 0; right: 0; padding: 16px 15px; border-top: 1px solid rgba(74, 139, 111, 0.15); background-color: #1f342a;">
        <div style="background-color: #4a8b6f; padding: 12px; border-radius: 6px; text-align: center; border: none;">
            <small class="text-white" style="display: block; margin-bottom: 6px; font-size: 0.65rem; opacity: 0.75; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; color: #d4e4d8;">Role</small>
            <span class="badge" style="background-color: <?php 
                $roleColors = [
                    'Academic Head' => '#4a8b6f',
                    'Registrar' => '#6fa87a',
                    'Faculty' => '#3498DB',
                    'Student' => '#95A5A6'
                ];
                echo $roleColors[$userRole] ?? '#666';
            ?>; color: white; padding: 0.5rem 0.75rem;">
                <?php echo htmlspecialchars($userRole); ?>
            </span>
        </div>
    </div>
</aside>

<div class="modal fade" id="helpModal" tabindex="-1" aria-labelledby="helpModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background-color: var(--primary-green); color: white;">
                <h5 class="modal-title" id="helpModalLabel">Help & Documentation</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h6>Welcome to Class Scheduling System</h6>
                <p>This system helps manage academic schedules, sections, and resources efficiently.</p>

                <h6 class="mt-3">Your Role: <span class="badge" style="background-color: var(--accent-green);"><?php echo htmlspecialchars($userRole); ?></span></h6>

                <?php
                if ($userRole === 'Academic Head') {
                    echo '<p><strong>As Academic Head, you have:</strong></p>
                    <ul>
                        <li>Full access to all system features</li>
                        <li>Ability to create and manage sections</li>
                        <li>Power to create and modify schedules</li>
                        <li>Authority to manage instructors and rooms</li>
                        <li>Access to all reports and analytics</li>
                    </ul>';
                } elseif ($userRole === 'Registrar') {
                    echo '<p><strong>As Registrar, you can:</strong></p>
                    <ul>
                        <li>Create and manage class schedules</li>
                        <li>Manage sections and subject assignments</li>
                        <li>Assign instructors to sections</li>
                        <li>Monitor room availability</li>
                        <li>Generate timetables and reports</li>
                        <li>Check for schedule conflicts</li>
                    </ul>';
                } elseif ($userRole === 'Faculty') {
                    echo '<p><strong>As Faculty, you can:</strong></p>
                    <ul>
                        <li>View your assigned sections</li>
                        <li>Check your teaching schedule</li>
                        <li>See your class roster</li>
                        <li>View room assignments</li>
                        <li>Note: You cannot modify any data</li>
                    </ul>';
                } else {
                    echo '<p><strong>As Student, you can:</strong></p>
                    <ul>
                        <li>View your enrolled sections</li>
                        <li>Check your class schedule</li>
                        <li>See class locations</li>
                        <li>View instructor information</li>
                        <li>Note: You cannot modify any data</li>
                    </ul>';
                }
                ?>

                <hr>
                <h6 class="mt-3">Need Help?</h6>
                <p>For technical support or questions, contact the Academic Head or IT Support Team.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<style>
.sidebar a:hover {
    background-color: var(--accent-green) !important;
    color: white !important;
}

.sidebar a.active {
    background-color: var(--accent-green) !important;
    border-left: 4px solid white;
}
</style>
