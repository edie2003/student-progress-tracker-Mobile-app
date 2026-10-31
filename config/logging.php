<?php

// ACTIVITY LOGGING HELPER FUNCTIONS


/**
 * Log an activity to the activity_logs table
 * 
 * @param int $userId User performing the action
 * @param string $action create, update, delete, view, login, logout, approve, etc.
 * @param string $entityType student, grade, attendance, assignment, etc.
 * @param int|null $entityId ID of the entity being acted upon
 * @param array $options Additional options
 */
function logActivity($userId, $action, $entityType, $entityId = null, $options = []) {
    global $pdo;
    
    try {
        // Get user details
        $userStmt = $pdo->prepare("SELECT full_name, role FROM users WHERE user_id = ?");
        $userStmt->execute([$userId]);
        $user = $userStmt->fetch();
        
        if (!$user) {
            return false;
        }
        
        // Prepare data
        $actorName = $user['full_name'] ?? 'Unknown';
        $actorRole = $user['role'] ?? 'unknown';
        $resourceName = $options['resource_name'] ?? null;
        $resourceDetails = !empty($options['resource_details']) ? json_encode($options['resource_details']) : null;
        $oldValues = !empty($options['old_values']) ? json_encode($options['old_values']) : null;
        $newValues = !empty($options['new_values']) ? json_encode($options['new_values']) : null;
        $ipAddress = $options['ip_address'] ?? getClientIP();
        $userAgent = $options['user_agent'] ?? ($_SERVER['HTTP_USER_AGENT'] ?? null);
        $httpMethod = $options['http_method'] ?? $_SERVER['REQUEST_METHOD'] ?? 'UNKNOWN';
        $apiEndpoint = $options['api_endpoint'] ?? ($_GET['action'] ?? null);
        $statusCode = $options['status_code'] ?? 200;
        $status = $options['status'] ?? 'success';
        $message = $options['message'] ?? null;
        $durationMs = $options['duration_ms'] ?? null;
        
        // Insert into activity_logs
        $stmt = $pdo->prepare("
            INSERT INTO activity_logs (
                user_id, actor_role, actor_name,
                action, entity_type, entity_id,
                resource_name, resource_details,
                old_values, new_values,
                ip_address, user_agent,
                http_method, api_endpoint,
                status_code, status, message,
                duration_ms,
                created_at
            ) VALUES (
                ?, ?, ?,
                ?, ?, ?,
                ?, ?,
                ?, ?,
                ?, ?,
                ?, ?,
                ?, ?, ?,
                ?,
                NOW()
            )
        ");
        
        return $stmt->execute([
            $userId, $actorRole, $actorName,
            $action, $entityType, $entityId,
            $resourceName, $resourceDetails,
            $oldValues, $newValues,
            $ipAddress, $userAgent,
            $httpMethod, $apiEndpoint,
            $statusCode, $status, $message,
            $durationMs
        ]);
    } catch (Exception $e) {
        error_log("Activity logging error: " . $e->getMessage());
        return false;
    }
}

/**
 * Log grade changes
 */
function logGradeChange($gradeId, $studentId, $moduleId, $changedBy, $oldGrade, $newGrade, $reason = null) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            INSERT INTO grade_change_history (
                grade_id, student_id, module_id,
                changed_by,
                old_score, new_score,
                old_letter_grade, new_letter_grade,
                reason, changed_at
            ) VALUES (
                ?, ?, ?,
                ?,
                ?, ?,
                ?, ?,
                ?, NOW()
            )
        ");
        
        return $stmt->execute([
            $gradeId, $studentId, $moduleId,
            $changedBy,
            $oldGrade['score'] ?? null, $newGrade['score'] ?? null,
            $oldGrade['letter_grade'] ?? null, $newGrade['letter_grade'] ?? null,
            $reason
        ]);
    } catch (Exception $e) {
        error_log("Grade change logging error: " . $e->getMessage());
        return false;
    }
}

