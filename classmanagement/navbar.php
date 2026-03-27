<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$userName = $_SESSION['user_name'] ?? 'User';
$userEmail = $_SESSION['user_email'] ?? 'N/A';
$userRole = $_SESSION['user_role'] ?? 'Unknown';

$roleColors = [
    'Academic Head' => '#16a34a',
    'Registrar' => '#22c55e',
    'Faculty' => '#3b82f6',
    'Student' => '#6b7280'
];
$roleColor = $roleColors[$userRole] ?? '#666';

// Module titles mapping
$moduleTitles = [
    'dashboard' => 'CLASS SCHEDULING & SECTION MANAGEMENT',
    'sections' => 'Sections',
    'schedules' => 'Schedules',
    'rooms' => 'Rooms',
    'instructors' => 'Instructors',
    'subjects' => 'Subjects',
    'my_schedule' => 'My Schedule',
    'my_classes' => 'My Classes',
    'enrolled_sections' => 'Enrolled Sections'
];

$currentModule = isset($_GET['module']) ? $_GET['module'] : 'dashboard';
$pageTitle = $moduleTitles[$currentModule] ?? 'Dashboard';
?>
<nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(135deg, rgba(21, 128, 61, 0.95) 0%, rgba(22, 101, 52, 0.95) 100%); height: 80px; padding: 0 !important; margin: 0; width: 100%; box-shadow: 0 8px 32px rgba(22, 163, 74, 0.3); border-bottom: none;">
    <div class="container-fluid" style="padding: 0 2rem; margin: 0; display: flex; align-items: center; height: 100%;">
        <a class="navbar-brand fw-bold" href="index.php" style="margin-bottom: 0; margin-right: auto; white-space: nowrap; color: #CFFFDC !important; font-size: 1.35rem; letter-spacing: -0.5px; transition: all 0.3s ease;">
            <i class="fas fa-graduation-cap me-2"></i><span class="d-none d-lg-inline"><?php echo htmlspecialchars($pageTitle); ?></span>
        </a>
        <button class="navbar-toggler me-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav" style="flex-grow: 0;">
            <ul class="navbar-nav ms-auto" style="padding-right: 2rem;">
                <li class="nav-item">
                    <a class="nav-link" href="index.php" style="color: white !important; transition: all 0.3s ease;">
                        <i class="fas fa-home me-1"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#helpModal" style="cursor: pointer; color: white !important; transition: all 0.3s ease;">
                        <i class="fas fa-question-circle me-1"></i>Help
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: white !important; transition: all 0.3s ease;">
                        <i class="fas fa-user-circle me-1"></i><?php echo htmlspecialchars(explode(' ', $userName)[0]); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown" style="border-radius: 12px; box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);">
                        <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#profileModal">
                            <i class="fas fa-user me-2"></i>My Profile
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#logoutConfirmModal" style="color: #16a34a;">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="modal fade" id="profileModal" tabindex="-1" aria-labelledby="profileModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 16px; border: none;">
            <div class="modal-header" style="background: linear-gradient(135deg, #16a34a 0%, #15803d 100%); color: white; border: none;">
                <h5 class="modal-title" id="profileModalLabel">
                    <i class="fas fa-user-circle me-2"></i>User Profile
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border-radius: 50%; margin: 0 auto; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: #16a34a;">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
                <hr>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($userName); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($userEmail); ?></p>
                <p style="margin-bottom: 0;">
                    <strong>Role:</strong> 
                    <span class="badge" style="background-color: <?php echo $roleColor; ?>; color: white; padding: 0.5rem 0.75rem; border-radius: 20px;">
                        <?php echo htmlspecialchars($userRole); ?>
                    </span>
                </p>
                <hr>
                <div style="background: #f0fdf4; padding: 1rem; border-radius: 12px; border-left: 4px solid #16a34a;">
                    <h6 style="color: #166534; margin-bottom: 0.5rem;">
                        <i class="fas fa-info-circle me-2"></i>Permissions
                    </h6>
                    <ul style="margin: 0; padding-left: 1.5rem; font-size: 0.9rem;">
                        <?php
                        if ($userRole === 'Academic Head') {
                            echo '<li>Full system access</li>';
                            echo '<li>Manage all sections & schedules</li>';
                            echo '<li>Manage instructors & rooms</li>';
                            echo '<li>View all reports</li>';
                        } elseif ($userRole === 'Registrar') {
                            echo '<li>Manage schedules & conflicts</li>';
                            echo '<li>Manage sections & rooms</li>';
                            echo '<li>Monitor instructor loads</li>';
                            echo '<li>Generate timetables</li>';
                        } elseif ($userRole === 'Faculty') {
                            echo '<li>View assigned sections</li>';
                            echo '<li>View personal schedule</li>';
                            echo '<li>View student list</li>';
                            echo '<li>No editing permissions</li>';
                        } else {
                            echo '<li>View enrolled sections</li>';
                            echo '<li>View class schedules</li>';
                            echo '<li>View timetable</li>';
                            echo '<li>No editing permissions</li>';
                        }
                        ?>
                    </ul>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #e0e0e0;">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class='modal fade' id='logoutConfirmModal' tabindex='-1' aria-labelledby='logoutConfirmLabel' aria-hidden='true'>
    <div class='modal-dialog modal-sm'>
        <div class='modal-content' style='border-radius: 16px; border: none; box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);'>
            <div class='modal-header' style='background: linear-gradient(135deg, #16a34a 0%, #15803d 100%); color: white; border: none;'>
                <h5 class='modal-title' id='logoutConfirmLabel'>
                    <i class='fas fa-sign-out-alt me-2'></i>Confirm Logout
                </h5>
                <button type='button' class='btn-close btn-close-white' data-bs-dismiss='modal'></button>
            </div>
            <div class='modal-body'>
                <i class='fas fa-question-circle' style='color: #f59e0b; font-size: 2rem; display: block; margin-bottom: 1rem; text-align: center;'></i>
                <p style='text-align: center; margin-bottom: 0;'>Are you sure you want to logout?</p>
            </div>
            <div class='modal-footer' style='border-top: 1px solid #e0e0e0; background-color: #f3f4f6;'>
                <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Cancel</button>
                <a href='logout.php' class='btn' style='background: linear-gradient(135deg, #16a34a 0%, #15803d 100%); color: white; box-shadow: 0 4px 15px rgba(22, 163, 74, 0.3);'>
                    <i class='fas fa-sign-out-alt me-1'></i>Logout
                </a>
            </div>
        </div>
    </div>
</div>