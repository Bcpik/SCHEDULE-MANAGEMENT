<?php
require_once 'config/session_check.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        :root {
            --primary: #16a34a;
            --primary-dark: #15803d;
            --light-green: #f0fdf4;
            --light-green-2: #dcfce7;
            --accent-green: #4ade80;
        }

        body {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 50%, #bbf7d0 100%);
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }



        .step-arrow {
            position: relative;
            background: #e5e7eb;
            clip-path: polygon(0% 0%, 95% 0%, 100% 50%, 95% 100%, 0% 100%, 5% 50%);
            cursor: pointer;
            transition: all 0.3s ease;
            padding: 8px 24px;
            font-size: 13px;
            font-weight: 600;
            min-height: 44px;
            flex: 1;
            min-width: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: #374151;
        }

        .step-arrow:hover:not(.active) {
            background: #d1d5db;
            transform: translateY(-2px);
        }

        .step-arrow.active {
            background: #16a34a;
            color: white;
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.3);
        }

        .step-arrow:first-child {
            clip-path: polygon(0% 0%, 95% 0%, 100% 50%, 95% 100%, 0% 100%);
        }

        .step-arrow:last-child {
            clip-path: polygon(0% 0%, 95% 0%, 100% 50%, 95% 100%, 0% 100%, 5% 50%);
        }

        .main-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 32px;
        }

        .page-section {
            display: none;
            animation: fadeIn 0.4s ease-in;
        }

        .page-section.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .module-card {
            background: white;
            border: 2px solid #16a34a;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            min-height: 600px;
        }

        .text-white {
            color: white !important;
        }


    </style>
</head>
<body>
    <div style="display: flex; flex-direction: column; height: 100vh;">
        <!-- Navigation Bar -->
        <?php include 'navbar.php'; ?>

        <main style="flex: 1; overflow-y: auto; background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 50%, #bbf7d0 100%);">
            <div class="main-container" style="padding-top: 32px; padding-bottom: 32px;">
                <!-- Module Navigation (Step Arrows) -->
                <div style="display: flex; gap: 12px; margin-bottom: 32px; flex-wrap: wrap; justify-content: center; margin: 0 auto 60px auto; width: 100%;">
                    <a href="?module=course_management" class="step-arrow" id="step-course_management">
                        Course Management
                    </a>
                    <a href="?module=schedules" class="step-arrow" id="step-schedules">
                        Schedules
                    </a>
                    <a href="?module=instructors" class="step-arrow" id="step-instructors">
                        Teacher Loading Management
                    </a>
                    <a href="?module=rooms" class="step-arrow" id="step-rooms">
                        Rooms
                    </a>
                </div>

                <!-- Module Content -->
                <div class="module-card">
                    <?php
                    $module = isset($_GET['module']) ? $_GET['module'] : 'dashboard';

                    // Highlight active step
                    echo '<script>
                        document.getElementById("step-' . htmlspecialchars($module) . '")?.classList.add("active");
                    </script>';

                    if (!checkModuleAccess($module)) {
                        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-lock me-2"></i>
                            <strong>Access Denied!</strong> Your role (' . htmlspecialchars(getUserRole()) . ') does not have permission to access this module.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>';
                    } else {
                        switch ($module) {
                            case 'course_management':
                                restrictAccess(['Academic Head', 'Registrar']);
                                require_once 'config/db.php';
                                include 'modules/course_management.php';
                                break;
                            case 'sections':
                                restrictAccess(['Academic Head', 'Registrar']);
                                require_once 'config/db.php';
                                include 'modules/sections.php';
                                break;
                            case 'schedules':
                                restrictAccess(['Academic Head', 'Registrar']);
                                require_once 'config/db.php';
                                include 'modules/schedules.php';
                                break;
                            case 'rooms':
                                restrictAccess(['Academic Head', 'Registrar']);
                                require_once 'config/db.php';
                                include 'modules/rooms.php';
                                break;
                            case 'instructors':
                                restrictAccess(['Academic Head', 'Registrar']);
                                require_once 'config/db.php';
                                include 'modules/instructors.php';
                                break;
                            case 'subjects':
                                restrictAccess(['Academic Head', 'Registrar']);
                                require_once 'config/db.php';
                                include 'modules/subjects.php';
                                break;
                            case 'my_schedule':
                                restrictAccess(['Faculty', 'Student']);
                                require_once 'config/db.php';
                                include 'modules/my_schedule.php';
                                break;
                            case 'my_classes':
                                restrictAccess(['Faculty']);
                                require_once 'config/db.php';
                                include 'modules/my_classes.php';
                                break;
                            case 'enrolled_sections':
                                restrictAccess(['Student']);
                                require_once 'config/db.php';
                                include 'modules/enrolled_sections.php';
                                break;
                            default:
                                require_once 'config/db.php';
                                include 'dashboard.php';
                                break;
                        }
                    }
                    ?>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/script.js"></script>
</body>
</html>
