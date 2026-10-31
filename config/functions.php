<?php

function sendResponse($success, $data = null, $message = null, $statusCode = 200) {
    http_response_code($statusCode);
    echo json_encode([
        'success' => $success,
        'data' => $data,
        'message' => $message,
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    exit();
}

function generateResetCode() {
    return str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
}

function generateJWT($user) {
    $header = base64_encode(json_encode([
        'alg' => 'HS256',
        'typ' => 'JWT'
    ]));
    
    $payload = base64_encode(json_encode([
        'user_id' => $user['user_id'],
        'email' => $user['email'],
        'role' => $user['role'],
        'full_name' => $user['full_name'],
        'exp' => time() + JWT_EXPIRY,
        'iat' => time()
    ]));
    
    $signature = base64_encode(
        hash_hmac('sha256', $header . '.' . $payload, JWT_SECRET, true)
    );
    
    return $header . '.' . $payload . '.' . $signature;
}

function verifyJWT($token) {
    if (empty($token)) {
        return null;
    }
    
    $parts = explode('.', $token);
    if (count($parts) !== 3) {
        return null;
    }
    
    list($header, $payload, $signature) = $parts;
    
    $expectedSignature = base64_encode(
        hash_hmac('sha256', $header . '.' . $payload, JWT_SECRET, true)
    );
    
    if ($signature !== $expectedSignature) {
        return null;
    }
    
    $payloadData = json_decode(base64_decode($payload), true);
    if (!$payloadData) {
        return null;
    }
    
    if ($payloadData['exp'] < time()) {
        return null;
    }
    
    return $payloadData;
}

function getBearerToken() {
    $authHeader = '';
    $headers = function_exists('getallheaders') ? (getallheaders() ?: []) : [];

    foreach ($headers as $name => $value) {
        if (strcasecmp($name, 'Authorization') === 0) {
            $authHeader = $value;
            break;
        }
    }

    if ($authHeader === '') {
        $authHeader = $_SERVER['HTTP_AUTHORIZATION']
            ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
            ?? '';
    }

    if (preg_match('/^\s*Bearer\s+(\S+)\s*$/i', $authHeader, $matches)) {
        return $matches[1];
    }
    
    return null;
}

function authenticate() {
    $token = getBearerToken();
    
    if (!$token) {
        sendResponse(false, null, 'Unauthorized - No token provided', 401);
    }
    
    $user = verifyJWT($token);
    
    if (!$user) {
        sendResponse(false, null, 'Unauthorized - Invalid or expired token', 401);
    }
    
    return $user;
}

function getUserById($userId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->execute([$userId]);
    return $stmt->fetch();
}

function getStudentId($userId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT student_id FROM students WHERE user_id = ?");
    $stmt->execute([$userId]);
    $result = $stmt->fetch();
    return $result ? $result['student_id'] : null;
}

function getInstructorId($userId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT instructor_id FROM instructors WHERE user_id = ?");
    $stmt->execute([$userId]);
    $result = $stmt->fetch();
    return $result ? $result['instructor_id'] : null;
}

function calculateOverallProgress($metrics) {
    // The configured weights apply only to categories with data; missing measures are not zero.
    $weights = [
        'attendance' => 0.20,
        'tests' => 0.50,
        'assignments' => 0.30,
    ];
    $available = [];

    if ($metrics['attendance_rate'] !== null) {
        $available['attendance'] = (float)$metrics['attendance_rate'];
    }
    if ($metrics['average_grade_percent'] !== null) {
        $available['tests'] = (float)$metrics['average_grade_percent'];
    }
    if ($metrics['assignment_completion_rate'] !== null) {
        $available['assignments'] = (float)$metrics['assignment_completion_rate'];
    }

    if (!$available) {
        return null;
    }

    $availableWeight = array_sum(array_intersect_key($weights, $available));
    $weightedTotal = 0.0;
    foreach ($available as $key => $value) {
        $weightedTotal += max(0.0, min(100.0, $value)) * $weights[$key];
    }

    $overall = round($weightedTotal / $availableWeight, 1);
    return max(0.0, min(100.0, $overall));
}

function getProgressStatus($overallScore, $attendanceRate) {
    if ($overallScore === null) return 'not_assessed';
    if (($attendanceRate !== null && $attendanceRate < 75) || $overallScore < 40) return 'critical';
    if ($overallScore < 60) return 'at_risk';
    if ($overallScore < 80) return 'watch';
    return 'on_track';
}

function recalculateStudentProgress($pdo, $studentId, $calculatedBy = null) {
    // Aggregate the student's attendance, published grades, and published assignments in MySQL.
    $stmt = $pdo->prepare("SELECT COUNT(*) AS total, SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) AS present FROM attendance WHERE student_id = ?");
    $stmt->execute([$studentId]);
    $attendance = $stmt->fetch();
    $attendanceRate = ((int)($attendance['total'] ?? 0) > 0)
        ? round(((int)($attendance['present'] ?? 0) / (int)$attendance['total']) * 100, 1)
        : null;

    $stmt = $pdo->prepare("SELECT percentage FROM grades WHERE student_id = ? AND is_published = 1");
    $stmt->execute([$studentId]);
    $gradeRows = $stmt->fetchAll();
    $gradeAverage = $gradeRows ? round(array_sum(array_column($gradeRows, 'percentage')) / count($gradeRows), 1) : null;

    $stmt = $pdo->prepare("SELECT class_id FROM students WHERE student_id = ?");
    $stmt->execute([$studentId]);
    $classId = (int)$stmt->fetchColumn();
    $assignmentRate = null;
    $assignmentTotal = 0;
    $assignmentSubmitted = 0;
    $assignmentOutstanding = 0;
    if ($classId > 0) {
        $stmt = $pdo->prepare("SELECT COUNT(*) AS total,
            SUM(CASE WHEN COALESCE(sub.was_submitted, 0) = 1 THEN 1 ELSE 0 END) AS submitted,
            SUM(CASE WHEN COALESCE(sub.was_submitted, 0) = 0 AND a.due_date < CURDATE() THEN 1 ELSE 0 END) AS outstanding
            FROM assignments a
            LEFT JOIN (
                SELECT assignment_id,
                       MAX(CASE WHEN status IN ('submitted', 'graded', 'late') THEN 1 ELSE 0 END) AS was_submitted
                FROM assignment_submissions WHERE student_id = ? GROUP BY assignment_id
            ) sub ON sub.assignment_id = a.assignment_id
            WHERE a.class_id = ? AND a.is_published = 1");
        $stmt->execute([$studentId, $classId]);
        $assignment = $stmt->fetch();
        $assignmentTotal = (int)$assignment['total'];
        $assignmentSubmitted = (int)$assignment['submitted'];
        $assignmentOutstanding = (int)$assignment['outstanding'];
        if ($assignmentTotal > 0) {
            $assignmentRate = round(($assignmentSubmitted / $assignmentTotal) * 100, 1);
        }
    }

    $metrics = [
        'attendance_rate' => $attendanceRate,
        'average_grade_percent' => $gradeAverage,
        'assignment_completion_rate' => $assignmentRate,
    ];
    $overall = calculateOverallProgress($metrics);
    $status = getProgressStatus($overall, $attendanceRate);
    $year = (int)date('Y');

    // Save a snapshot so dashboards can show both the current score and its history.
    $stmt = $pdo->prepare("INSERT INTO student_progress_metrics
        (student_id, academic_year, term, attendance_rate, average_grade_percent, gpa,
         assignment_completion_rate, overall_progress_score, progress_status,
         calculation_version, calculated_by)
        VALUES (?, ?, NULL, ?, ?, ?, ?, ?, ?, 1, ?)");
    $stmt->execute([
        $studentId,
        (string)$year,
        $attendanceRate,
        $gradeAverage,
        null,
        $assignmentRate,
        $overall,
        $status,
        $calculatedBy,
    ]);
    $metricId = (int)$pdo->lastInsertId();

    $stmt = $pdo->prepare("INSERT INTO student_progress_history
        (student_id, metric_id, academic_year, record_type, metric_key, old_value, new_value, unit, details, recorded_by)
        VALUES (?, ?, ?, 'metric', 'overall_progress_score',
          (SELECT overall_progress_score FROM student_progress_metrics WHERE student_id = ? AND metric_id < ? ORDER BY metric_id DESC LIMIT 1),
          ?, 'percent', 'Automated weighted progress calculation', ?)");
    $stmt->execute([$studentId, $metricId, (string)$year, $studentId, $metricId, $overall, $calculatedBy]);

    $stmt = $pdo->prepare("SELECT overall_progress_score FROM student_progress_metrics
        WHERE student_id = ? AND metric_id < ? AND overall_progress_score IS NOT NULL
        ORDER BY metric_id DESC LIMIT 1");
    $stmt->execute([$studentId, $metricId]);
    $previousOverall = $stmt->fetchColumn();
    $previousOverall = $previousOverall === false ? null : (float)$previousOverall;

    $alertRules = [];
    if ($attendanceRate !== null && $attendanceRate < 75) {
        $alertRules[] = ['low_attendance', 'high', 'attendance_rate', $attendanceRate, 75.0,
            'Attendance is below the 75% support threshold.'];
    }
    if ($overall !== null && $overall < 60) {
        $alertRules[] = ['low_overall_progress', 'high', 'overall_progress_score', $overall, 60.0,
            'Overall weighted progress is below 60%.'];
    }
    if ($assignmentOutstanding > 0) {
        $alertRules[] = ['missing_work', 'warning', 'assignment_completion', $assignmentOutstanding, 0.0,
            $assignmentOutstanding . ' overdue assignment(s) have not been submitted.'];
    }
    if ($previousOverall !== null && $overall !== null && ($previousOverall - $overall) > 10) {
        $drop = round($previousOverall - $overall, 1);
        $alertRules[] = ['declining_performance', 'warning', 'overall_progress_score', $overall, $previousOverall - 10,
            "Overall progress declined by {$drop} points since the previous snapshot."];
    }

    $stmt = $pdo->prepare("SELECT alert_id, alert_type FROM student_progress_alerts
        WHERE student_id = ? AND status IN ('open', 'acknowledged')
          AND alert_type IN ('low_attendance', 'low_overall_progress', 'missing_work', 'declining_performance')");
    $stmt->execute([$studentId]);
    $existingAlerts = [];
    foreach ($stmt->fetchAll() as $alert) {
        $existingAlerts[$alert['alert_type']] = (int)$alert['alert_id'];
    }

    $activeTypes = [];
    foreach ($alertRules as $rule) {
        [$type, $severity, $metricKey, $observed, $threshold, $message] = $rule;
        $activeTypes[] = $type;
        if (!isset($existingAlerts[$type])) {
            $stmt = $pdo->prepare("INSERT INTO student_progress_alerts
                (student_id, metric_id, alert_type, severity, status, metric_key, observed_value, threshold_value, message)
                VALUES (?, ?, ?, ?, 'open', ?, ?, ?, ?)");
            $stmt->execute([$studentId, $metricId, $type, $severity, $metricKey, $observed, $threshold, $message]);
        }
    }

    $staleTypes = array_diff(array_keys($existingAlerts), $activeTypes);
    if ($staleTypes) {
        $placeholders = implode(',', array_fill(0, count($staleTypes), '?'));
        $params = array_merge([$studentId], array_values($staleTypes));
        $stmt = $pdo->prepare("UPDATE student_progress_alerts
            SET status = 'resolved', resolution_note = 'Automatically resolved after progress changed.', resolved_at = NOW()
            WHERE student_id = ? AND status IN ('open', 'acknowledged') AND alert_type IN ($placeholders)");
        $stmt->execute($params);
    }

    return [
        'metric_id' => $metricId,
        'attendance_rate' => $attendanceRate,
        'average_grade_percent' => $gradeAverage,
        'assignment_completion_rate' => $assignmentRate,
        'overall_progress_score' => $overall,
        'progress_status' => $status,
        'assignment_summary' => [
            'total' => $assignmentTotal,
            'submitted' => $assignmentSubmitted,
            'outstanding' => $assignmentOutstanding,
        ],
        'weights' => ['attendance' => 20, 'tests' => 50, 'assignments' => 30],
    ];
}

function calculateGPA($grades) {
    $gradePoints = [
        'A' => 4.0,
        'B' => 3.0,
        'C' => 2.0,
        'D' => 1.0,
        'F' => 0.0
    ];
    
    $totalPoints = 0;
    $totalCredits = 0;
    
    foreach ($grades as $grade) {
        $letterGrade = $grade['letter_grade'] ?? 'F';
        $gp = $gradePoints[$letterGrade] ?? 0;
        $credits = $grade['credits'] ?? 1;
        
        $totalPoints += $gp * $credits;
        $totalCredits += $credits;
    }
    
    return $totalCredits > 0 ? round($totalPoints / $totalCredits, 2) : 0.00;
}

function getLetterGrade($percentage) {
    if ($percentage >= 80) return 'A';
    if ($percentage >= 70) return 'B';
    if ($percentage >= 60) return 'C';
    if ($percentage >= 50) return 'D';
    return 'F';
}

function logError($message, $context = []) {
    $timestamp = date('Y-m-d H:i:s');
    $contextStr = !empty($context) ? ' - ' . json_encode($context) : '';
    $logEntry = "[{$timestamp}] ERROR: {$message}{$contextStr}" . PHP_EOL;
    
    error_log($logEntry, 3, LOG_FILE);
}

function logInfo($message, $context = []) {
    $timestamp = date('Y-m-d H:i:s');
    $contextStr = !empty($context) ? ' - ' . json_encode($context) : '';
    $logEntry = "[{$timestamp}] INFO: {$message}{$contextStr}" . PHP_EOL;
    
    error_log($logEntry, 3, LOG_FILE);
}

function isJson($string) {
    if (!is_string($string)) {
        return false;
    }
    json_decode($string);
    return json_last_error() === JSON_ERROR_NONE;
}

function generateRegNumber($prefix = 'REG') {
    $year = date('Y');
    $random = str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
    return $prefix . '-' . $year . '-' . $random;
}

function getAcademicYear() {
    $year = date('Y');
    $month = date('m');
    if ($month >= 8) {
        return $year . '/' . ($year + 1);
    } else {
        return ($year - 1) . '/' . $year;
    }
}

function getCurrentSemester() {
    $month = date('m');
    if ($month >= 8 || $month <= 1) {
        return 1;
    } else if ($month >= 2 && $month <= 5) {
        return 2;
    } else {
        return 3;
    }
}