/**
 * Log attendance changes
 */
function logAttendanceChange($attendanceId, $studentId, $changedBy, $oldStatus, $newStatus, $reason = null) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            INSERT INTO attendance_change_history (
                attendance_id, student_id,
                changed_by,
                old_status, new_status,
                reason, changed_at
            ) VALUES (
                ?, ?,
                ?,
                ?, ?,
                ?, NOW()
            )
        ");
        
        return $stmt->execute([
            $attendanceId, $studentId,
            $changedBy,
            $oldStatus, $newStatus,
            $reason
        ]);
    } catch (Exception $e) {
        error_log("Attendance change logging error: " . $e->getMessage());
        return false;
    }
}

/**
 * Log user session (login/logout)
 */
function logUserSession($userId, $action, $status = 'success', $reason = null) {
    global $pdo;
    
    try {
        $ipAddress = getClientIP();
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;
        
        $stmt = $pdo->prepare("
            INSERT INTO user_session_logs (
                user_id, action,
                ip_address, user_agent,
                status, reason,
                login_time, created_at
            ) VALUES (
                ?, ?,
                ?, ?,
                ?, ?,
                NOW(), NOW()
            )
        ");
        
        return $stmt->execute([
            $userId, $action,
            $ipAddress, $userAgent,
            $status, $reason
        ]);
    } catch (Exception $e) {
        error_log("User session logging error: " . $e->getMessage());
        return false;
    }
}

/**
 * Log deletion with data backup
 */
function logDeletion($entityType, $entityId, $entityName, $deletedBy, $deletedData = null, $reason = null) {
    global $pdo;
    
    try {
        $deletedDataJson = !empty($deletedData) ? json_encode($deletedData) : null;
        
        $stmt = $pdo->prepare("
            INSERT INTO deletion_logs (
                entity_type, entity_id, entity_name,
                deleted_by, deletion_reason,
                deleted_data, deleted_at
            ) VALUES (
                ?, ?, ?,
                ?, ?,
                ?, NOW()
            )
        ");
        
        return $stmt->execute([
            $entityType, $entityId, $entityName,
            $deletedBy, $reason,
            $deletedDataJson
        ]);
    } catch (Exception $e) {
        error_log("Deletion logging error: " . $e->getMessage());
        return false;
    }
}

/**
 * Log settings changes
 */
function logSettingChange($settingId, $settingKey, $oldValue, $newValue, $changedBy) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            INSERT INTO settings_change_history (
                setting_id, setting_key,
                old_value, new_value,
                changed_by, changed_at
            ) VALUES (
                ?, ?,
                ?, ?,
                ?, NOW()
            )
        ");
        
        return $stmt->execute([
            $settingId, $settingKey,
            $oldValue, $newValue,
            $changedBy
        ]);
    } catch (Exception $e) {
        error_log("Settings change logging error: " . $e->getMessage());
        return false;
    }
}

/**
 * Log approval actions
 */
function logApprovalAction($userId, $action, $performedBy, $reason = null, $details = null) {
    global $pdo;
    
    try {
        $detailsJson = !empty($details) ? json_encode($details) : null;
        $ipAddress = getClientIP();
        
        $stmt = $pdo->prepare("
            INSERT INTO approval_log (
                user_id, action, performed_by,
                reason, details, ip_address,
                created_at
            ) VALUES (
                ?, ?, ?,
                ?, ?, ?,
                NOW()
            )
        ");
        
        return $stmt->execute([
            $userId, $action, $performedBy,
            $reason, $detailsJson, $ipAddress
        ]);
    } catch (Exception $e) {
        error_log("Approval logging error: " . $e->getMessage());
        return false;
    }
}

/**
 * Get activity logs for a specific user
 */
function getUserActivityLogs($userId, $limit = 50, $offset = 0) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT *
            FROM activity_logs
            WHERE user_id = ?
            ORDER BY created_at DESC
            LIMIT ? OFFSET ?
        ");
        
        $stmt->execute([$userId, $limit, $offset]);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Error fetching user activity logs: " . $e->getMessage());
        return [];
    }
}

