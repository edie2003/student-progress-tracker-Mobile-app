<?php

// STUDENT PROGRESS TRACKER - INPUT VALIDATION RULES


/**
 * Check if fields are present and not empty
 */
function validateRequired($data, $fields) {
    $errors = [];
    foreach ($fields as $field) {
        $value = $data[$field] ?? '';
        if (empty($value)) {
            $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required';
        }
    }
    return $errors;
}

/**
 * Validate student registration
 */
function validateStudentRegistration($data) {
    $errors = [];
    
    $required = ['full_name', 'email', 'password'];
    $requiredErrors = validateRequired($data, $required);
    $errors = array_merge($errors, $requiredErrors);
    
    if (!empty($data['email']) && !isValidEmail($data['email'])) {
        $errors[] = 'Valid email is required';
    }
    
    if (!empty($data['password']) && !isValidPassword($data['password'])) {
        $errors[] = 'Password must be 8-16 characters and include uppercase, lowercase, a number, and a special character, with no spaces';
    }
    
    return $errors;
}

/**
 * Validate instructor registration
 */
function validateInstructorRegistration($data) {
    $errors = [];
    
    $required = ['full_name', 'email', 'password', 'employee_number'];
    $requiredErrors = validateRequired($data, $required);
    $errors = array_merge($errors, $requiredErrors);
    
    if (!empty($data['email']) && !isValidEmail($data['email'])) {
        $errors[] = 'Valid email is required';
    }
    
    if (!empty($data['password']) && !isValidPassword($data['password'])) {
        $errors[] = 'Password must be 8-16 characters and include uppercase, lowercase, a number, and a special character, with no spaces';
    }
    
    return $errors;
}

/**
 * Validate attendance check-in
 */
function validateCheckIn($data) {
    $errors = [];
    
    $required = ['qr_code'];
    $requiredErrors = validateRequired($data, $required);
    $errors = array_merge($errors, $requiredErrors);
    
    return $errors;
}

/**
 * Validate grade entry
 */
function validateGradeEntry($data) {
    $errors = [];
    
    $required = ['student_id', 'module_id', 'assessment_type', 'score', 'total_marks'];
    $requiredErrors = validateRequired($data, $required);
    $errors = array_merge($errors, $requiredErrors);
    
    if (isset($data['score']) && isset($data['total_marks'])) {
        if ($data['score'] < 0) {
            $errors[] = 'Score cannot be negative';
        }
        if ($data['total_marks'] <= 0) {
            $errors[] = 'Total marks must be greater than 0';
        }
        if ($data['score'] > $data['total_marks']) {
            $errors[] = 'Score cannot exceed total marks';
        }
    }
    
    return $errors;
}

/**
 * Validate leave request
 */
function validateLeaveRequest($data) {
    $errors = [];
    
    $required = ['start_date', 'end_date', 'reason'];
    $requiredErrors = validateRequired($data, $required);
    $errors = array_merge($errors, $requiredErrors);
    
    if (!empty($data['start_date']) && !empty($data['end_date'])) {
        if ($data['end_date'] < $data['start_date']) {
            $errors[] = 'End date must be after start date';
        }
    }
    
    return $errors;
}

/**
 * Validate course creation
 */
function validateCourse($data) {
    $errors = [];
    
    $required = ['course_code', 'course_name', 'duration_weeks', 'department_id'];
    $requiredErrors = validateRequired($data, $required);
    $errors = array_merge($errors, $requiredErrors);
    
    if (isset($data['duration_weeks']) && $data['duration_weeks'] <= 0) {
        $errors[] = 'Duration must be greater than 0';
    }
    
    return $errors;
}

/**
 * Validate module creation
 */
function validateModule($data) {
    $errors = [];
    
    $required = ['module_code', 'module_name', 'course_id', 'instructor_id'];
    $requiredErrors = validateRequired($data, $required);
    $errors = array_merge($errors, $requiredErrors);
    
    return $errors;
}
?>