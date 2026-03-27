<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$rolePermissions = [
    'dashboard' => ['Academic Head', 'Registrar', 'Faculty', 'Student'],
    'sections' => ['Academic Head', 'Registrar'],
    'schedules' => ['Academic Head', 'Registrar'],
    'rooms' => ['Academic Head', 'Registrar'],
    'instructors' => ['Academic Head', 'Registrar'],
    'subjects' => ['Academic Head', 'Registrar'],
    'my_schedule' => ['Faculty', 'Student'],
    'my_classes' => ['Faculty'],
    'enrolled_sections' => ['Student'],
];

function checkModuleAccess($module) {
    global $rolePermissions;

    $userRole = $_SESSION['user_role'] ?? '';
    
    if (!isset($rolePermissions[$module])) {
        return true;
    }
    
    return in_array($userRole, $rolePermissions[$module]);
}

function hasRole($role) {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === $role;
}

function hasRoles($roles) {
    if (!isset($_SESSION['user_role'])) {
        return false;
    }
    return in_array($_SESSION['user_role'], $roles);
}

function getUserName() {
    return $_SESSION['user_name'] ?? 'User';
}

function getUserRole() {
    return $_SESSION['user_role'] ?? 'Unknown';
}

function getRoleBadgeColor() {
    $role = $_SESSION['user_role'] ?? '';
    
    switch($role) {
        case 'Academic Head':
            return '#2E6F40';
        case 'Registrar':
            return '#68BA7F';
        case 'Faculty':
            return '#3498DB';
        case 'Student':
            return '#95A5A6';
        default:
            return '#666';
    }
}

function restrictAccess($allowedRoles) {
    $userRole = $_SESSION['user_role'] ?? '';
    
    if (!in_array($userRole, $allowedRoles)) {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-lock me-2"></i>
            <strong>Access Denied!</strong> Your role (' . htmlspecialchars($userRole) . ') does not have permission to access this page.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>';
        exit();
    }
}

$sessionTimeout = 30 * 60;
if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time']) > $sessionTimeout) {
    session_destroy();
    header('Location: login.php?expired=1');
    exit();
}

$_SESSION['login_time'] = time();
?>