/**
 * Get activity logs for a specific entity
 */
function getEntityActivityLogs($entityType, $entityId, $limit = 50) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT *
            FROM activity_logs
            WHERE entity_type = ? AND entity_id = ?
            ORDER BY created_at DESC
            LIMIT ?
        ");
        
        $stmt->execute([$entityType, $entityId, $limit]);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Error fetching entity activity logs: " . $e->getMessage());
        return [];
    }
}

/**
 * Get all activity logs (admin only)
 */
function getAllActivityLogs($filters = [], $limit = 100, $offset = 0) {
    global $pdo;
    
    try {
        $query = "SELECT * FROM activity_logs WHERE 1=1";
        $params = [];
        
        // Filter by action
        if (!empty($filters['action'])) {
            $query .= " AND action = ?";
            $params[] = $filters['action'];
        }
        
        // Filter by entity type
        if (!empty($filters['entity_type'])) {
            $query .= " AND entity_type = ?";
            $params[] = $filters['entity_type'];
        }
        
        // Filter by user
        if (!empty($filters['user_id'])) {
            $query .= " AND user_id = ?";
            $params[] = $filters['user_id'];
        }
        
        // Filter by date range
        if (!empty($filters['start_date'])) {
            $query .= " AND DATE(created_at) >= ?";
            $params[] = $filters['start_date'];
        }
        
        if (!empty($filters['end_date'])) {
            $query .= " AND DATE(created_at) <= ?";
            $params[] = $filters['end_date'];
        }
        
        // Filter by status
        if (!empty($filters['status'])) {
            $query .= " AND status = ?";
            $params[] = $filters['status'];
        }
        
        $query .= " ORDER BY created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Error fetching activity logs: " . $e->getMessage());
        return [];
    }
}

/**
 * Get grade change history
 */
function getGradeChangeHistory($gradeId) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT gch.*, u.full_name as changed_by_name
            FROM grade_change_history gch
            JOIN users u ON gch.changed_by = u.user_id
            WHERE gch.grade_id = ?
            ORDER BY gch.changed_at DESC
        ");
        
        $stmt->execute([$gradeId]);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Error fetching grade change history: " . $e->getMessage());
        return [];
    }
}

/**
 * Get attendance change history
 */
function getAttendanceChangeHistory($attendanceId) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT ach.*, u.full_name as changed_by_name
            FROM attendance_change_history ach
            JOIN users u ON ach.changed_by = u.user_id
            WHERE ach.attendance_id = ?
            ORDER BY ach.changed_at DESC
        ");
        
        $stmt->execute([$attendanceId]);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Error fetching attendance change history: " . $e->getMessage());
        return [];
    }
}

/**
 * Generate activity report for a date range
 */
function generateActivityReport($startDate, $endDate, $entityType = null, $userId = null) {
    global $pdo;
    
    try {
        $query = "
            SELECT 
                COUNT(*) as total_activities,
                action,
                entity_type,
                status,
                DATE(created_at) as activity_date,
                COUNT(CASE WHEN status = 'success' THEN 1 END) as successful_actions,
                COUNT(CASE WHEN status = 'failure' THEN 1 END) as failed_actions
            FROM activity_logs
            WHERE DATE(created_at) BETWEEN ? AND ?
        ";
        
        $params = [$startDate, $endDate];
        
        if (!empty($entityType)) {
            $query .= " AND entity_type = ?";
            $params[] = $entityType;
        }
        
        if (!empty($userId)) {
            $query .= " AND user_id = ?";
            $params[] = $userId;
        }
        
        $query .= " GROUP BY DATE(created_at), action, entity_type, status";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Error generating activity report: " . $e->getMessage());
        return [];
    }
}

?>
