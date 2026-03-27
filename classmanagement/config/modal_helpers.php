<?php

function getConfirmDeleteModal($id_field, $item_name = 'this item') {
    return "
    <div class='modal fade' id='confirmDeleteModal' tabindex='-1' aria-labelledby='confirmDeleteLabel' aria-hidden='true'>
        <div class='modal-dialog modal-sm'>
            <div class='modal-content'>
                <div class='modal-header' style='background-color: #4a8b6f; color: white; border: none;'>
                    <h5 class='modal-title' id='confirmDeleteLabel'>
                        <i class='fas fa-trash-alt me-2'></i>Confirm Delete
                    </h5>
                    <button type='button' class='btn-close btn-close-white' data-bs-dismiss='modal'></button>
                </div>
                <div class='modal-body'>
                    <p>Are you sure you want to delete <strong>{$item_name}</strong>? This action cannot be undone.</p>
                </div>
                <div class='modal-footer' style='border-top: 1px solid #e0e0e0;'>
                    <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Cancel</button>
                    <button type='button' class='btn' id='confirmDeleteBtn' style='background-color: #4a8b6f; color: white;'>
                        <i class='fas fa-trash-alt me-1'></i>Delete
                    </button>
                </div>
            </div>
        </div>
    </div>
    ";
}

function getConfirmEditModal($id_field = 'item_id') {
    return "
    <div class='modal fade' id='confirmEditModal' tabindex='-1' aria-labelledby='confirmEditLabel' aria-hidden='true'>
        <div class='modal-dialog modal-sm'>
            <div class='modal-content'>
                <div class='modal-header' style='background-color: #c9915f; color: white; border: none;'>
                    <h5 class='modal-title' id='confirmEditLabel'>
                        <i class='fas fa-info-circle me-2'></i>Confirm Changes
                    </h5>
                    <button type='button' class='btn-close btn-close-white' data-bs-dismiss='modal'></button>
                </div>
                <div class='modal-body'>
                    <p>Are you sure you want to save these changes?</p>
                </div>
                <div class='modal-footer' style='border-top: 1px solid #e0e0e0;'>
                    <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Cancel</button>
                    <button type='button' class='btn' id='confirmEditBtn' style='background-color: #c9915f; color: white;'>
                        <i class='fas fa-check me-1'></i>Save Changes
                    </button>
                </div>
            </div>
        </div>
    </div>
    ";
}

/**
 * Check if a section is a block section
 */
function isBlockSection($conn, $section_id) {
    try {
        $query = "SELECT is_block_section FROM sections WHERE id = :id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':id', $section_id);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result && $result['is_block_section'] == 1;
    } catch (PDOException $e) {
        return true; // Default to block section for safety
    }
}

/**
 * Get all students in a block section
 */
function getBlockSectionStudents($conn, $section_id) {
    try {
        $query = "SELECT ss.student_id, u.name, u.email 
                  FROM student_sections ss 
                  JOIN users u ON ss.student_id = u.id 
                  WHERE ss.section_id = :section_id AND ss.status = 'Active'
                  ORDER BY u.name";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':section_id', $section_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Get all subjects assigned to a section
 */
function getSectionSubjects($conn, $section_id) {
    try {
        $query = "SELECT ss.id, s.subject_name, s.subject_code, ss.max_students, ss.instructor_id
                  FROM section_subjects ss
                  JOIN subjects s ON ss.subject_id = s.id
                  WHERE ss.section_id = :section_id
                  ORDER BY s.subject_name";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':section_id', $section_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Validate block section enrollment - all students must take all section subjects
 */
function validateBlockSectionEnrollment($conn, $section_id) {
    try {
        $students = getBlockSectionStudents($conn, $section_id);
        $subjects = getSectionSubjects($conn, $section_id);
        
        if (empty($subjects)) {
            return ['valid' => true, 'message' => 'No subjects to validate.'];
        }
        
        $subject_ids = array_column($subjects, 'id');
        $invalid_students = [];
        
        foreach ($students as $student) {
            $query = "SELECT COUNT(*) as count FROM student_grades 
                     WHERE student_id = :student_id 
                     AND section_subject_id IN (" . implode(',', $subject_ids) . ")";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':student_id', $student['student_id']);
            $stmt->execute();
            $result = $stmt->fetch();
            
            if ($result['count'] !== count($subjects)) {
                $invalid_students[] = $student;
            }
        }
        
        if (!empty($invalid_students)) {
            return [
                'valid' => false,
                'message' => 'Some students are not enrolled in all section subjects.',
                'invalid_students' => $invalid_students
            ];
        }
        
        return ['valid' => true, 'message' => 'All students are properly enrolled.'];
    } catch (PDOException $e) {
        return ['valid' => false, 'message' => 'Validation error: ' . $e->getMessage()];
    }
}
?>
