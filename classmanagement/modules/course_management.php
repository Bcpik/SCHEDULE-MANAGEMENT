<?php
require_once 'config/db.php';
require_once 'config/modal_helpers.php';

/**
 * Unified Course Management Module
 * Combines: Sections, Subjects, and Instructors
 */

$activeTab = isset($_GET['tab']) ? $_GET['tab'] : 'subjects';
?>

<style>
    .nav-tabs {
        border-bottom: 2px solid #16a34a !important;
        gap: 8px;
    }

    .nav-tabs .nav-link {
        color: #6b7280 !important;
        border: none !important;
        border-bottom: 3px solid transparent !important;
        padding: 12px 20px !important;
        font-weight: 600 !important;
        transition: all 0.3s ease !important;
        cursor: pointer;
    }

    .nav-tabs .nav-link:hover {
        color: #16a34a !important;
    }

    .nav-tabs .nav-link.active {
        color: #16a34a !important;
        border-bottom-color: #16a34a !important;
        background: transparent !important;
    }

    .tab-content {
        padding-top: 24px;
    }

    .tab-pane {
        animation: fadeIn 0.3s ease-in;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<!-- Tabs Navigation -->
<div style="display: flex; gap: 8px; margin-bottom: 24px; border-bottom: 2px solid #e5e7eb;">
    <a href="?module=course_management&tab=subjects" 
       class="nav-link <?php echo $activeTab === 'subjects' ? 'active' : ''; ?>" 
       style="padding: 12px 20px; border-bottom: 3px solid <?php echo $activeTab === 'subjects' ? '#16a34a' : 'transparent'; ?>; color: <?php echo $activeTab === 'subjects' ? '#16a34a' : '#6b7280'; ?>; font-weight: 600; cursor: pointer; border: none;">
        <i class="fas fa-book me-2"></i>Subjects
    </a>
    <a href="?module=course_management&tab=sections" 
       class="nav-link <?php echo $activeTab === 'sections' ? 'active' : ''; ?>" 
       style="padding: 12px 20px; border-bottom: 3px solid <?php echo $activeTab === 'sections' ? '#16a34a' : 'transparent'; ?>; color: <?php echo $activeTab === 'sections' ? '#16a34a' : '#6b7280'; ?>; font-weight: 600; cursor: pointer; border: none;">
        <i class="fas fa-layer-group me-2"></i>Sections
    </a>
</div>

<!-- Tab Content -->
<div class="tab-content">
    <!-- Subjects Tab -->
    <?php if ($activeTab === 'subjects'): ?>
        <div class="tab-pane active">
            <?php include 'subjects.php'; ?>
        </div>
    <?php endif; ?>

    <!-- Sections Tab -->
    <?php if ($activeTab === 'sections'): ?>
        <div class="tab-pane active">
            <?php include 'sections.php'; ?>
        </div>
    <?php endif; ?>
</div>
