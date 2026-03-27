<?php
/**
 * My Classes Module
 * Display Faculty's assigned classes with year level & academic year filters
 * Uses new section_subjects structure
 */

$userId = $_SESSION['user_id'] ?? 0;

// Get instructor ID for current user
$instructorId = null;
try {
    $instrStmt = $conn->prepare("SELECT instructor_id FROM users WHERE id = :user_id LIMIT 1");
    $instrStmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
    $instrStmt->execute();
    $result = $instrStmt->fetch();
    $instructorId = $result['instructor_id'] ?? null;
} catch (PDOException $e) {
    // Silent fail
}

// Get all available year levels (through section_subjects)
$yearLevels = [];
try {
    if ($instructorId) {
        $yearQuery = "SELECT DISTINCT sec.year_level 
                      FROM sections sec
                      JOIN section_subjects ss ON sec.id = ss.section_id
                      WHERE ss.instructor_id = :instructor_id
                      ORDER BY sec.year_level ASC";
        $yearStmt = $conn->prepare($yearQuery);
        $yearStmt->bindParam(':instructor_id', $instructorId, PDO::PARAM_INT);
        $yearStmt->execute();
        $yearLevels = $yearStmt->fetchAll(PDO::FETCH_COLUMN);
    }
} catch (PDOException $e) {
    // Silent fail, will handle in main query
}

// Get all available academic years
$academicYears = [];
try {
    if ($instructorId) {
        $academicYearQuery = "SELECT DISTINCT sec.academic_year 
                              FROM sections sec
                              JOIN section_subjects ss ON sec.id = ss.section_id
                              WHERE ss.instructor_id = :instructor_id
                              AND sec.academic_year IS NOT NULL
                              ORDER BY sec.academic_year DESC";
        $academicYearStmt = $conn->prepare($academicYearQuery);
        $academicYearStmt->bindParam(':instructor_id', $instructorId, PDO::PARAM_INT);
        $academicYearStmt->execute();
        $academicYears = $academicYearStmt->fetchAll(PDO::FETCH_COLUMN);
    }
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
                <!-- Filter Section -->
                <div class="filter-section">
                    <label for="yearLevelFilter">Filter by Year Level:</label>
                    <select id="yearLevelFilter" class="form-select" style="border: 2px solid #16a34a; border-radius: 6px;">
                        <option value="">All Years</option>
                        <?php 
                        foreach ($yearLevels as $year) {
                            echo '<option value="' . htmlspecialchars($year) . '">Year ' . htmlspecialchars($year) . '</option>';
                        }
                        ?>
                    </select>

                    <label for="academicYearFilter">Filter by Academic Year:</label>
                    <select id="academicYearFilter" class="form-select" style="border: 2px solid #16a34a; border-radius: 6px;">
                        <option value="">All Years</option>
                        <?php 
                        foreach ($academicYears as $year) {
                            echo '<option value="' . htmlspecialchars($year) . '">' . htmlspecialchars($year) . '</option>';
                        }
                        ?>
                    </select>

                    <button id="searchBtn" class="btn btn-success" style="background-color: #16a34a; border-color: #16a34a;">
                        <i class="fas fa-search"></i> Search
                    </button>

                    <div class="loading-spinner" id="loadingSpinner">
                        <div class="spinner"></div>
                        <span>Loading...</span>
                    </div>
                </div>

                <!-- Table Container -->
                <div id="classesTableContainer">
                    <?php
                    try {
                        if (!$instructorId) {
                            echo '<p class="text-muted">No instructor assignment found for your account.</p>';
                        } else {
                            $query = "SELECT 
                                        ss.id as section_subject_id,
                                        sec.id as section_id,
                                        sec.section_name,
                                        sub.subject_name,
                                        sub.subject_code,
                                        sec.year_level,
                                        sec.academic_year,
                                        ss.max_students,
                                        COUNT(DISTINCT enr.student_id) as enrolled_count
                                    FROM section_subjects ss
                                    JOIN sections sec ON ss.section_id = sec.id
                                    JOIN subjects sub ON ss.subject_id = sub.id
                                    LEFT JOIN student_sections enr ON sec.id = enr.section_id
                                    WHERE ss.instructor_id = :instructor_id
                                    GROUP BY ss.id, sec.id, sec.section_name, sub.subject_name, sub.subject_code, sec.year_level, sec.academic_year, ss.max_students
                                    ORDER BY sec.academic_year DESC, sec.year_level, sec.section_name";
                            
                            $stmt = $conn->prepare($query);
                            $stmt->bindParam(':instructor_id', $instructorId, PDO::PARAM_INT);
                            $stmt->execute();
                            $classes = $stmt->fetchAll();
                            
                            if (empty($classes)) {
                                echo '<p class="text-muted">No assigned classes found.</p>';
                            } else {
                                include 'components/classes_table.php';
                            }
                        }
                    } catch (PDOException $e) {
                        echo '<div class="alert alert-danger">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const yearFilter = document.getElementById('yearLevelFilter');
        const academicYearFilter = document.getElementById('academicYearFilter');
        const loadingSpinner = document.getElementById('loadingSpinner');
        const tableContainer = document.getElementById('classesTableContainer');

        function fetchClasses() {
            const yearLevel = yearFilter.value;
            const academicYear = academicYearFilter.value;
            
            loadingSpinner.classList.add('active');

            const params = new URLSearchParams();
            if (yearLevel) {
                params.append('year', yearLevel);
            }
            if (academicYear) {
                params.append('academic_year', academicYear);
            }

            fetch('modules/get_my_classes.php?' + params.toString())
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
                            tableContainer.innerHTML = '<p class="text-muted">No classes found for the selected filters.</p>';
                        } else {
                            // Render table
                            let tableHTML = `
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Section</th>
                                                <th>Subject Code</th>
                                                <th>Subject Name</th>
                                                <th>Year Level</th>
                                                <th>Academic Year</th>
                                                <th>Enrolled</th>
                                                <th>Max Capacity</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>`;
                            
                            result.data.forEach(classItem => {
                                tableHTML += `
                                    <tr>
                                        <td><strong>${escapeHtml(classItem.section_name)}</strong></td>
                                        <td>${escapeHtml(classItem.subject_code)}</td>
                                        <td>${escapeHtml(classItem.subject_name)}</td>
                                        <td>${escapeHtml(classItem.year_level)}</td>
                                        <td>${escapeHtml(classItem.academic_year || 'N/A')}</td>
                                        <td>
                                            <span class="badge bg-info">${classItem.enrolled_count}</span>
                                        </td>
                                        <td>${classItem.max_students}</td>
                                        <td>
                                            <a href="index.php?module=sections&section_id=${classItem.id}" class="btn btn-sm btn-outline-primary">View Details</a>
                                        </td>
                                    </tr>`;
                            });
                            
                            tableHTML += `</tbody></table></div>`;
                            tableContainer.innerHTML = tableHTML;
                        }
                    } else {
                        tableContainer.innerHTML = '<div class="alert alert-danger">Error: ' + escapeHtml(result.error) + '</div>';
                    }
                })
                .catch(error => {
                    loadingSpinner.classList.remove('active');
                    console.error('Error:', error);
                    tableContainer.innerHTML = '<div class="alert alert-danger">Error loading classes. Please try again.</div>';
                });
        }

        const searchBtn = document.getElementById('searchBtn');
        searchBtn.addEventListener('click', fetchClasses);

        // Allow Enter key in dropdowns
        yearFilter.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') fetchClasses();
        });
        academicYearFilter.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') fetchClasses();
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
