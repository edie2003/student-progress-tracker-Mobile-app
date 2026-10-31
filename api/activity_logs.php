<?php
// api/activity_logs.php - ACTIVITY LOGGING ENDPOINTS

// Provides API endpoints to retrieve and manage activity logs


ob_start();

require_once '../config/config.php';
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../config/validation.php';
require_once '../config/functions.php';
require_once '../config/logging.php';

// CORS Headers
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Request parsing
$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? sanitize($_GET['action']) : '';
$input = json_decode(file_get_contents('php://input'), true) ?: [];

try {
    
    // GET MY ACTIVITY LOGS
    
    if ($action === 'my-logs' && $method === 'GET') {
        $user = requireAuth();
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;
        $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
        
        $logs = getUserActivityLogs($user['user_id'], $limit, $offset);
        
        sendResponse(true, [
            'logs' => $logs,
            'count' => count($logs),
            'limit' => $limit,
            'offset' => $offset
        ], 'Activity logs retrieved');
    }

    
    // GET ENTITY ACTIVITY LOGS
    
    if ($action === 'entity-logs' && $method === 'GET') {
        $user = requireAuth();
        $entityType = sanitize($_GET['entity_type'] ?? '');
        $entityId = (int)($_GET['entity_id'] ?? 0);
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;
        
        if (empty($entityType) || $entityId === 0) {
            sendResponse(false, null, 'Entity type and ID required', 400);
        }
        
        $logs = getEntityActivityLogs($entityType, $entityId, $limit);
        
        sendResponse(true, [
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'logs' => $logs,
            'count' => count($logs)
        ], 'Entity activity logs retrieved');
    }

    
    // GET ALL ACTIVITY LOGS (ADMIN ONLY)
    
    if ($action === 'all-logs' && $method === 'GET') {
        $user = requireAdmin();
        
        $filters = [
            'action' => $input['action'] ?? ($_GET['action_filter'] ?? null),
            'entity_type' => $input['entity_type'] ?? ($_GET['entity_type'] ?? null),
            'user_id' => $input['user_id'] ?? ($_GET['user_id'] ?? null),
            'start_date' => $input['start_date'] ?? ($_GET['start_date'] ?? null),
            'end_date' => $input['end_date'] ?? ($_GET['end_date'] ?? null),
            'status' => $input['status'] ?? ($_GET['status'] ?? null)
        ];
        
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 100;
        $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
        
        $logs = getAllActivityLogs($filters, $limit, $offset);
        
        sendResponse(true, [
            'logs' => $logs,
            'count' => count($logs),
            'filters' => $filters,
            'limit' => $limit,
            'offset' => $offset
        ], 'All activity logs retrieved');
    }

    
    // GET GRADE CHANGE HISTORY
    
    if ($action === 'grade-history' && $method === 'GET') {
        $user = requireAuth(['admin', 'instructor']);
        $gradeId = (int)($_GET['grade_id'] ?? 0);
        
        if ($gradeId === 0) {
            sendResponse(false, null, 'Grade ID required', 400);
        }
        
        $history = getGradeChangeHistory($gradeId);
        
        sendResponse(true, [
            'grade_id' => $gradeId,
            'history' => $history,
            'count' => count($history)
        ], 'Grade change history retrieved');
    }

    
    // GET ATTENDANCE CHANGE HISTORY
    
    if ($action === 'attendance-history' && $method === 'GET') {
        $user = requireAuth(['admin', 'instructor']);
        $attendanceId = (int)($_GET['attendance_id'] ?? 0);
        
        if ($attendanceId === 0) {
            sendResponse(false, null, 'Attendance ID required', 400);
        }
        
        $history = getAttendanceChangeHistory($attendanceId);
        
        sendResponse(true, [
            'attendance_id' => $attendanceId,
            'history' => $history,
            'count' => count($history)
        ], 'Attendance change history retrieved');
    }

    
    // GET ACTIVITY SUMMARY/DASHBOARD (ADMIN)
    
    if ($action === 'summary' && $method === 'GET') {
        $user = requireAdmin();
        
        $startDate = $_GET['start_date'] ?? date('Y-m-d', strtotime('-7 days'));
        $endDate = $_GET['end_date'] ?? date('Y-m-d');
        
        $report = generateActivityReport($startDate, $endDate);
        
        // Get top actions
        $topActionsStmt = $pdo->prepare("
            SELECT action, COUNT(*) as count
            FROM activity_logs
            WHERE DATE(created_at) BETWEEN ? AND ?
            GROUP BY action
            ORDER BY count DESC
            LIMIT 10
        ");
        $topActionsStmt->execute([$startDate, $endDate]);
        $topActions = $topActionsStmt->fetchAll();
        
        // Get top users
        $topUsersStmt = $pdo->prepare("
            SELECT user_id, actor_name, COUNT(*) as count
            FROM activity_logs
            WHERE DATE(created_at) BETWEEN ? AND ?
            GROUP BY user_id, actor_name
            ORDER BY count DESC
            LIMIT 10
        ");
        $topUsersStmt->execute([$startDate, $endDate]);
        $topUsers = $topUsersStmt->fetchAll();
        
        // Get status breakdown
        $statusBreakdownStmt = $pdo->prepare("
            SELECT status, COUNT(*) as count
            FROM activity_logs
            WHERE DATE(created_at) BETWEEN ? AND ?
            GROUP BY status
        ");
        $statusBreakdownStmt->execute([$startDate, $endDate]);
        $statusBreakdown = $statusBreakdownStmt->fetchAll();
        
        sendResponse(true, [
            'date_range' => ['start' => $startDate, 'end' => $endDate],
            'activity_report' => $report,
            'top_actions' => $topActions,
            'top_users' => $topUsers,
            'status_breakdown' => $statusBreakdown
        ], 'Activity summary retrieved');
    }

    
    // SEARCH ACTIVITY LOGS
    
    if ($action === 'search' && $method === 'POST') {
        $user = requireAdmin();
        
        $query = sanitize($input['query'] ?? '');
        $limit = (int)($input['limit'] ?? 50);
        $offset = (int)($input['offset'] ?? 0);
        
        if (empty($query)) {
            sendResponse(false, null, 'Search query required', 400);
        }
        
        $stmt = $pdo->prepare("
            SELECT *
            FROM activity_logs
            WHERE 
                actor_name LIKE ? OR
                resource_name LIKE ? OR
                message LIKE ? OR
                api_endpoint LIKE ?
            ORDER BY created_at DESC
            LIMIT ? OFFSET ?
        ");
        
        $searchTerm = "%$query%";
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $searchTerm, $limit, $offset]);
        $logs = $stmt->fetchAll();
        
        sendResponse(true, [
            'query' => $query,
            'logs' => $logs,
            'count' => count($logs)
        ], 'Activity logs search completed');
    }

    
    // EXPORT ACTIVITY LOGS (ADMIN)
    
    if ($action === 'export' && $method === 'GET') {
        $user = requireAdmin();
        
        $startDate = $_GET['start_date'] ?? date('Y-m-d', strtotime('-30 days'));
        $endDate = $_GET['end_date'] ?? date('Y-m-d');
        $format = sanitize($_GET['format'] ?? 'json');
        
        $stmt = $pdo->prepare("
            SELECT *
            FROM activity_logs
            WHERE DATE(created_at) BETWEEN ? AND ?
            ORDER BY created_at DESC
        ");
        $stmt->execute([$startDate, $endDate]);
        $logs = $stmt->fetchAll();
        
        if ($format === 'csv') {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="activity_logs_' . date('Y-m-d_H-i-s') . '.csv"');
            
            $output = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($output, [
                'Log ID', 'User', 'Role', 'Action', 'Entity Type', 'Entity ID',
                'Resource Name', 'Status', 'IP Address', 'API Endpoint',
                'HTTP Method', 'Status Code', 'Created At'
            ]);
            
            // CSV data
            foreach ($logs as $log) {
                fputcsv($output, [
                    $log['log_id'],
                    $log['actor_name'],
                    $log['actor_role'],
                    $log['action'],
                    $log['entity_type'],
                    $log['entity_id'],
                    $log['resource_name'],
                    $log['status'],
                    $log['ip_address'],
                    $log['api_endpoint'],
                    $log['http_method'],
                    $log['status_code'],
                    $log['created_at']
                ]);
            }
            
            fclose($output);
            exit();
        } else {
            // JSON
            sendResponse(true, [
                'date_range' => ['start' => $startDate, 'end' => $endDate],
                'logs' => $logs,
                'count' => count($logs)
            ], 'Activity logs exported');
        }
    }

    
    // USER SESSION LOGS (ADMIN)
    
    if ($action === 'session-logs' && $method === 'GET') {
        $user = requireAdmin();
        $userId = isset($_GET['user_id']) ? (int)$_GET['user_id'] : null;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 100;
        $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
        
        $query = "SELECT * FROM user_session_logs WHERE 1=1";
        $params = [];
        
        if (!empty($userId)) {
            $query .= " AND user_id = ?";
            $params[] = $userId;
        }
        
        $query .= " ORDER BY created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $logs = $stmt->fetchAll();
        
        sendResponse(true, [
            'logs' => $logs,
            'count' => count($logs)
        ], 'User session logs retrieved');
    }

    
    // NO MATCHING ACTION
    
    sendResponse(false, null, 'Action not found', 404);

} catch (Exception $e) {
    logError($e->getMessage(), ['action' => $action]);
    sendResponse(false, null, 'Server error: ' . $e->getMessage(), 500);
}

?>
