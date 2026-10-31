<?php
// Buffer output so warnings or included-file output cannot corrupt the JSON response.
ob_start();

require_once '../config/config.php';
require_once '../config/database.php';
require_once '../config/security.php';
require_once '../config/validation.php';
require_once '../config/functions.php';
require_once '../config/email.php';
require_once '../config/logging.php';


// Allow the React app and other approved clients to call this JSON API.
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}


// Read the action from the URL and decode the JSON body sent by React.
$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? sanitize($_GET['action']) : '';
$subAction = isset($_GET['sub']) ? sanitize($_GET['sub']) : '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$input = json_decode(file_get_contents('php://input'), true) ?: [];
$subAction = $subAction ?: sanitize($input['action'] ?? (!empty($input['qr_code']) ? 'checkin' : ''));


// HELPER FUNCTIONS (enhanced)

function requireAuth($roles = null) {
    $user = authenticate();
    if ($roles !== null && !in_array($user['role'], (array)$roles)) {
        sendResponse(false, null, 'Access denied', 403);
    }
    return $user;
}

function requireAdmin() {
    return requireAuth(['admin']);
}

function createNotification($userId, $type, $title, $message, $link = null) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO notifications (user_id, type, title, message, link, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
    return $stmt->execute([$userId, $type, $title, $message, $link]);
}

function logApproval($userId, $action, $performedBy, $reason = null) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO approval_log (user_id, action, performed_by, reason, created_at) VALUES (?, ?, ?, ?, NOW())");
    return $stmt->execute([$userId, $action, $performedBy, $reason]);
}

function profilePictureUrl($filename) {
    if (empty($filename)) return null;
    return '/student-progress-tracker/uploads/profile_pictures/' . rawurlencode(basename($filename));
}


// Route each action to its handler; handlers return a consistent JSON response.
try {
    if ($action === 'landing-stats' && $method === 'GET') {
        $students = (int)$pdo->query("SELECT COUNT(*) FROM students WHERE enrollment_status = 'active'")->fetchColumn();
        $instructors = (int)$pdo->query("SELECT COUNT(*) FROM instructors")->fetchColumn();
        $attendance = $pdo->query("SELECT COUNT(*) AS total, SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) AS present FROM attendance")->fetch();
        $grades = $pdo->query("
            SELECT g.letter_grade, m.credits
            FROM grades g JOIN modules m ON g.module_id = m.module_id
            WHERE g.is_published = 1
        ")->fetchAll();
        $points = ['A' => 4, 'B' => 3, 'C' => 2, 'D' => 1, 'F' => 0];
        $weighted = 0;
        $credits = 0;
        foreach ($grades as $grade) {
            $credit = (float)($grade['credits'] ?: 1);
            $weighted += ($points[$grade['letter_grade'] ?? 'F'] ?? 0) * $credit;
            $credits += $credit;
        }
        sendResponse(true, [
            'students' => $students,
            'instructors' => $instructors,
            'attendance_rate' => $attendance['total'] > 0 ? round(($attendance['present'] / $attendance['total']) * 100, 1) : 0,
            'average_gpa' => $credits > 0 ? round($weighted / $credits, 2) : 0,
        ], 'Landing statistics retrieved');
    }

    
    // Registration validates input, hashes the password, then inserts related role records.
    if ($action === 'register' && $method === 'POST') {
        $errors = validateStudentRegistration($input);
        if (!empty($errors)) {
            sendResponse(false, null, implode(', ', $errors), 400);
        }
        
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->execute([$input['email']]);
        if ($stmt->fetch()) {
            sendResponse(false, null, 'Email already registered', 409);
        }
        
        $role = sanitize($input['role'] ?? 'student');
        $allowedRoles = ['student', 'instructor', 'parent'];
        if (!in_array($role, $allowedRoles)) {
            $role = 'student';
        }
        
        // Approval needed for instructor and parent
        $approvalStatus = in_array($role, ['instructor', 'parent']) ? 'pending' : 'approved';
        
        // Keep the user and role-specific records consistent if any insert fails.
        $pdo->beginTransaction();
        $passwordHash = hashPassword($input['password']);
        
        $stmt = $pdo->prepare("INSERT INTO users (full_name, username, email, password_hash, phone_number, role, approval_status, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $username = !empty($input['username']) ? sanitize($input['username']) : 'user' . time();
        $stmt->execute([
            sanitize($input['full_name']),
            $username,
            sanitize($input['email']),
            $passwordHash,
            sanitize($input['phone'] ?? ''),
            $role,
            $approvalStatus,
            1
        ]);
        $userId = $pdo->lastInsertId();
        
        // Parent registration requires a real student and creates the relationship
        // now, while the account remains pending admin approval.
        $parentStudentId = 0;
        if ($role === 'parent') {
            $childRegNumber = strtoupper(trim(sanitize($input['child_reg_number'] ?? '')));
            if ($childRegNumber === '') {
                $pdo->rollBack();
                sendResponse(false, null, 'Child registration number is required for parent registration', 422);
            }
            $stmt = $pdo->prepare("SELECT student_id FROM students WHERE UPPER(reg_number) = ? LIMIT 1");
            $stmt->execute([$childRegNumber]);
            $parentStudentId = (int)($stmt->fetchColumn() ?: 0);
            if (!$parentStudentId) {
                $pdo->rollBack();
                sendResponse(false, null, 'No student was found with that registration number', 404);
            }
        }

        // Role-specific records
        if ($role === 'student') {
            $regNumber = generateRegNumber();
            $courseId = (int)($input['course_id'] ?? 1);
            $classId = !empty($input['class_id']) ? (int)$input['class_id'] : null;
            
            $stmt = $pdo->prepare("INSERT INTO students (user_id, reg_number, course_id, class_id, enrollment_date, enrollment_status, guardian_name, guardian_contact, enrolled_at) VALUES (?, ?, ?, ?, CURDATE(), 'pending', ?, ?, NOW())");
            $stmt->execute([$userId, $regNumber, $courseId, $classId, sanitize($input['guardian_name'] ?? ''), sanitize($input['guardian_contact'] ?? '')]);
            
            // Notify all admins
            $stmt = $pdo->prepare("SELECT user_id FROM users WHERE role = 'admin'");
            $stmt->execute();
            foreach ($stmt->fetchAll() as $admin) {
                createNotification($admin['user_id'], 'system', 'New Student Registration', "{$input['full_name']} has registered and needs enrollment approval.", 'approvals.php');
            }
        } elseif ($role === 'instructor') {
            $stmt = $pdo->prepare("INSERT INTO instructors (user_id, employee_number, department_id, specialization) VALUES (?, ?, ?, ?)");
            $stmt->execute([$userId, 'EMP-' . $userId, (int)($input['department_id'] ?? 1), sanitize($input['specialization'] ?? '')]);
            
            $stmt = $pdo->prepare("SELECT user_id FROM users WHERE role = 'admin'");
            $stmt->execute();
            foreach ($stmt->fetchAll() as $admin) {
                createNotification($admin['user_id'], 'system', 'New Instructor Application', "{$input['full_name']} has applied as an instructor and needs approval.", 'approvals.php');
            }
        } elseif ($role === 'parent') {
            $stmt = $pdo->prepare("INSERT INTO parents (user_id, student_id, relationship) VALUES (?, ?, ?)");
            $stmt->execute([$userId, $parentStudentId, sanitize($input['relationship'] ?? 'Guardian')]);

            $stmt = $pdo->prepare("SELECT user_id FROM users WHERE role = 'admin'");
            $stmt->execute();
            foreach ($stmt->fetchAll() as $admin) {
                createNotification($admin['user_id'], 'system', 'New Parent Registration', "{$input['full_name']} has registered as a parent and needs approval.", 'approvals.php');
            }
        }
        
        $pdo->commit();
        
        $message = in_array($role, ['instructor', 'parent']) 
            ? 'Registration successful! Your account is pending admin approval.' 
            : 'Registration successful. Please login.';
            
        sendResponse(true, ['user_id' => $userId, 'approval_status' => $approvalStatus], $message);
    }
    
    // Login verifies the bcrypt hash and returns a signed token for later API requests.
    if ($action === 'login' && $method === 'POST') {
        if (empty($input['email']) || empty($input['password'])) {
            sendResponse(false, null, 'Email and password required', 400);
        }
        
        // A placeholder keeps the supplied email separate from the SQL command.
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([sanitize($input['email'])]);
        $user = $stmt->fetch();
        
        if (!$user || !verifyPassword($input['password'], $user['password_hash'])) {
            sendResponse(false, null, 'Invalid email or password', 401);
        }
        
        if (!$user['is_active']) {
            sendResponse(false, null, 'Account is deactivated. Contact administrator.', 403);
        }
        
        if ($user['approval_status'] === 'pending') {
            sendResponse(false, null, 'Your account is pending admin approval. Please wait.', 403);
        }
        
        if ($user['approval_status'] === 'rejected') {
            $reason = $user['rejection_reason'] ? ' Reason: ' . $user['rejection_reason'] : '';
            sendResponse(false, null, 'Your account was rejected.' . $reason, 403);
        }
        
        if ($user['approval_status'] === 'suspended') {
            sendResponse(false, null, 'Your account is suspended. Contact administrator.', 403);
        }
        
        $stmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE user_id = ?");
        $stmt->execute([$user['user_id']]);
        
        $token = generateJWT($user);
        unset($user['password_hash']);
        
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['token'] = $token;
        
        // Get role-specific data
        $roleData = null;
        if ($user['role'] === 'student') {
            $stmt = $pdo->prepare("
                SELECT s.*, c.course_name, cl.class_name 
                FROM students s 
                LEFT JOIN courses c ON s.course_id = c.course_id 
                LEFT JOIN classes cl ON s.class_id = cl.class_id
                WHERE s.user_id = ?
            ");
            $stmt->execute([$user['user_id']]);
            $roleData = $stmt->fetch();
        } elseif ($user['role'] === 'instructor') {
            $stmt = $pdo->prepare("
                SELECT i.*, d.department_name 
                FROM instructors i 
                LEFT JOIN departments d ON i.department_id = d.department_id 
                WHERE i.user_id = ?
            ");
            $stmt->execute([$user['user_id']]);
            $roleData = $stmt->fetch();
        } elseif ($user['role'] === 'parent') {
            $stmt = $pdo->prepare("SELECT COUNT(*) as child_count FROM parents WHERE user_id = ?");
            $stmt->execute([$user['user_id']]);
            $roleData = $stmt->fetch();
        }
        
        $user['profile_pic'] = $user['profile_pic'] ?? null;
        $user['profile_pic_url'] = profilePictureUrl($user['profile_pic']);
        sendResponse(true, ['token' => $token, 'user' => $user, 'role_data' => $roleData], 'Login successful');
    }
    
    // Clear the PHP session; the mobile app also removes its locally stored JWT.
    if ($action === 'logout' && $method === 'POST') {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
        sendResponse(true, null, 'Logged out successfully');
    }
    
    // GET ME
    if ($action === 'me' && $method === 'GET') {
        $user = authenticate();
        
        // Base user info
        $stmt = $pdo->prepare("
            SELECT user_id, username, full_name, email, phone_number, profile_pic, role,
                   approval_status, is_active, last_login, created_at
            FROM users WHERE user_id = ?
        ");
        $stmt->execute([$user['user_id']]);
        $data = $stmt->fetch();
        
        if (!$data) sendResponse(false, null, 'User not found', 404);
        $data['profile_pic_url'] = profilePictureUrl($data['profile_pic'] ?? null);
        
        // Enrich with role-specific data
        if ($data['role'] === 'student') {
            $stmt = $pdo->prepare("
                SELECT s.student_id, s.reg_number, s.course_id, s.class_id, s.enrollment_status,
                       s.guardian_name,
                       c.course_name, cl.class_name
                FROM students s
                LEFT JOIN courses c ON s.course_id = c.course_id
                LEFT JOIN classes cl ON s.class_id = cl.class_id
                WHERE s.user_id = ?
            ");
            $stmt->execute([$user['user_id']]);
            $extra = $stmt->fetch();
            if ($extra) {
                $data = array_merge($data, $extra);

                // Return only linked guardian names and relationships for the student's profile.
                $stmt = $pdo->prepare("
                    SELECT u.full_name, p.relationship
                    FROM parents p
                    JOIN users u ON u.user_id = p.user_id
                    WHERE p.student_id = ?
                    ORDER BY u.full_name
                ");
                $stmt->execute([$extra['student_id']]);
                $data['parent_guardians'] = $stmt->fetchAll();
            } else {
                $data['parent_guardians'] = [];
            }
        } elseif ($data['role'] === 'instructor') {
            $stmt = $pdo->prepare("
                SELECT i.instructor_id, i.employee_number, i.specialization,
                       d.department_name
                FROM instructors i
                LEFT JOIN departments d ON i.department_id = d.department_id
                WHERE i.user_id = ?
            ");
            $stmt->execute([$user['user_id']]);
            $extra = $stmt->fetch();
            if ($extra) $data = array_merge($data, $extra);
        }
        
        sendResponse(true, $data, 'User retrieved');
    }

    // PROFILE PICTURE UPLOAD
    if ($action === 'profile-picture' && $method === 'POST') {
        $user = authenticate();
        $file = $_FILES['profile_picture'] ?? null;
        $maxSize = 2 * 1024 * 1024;
        $allowedMimeTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
            sendResponse(false, null, 'Please select a valid profile picture', 400);
        }
        if ($file['size'] > $maxSize) {
            sendResponse(false, null, 'Profile picture must be under 2MB', 400);
        }

        $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset($allowedMimeTypes[$mimeType])) {
            sendResponse(false, null, 'Only JPG, PNG, and WEBP images are allowed', 400);
        }

        $directory = __DIR__ . '/../uploads/profile_pictures';
        if (!is_dir($directory) && !mkdir($directory, 0755, true)) {
            sendResponse(false, null, 'Unable to prepare image storage', 500);
        }

        $filename = 'user_' . (int)$user['user_id'] . '_' . bin2hex(random_bytes(8)) . '.' . $allowedMimeTypes[$mimeType];
        $destination = $directory . DIRECTORY_SEPARATOR . $filename;
        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            sendResponse(false, null, 'Unable to save profile picture', 500);
        }

        $stmt = $pdo->prepare('SELECT profile_pic FROM users WHERE user_id = ?');
        $stmt->execute([$user['user_id']]);
        $oldFilename = $stmt->fetchColumn();
        if ($oldFilename) {
            $oldPath = $directory . DIRECTORY_SEPARATOR . basename($oldFilename);
            if (is_file($oldPath)) @unlink($oldPath);
        }

        $stmt = $pdo->prepare('UPDATE users SET profile_pic = ?, updated_at = NOW() WHERE user_id = ?');
        $stmt->execute([$filename, $user['user_id']]);
        sendResponse(true, ['profile_pic' => $filename, 'profile_pic_url' => profilePictureUrl($filename)], 'Profile picture updated');
    }
    
    // CHANGE PASSWORD
    if ($action === 'change-password' && $method === 'POST') {
        $user = authenticate();
        $current = $input['current_password'] ?? '';
        $new = $input['new_password'] ?? '';
        
        if (!isValidPassword($new)) {
            sendResponse(false, null, 'Password must be 8-16 chars with uppercase, lowercase, number, and special character', 400);
        }
        
        $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE user_id = ?");
        $stmt->execute([$user['user_id']]);
        $row = $stmt->fetch();
        
        if (!verifyPassword($current, $row['password_hash'])) {
            sendResponse(false, null, 'Current password is incorrect', 401);
        }
        
        $stmt = $pdo->prepare("UPDATE users SET password_hash = ?, updated_at = NOW() WHERE user_id = ?");
        $stmt->execute([hashPassword($new), $user['user_id']]);
        
        sendResponse(true, null, 'Password changed successfully');
    }
    
    // UPDATE PROFILE
    if ($action === 'profile' && $method === 'PUT') {
        $user = authenticate();
        $updates = [];
        $params = [];
        
        foreach (['full_name', 'phone_number'] as $field) {
            if (isset($input[$field])) {
                $updates[] = "$field = ?";
                $params[] = sanitize($input[$field]);
            }
        }
        
        if (empty($updates)) {
            sendResponse(false, null, 'No fields to update', 400);
        }
        
        $params[] = $user['user_id'];
        $stmt = $pdo->prepare("UPDATE users SET " . implode(', ', $updates) . " WHERE user_id = ?");
        $stmt->execute($params);
        
        sendResponse(true, null, 'Profile updated successfully');
    }
    
    // PASSWORD RESET - Request
    if ($action === 'forgot-password' && $method === 'POST') {
        $email = strtolower(trim($input['email'] ?? ''));
        
        if (!isValidEmail($email)) {
            sendResponse(false, null, 'Valid email required', 400);
        }
        
        $stmt = $pdo->prepare("SELECT user_id, full_name, email FROM users WHERE email = ? AND is_active = 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user) {
            $rawToken = bin2hex(random_bytes(32));
            $resetCode = generateResetCode();
            
            $pdo->prepare("DELETE FROM password_reset_tokens WHERE user_id = ? OR expires_at < NOW()")->execute([$user['user_id']]);
            
            $stmt = $pdo->prepare("INSERT INTO password_reset_tokens (user_id, token_hash, reset_code_hash, expires_at, ip_address, user_agent) VALUES (?, ?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR), ?, ?)");
            $stmt->execute([
                $user['user_id'],
                hash('sha256', $rawToken),
                hash('sha256', $resetCode),
                $_SERVER['REMOTE_ADDR'] ?? null,
                substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255)
            ]);
            
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $resetLink = $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '/student-progress-tracker/public/reset-password.php?token=' . urlencode($rawToken);
            
            $emailHtml = "
            <div style='font-family:Inter,sans-serif;max-width:600px;margin:auto;padding:24px;background:#F8F7FF;border-radius:16px'>
                <h2 style='color:#6C63FF'>Password Reset</h2>
                <p>Hello <strong>" . htmlspecialchars($user['full_name']) . "</strong>,</p>
                <p>You requested a password reset. Use either option below:</p>
                <p style='text-align:center;margin:24px 0'>
                    <a href='" . htmlspecialchars($resetLink) . "' style='background:#6C63FF;color:#fff;padding:12px 32px;border-radius:8px;text-decoration:none;font-weight:600'>Reset Password</a>
                </p>
                <p style='text-align:center;color:#8A8AA8'>— OR —</p>
                <p style='text-align:center'>Enter this 6-digit code:</p>
                <p style='text-align:center;font-size:32px;letter-spacing:8px;font-weight:800;color:#6C63FF;background:#fff;padding:16px;border-radius:8px;border:2px dashed #6C63FF'>{$resetCode}</p>
                <p style='color:#8A8AA8;font-size:12px;margin-top:24px'>This link and code expire in 1 hour.</p>
            </div>";
            
            sendSystemEmail($user['email'], 'Password Reset - Student Progress Tracker', $emailHtml);
        }
        
        sendResponse(true, null, 'If the email exists, a reset link has been sent.');
    }
    
    // PASSWORD RESET - Verify code
    if ($action === 'verify-reset-code' && $method === 'POST') {
        $email = strtolower(trim($input['email'] ?? ''));
        $code = trim($input['reset_code'] ?? '');
        
        if (!preg_match('/^\d{6}$/', $code)) {
            sendResponse(false, null, 'Invalid code format', 400);
        }
        
        $stmt = $pdo->prepare("
            SELECT t.token_id, t.reset_code_hash, t.reset_code_attempts 
            FROM password_reset_tokens t 
            JOIN users u ON u.user_id = t.user_id 
            WHERE u.email = ? AND t.used_at IS NULL AND t.expires_at > NOW() 
            ORDER BY t.created_at DESC LIMIT 1
        ");
        $stmt->execute([$email]);
        $reset = $stmt->fetch();
        
        if (!$reset || (int)$reset['reset_code_attempts'] >= 5) {
            sendResponse(false, null, 'Invalid or expired code', 400);
        }
        
        if (!hash_equals($reset['reset_code_hash'], hash('sha256', $code))) {
            $pdo->prepare("UPDATE password_reset_tokens SET reset_code_attempts = reset_code_attempts + 1 WHERE token_id = ?")->execute([$reset['token_id']]);
            sendResponse(false, null, 'Invalid code', 400);
        }
        
        sendResponse(true, null, 'Code verified');
    }
    
    // PASSWORD RESET - Reset
    if ($action === 'reset-password' && $method === 'POST') {
        $token = trim($input['token'] ?? '');
        $email = strtolower(trim($input['email'] ?? ''));
        $code = trim($input['reset_code'] ?? '');
        $newPassword = $input['new_password'] ?? '';
        
        if (!isValidPassword($newPassword)) {
            sendResponse(false, null, 'Password must be 8-16 characters with required complexity', 400);
        }
        
        $reset = null;
        
        if (preg_match('/^[a-f0-9]{64}$/', $token)) {
            $stmt = $pdo->prepare("SELECT token_id, user_id FROM password_reset_tokens WHERE token_hash = ? AND used_at IS NULL AND expires_at > NOW() LIMIT 1");
            $stmt->execute([hash('sha256', $token)]);
            $reset = $stmt->fetch();
        } elseif (isValidEmail($email) && preg_match('/^\d{6}$/', $code)) {
            $stmt = $pdo->prepare("
                SELECT t.token_id, t.user_id 
                FROM password_reset_tokens t 
                JOIN users u ON u.user_id = t.user_id 
                WHERE u.email = ? AND t.reset_code_hash = ? AND t.used_at IS NULL AND t.expires_at > NOW() 
                LIMIT 1
            ");
            $stmt->execute([$email, hash('sha256', $code)]);
            $reset = $stmt->fetch();
        }
        
        if (!$reset) {
            sendResponse(false, null, 'Invalid or expired reset request', 400);
        }
        
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("UPDATE users SET password_hash = ?, updated_at = NOW() WHERE user_id = ?");
            $stmt->execute([hashPassword($newPassword), $reset['user_id']]);
            
            $stmt = $pdo->prepare("UPDATE password_reset_tokens SET used_at = NOW() WHERE token_id = ?");
            $stmt->execute([$reset['token_id']]);
            
            $pdo->commit();
            sendResponse(true, null, 'Password reset successfully');
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
    
    
    // APPROVAL WORKFLOW (ADMIN ONLY)
    
    
    // GET PENDING APPROVALS
    if ($action === 'approvals' && $method === 'GET') {
        $user = requireAdmin();
        $type = $_GET['type'] ?? 'all';
        
        $pending = ['instructors' => [], 'parents' => [], 'students' => []];
        
        if ($type === 'all' || $type === 'instructor') {
            $stmt = $pdo->prepare("
                SELECT u.user_id, u.full_name, u.username, u.email, u.phone_number, u.profile_pic, u.created_at, u.role,
                       i.employee_number, i.specialization, d.department_name
                FROM users u
                LEFT JOIN instructors i ON u.user_id = i.user_id
                LEFT JOIN departments d ON i.department_id = d.department_id
                WHERE u.role = 'instructor' AND u.approval_status = 'pending'
                ORDER BY u.created_at DESC
            ");
            $stmt->execute();
            $pending['instructors'] = $stmt->fetchAll();
        }
        
        if ($type === 'all' || $type === 'parent') {
            $stmt = $pdo->prepare("
                SELECT u.user_id, u.full_name, u.username, u.email, u.phone_number, u.profile_pic, u.created_at,
                       s.student_id, s.reg_number, su.full_name AS child_name, p.relationship,
                       CASE WHEN p.parent_id IS NULL THEN 0 ELSE 1 END AS is_linked
                FROM users u
                LEFT JOIN parents p ON p.user_id = u.user_id
                LEFT JOIN students s ON s.student_id = p.student_id
                LEFT JOIN users su ON su.user_id = s.user_id
                WHERE u.role = 'parent' AND u.approval_status = 'pending'
                ORDER BY u.created_at DESC, p.parent_id ASC
            ");
            $stmt->execute();
            $pending['parents'] = $stmt->fetchAll();
        }
        
        if ($type === 'all' || $type === 'student') {
            $stmt = $pdo->prepare("
                SELECT u.user_id, u.full_name, u.username, u.email, u.profile_pic, u.created_at,
                       s.student_id, s.reg_number, s.enrollment_status,
                       c.course_name, cl.class_name
                FROM users u
                JOIN students s ON u.user_id = s.user_id
                LEFT JOIN courses c ON s.course_id = c.course_id
                LEFT JOIN classes cl ON s.class_id = cl.class_id
                WHERE u.role = 'student' AND u.approval_status = 'pending'
                ORDER BY u.created_at DESC
            ");
            $stmt->execute();
            $pending['students'] = $stmt->fetchAll();
        }
        
        foreach ($pending as &$approvalGroup) {
            foreach ($approvalGroup as &$approvalUser) {
                $approvalUser['profile_pic_url'] = profilePictureUrl($approvalUser['profile_pic'] ?? null);
            }
            unset($approvalUser);
        }
        unset($approvalGroup);
        sendResponse(true, $pending, 'Pending approvals retrieved');
    }
    
    // APPROVE USER
    if ($action === 'approve-user' && $method === 'POST') {
        $admin = requireAdmin();
        $userId = (int)($input['user_id'] ?? 0);
        
        if (!$userId) {
            sendResponse(false, null, 'User ID required', 400);
        }
        
        $stmt = $pdo->prepare("SELECT user_id, full_name, role FROM users WHERE user_id = ?");
        $stmt->execute([$userId]);
        $targetUser = $stmt->fetch();
        
        if (!$targetUser) {
            sendResponse(false, null, 'User not found', 404);
        }

        if ($targetUser['role'] === 'parent') {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM parents WHERE user_id = ?");
            $stmt->execute([$userId]);
            if ((int)$stmt->fetchColumn() === 0) {
                sendResponse(false, null, 'Link this parent to at least one child before approval', 422);
            }
        }
        
        $stmt = $pdo->prepare("UPDATE users SET approval_status = 'approved', approved_by = ?, approved_at = NOW() WHERE user_id = ?");
        $stmt->execute([$admin['user_id'], $userId]);
        
        logApproval($userId, 'approved', $admin['user_id']);
        
        createNotification(
            $userId,
            'system',
            'Account Approved',
            'Your account has been approved. You can now login.',
            'login.php'
        );
        
        sendResponse(true, null, 'User approved successfully');
    }
    
    // REJECT USER
    if ($action === 'reject-user' && $method === 'POST') {
        $admin = requireAdmin();
        $userId = (int)($input['user_id'] ?? 0);
        $reason = sanitize($input['reason'] ?? '');
        
        if (!$userId) {
            sendResponse(false, null, 'User ID required', 400);
        }
        
        $stmt = $pdo->prepare("UPDATE users SET approval_status = 'rejected', approved_by = ?, approved_at = NOW(), rejection_reason = ? WHERE user_id = ?");
        $stmt->execute([$admin['user_id'], $reason, $userId]);
        
        logApproval($userId, 'rejected', $admin['user_id'], $reason);
        
        createNotification(
            $userId,
            'system',
            'Account Rejected',
            'Your account application was rejected. ' . $reason,
            'login.php'
        );
        
        sendResponse(true, null, 'User rejected');
    }
    
    // SUSPEND USER
    if ($action === 'suspend-user' && $method === 'POST') {
        $admin = requireAdmin();
        $userId = (int)($input['user_id'] ?? 0);
        $reason = sanitize($input['reason'] ?? '');
        
        if (!$userId) {
            sendResponse(false, null, 'User ID required', 400);
        }
        
        if ($userId === $admin['user_id']) {
            sendResponse(false, null, 'You cannot suspend your own account', 400);
        }
        
        $stmt = $pdo->prepare("UPDATE users SET approval_status = 'suspended', is_active = 0 WHERE user_id = ?");
        $stmt->execute([$userId]);
        
        logApproval($userId, 'suspended', $admin['user_id'], $reason);
        
        sendResponse(true, null, 'User suspended');
    }
    
    // REACTIVATE USER
    if ($action === 'reactivate-user' && $method === 'POST') {
        $admin = requireAdmin();
        $userId = (int)($input['user_id'] ?? 0);
        
        if (!$userId) {
            sendResponse(false, null, 'User ID required', 400);
        }
        
        $stmt = $pdo->prepare("UPDATE users SET approval_status = 'approved', is_active = 1, approved_by = ?, approved_at = NOW() WHERE user_id = ?");
        $stmt->execute([$admin['user_id'], $userId]);
        
        logApproval($userId, 'reactivated', $admin['user_id']);
        
        sendResponse(true, null, 'User reactivated');
    }
    
    // APPROVE STUDENT ENROLLMENT
    if ($action === 'approve-enrollment' && $method === 'POST') {
        $admin = requireAdmin();
        $studentId = (int)($input['student_id'] ?? 0);
        $classId = (int)($input['class_id'] ?? 0);
        
        if (!$studentId) {
            sendResponse(false, null, 'Student ID required', 400);
        }
        
        $stmt = $pdo->prepare("
            UPDATE students 
            SET enrollment_status = 'active', 
                class_id = COALESCE(?, class_id),
                enrolled_by = ?, 
                enrolled_at = NOW() 
            WHERE student_id = ?
        ");
        $stmt->execute([$classId ?: null, $admin['user_id'], $studentId]);
        
        $stmt = $pdo->prepare("UPDATE users u JOIN students s ON u.user_id = s.user_id SET u.approval_status = 'approved' WHERE s.student_id = ?");
        $stmt->execute([$studentId]);
        
        $stmt = $pdo->prepare("SELECT user_id FROM students WHERE student_id = ?");
        $stmt->execute([$studentId]);
        $student = $stmt->fetch();
        
        if ($student) {
            logApproval($student['user_id'], 'approved', $admin['user_id']);
            createNotification(
                $student['user_id'],
                'system',
                'Enrollment Approved',
                'Your enrollment has been approved. Welcome!',
                'dashboard.php'
            );
        }
        
        sendResponse(true, null, 'Enrollment approved');
    }
    
    
    // Return role-scoped dashboard data queried from MySQL.
    if ($action === 'dashboard' && $method === 'GET') {
        $user = authenticate();
        
        $studentId = null;
        $stats = [];
        $activities = [];
        
        if ($user['role'] === 'student') {
            $studentId = getStudentId($user['user_id']);
            
            if ($studentId) {
                // Get student info
                $stmt = $pdo->prepare("
                    SELECT s.*, u.full_name, u.email,
                           c.course_name, cl.class_name
                    FROM students s
                    JOIN users u ON s.user_id = u.user_id
                    LEFT JOIN courses c ON s.course_id = c.course_id
                    LEFT JOIN classes cl ON s.class_id = cl.class_id
                    WHERE s.student_id = ?
                ");
                $stmt->execute([$studentId]);
                $stats['student_info'] = $stmt->fetch();
            }
        }
        
        if ($studentId) {
            // Attendance
            $stmt = $pdo->prepare("
                SELECT COUNT(*) as total, 
                       SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present 
                FROM attendance WHERE student_id = ?
            ");
            $stmt->execute([$studentId]);
            $att = $stmt->fetch();
            $stats['attendance'] = $att['total'] > 0 ? round(($att['present'] / $att['total']) * 100, 1) : 0;
            $stats['present_count'] = (int)$att['present'];
            $stats['total_classes'] = (int)$att['total'];
            
            // Grades
            $stmt = $pdo->prepare("
                SELECT g.*, m.credits 
                FROM grades g 
                JOIN modules m ON g.module_id = m.module_id 
                WHERE g.student_id = ? AND g.is_published = 1
                ORDER BY g.date_entered ASC, g.grade_id ASC
            ");
            $stmt->execute([$studentId]);
            $grades = $stmt->fetchAll();
            $stats['gpa'] = calculateGPA($grades);
            $stats['total_grades'] = count($grades);
            $stats['modules'] = count(array_unique(array_column($grades, 'module_id')));
            
            // Performance trend (grades over time)
            $trend = [];
            foreach (array_slice($grades, -10) as $g) {
                $trend[] = [
                    'label' => $g['assessment_title'] ?? 'Assessment',
                    'value' => (float)$g['percentage']
                ];
            }
            $stats['performance_trend'] = $trend;
            
            // Recent activities
            $stmt = $pdo->prepare("
                SELECT a.date, a.status, a.check_in_time, m.module_name 
                FROM attendance a 
                JOIN modules m ON a.module_id = m.module_id 
                WHERE a.student_id = ? 
                ORDER BY a.date DESC LIMIT 5
            ");
            $stmt->execute([$studentId]);
            $activities = $stmt->fetchAll();
            
            // Subjects count
            $stmt = $pdo->prepare("
                SELECT COUNT(DISTINCT s.subject_id) as cnt 
                FROM subjects s 
                WHERE s.class_id = (SELECT class_id FROM students WHERE student_id = ?)
            ");
            $stmt->execute([$studentId]);
            $stats['subjects'] = (int)$stmt->fetch()['cnt'];
        }
        
        // Instructor stats
        if ($user['role'] === 'instructor') {
            $instructorId = getInstructorId($user['user_id']);
            if ($instructorId) {
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM teacher_classes WHERE instructor_id = ? AND is_active = 1");
                $stmt->execute([$instructorId]);
                $stats['courses'] = (int)$stmt->fetchColumn();
                
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM teacher_subjects WHERE instructor_id = ? AND is_active = 1");
                $stmt->execute([$instructorId]);
                $stats['subjects'] = (int)$stmt->fetchColumn();
                
                $stmt = $pdo->prepare("
                    SELECT COUNT(DISTINCT s.student_id) as cnt 
                    FROM students s
                    JOIN student_classes sc ON s.student_id = sc.student_id
                    JOIN teacher_classes tc ON sc.class_id = tc.class_id
                    WHERE tc.instructor_id = ? AND tc.is_active = 1
                ");
                $stmt->execute([$instructorId]);
                $stats['students'] = (int)$stmt->fetch()['cnt'];
                
                $stats['gpa'] = 0;
                $stats['attendance'] = 0;
                $stats['total_grades'] = 0;
                $stats['modules'] = $stats['subjects'] ?? 0;
            }
        }
        
        // Notifications
        $stmt = $pdo->prepare("SELECT COUNT(*) as cnt FROM notifications WHERE user_id = ? AND is_read = 0");
        $stmt->execute([$user['user_id']]);
        $stats['notifications'] = (int)$stmt->fetch()['cnt'];
        
        // Courses
        $stats['courses'] = $stats['courses'] ?? count($stats['student_info'] ?? []);
        
        sendResponse(true, [
            'stats' => $stats,
            'activities' => $activities
        ], 'Dashboard data retrieved');
    }

    // Expose the stored progress snapshot, trend, targets, alerts, and interventions.
    if ($action === 'progress-overview' && $method === 'GET') {
        $user = requireAuth(['student', 'parent', 'instructor']);

        if ($user['role'] === 'instructor') {
            $instructorId = getInstructorId($user['user_id']);
            if (!$instructorId) {
                sendResponse(true, [
                    'stats' => [
                        'students' => 0,
                        'students_with_alerts' => 0,
                        'open_alerts' => 0,
                        'open_interventions' => 0,
                    ],
                    'students' => [],
                ], 'No instructor profile is linked to this account');
            }

            $studentScope = "
                SELECT DISTINCT sc.student_id
                FROM student_classes sc
                JOIN teacher_classes tc ON tc.class_id = sc.class_id
                WHERE tc.instructor_id = ? AND tc.is_active = 1
                  AND sc.is_active = 1 AND sc.status = 'active'
            ";

            $stmt = $pdo->prepare("SELECT student_id FROM ($studentScope) assigned_students");
            $stmt->execute([$instructorId]);
            $assignedStudentIds = array_column($stmt->fetchAll(), 'student_id');
            $totalStudents = count($assignedStudentIds);
            foreach ($assignedStudentIds as $assignedStudentId) {
                recalculateStudentProgress($pdo, (int)$assignedStudentId, $user['user_id']);
            }

            $stmt = $pdo->prepare("
                SELECT AVG(overview.attendance_rate) AS average_attendance_rate,
                       AVG(overview.average_grade_percent) AS average_grade_percent,
                       AVG(overview.overall_progress_score) AS average_overall_progress
                FROM (
                    SELECT s.student_id,
                           (SELECT ROUND(
                               SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) /
                               NULLIF(COUNT(*), 0) * 100, 1
                           ) FROM attendance a WHERE a.student_id = s.student_id) AS attendance_rate,
                           (SELECT ROUND(AVG(g.percentage), 1)
                            FROM grades g
                            WHERE g.student_id = s.student_id AND g.is_published = 1) AS average_grade_percent,
                           (SELECT ROUND(m.overall_progress_score, 1)
                            FROM student_progress_metrics m
                            WHERE m.student_id = s.student_id
                            ORDER BY m.metric_id DESC LIMIT 1) AS overall_progress_score
                    FROM students s
                    WHERE s.student_id IN ($studentScope)
                ) overview
            ");
            $stmt->execute([$instructorId]);
            $cohortAverages = $stmt->fetch();

            $stmt = $pdo->prepare("
                SELECT COUNT(DISTINCT a.alert_id)
                FROM student_progress_alerts a
                WHERE a.status IN ('open', 'acknowledged')
                  AND a.student_id IN ($studentScope)
            ");
            $stmt->execute([$instructorId]);
            $openAlerts = (int)$stmt->fetchColumn();

            $stmt = $pdo->prepare("
                SELECT COUNT(*)
                FROM student_interventions i
                WHERE i.status IN ('open', 'in_progress')
                  AND i.student_id IN ($studentScope)
            ");
            $stmt->execute([$instructorId]);
            $openInterventions = (int)$stmt->fetchColumn();

            $stmt = $pdo->prepare("
                SELECT COUNT(DISTINCT a.student_id)
                FROM student_progress_alerts a
                WHERE a.status IN ('open', 'acknowledged')
                  AND a.student_id IN ($studentScope)
            ");
            $stmt->execute([$instructorId]);
            $studentsWithAlerts = (int)$stmt->fetchColumn();

            $stmt = $pdo->prepare("
                SELECT s.student_id, s.reg_number, u.full_name,
                       COALESCE(att.total, 0) AS attendance_total,
                       COALESCE(att.present, 0) AS attendance_present,
                       CASE WHEN COALESCE(att.total, 0) > 0
                            THEN ROUND(att.present / att.total * 100, 1)
                            ELSE NULL END AS attendance_rate,
                       grades.average_grade_percent,
                       COALESCE(alerts.alert_count, 0) AS alert_count,
                       COALESCE(interventions.intervention_count, 0) AS intervention_count,
                       latest.progress_status,
                       latest.overall_progress_score
                FROM students s
                JOIN users u ON u.user_id = s.user_id
                LEFT JOIN (
                    SELECT student_id, COUNT(*) AS total,
                           SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) AS present
                    FROM attendance
                    GROUP BY student_id
                ) att ON att.student_id = s.student_id
                LEFT JOIN (
                    SELECT student_id, ROUND(AVG(percentage), 1) AS average_grade_percent
                    FROM grades
                    WHERE is_published = 1
                    GROUP BY student_id
                ) grades ON grades.student_id = s.student_id
                LEFT JOIN (
                    SELECT student_id, COUNT(*) AS alert_count
                    FROM student_progress_alerts
                    WHERE status IN ('open', 'acknowledged')
                    GROUP BY student_id
                ) alerts ON alerts.student_id = s.student_id
                LEFT JOIN (
                    SELECT student_id, COUNT(*) AS intervention_count
                    FROM student_interventions
                    WHERE status IN ('open', 'in_progress')
                    GROUP BY student_id
                ) interventions ON interventions.student_id = s.student_id
                LEFT JOIN (
                    SELECT m.student_id, m.progress_status, m.overall_progress_score
                    FROM student_progress_metrics m
                    JOIN (
                        SELECT student_id, MAX(metric_id) AS metric_id
                        FROM student_progress_metrics
                        GROUP BY student_id
                    ) newest ON newest.metric_id = m.metric_id
                ) latest ON latest.student_id = s.student_id
                WHERE s.student_id IN ($studentScope)
                ORDER BY (COALESCE(alerts.alert_count, 0) > 0) DESC,
                         COALESCE(alerts.alert_count, 0) DESC,
                         u.full_name
                LIMIT 30
            ");
            $stmt->execute([$instructorId]);
            $students = $stmt->fetchAll();

            sendResponse(true, [
                'stats' => [
                    'students' => $totalStudents,
                    'students_with_alerts' => $studentsWithAlerts,
                    'open_alerts' => $openAlerts,
                    'open_interventions' => $openInterventions,
                    'average_attendance_rate' => $cohortAverages['average_attendance_rate'] !== null
                        ? (float)$cohortAverages['average_attendance_rate']
                        : null,
                    'average_grade_percent' => $cohortAverages['average_grade_percent'] !== null
                        ? (float)$cohortAverages['average_grade_percent']
                        : null,
                    'average_overall_progress' => $cohortAverages['average_overall_progress'] !== null
                        ? (float)$cohortAverages['average_overall_progress']
                        : null,
                ],
                'students' => $students,
            ], 'Instructor progress overview retrieved');
        }

        $studentId = 0;
        $commentVisibility = 'student_visible';
        if ($user['role'] === 'student') {
            $studentId = (int)getStudentId($user['user_id']);
        } else {
            $studentId = (int)($_GET['student_id'] ?? 0);
            if ($studentId < 1) {
                sendResponse(false, null, 'Student ID required', 400);
            }
            $stmt = $pdo->prepare('SELECT 1 FROM parents WHERE user_id = ? AND student_id = ?');
            $stmt->execute([$user['user_id'], $studentId]);
            if (!$stmt->fetchColumn()) {
                sendResponse(false, null, 'Unauthorized', 403);
            }
            $commentVisibility = 'parent_visible';
        }

        if ($studentId < 1) {
            sendResponse(false, null, 'Student record not found', 404);
        }

        $stmt = $pdo->prepare("
            SELECT COUNT(*) AS total,
                   SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) AS present,
                   SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) AS absent,
                   SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) AS late,
                   SUM(CASE WHEN status = 'excused' THEN 1 ELSE 0 END) AS excused
            FROM attendance
            WHERE student_id = ?
        ");
        $stmt->execute([$studentId]);
        $attendance = $stmt->fetch();
        $attendanceTotal = (int)($attendance['total'] ?? 0);

        $stmt = $pdo->prepare("
            SELECT g.*, m.credits
            FROM grades g
            JOIN modules m ON m.module_id = g.module_id
            WHERE g.student_id = ? AND g.is_published = 1
            ORDER BY g.date_entered DESC, g.grade_id DESC
        ");
        $stmt->execute([$studentId]);
        $grades = $stmt->fetchAll();
        $gradeAverage = null;
        if (count($grades) > 0) {
            $gradeAverage = round(array_sum(array_map(static function ($grade) {
                return (float)$grade['percentage'];
            }, $grades)) / count($grades), 1);
        }

        $stmt = $pdo->prepare("
            SELECT s.class_id
            FROM students s
            WHERE s.student_id = ?
        ");
        $stmt->execute([$studentId]);
        $classId = (int)$stmt->fetchColumn();

        $assignmentSummary = ['total' => 0, 'submitted' => 0, 'outstanding' => 0, 'completion_rate' => null];
        if ($classId > 0) {
            $stmt = $pdo->prepare("
                SELECT COUNT(*) AS total,
                       SUM(CASE WHEN COALESCE(sub.was_submitted, 0) = 1 THEN 1 ELSE 0 END) AS submitted,
                       SUM(CASE
                           WHEN a.due_date < CURDATE()
                            AND COALESCE(sub.was_submitted, 0) = 0
                           THEN 1 ELSE 0
                       END) AS outstanding
                FROM assignments a
                LEFT JOIN (
                    SELECT assignment_id, student_id,
                           MAX(CASE WHEN status IN ('submitted', 'graded', 'late') THEN 1 ELSE 0 END) AS was_submitted
                    FROM assignment_submissions
                    WHERE student_id = ?
                    GROUP BY assignment_id, student_id
                ) sub ON sub.assignment_id = a.assignment_id AND sub.student_id = ?
                WHERE a.class_id = ? AND a.is_published = 1
            ");
            $stmt->execute([$studentId, $studentId, $classId]);
            $assignmentSummary = $stmt->fetch();
            $assignmentSummary['total'] = (int)$assignmentSummary['total'];
            $assignmentSummary['submitted'] = (int)$assignmentSummary['submitted'];
            $assignmentSummary['outstanding'] = (int)$assignmentSummary['outstanding'];
            $assignmentSummary['completion_rate'] = $assignmentSummary['total'] > 0
                ? round($assignmentSummary['submitted'] / $assignmentSummary['total'] * 100, 1)
                : null;
        }

        $stmt = $pdo->prepare("
            SELECT target_id, module_id, academic_year, term, metric_key, target_value, unit, notes
            FROM student_progress_targets
            WHERE student_id = ? AND is_active = 1
            ORDER BY academic_year DESC, term DESC, metric_key
            LIMIT 20
        ");
        $stmt->execute([$studentId]);
        $targets = $stmt->fetchAll();

        $stmt = $pdo->prepare("
            SELECT alert_id, alert_type, severity, status, metric_key, observed_value,
                   threshold_value, message, created_at
            FROM student_progress_alerts
            WHERE student_id = ? AND status IN ('open', 'acknowledged')
            ORDER BY FIELD(severity, 'critical', 'high', 'warning', 'info'), created_at DESC
            LIMIT 10
        ");
        $stmt->execute([$studentId]);
        $alerts = $stmt->fetchAll();

        $stmt = $pdo->prepare("
            SELECT intervention_id, intervention_type, title, description, priority,
                   status, due_date, created_at
            FROM student_interventions
            WHERE student_id = ? AND status IN ('open', 'in_progress')
            ORDER BY FIELD(priority, 'urgent', 'high', 'medium', 'low'), due_date
            LIMIT 10
        ");
        $stmt->execute([$studentId]);
        $interventions = $stmt->fetchAll();

        $stmt = $pdo->prepare("
            SELECT comment_id, comment_type, body, created_at
            FROM student_progress_comments
            WHERE student_id = ? AND visibility = ?
            ORDER BY created_at DESC
            LIMIT 5
        ");
        $stmt->execute([$studentId, $commentVisibility]);
        $comments = $stmt->fetchAll();

        $calculated = recalculateStudentProgress($pdo, $studentId, $user['user_id']);

        $stmt = $pdo->prepare("
            SELECT overall_progress_score AS score, calculated_at
            FROM student_progress_metrics
            WHERE student_id = ?
            ORDER BY calculated_at DESC, metric_id DESC
            LIMIT 8
        ");
        $stmt->execute([$studentId]);
        $history = array_reverse($stmt->fetchAll());

        sendResponse(true, [
            'metrics' => [
                'attendance_rate' => $attendanceTotal > 0
                    ? round(((int)$attendance['present'] / $attendanceTotal) * 100, 1)
                    : null,
                'attendance' => [
                    'total' => $attendanceTotal,
                    'present' => (int)($attendance['present'] ?? 0),
                    'absent' => (int)($attendance['absent'] ?? 0),
                    'late' => (int)($attendance['late'] ?? 0),
                    'excused' => (int)($attendance['excused'] ?? 0),
                ],
                'average_grade_percent' => $gradeAverage,
                'gpa' => count($grades) > 0 ? calculateGPA($grades) : null,
                'published_grades' => count($grades),
                'assignments' => $assignmentSummary,
                'overall_progress_score' => $calculated['overall_progress_score'],
                'progress_status' => $calculated['progress_status'],
                'calculation_weights' => $calculated['weights'],
                'calculation_version' => 1,
            ],
            'trend' => array_map(static function ($row) {
                return [
                    'label' => date('M d', strtotime($row['calculated_at'])),
                    'score' => $row['score'] === null ? null : (float)$row['score'],
                ];
            }, $history),
            'targets' => $targets,
            'alerts' => $alerts,
            'interventions' => $interventions,
            'comments' => $comments,
        ], 'Student progress overview retrieved');
    }
    
    
    // ADMIN STATS - FULLY DYNAMIC
    
    
    if ($action === 'admin-stats' && $method === 'GET') {
        $user = requireAdmin();
        
        $stats = [];
        
        // Students
        $stats['total_students'] = (int)$pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
        $stats['pending_students'] = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='student' AND approval_status='pending'")->fetchColumn();
        
        // Instructors
        $stats['total_instructors'] = (int)$pdo->query("SELECT COUNT(*) FROM instructors")->fetchColumn();
        $stats['pending_instructors'] = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='instructor' AND approval_status='pending'")->fetchColumn();
        
        // Parents
        $stats['total_parents'] = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='parent'")->fetchColumn();
        $stats['pending_parents'] = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='parent' AND approval_status='pending'")->fetchColumn();
        $stats['total_admins'] = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
        
        // Modules & Courses
        $stats['total_modules'] = (int)$pdo->query("SELECT COUNT(*) FROM modules")->fetchColumn();
        $stats['total_courses'] = (int)$pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
        $stats['total_classes'] = (int)$pdo->query("SELECT COUNT(*) FROM classes WHERE is_active = 1")->fetchColumn();
        $stats['total_subjects'] = (int)$pdo->query("SELECT COUNT(*) FROM subjects WHERE is_active = 1")->fetchColumn();
        $stats['total_activities'] = (int)$pdo->query("SELECT COUNT(*) FROM activities WHERE is_active = 1")->fetchColumn();
        $stats['total_assignments'] = (int)$pdo->query("SELECT COUNT(*) FROM assignments")->fetchColumn();
        $stats['new_students_month'] = (int)$pdo->query("
            SELECT COUNT(*) FROM students
            WHERE COALESCE(enrolled_at, enrollment_date) >= DATE_FORMAT(CURDATE(), '%Y-%m-01')
        ")->fetchColumn();

        $gradeStats = $pdo->query("
            SELECT COUNT(*) AS total_grades,
                   ROUND(
                       SUM(
                           CASE g.letter_grade
                               WHEN 'A' THEN 4.0
                               WHEN 'B' THEN 3.0
                               WHEN 'C' THEN 2.0
                               WHEN 'D' THEN 1.0
                               ELSE 0.0
                           END * COALESCE(NULLIF(m.credits, 0), 1)
                       ) / NULLIF(SUM(COALESCE(NULLIF(m.credits, 0), 1)), 0),
                       2
                   ) AS average_gpa,
                   ROUND(
                       SUM(CASE WHEN g.percentage >= 50 THEN 1 ELSE 0 END) /
                       NULLIF(COUNT(*), 0) * 100,
                       1
                   ) AS pass_rate
            FROM grades g
            LEFT JOIN modules m ON m.module_id = g.module_id
            WHERE g.is_published = 1
        ")->fetch();
        $stats['total_grades'] = (int)$gradeStats['total_grades'];
        $stats['average_gpa'] = $gradeStats['average_gpa'] !== null
            ? (float)$gradeStats['average_gpa']
            : 0;
        $stats['pass_rate'] = $gradeStats['pass_rate'] !== null
            ? (float)$gradeStats['pass_rate']
            : 0;
        
        // Total pending approvals
        $stats['total_pending'] = $stats['pending_students'] + $stats['pending_instructors'] + $stats['pending_parents'];
        
        // Overall attendance
        $att = $pdo->query("SELECT COUNT(*) as t, SUM(CASE WHEN status='present' THEN 1 ELSE 0 END) as p FROM attendance")->fetch();
        $stats['attendance_rate'] = $att['t'] > 0 ? round(($att['p'] / $att['t']) * 100, 1) : 0;

        // Attendance trend used by the admin dashboard chart.
        $attendanceTrend = $pdo->query("
            SELECT DATE_FORMAT(date, '%b %d') AS date,
                   ROUND(SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) /
                         NULLIF(COUNT(*), 0) * 100, 1) AS percentage
            FROM attendance
            WHERE date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
            GROUP BY date
            ORDER BY date
        ")->fetchAll();
        $stats['attendance_trend'] = array_map(static function ($item) {
            return [
                'date' => $item['date'],
                'percentage' => (float)$item['percentage'],
            ];
        }, $attendanceTrend);

        // Institution performance trend for admin dashboard charts.
        $trendStmt = $pdo->query("
            SELECT
                COALESCE(NULLIF(g.assessment_title, ''), g.assessment_type, 'Assessment') AS label,
                ROUND(AVG(g.percentage), 1) AS value
            FROM grades g
            WHERE g.is_published = 1
            GROUP BY g.assessment_title, g.assessment_type, g.date_entered
            ORDER BY g.date_entered DESC
            LIMIT 10
        ");
        $stats['performance_trend'] = array_map(static function ($item) {
            return [
                'label' => $item['label'],
                'value' => (float)$item['value'],
            ];
        }, array_reverse($trendStmt->fetchAll()));
        
        // Recent activity log
        $stmt = $pdo->query("
            SELECT al.*, u.full_name as user_name, p.full_name as performer_name 
            FROM approval_log al 
            JOIN users u ON al.user_id = u.user_id 
            JOIN users p ON al.performed_by = p.user_id 
            ORDER BY al.created_at DESC LIMIT 10
        ");
        $stats['recent_activity'] = $stmt->fetchAll();
        
        // Get alerts
        $alerts = [];
        
        $lowAttendance = $pdo->query("
            SELECT s.student_id, u.full_name, 
                   ROUND(SUM(CASE WHEN a.status='present' THEN 1 ELSE 0 END) / NULLIF(COUNT(a.attendance_id), 0) * 100, 1) as rate
            FROM students s 
            JOIN users u ON s.user_id = u.user_id 
            LEFT JOIN attendance a ON s.student_id = a.student_id
            GROUP BY s.student_id 
            HAVING rate < 75 AND COUNT(a.attendance_id) > 0
            LIMIT 5
        ")->fetchAll();
        
        foreach ($lowAttendance as $s) {
            $alerts[] = ['type' => 'danger', 'message' => "{$s['full_name']} has {$s['rate']}% attendance"];
        }
        
        if ($stats['total_pending'] > 0) {
            $alerts[] = ['type' => 'warning', 'message' => "{$stats['total_pending']} account(s) awaiting approval"];
        }
        
        $stats['alerts'] = $alerts;
        
        sendResponse(true, $stats, 'Admin stats retrieved');
    }

    if ($action === 'instructor-roster' && $method === 'GET') {
        $user = requireAuth(['instructor']);
        $instructorId = getInstructorId($user['user_id']);
        if (!$instructorId) sendResponse(true, [], 'No instructor profile found');

        $stmt = $pdo->prepare("
            SELECT DISTINCT s.student_id, su.user_id, su.full_name, su.email, su.profile_pic,
                   s.reg_number, c.class_name
            FROM teacher_classes tc
            JOIN student_classes sc ON tc.class_id = sc.class_id
            JOIN students s ON sc.student_id = s.student_id
            JOIN users su ON s.user_id = su.user_id
            LEFT JOIN classes c ON sc.class_id = c.class_id
            WHERE tc.instructor_id = ? AND tc.is_active = 1
            ORDER BY su.full_name
        ");
        $stmt->execute([$instructorId]);
        $roster = $stmt->fetchAll();
        foreach ($roster as &$student) {
            $student['profile_pic_url'] = profilePictureUrl($student['profile_pic'] ?? null);
        }
        unset($student);
        sendResponse(true, $roster, 'Instructor roster retrieved');
    }
    
    // CLASSES CRUD
    
    
    if ($action === 'classes' && $method === 'GET') {
        $user = authenticate();
        $classId = (int)($_GET['id'] ?? 0);
        $courseId = (int)($_GET['course_id'] ?? 0);
        
        if ($classId > 0) {
            $stmt = $pdo->prepare("
                SELECT c.*, co.course_name, d.department_name,
                       (SELECT COUNT(*) FROM student_classes sc WHERE sc.class_id = c.class_id) as student_count
                FROM classes c
                JOIN courses co ON c.course_id = co.course_id
                JOIN departments d ON co.department_id = d.department_id
                WHERE c.class_id = ?
            ");
            $stmt->execute([$classId]);
            sendResponse(true, $stmt->fetch(), 'Class retrieved');
        }
        
        $sql = "SELECT c.*, co.course_name, co.course_code,
                (SELECT COUNT(*) FROM student_classes sc WHERE sc.class_id = c.class_id AND sc.is_active = 1) as student_count,
                (SELECT COUNT(*) FROM subjects s WHERE s.class_id = c.class_id AND s.is_active = 1) as subject_count
                FROM classes c 
                JOIN courses co ON c.course_id = co.course_id 
                WHERE 1=1";
        $params = [];
        
        if ($courseId > 0) {
            $sql .= " AND c.course_id = ?";
            $params[] = $courseId;
        }
        
        $sql .= " ORDER BY c.year_level, c.semester_number";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        sendResponse(true, $stmt->fetchAll(), 'Classes retrieved');
    }
    
    if ($action === 'classes' && $method === 'POST') {
        $user = requireAdmin();
        
        $required = ['class_code', 'class_name', 'course_id', 'year_level'];
        foreach ($required as $f) {
            if (empty($input[$f])) sendResponse(false, null, "Field '{$f}' required", 400);
        }
        
        $stmt = $pdo->prepare("INSERT INTO classes (class_code, class_name, course_id, year_level, semester_number, academic_year, max_students) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            sanitize($input['class_code']),
            sanitize($input['class_name']),
            (int)$input['course_id'],
            (int)$input['year_level'],
            (int)($input['semester_number'] ?? 1),
            sanitize($input['academic_year'] ?? getAcademicYear()),
            (int)($input['max_students'] ?? 30)
        ]);
        
        sendResponse(true, ['class_id' => $pdo->lastInsertId()], 'Class created');
    }
    
    if ($action === 'classes' && $method === 'PUT') {
        $user = requireAdmin();
        $classId = (int)($input['class_id'] ?? 0);
        if (!$classId) sendResponse(false, null, 'Class ID required', 400);
        
        $updates = []; $params = [];
        foreach (['class_code','class_name','course_id','year_level','semester_number','academic_year','max_students','is_active'] as $f) {
            if (isset($input[$f])) { $updates[] = "$f = ?"; $params[] = sanitize($input[$f]); }
        }
        if (empty($updates)) sendResponse(false, null, 'Nothing to update', 400);
        
        $params[] = $classId;
        $pdo->prepare("UPDATE classes SET " . implode(',', $updates) . " WHERE class_id = ?")->execute($params);
        sendResponse(true, null, 'Class updated');
    }
    
    if ($action === 'classes' && $method === 'DELETE') {
        $user = requireAdmin();
        if (!$id) sendResponse(false, null, 'Class ID required', 400);
        $pdo->prepare("DELETE FROM classes WHERE class_id = ?")->execute([$id]);
        sendResponse(true, null, 'Class deleted');
    }
    
    
    // SUBJECTS CRUD
    
    
    if ($action === 'subjects' && $method === 'GET') {
        $user = authenticate();
        $classId = (int)($_GET['class_id'] ?? 0);
        $subjectId = (int)($_GET['id'] ?? 0);
        
        if ($subjectId > 0) {
            $stmt = $pdo->prepare("
                SELECT s.*, c.class_name, c.class_code,
                       (SELECT COUNT(*) FROM teacher_subjects ts WHERE ts.subject_id = s.subject_id AND ts.is_active = 1) as teacher_count
                FROM subjects s JOIN classes c ON s.class_id = c.class_id WHERE s.subject_id = ?
            ");
            $stmt->execute([$subjectId]);
            sendResponse(true, $stmt->fetch(), 'Subject retrieved');
        }
        
        $sql = "SELECT s.*, c.class_name, c.class_code,
                (SELECT COUNT(*) FROM teacher_subjects ts WHERE ts.subject_id = s.subject_id AND ts.is_active = 1) as teacher_count
                FROM subjects s JOIN classes c ON s.class_id = c.class_id WHERE 1=1";
        $params = [];
        
        if ($classId > 0) { $sql .= " AND s.class_id = ?"; $params[] = $classId; }
        $sql .= " ORDER BY c.year_level, c.semester_number, s.subject_name";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        sendResponse(true, $stmt->fetchAll(), 'Subjects retrieved');
    }
    
    if ($action === 'subjects' && $method === 'POST') {
        $user = requireAdmin();
        if (empty($input['subject_code']) || empty($input['subject_name']) || empty($input['class_id'])) {
            sendResponse(false, null, 'Subject code, name, and class required', 400);
        }
        
        $stmt = $pdo->prepare("INSERT INTO subjects (subject_code, subject_name, subject_description, class_id, credits, theory_hours, practical_hours, is_core) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            sanitize($input['subject_code']),
            sanitize($input['subject_name']),
            sanitize($input['subject_description'] ?? ''),
            (int)$input['class_id'],
            (int)($input['credits'] ?? 3),
            (int)($input['theory_hours'] ?? 30),
            (int)($input['practical_hours'] ?? 30),
            (int)($input['is_core'] ?? 1)
        ]);
        sendResponse(true, ['subject_id' => $pdo->lastInsertId()], 'Subject created');
    }
    
    if ($action === 'subjects' && $method === 'DELETE') {
        $user = requireAdmin();
        if (!$id) sendResponse(false, null, 'Subject ID required', 400);
        $pdo->prepare("DELETE FROM subjects WHERE subject_id = ?")->execute([$id]);
        sendResponse(true, null, 'Subject deleted');
    }

    if ($action === 'subjects' && $method === 'PUT') {
        $user = requireAdmin();
        $subjectId = (int)($input['subject_id'] ?? 0);
        if (!$subjectId) sendResponse(false, null, 'Subject ID required', 400);

        $updates = []; $params = [];
        foreach (['subject_code','subject_name','subject_description','class_id','credits','theory_hours','practical_hours','is_core','is_active'] as $f) {
            if (isset($input[$f])) {
                $updates[] = "$f = ?";
                $params[] = sanitize($input[$f]);
            }
        }
        if (empty($updates)) sendResponse(false, null, 'Nothing to update', 400);

        $params[] = $subjectId;
        $pdo->prepare("UPDATE subjects SET " . implode(',', $updates) . " WHERE subject_id = ?")->execute($params);
        sendResponse(true, null, 'Subject updated');
    }
    
    
    // TEACHER ASSIGNMENTS
    
    
    if ($action === 'teacher-assignments' && $method === 'GET') {
        $user = requireAdmin();
        $instructorId = (int)($_GET['instructor_id'] ?? 0);
        
        if ($instructorId > 0) {
            $stmt = $pdo->prepare("SELECT tc.class_id FROM teacher_classes tc WHERE tc.instructor_id = ? AND tc.is_active = 1");
            $stmt->execute([$instructorId]);
            $classIds = array_column($stmt->fetchAll(), 'class_id');
            
            $stmt = $pdo->prepare("SELECT ts.subject_id FROM teacher_subjects ts WHERE ts.instructor_id = ? AND ts.is_active = 1");
            $stmt->execute([$instructorId]);
            $subjectIds = array_column($stmt->fetchAll(), 'subject_id');
            
            sendResponse(true, ['class_ids' => $classIds, 'subject_ids' => $subjectIds], 'Assignments retrieved');
        }
        
        $stmt = $pdo->query("
            SELECT i.instructor_id, u.full_name, u.email, i.employee_number,
                   GROUP_CONCAT(DISTINCT c.class_name SEPARATOR ', ') as class_names,
                   GROUP_CONCAT(DISTINCT s.subject_name SEPARATOR ', ') as subject_names
            FROM instructors i 
            JOIN users u ON i.user_id = u.user_id 
            LEFT JOIN teacher_classes tc ON i.instructor_id = tc.instructor_id AND tc.is_active = 1
            LEFT JOIN classes c ON tc.class_id = c.class_id
            LEFT JOIN teacher_subjects ts ON i.instructor_id = ts.instructor_id AND ts.is_active = 1
            LEFT JOIN subjects s ON ts.subject_id = s.subject_id
            GROUP BY i.instructor_id ORDER BY u.full_name
        ");
        sendResponse(true, $stmt->fetchAll(), 'Teacher assignments retrieved');
    }
    
    if ($action === 'assign-classes' && $method === 'POST') {
        $user = requireAdmin();
        $instructorId = (int)($input['instructor_id'] ?? 0);
        $classIds = $input['class_ids'] ?? [];
        
        if (!$instructorId) sendResponse(false, null, 'Instructor ID required', 400);
        
        $pdo->beginTransaction();
        $pdo->prepare("DELETE FROM teacher_classes WHERE instructor_id = ?")->execute([$instructorId]);
        
        if (!empty($classIds)) {
            $stmt = $pdo->prepare("INSERT INTO teacher_classes (instructor_id, class_id) VALUES (?, ?)");
            foreach ($classIds as $cid) $stmt->execute([$instructorId, (int)$cid]);
        }
        
        $pdo->commit();
        sendResponse(true, null, 'Classes assigned');
    }
    
    if ($action === 'assign-subjects' && $method === 'POST') {
        $user = requireAdmin();
        $instructorId = (int)($input['instructor_id'] ?? 0);
        $subjectIds = $input['subject_ids'] ?? [];
        
        if (!$instructorId) sendResponse(false, null, 'Instructor ID required', 400);
        
        $pdo->beginTransaction();
        $pdo->prepare("DELETE FROM teacher_subjects WHERE instructor_id = ?")->execute([$instructorId]);
        
        if (!empty($subjectIds)) {
            $stmt = $pdo->prepare("INSERT INTO teacher_subjects (instructor_id, subject_id) VALUES (?, ?)");
            foreach ($subjectIds as $sid) $stmt->execute([$instructorId, (int)$sid]);
        }
        
        $pdo->commit();
        sendResponse(true, null, 'Subjects assigned');
    }
    
    
    // ACTIVITIES CRUD
    
    
    if ($action === 'activities' && $method === 'GET') {
        $user = authenticate();
        $activityId = (int)($_GET['id'] ?? 0);
        $classId = (int)($_GET['class_id'] ?? 0);
        
        if ($activityId > 0) {
            $stmt = $pdo->prepare("
                SELECT a.*, c.class_name, u.full_name as organizer_name,
                       (SELECT COUNT(*) FROM student_activities sa WHERE sa.activity_id = a.activity_id) as participant_count
                FROM activities a 
                LEFT JOIN classes c ON a.class_id = c.class_id 
                LEFT JOIN users u ON a.organized_by = u.user_id 
                WHERE a.activity_id = ?
            ");
            $stmt->execute([$activityId]);
            sendResponse(true, $stmt->fetch(), 'Activity retrieved');
        }
        
        $sql = "SELECT a.*, c.class_name, u.full_name as organizer_name,
                (SELECT COUNT(*) FROM student_activities sa WHERE sa.activity_id = a.activity_id) as participant_count
                FROM activities a 
                LEFT JOIN classes c ON a.class_id = c.class_id 
                LEFT JOIN users u ON a.organized_by = u.user_id WHERE 1=1";
        $params = [];
        
        if ($classId > 0) { $sql .= " AND a.class_id = ?"; $params[] = $classId; }
        $sql .= " ORDER BY a.start_date DESC, a.created_at DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        sendResponse(true, $stmt->fetchAll(), 'Activities retrieved');
    }
    
    if ($action === 'activities' && $method === 'POST') {
        $user = requireAuth(['admin', 'instructor']);
        if (empty($input['title']) || empty($input['activity_type'])) {
            sendResponse(false, null, 'Title and type required', 400);
        }
        
        $stmt = $pdo->prepare("INSERT INTO activities (title, description, activity_type, class_id, start_date, end_date, start_time, end_time, location, organized_by, max_participants) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            sanitize($input['title']),
            sanitize($input['description'] ?? ''),
            sanitize($input['activity_type']),
            !empty($input['class_id']) ? (int)$input['class_id'] : null,
            !empty($input['start_date']) ? sanitize($input['start_date']) : null,
            !empty($input['end_date']) ? sanitize($input['end_date']) : null,
            !empty($input['start_time']) ? sanitize($input['start_time']) : null,
            !empty($input['end_time']) ? sanitize($input['end_time']) : null,
            sanitize($input['location'] ?? ''),
            $user['user_id'],
            !empty($input['max_participants']) ? (int)$input['max_participants'] : null
        ]);
        
        sendResponse(true, ['activity_id' => $pdo->lastInsertId()], 'Activity created');
    }
    
    if ($action === 'activities' && $method === 'DELETE') {
        $user = requireAuth(['admin', 'instructor']);
        if (!$id) sendResponse(false, null, 'Activity ID required', 400);
        $pdo->prepare("DELETE FROM activities WHERE activity_id = ?")->execute([$id]);
        sendResponse(true, null, 'Activity deleted');
    }
    
    
    // ASSIGNMENTS CRUD
    
    
    if ($action === 'assignments' && $method === 'GET') {
        $user = authenticate();
        $assignmentId = (int)($_GET['id'] ?? 0);
        $classId = (int)($_GET['class_id'] ?? 0);
        
        if ($assignmentId > 0) {
            $stmt = $pdo->prepare("
                SELECT a.*, s.subject_name, c.class_name, u.full_name as created_by_name,
                       (SELECT COUNT(*) FROM assignment_submissions WHERE assignment_id = a.assignment_id) as submission_count
                FROM assignments a 
                JOIN subjects s ON a.subject_id = s.subject_id 
                JOIN classes c ON a.class_id = c.class_id 
                JOIN users u ON a.created_by = u.user_id 
                WHERE a.assignment_id = ?
            ");
            $stmt->execute([$assignmentId]);
            sendResponse(true, $stmt->fetch(), 'Assignment retrieved');
        }
        
        $sql = "SELECT a.*, s.subject_name, c.class_name, u.full_name as created_by_name,
                (SELECT COUNT(*) FROM assignment_submissions WHERE assignment_id = a.assignment_id) as submission_count,
                DATEDIFF(a.due_date, CURDATE()) as days_left
                FROM assignments a 
                JOIN subjects s ON a.subject_id = s.subject_id 
                JOIN classes c ON a.class_id = c.class_id 
                JOIN users u ON a.created_by = u.user_id WHERE 1=1";
        $params = [];
        
        if ($classId > 0) { $sql .= " AND a.class_id = ?"; $params[] = $classId; }
        $sql .= " ORDER BY a.due_date DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        sendResponse(true, $stmt->fetchAll(), 'Assignments retrieved');
    }
    
    if ($action === 'assignments' && $method === 'POST') {
        $user = requireAuth(['admin', 'instructor']);
        $required = ['title', 'subject_id', 'class_id', 'due_date'];
        foreach ($required as $f) {
            if (empty($input[$f])) sendResponse(false, null, "Field '{$f}' required", 400);
        }
        
        $stmt = $pdo->prepare("INSERT INTO assignments (title, description, subject_id, class_id, created_by, due_date, total_marks, assignment_type) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            sanitize($input['title']),
            sanitize($input['description'] ?? ''),
            (int)$input['subject_id'],
            (int)$input['class_id'],
            $user['user_id'],
            sanitize($input['due_date']),
            (float)($input['total_marks'] ?? 100),
            sanitize($input['assignment_type'] ?? 'homework')
        ]);
        
        sendResponse(true, ['assignment_id' => $pdo->lastInsertId()], 'Assignment created');
    }
    
    if ($action === 'assignments' && $method === 'DELETE') {
        $user = requireAuth(['admin', 'instructor']);
        if (!$id) sendResponse(false, null, 'Assignment ID required', 400);
        $pdo->prepare("DELETE FROM assignments WHERE assignment_id = ?")->execute([$id]);
        sendResponse(true, null, 'Assignment deleted');
    }
    
    // MANAGE USERS (Unified)
    
    
    if ($action === 'manage-users' && $method === 'GET') {
        $user = requireAdmin();
        $role = $_GET['role'] ?? 'student';
        $search = $_GET['search'] ?? '';
        
        $where = "u.role = ?";
        $params = [$role];
        
        if (!empty($search)) {
            $where .= " AND (u.full_name LIKE ? OR u.email LIKE ? OR u.username LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }
        
        if ($role === 'student') {
            $stmt = $pdo->prepare("
                SELECT u.user_id, u.username, u.full_name, u.email, u.phone_number, u.profile_pic, u.is_active, u.approval_status, u.created_at,
                       s.student_id, s.reg_number, s.enrollment_status, s.course_id, c.course_name,
                       s.class_id, cl.class_name, cl.class_code,
                       s.guardian_name, s.guardian_contact, s.guardian_email,
                       s.date_of_birth, s.gender, s.address
                FROM users u 
                LEFT JOIN students s ON u.user_id = s.user_id 
                LEFT JOIN courses c ON s.course_id = c.course_id 
                LEFT JOIN classes cl ON s.class_id = cl.class_id 
                WHERE $where ORDER BY u.full_name
            ");
        } elseif ($role === 'instructor') {
            $stmt = $pdo->prepare("
                SELECT u.user_id, u.username, u.full_name, u.email, u.phone_number, u.profile_pic, u.is_active, u.approval_status, u.created_at,
                       i.instructor_id, i.employee_number, i.specialization,
                       d.department_name,
                       (SELECT GROUP_CONCAT(DISTINCT cl.class_name SEPARATOR ', ') 
                        FROM teacher_classes tc 
                        JOIN classes cl ON tc.class_id = cl.class_id 
                        WHERE tc.instructor_id = i.instructor_id AND tc.is_active = 1) as class_names,
                       (SELECT GROUP_CONCAT(DISTINCT s.subject_name SEPARATOR ', ') 
                        FROM teacher_subjects ts 
                        JOIN subjects s ON ts.subject_id = s.subject_id 
                        WHERE ts.instructor_id = i.instructor_id AND ts.is_active = 1) as subject_names
                FROM users u 
                LEFT JOIN instructors i ON u.user_id = i.user_id 
                LEFT JOIN departments d ON i.department_id = d.department_id 
                WHERE $where ORDER BY u.full_name
            ");
        } elseif ($role === 'parent') {
            $stmt = $pdo->prepare("
                SELECT u.user_id, u.username, u.full_name, u.email, u.phone_number, u.profile_pic, u.is_active, u.approval_status, u.created_at,
                       (SELECT GROUP_CONCAT(CONCAT(s.reg_number, ' - ', us.full_name) SEPARATOR ', ') 
                        FROM parents p 
                        JOIN students s ON p.student_id = s.student_id 
                        JOIN users us ON s.user_id = us.user_id 
                        WHERE p.user_id = u.user_id) as children
                FROM users u WHERE $where ORDER BY u.full_name
            ");
        } else {
            $stmt = $pdo->prepare("
                SELECT user_id, username, full_name, email, phone_number, profile_pic, role, is_active, approval_status, created_at 
                FROM users u WHERE $where ORDER BY full_name
            ");
        }
        
        $stmt->execute($params);
        $users = $stmt->fetchAll();
        foreach ($users as &$managedUser) {
            $managedUser['profile_pic_url'] = profilePictureUrl($managedUser['profile_pic'] ?? null);
        }
        unset($managedUser);
        sendResponse(true, $users, 'Users retrieved');
    }

    // Available students for parent-child linking
    if ($action === 'parent-link-options' && $method === 'GET') {
        requireAdmin();
        $stmt = $pdo->query("SELECT s.student_id, s.reg_number, s.enrollment_status,
                                    u.full_name, c.course_name, cl.class_name
                             FROM students s
                             JOIN users u ON u.user_id = s.user_id
                             LEFT JOIN courses c ON c.course_id = s.course_id
                             LEFT JOIN classes cl ON cl.class_id = s.class_id
                             ORDER BY u.full_name");
        sendResponse(true, $stmt->fetchAll(), 'Linkable students retrieved');
    }

    // Link or update a parent account to a student
    if ($action === 'link-parent' && $method === 'POST') {
        requireAdmin();
        $parentUserId = (int)($input['parent_user_id'] ?? 0);
        $studentId = (int)($input['student_id'] ?? 0);
        $relationship = sanitize($input['relationship'] ?? 'Guardian');
        if (!$parentUserId || !$studentId) {
            sendResponse(false, null, 'Parent and student are required', 400);
        }

        $stmt = $pdo->prepare("SELECT role FROM users WHERE user_id = ?");
        $stmt->execute([$parentUserId]);
        if ($stmt->fetchColumn() !== 'parent') {
            sendResponse(false, null, 'The selected user is not a parent', 422);
        }

        $stmt = $pdo->prepare("SELECT student_id FROM students WHERE student_id = ?");
        $stmt->execute([$studentId]);
        if (!$stmt->fetch()) {
            sendResponse(false, null, 'Student not found', 404);
        }

        $stmt = $pdo->prepare("INSERT INTO parents (user_id, student_id, relationship)
                               VALUES (?, ?, ?)
                               ON DUPLICATE KEY UPDATE relationship = VALUES(relationship)");
        $stmt->execute([$parentUserId, $studentId, $relationship]);
        sendResponse(true, null, 'Parent linked to student successfully');
    }
    
    // CREATE USER (admin creating for others)
    if ($action === 'manage-users' && $method === 'POST') {
        $admin = requireAdmin();
        
        if (empty($input['full_name']) || empty($input['email']) || empty($input['password']) || empty($input['role'])) {
            sendResponse(false, null, 'All fields required', 400);
        }
        
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->execute([$input['email']]);
        if ($stmt->fetch()) sendResponse(false, null, 'Email already registered', 409);
        
        $pdo->beginTransaction();
        $passwordHash = hashPassword($input['password']);
        $username = !empty($input['username']) ? sanitize($input['username']) : strtolower(explode('@', $input['email'])[0]) . rand(100, 999);
        
        $stmt = $pdo->prepare("INSERT INTO users (full_name, username, email, password_hash, phone_number, role, approval_status, is_active) VALUES (?, ?, ?, ?, ?, ?, 'approved', 1)");
        $stmt->execute([
            sanitize($input['full_name']),
            $username,
            sanitize($input['email']),
            $passwordHash,
            sanitize($input['phone'] ?? ''),
            sanitize($input['role'])
        ]);
        $userId = $pdo->lastInsertId();
        
        $role = $input['role'];
        
        if ($role === 'student') {
            $regNumber = generateRegNumber();
            $classId = !empty($input['class_id']) ? (int)$input['class_id'] : null;
            
            $stmt = $pdo->prepare("
                INSERT INTO students (user_id, reg_number, course_id, class_id, enrollment_date, enrollment_status,
                                      date_of_birth, gender, address, guardian_name, guardian_contact, guardian_email,
                                      enrolled_by, enrolled_at)
                VALUES (?, ?, ?, ?, CURDATE(), ?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            $stmt->execute([
                $userId, $regNumber,
                (int)($input['course_id'] ?? 1),
                $classId,
                $classId ? 'active' : 'pending',
                !empty($input['date_of_birth']) ? sanitize($input['date_of_birth']) : null,
                !empty($input['gender']) ? sanitize($input['gender']) : null,
                sanitize($input['address'] ?? ''),
                sanitize($input['guardian_name'] ?? ''),
                sanitize($input['guardian_contact'] ?? ''),
                sanitize($input['guardian_email'] ?? ''),
                $admin['user_id']
            ]);
            
            $studentId = $pdo->lastInsertId();
            
            if ($classId) {
                $stmt = $pdo->prepare("INSERT INTO student_classes (student_id, class_id, status, is_active) VALUES (?, ?, 'active', 1)");
                $stmt->execute([$studentId, $classId]);
            }
        } elseif ($role === 'instructor') {
            $stmt = $pdo->prepare("INSERT INTO instructors (user_id, employee_number, department_id, specialization) VALUES (?, ?, ?, ?)");
            $stmt->execute([$userId, 'EMP-' . $userId, (int)($input['department_id'] ?? 1), sanitize($input['specialization'] ?? '')]);
        } elseif ($role === 'parent') {
            $studentId = (int)($input['student_id'] ?? 0);
            if (!$studentId) {
                $pdo->rollBack();
                sendResponse(false, null, 'Select a child when creating a parent account', 422);
            }
            $stmt = $pdo->prepare("SELECT student_id FROM students WHERE student_id = ?");
            $stmt->execute([$studentId]);
            if (!$stmt->fetch()) {
                $pdo->rollBack();
                sendResponse(false, null, 'Selected child was not found', 404);
            }
            $stmt = $pdo->prepare("INSERT INTO parents (user_id, student_id, relationship) VALUES (?, ?, ?)");
            $stmt->execute([$userId, $studentId, sanitize($input['relationship'] ?? 'Guardian')]);
        }
        
        $pdo->commit();
        sendResponse(true, ['user_id' => $userId], 'User created successfully');
    }
    
    // UPDATE USER
    if ($action === 'manage-users' && $method === 'PUT') {
        $admin = requireAdmin();
        $userId = (int)($input['user_id'] ?? 0);
        if (!$userId) sendResponse(false, null, 'User ID required', 400);
        
        $updates = []; $params = [];
        foreach (['full_name', 'phone_number', 'is_active'] as $f) {
            if (isset($input[$f])) { $updates[] = "$f = ?"; $params[] = sanitize($input[$f]); }
        }
        
        if (!empty($updates)) {
            $params[] = $userId;
            $pdo->prepare("UPDATE users SET " . implode(',', $updates) . " WHERE user_id = ?")->execute($params);
        }
        
        sendResponse(true, null, 'User updated');
    }
    
    // DELETE USER
    if ($action === 'manage-users' && $method === 'DELETE') {
        $admin = requireAdmin();
        if (!$id) sendResponse(false, null, 'User ID required', 400);
        if ($id === $admin['user_id']) sendResponse(false, null, 'You cannot delete yourself', 400);
        
        $pdo->prepare("DELETE FROM users WHERE user_id = ?")->execute([$id]);
        sendResponse(true, null, 'User deleted');
    }
    
    
    // STUDENT ENROLLMENT (Admin enrolls students)
    
    
    if ($action === 'enroll-student' && $method === 'POST') {
        $admin = requireAdmin();
        $studentId = (int)($input['student_id'] ?? 0);
        $classId = (int)($input['class_id'] ?? 0);
        $courseId = (int)($input['course_id'] ?? 0);
        
        if (!$studentId || !$classId) {
            sendResponse(false, null, 'Student ID and Class ID required', 400);
        }
        
        $pdo->beginTransaction();
        try {
            $pdo->prepare("UPDATE students SET class_id = ?, course_id = COALESCE(?, course_id), enrollment_status = 'active', enrolled_by = ?, enrolled_at = NOW() WHERE student_id = ?")
                ->execute([$classId, $courseId ?: null, $admin['user_id'], $studentId]);
            
            $pdo->prepare("INSERT INTO student_classes (student_id, class_id, status, is_active) VALUES (?, ?, 'active', 1) ON DUPLICATE KEY UPDATE is_active = 1")->execute([$studentId, $classId]);
            
            $stmt = $pdo->prepare("SELECT user_id FROM students WHERE student_id = ?");
            $stmt->execute([$studentId]);
            $student = $stmt->fetch();
            
            $pdo->prepare("UPDATE users SET approval_status = 'approved' WHERE user_id = ?")->execute([$student['user_id']]);
            
            createNotification($student['user_id'], 'system', 'Enrolled', 'You have been enrolled in a class.', 'dashboard.php');
            
            $pdo->commit();
            sendResponse(true, null, 'Student enrolled successfully');
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
    
    
    // ATTENDANCE
    
    
    if ($action === 'attendance' && $method === 'GET') {
        $user = authenticate();
        
        // Determine student scope
        if ($user['role'] === 'student') {
            $studentId = getStudentId($user['user_id']);
            if (!$studentId) sendResponse(false, null, 'Student record not found', 404);

            $stmt = $pdo->prepare("
                SELECT a.*, m.module_name, u.full_name as marked_by_name
                FROM attendance a
                JOIN modules m ON a.module_id = m.module_id
                LEFT JOIN users u ON a.marked_by = u.user_id
                WHERE a.student_id = ?
                ORDER BY a.date DESC, a.check_in_time DESC
            ");
            $stmt->execute([$studentId]);
            $records = $stmt->fetchAll();
        } else {
            // Admin/Instructor - all records with student names
            $studentId = isset($_GET['student_id']) ? (int)$_GET['student_id'] : 0;
            $moduleId = isset($_GET['module_id']) ? (int)$_GET['module_id'] : 0;

            $sql = "
                SELECT a.*, m.module_name, u.full_name as marked_by_name,
                       su.full_name as student_name, s.reg_number
                FROM attendance a
                JOIN modules m ON a.module_id = m.module_id
                JOIN students s ON a.student_id = s.student_id
                JOIN users su ON s.user_id = su.user_id
                LEFT JOIN users u ON a.marked_by = u.user_id
                WHERE 1=1
            ";
            $params = [];

            if ($studentId > 0) {
                $sql .= " AND a.student_id = ?";
                $params[] = $studentId;
            }
            if ($moduleId > 0) {
                $sql .= " AND a.module_id = ?";
                $params[] = $moduleId;
            }

            $sql .= " ORDER BY a.date DESC, a.check_in_time DESC LIMIT 500";

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $records = $stmt->fetchAll();
        }

        $total = count($records);
        $present = count(array_filter($records, fn($r) => $r['status'] === 'present'));

        sendResponse(true, [
            'records' => $records,
            'summary' => [
                'total' => $total,
                'present' => $present,
                'absent' => count(array_filter($records, fn($r) => $r['status'] === 'absent')),
                'late' => count(array_filter($records, fn($r) => $r['status'] === 'late')),
                'excused' => count(array_filter($records, fn($r) => $r['status'] === 'excused')),
                'percentage' => $total > 0 ? round(($present / $total) * 100, 1) : 0
            ]
        ]);
    }

    // MANUAL ATTENDANCE MARKING via instructor/admin batch
    if ($action === 'attendance' && $method === 'POST' && $subAction === 'mark') {
        $user = requireAuth(['admin', 'instructor']);
        $entries = $input['entries'] ?? [];

        if (empty($entries) || !is_array($entries)) {
            sendResponse(false, null, 'Entries array required', 400);
        }

        $date = sanitize($input['date'] ?? date('Y-m-d'));
        $inserted = 0;

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(" 
                INSERT INTO attendance
                    (student_id, module_id, date, status, marked_by, check_in_time)
                VALUES (?, ?, ?, ?, ?, NOW())
                ON DUPLICATE KEY UPDATE
                    status = VALUES(status),
                    marked_by = VALUES(marked_by),
                    check_in_time = VALUES(check_in_time)
            ");

            foreach ($entries as $entry) {
                $studentId = (int)($entry['student_id'] ?? 0);
                $moduleId = (int)($entry['module_id'] ?? 0);
                $status = sanitize($entry['status'] ?? 'present');

                if (!$studentId || !$moduleId) continue;
                if (!in_array($status, ['present', 'absent', 'late', 'excused'], true)) continue;

                $stmt->execute([$studentId, $moduleId, $date, $status, $user['user_id']]);
                $inserted++;
            }

            $pdo->commit();
            sendResponse(true, ['inserted' => $inserted], "Marked {$inserted} attendance record(s)");
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
    
    
    // GRADES
    
    
    if ($action === 'grades' && $method === 'GET') {
        $user = authenticate();
        
        if ($user['role'] === 'student') {
            $studentId = getStudentId($user['user_id']);
        } elseif ($user['role'] === 'parent') {
            $studentId = isset($_GET['student_id']) ? (int)$_GET['student_id'] : 0;
            if (!$studentId) sendResponse(false, null, 'Student ID required for parents', 400);
            
            $stmt = $pdo->prepare("SELECT parent_id FROM parents WHERE user_id = ? AND student_id = ?");
            $stmt->execute([$user['user_id'], $studentId]);
            if (!$stmt->fetch()) sendResponse(false, null, 'Unauthorized', 403);
        } else {
            $studentId = isset($_GET['student_id']) ? (int)$_GET['student_id'] : 0;
        }
        
        $sql = "
            SELECT g.*, 
                   m.module_name, m.credits,
                   s.reg_number,
                   u.full_name as student_name,
                   enterer.full_name as entered_by_name
            FROM grades g 
            JOIN modules m ON g.module_id = m.module_id 
            JOIN students s ON g.student_id = s.student_id
            JOIN users u ON s.user_id = u.user_id
            LEFT JOIN users enterer ON g.entered_by = enterer.user_id
            WHERE 1=1
        ";
        $params = [];
        
        if ($user['role'] === 'student' && $studentId) {
            $sql .= " AND g.student_id = ? AND g.is_published = 1";
            $params[] = $studentId;
        } elseif ($user['role'] === 'parent' && $studentId) {
            $sql .= " AND g.student_id = ? AND g.is_published = 1";
            $params[] = $studentId;
        } elseif ($studentId > 0) {
            $sql .= " AND g.student_id = ?";
            $params[] = $studentId;
        }
        
        $sql .= " ORDER BY g.date_entered DESC, g.grade_id DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $grades = $stmt->fetchAll();
        
        $gpa = calculateGPA($grades);
        
        sendResponse(true, ['grades' => $grades, 'gpa' => $gpa]);
    }

    // CREATE GRADE
    if ($action === 'grades' && $method === 'POST') {
        $user = requireAuth(['admin', 'instructor']);
        $required = ['student_id', 'module_id', 'assessment_type', 'score', 'total_marks'];

        foreach ($required as $field) {
            if (!isset($input[$field]) || $input[$field] === '') {
                sendResponse(false, null, "Field '{$field}' required", 400);
            }
        }

        $score = (float)$input['score'];
        $total = (float)$input['total_marks'];
        if ($total <= 0) sendResponse(false, null, 'Total marks must be positive', 400);
        if ($score < 0) sendResponse(false, null, 'Score cannot be negative', 400);
        if ($score > $total) sendResponse(false, null, 'Score cannot exceed total marks', 400);

        $percentage = round(($score / $total) * 100, 2);
        if ($percentage >= 80) {
            $letter = 'A';
        } elseif ($percentage >= 70) {
            $letter = 'B';
        } elseif ($percentage >= 60) {
            $letter = 'C';
        } elseif ($percentage >= 50) {
            $letter = 'D';
        } else {
            $letter = 'F';
        }
        $gradePoints = ['A' => 4.0, 'B' => 3.0, 'C' => 2.0, 'D' => 1.0, 'F' => 0.0];

        $stmt = $pdo->prepare(" 
            INSERT INTO grades
                (student_id, module_id, assessment_type, assessment_title, score, total_marks,
                 grade_point, letter_grade, term, academic_year, entered_by, date_entered, is_published)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, CURDATE(), ?)
        ");
        $stmt->execute([
            (int)$input['student_id'],
            (int)$input['module_id'],
            sanitize($input['assessment_type']),
            sanitize($input['assessment_title'] ?? ''),
            $score,
            $total,
            $gradePoints[$letter],
            $letter,
            (int)($input['term'] ?? 1),
            sanitize($input['academic_year'] ?? date('Y')),
            $user['user_id'],
            (int)($input['is_published'] ?? 0)
        ]);

        $gradeId = $pdo->lastInsertId();
        if (!empty($input['is_published'])) {
            $stmt = $pdo->prepare("SELECT user_id FROM students WHERE student_id = ?");
            $stmt->execute([(int)$input['student_id']]);
            $student = $stmt->fetch();
            if ($student) {
                createNotification(
                    $student['user_id'],
                    'grade',
                    'New Grade Published',
                    "A new grade was recorded. Score: {$score}/{$total} ({$letter})",
                    'grades.php'
                );
            }
        }

        sendResponse(true, ['grade_id' => $gradeId], 'Grade created successfully');
    }

    if ($action === 'grades' && $method === 'PUT' && $subAction === 'update') {
        $user = requireAuth(['admin', 'instructor']);
        $gradeId = (int)($input['grade_id'] ?? 0);
        if (!$gradeId) sendResponse(false, null, 'Grade ID required', 400);
        
        $updates = []; $params = [];
        foreach (['score','total_marks','assessment_title','assessment_type','term','academic_year','is_published'] as $f) {
            if (isset($input[$f])) { $updates[] = "$f = ?"; $params[] = sanitize($input[$f]); }
        }
        if (empty($updates)) sendResponse(false, null, 'Nothing to update', 400);
        
        $params[] = $gradeId;
        $pdo->prepare("UPDATE grades SET " . implode(',', $updates) . " WHERE grade_id = ?")->execute($params);
        sendResponse(true, null, 'Grade updated');
    }

    if ($action === 'grades' && $method === 'DELETE') {
        $user = requireAuth(['admin', 'instructor']);
        if (!$id) sendResponse(false, null, 'Grade ID required', 400);
        $pdo->prepare("DELETE FROM grades WHERE grade_id = ?")->execute([$id]);
        sendResponse(true, null, 'Grade deleted');
    }

    // ASSIGNMENT SUBMISSIONS
    if ($action === 'assignment-submissions' && $method === 'POST') {
        $user = requireAuth(['student']);
        $assignmentId = (int)($input['assignment_id'] ?? 0);
        if (!$assignmentId) sendResponse(false, null, 'Assignment ID required', 400);

        $studentId = getStudentId($user['user_id']);
        if (!$studentId) sendResponse(false, null, 'Student record not found', 404);

        $stmt = $pdo->prepare("SELECT assignment_id, due_date FROM assignments WHERE assignment_id = ?");
        $stmt->execute([$assignmentId]);
        $assignment = $stmt->fetch();
        if (!$assignment) sendResponse(false, null, 'Assignment not found', 404);

        $isLate = $assignment['due_date'] && strtotime($assignment['due_date']) < strtotime(date('Y-m-d'));
        $status = $isLate ? 'late' : 'submitted';
        $stmt = $pdo->prepare(" 
            INSERT INTO assignment_submissions
                (assignment_id, student_id, submission_date, notes, status)
            VALUES (?, ?, NOW(), ?, ?)
            ON DUPLICATE KEY UPDATE
                submission_date = NOW(), notes = VALUES(notes), status = VALUES(status)
        ");
        $stmt->execute([$assignmentId, $studentId, sanitize($input['notes'] ?? ''), $status]);
        sendResponse(true, ['status' => $status], 'Assignment submitted successfully');
    }

    if ($action === 'assignment-submissions' && $method === 'GET') {
        $user = requireAuth(['admin', 'instructor']);
        $assignmentId = (int)($_GET['assignment_id'] ?? 0);
        if (!$assignmentId) sendResponse(false, null, 'Assignment ID required', 400);

        $stmt = $pdo->prepare(" 
            SELECT sub.*, s.reg_number, u.full_name as student_name
            FROM assignment_submissions sub
            JOIN students s ON sub.student_id = s.student_id
            JOIN users u ON s.user_id = u.user_id
            WHERE sub.assignment_id = ?
            ORDER BY sub.submission_date DESC
        ");
        $stmt->execute([$assignmentId]);
        sendResponse(true, $stmt->fetchAll(), 'Submissions retrieved');
    }
    
    
    // MODULES
    
    
    if ($action === 'modules' && $method === 'GET') {
        $stmt = $pdo->prepare("
            SELECT m.*,
                   c.course_name, c.course_code,
                   s.subject_name, s.subject_code, s.class_id,
                   cl.class_name,
                   u.full_name as instructor_name,
                   i.employee_number
            FROM modules m
            LEFT JOIN courses c ON m.course_id = c.course_id
            LEFT JOIN subjects s ON m.subject_id = s.subject_id
            LEFT JOIN classes cl ON s.class_id = cl.class_id
            LEFT JOIN instructors i ON m.instructor_id = i.instructor_id
            LEFT JOIN users u ON i.user_id = u.user_id
            ORDER BY s.subject_name, m.module_name
        ");
        $stmt->execute();
        sendResponse(true, $stmt->fetchAll());
    }

    // CREATE MODULE
    if ($action === 'modules' && $method === 'POST') {
        $user = requireAdmin();
        
        if (empty($input['module_code']) || empty($input['module_name']) || empty($input['course_id']) || empty($input['instructor_id'])) {
            sendResponse(false, null, 'Module code, name, course, and instructor are required', 400);
        }
        
        try {
            $stmt = $pdo->prepare("
                INSERT INTO modules (module_code, module_name, course_id, subject_id, instructor_id, credits, semester, description)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                sanitize($input['module_code']),
                sanitize($input['module_name']),
                (int)$input['course_id'],
                !empty($input['subject_id']) ? (int)$input['subject_id'] : null,
                (int)$input['instructor_id'],
                (int)($input['credits'] ?? 0),
                (int)($input['semester'] ?? 1),
                sanitize($input['description'] ?? '')
            ]);
            
            sendResponse(true, ['module_id' => $pdo->lastInsertId()], 'Module created');
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                sendResponse(false, null, 'Module code already exists', 409);
            }
            throw $e;
        }
    }

    // UPDATE MODULE
    if ($action === 'modules' && $method === 'PUT') {
        $user = requireAdmin();
        $moduleId = (int)($input['module_id'] ?? 0);
        if (!$moduleId) sendResponse(false, null, 'Module ID required', 400);
        
        $updates = []; $params = [];
        foreach (['module_code', 'module_name', 'course_id', 'subject_id', 'instructor_id', 'credits', 'semester', 'description'] as $f) {
            if (array_key_exists($f, $input)) {
                $updates[] = "$f = ?";
                $params[] = $input[$f] === null || $input[$f] === '' ? null : sanitize($input[$f]);
            }
        }
        if (empty($updates)) sendResponse(false, null, 'Nothing to update', 400);
        
        $params[] = $moduleId;
        $pdo->prepare("UPDATE modules SET " . implode(',', $updates) . " WHERE module_id = ?")->execute($params);
        sendResponse(true, null, 'Module updated');
    }

    // DELETE MODULE
    if ($action === 'modules' && $method === 'DELETE') {
        $user = requireAdmin();
        if (!$id) sendResponse(false, null, 'Module ID required', 400);
        $pdo->prepare("DELETE FROM modules WHERE module_id = ?")->execute([$id]);
        sendResponse(true, null, 'Module deleted');
    }
    
    
    // COURSES
    
    
    if ($action === 'courses' && $method === 'GET') {
        $stmt = $pdo->prepare("SELECT c.*, d.department_name, (SELECT COUNT(*) FROM students s WHERE s.course_id = c.course_id) as student_count FROM courses c LEFT JOIN departments d ON c.department_id = d.department_id ORDER BY c.course_name");
        $stmt->execute();
        sendResponse(true, $stmt->fetchAll());
    }
    
    
    // DEPARTMENTS
    
    
    if ($action === 'departments' && $method === 'GET') {
        $stmt = $pdo->prepare("SELECT d.*, (SELECT COUNT(*) FROM courses c WHERE c.department_id = d.department_id) as course_count FROM departments d ORDER BY d.department_name");
        $stmt->execute();
        sendResponse(true, $stmt->fetchAll());
    }
    
    
    // NOTIFICATIONS
    
    
    if ($action === 'notifications' && $method === 'GET') {
        $user = authenticate();
        
        $stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 50");
        $stmt->execute([$user['user_id']]);
        $notifications = $stmt->fetchAll();
        
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0");
        $stmt->execute([$user['user_id']]);
        $unread = (int)$stmt->fetch()['count'];
        
        sendResponse(true, ['notifications' => $notifications, 'unread_count' => $unread]);
    }
    
    if ($action === 'notifications' && $method === 'PUT') {
        $user = authenticate();
        
        if (!empty($input['mark_all'])) {
            $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?")->execute([$user['user_id']]);
            sendResponse(true, null, 'All marked as read');
        }
        
        $notifId = (int)($input['notification_id'] ?? 0);
        if (!$notifId) sendResponse(false, null, 'Notification ID required', 400);
        
        $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE notification_id = ? AND user_id = ?")->execute([$notifId, $user['user_id']]);
        sendResponse(true, null, 'Marked as read');
    }

    // DELETE NOTIFICATION
    if ($action === 'notifications' && $method === 'DELETE') {
        $user = authenticate();
        if (!$id) sendResponse(false, null, 'Notification ID required', 400);
        
        // Only delete own notifications
        $stmt = $pdo->prepare("DELETE FROM notifications WHERE notification_id = ? AND user_id = ?");
        $stmt->execute([$id, $user['user_id']]);
        
        if ($stmt->rowCount() === 0) {
            sendResponse(false, null, 'Notification not found', 404);
        }
        
        sendResponse(true, null, 'Notification deleted');
    }
    
    
    // PARENT ENDPOINTS
    
    
    if ($action === 'children' && $method === 'GET') {
        $user = requireAuth(['parent']);
        
        $stmt = $pdo->prepare("
            SELECT p.parent_id, p.relationship, p.occupation,
                   s.student_id, s.reg_number, s.enrollment_status, s.class_id,
                   u.full_name, u.email, u.profile_pic,
                   c.course_name, cl.class_name
            FROM parents p 
            JOIN students s ON p.student_id = s.student_id 
            JOIN users u ON s.user_id = u.user_id 
            LEFT JOIN courses c ON s.course_id = c.course_id 
            LEFT JOIN classes cl ON s.class_id = cl.class_id
            WHERE p.user_id = ?
        ");
        $stmt->execute([$user['user_id']]);
        sendResponse(true, $stmt->fetchAll());
    }
    
    if ($action === 'child-attendance' && $method === 'GET') {
        $user = requireAuth(['parent']);
        $studentId = (int)($_GET['student_id'] ?? 0);
        
        if (!$studentId) sendResponse(false, null, 'Student ID required', 400);
        
        $stmt = $pdo->prepare("SELECT parent_id FROM parents WHERE user_id = ? AND student_id = ?");
        $stmt->execute([$user['user_id'], $studentId]);
        if (!$stmt->fetch()) sendResponse(false, null, 'Unauthorized', 403);
        
        $stmt = $pdo->prepare("SELECT a.*, m.module_name FROM attendance a JOIN modules m ON a.module_id = m.module_id WHERE a.student_id = ? ORDER BY a.date DESC LIMIT 50");
        $stmt->execute([$studentId]);
        $records = $stmt->fetchAll();
        
        $total = count($records);
        $present = count(array_filter($records, fn($r) => $r['status'] === 'present'));
        
        sendResponse(true, [
            'records' => $records,
            'summary' => [
                'total' => $total,
                'present' => $present,
                'percentage' => $total > 0 ? round(($present / $total) * 100, 1) : 0
            ]
        ]);
    }
    
    if ($action === 'child-grades' && $method === 'GET') {
        $user = requireAuth(['parent']);
        $studentId = (int)($_GET['student_id'] ?? 0);
        
        if (!$studentId) sendResponse(false, null, 'Student ID required', 400);
        
        $stmt = $pdo->prepare("SELECT parent_id FROM parents WHERE user_id = ? AND student_id = ?");
        $stmt->execute([$user['user_id'], $studentId]);
        if (!$stmt->fetch()) sendResponse(false, null, 'Unauthorized', 403);
        
        $stmt = $pdo->prepare("
            SELECT g.*,
                   m.module_name, m.credits,
                   g.date_entered, g.assessment_title, g.assessment_type
            FROM grades g
            JOIN modules m ON g.module_id = m.module_id
            WHERE g.student_id = ? AND g.is_published = 1
            ORDER BY g.date_entered DESC
        ");
        $stmt->execute([$studentId]);
        $grades = $stmt->fetchAll();
        
        sendResponse(true, ['grades' => $grades, 'gpa' => calculateGPA($grades)]);
    }
    
    
    // REPORTS
    
    
    if ($action === 'reports' && $method === 'GET') {
        $user = requireAuth(['admin', 'instructor']);
        
        $stmt = $pdo->prepare("
            SELECT r.*,
                   u.full_name as generated_by_name,
                   s.reg_number,
                   c.course_name,
                   cl.class_name,
                   st_u.full_name as student_name
            FROM reports r
            LEFT JOIN users u ON r.generated_by = u.user_id
            LEFT JOIN students s ON r.student_id = s.student_id
            LEFT JOIN users st_u ON s.user_id = st_u.user_id
            LEFT JOIN courses c ON r.course_id = c.course_id
            LEFT JOIN classes cl ON s.class_id = cl.class_id
            ORDER BY r.generated_date DESC
        ");
        $stmt->execute();
        sendResponse(true, $stmt->fetchAll());
    }
    
    if ($action === 'reports' && $method === 'POST') {
        $user = requireAuth(['admin', 'instructor']);
        
        $reportType = sanitize($input['report_type'] ?? '');
        if (!$reportType) sendResponse(false, null, 'Report type required', 400);
        
        $allowed = ['individual', 'class', 'cohort', 'attendance', 'performance'];
        if (!in_array($reportType, $allowed)) {
            sendResponse(false, null, 'Invalid report type', 400);
        }
        
        if ($reportType === 'individual' && empty($input['student_id'])) {
            sendResponse(false, null, 'Student is required for individual reports', 400);
        }
        if ($reportType === 'class' && empty($input['class_id'])) {
            sendResponse(false, null, 'Class is required for class reports', 400);
        }
        
        $params = array_filter([
            'student_id' => $input['student_id'] ?? null,
            'class_id' => $input['class_id'] ?? null,
            'course_id' => $input['course_id'] ?? null,
            'date_from' => $input['date_from'] ?? null,
            'date_to' => $input['date_to'] ?? null,
        ]);
        
        $stmt = $pdo->prepare("INSERT INTO reports (student_id, course_id, report_type, generated_by, generated_date, parameters) VALUES (?, ?, ?, ?, NOW(), ?)");
        $stmt->execute([
            !empty($input['student_id']) ? (int)$input['student_id'] : null,
            !empty($input['course_id']) ? (int)$input['course_id'] : null,
            $reportType,
            $user['user_id'],
            json_encode($params)
        ]);
        
        sendResponse(true, ['report_id' => $pdo->lastInsertId()], 'Report generated successfully');
    }

    if ($action === 'reports' && $method === 'DELETE') {
        $user = requireAdmin();
        if (!$id) sendResponse(false, null, 'Report ID required', 400);
        $pdo->prepare("DELETE FROM reports WHERE report_id = ?")->execute([$id]);
        sendResponse(true, null, 'Report deleted');
    }
    
    
    // SETTINGS
    
    
    if ($action === 'settings' && $method === 'GET') {
        $user = requireAdmin();
        $stmt = $pdo->query("SELECT * FROM system_settings ORDER BY setting_group, setting_key");
        sendResponse(true, $stmt->fetchAll());
    }
    
    if ($action === 'settings' && $method === 'PUT') {
        $user = requireAdmin();
        $key = sanitize($input['setting_key'] ?? '');
        $value = $input['setting_value'] ?? '';
        
        if (!$key) sendResponse(false, null, 'Setting key required', 400);
        
        $stmt = $pdo->prepare("INSERT INTO system_settings (setting_key, setting_value, updated_by, updated_at) VALUES (?, ?, ?, NOW()) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_by = VALUES(updated_by), updated_at = NOW()");
        $stmt->execute([$key, $value, $user['user_id']]);
        
        sendResponse(true, null, 'Setting updated');
    }

    
    // QR CODE SYSTEM
    

    // GENERATE QR CODE (Instructor/Admin only)
    if ($action === 'generate-qr' && $method === 'POST') {
        $user = requireAuth(['admin', 'instructor']);
        
        $moduleId = (int)($input['module_id'] ?? 0);
        $sessionDate = $input['session_date'] ?? date('Y-m-d');
        $durationMinutes = (int)($input['duration_minutes'] ?? 15);
        
        if (!$moduleId) sendResponse(false, null, 'Module ID required', 400);
        
        // Verify module exists
        $stmt = $pdo->prepare("SELECT module_id, module_name FROM modules WHERE module_id = ?");
        $stmt->execute([$moduleId]);
        $module = $stmt->fetch();
        if (!$module) sendResponse(false, null, 'Module not found', 404);
        
        // Deactivate any existing active QR for this module today
        $pdo->prepare("
            UPDATE qr_codes
            SET is_active = 0
            WHERE module_id = ? AND session_date = ? AND is_active = 1
        ")->execute([$moduleId, $sessionDate]);
        
        // Generate unique code
        $qrCode = 'QR-' . strtoupper(bin2hex(random_bytes(4)));
        
        $startTime = date('H:i:s');
        $endTime = date('H:i:s', strtotime("+{$durationMinutes} minutes"));
        $expiresAt = date('Y-m-d H:i:s', strtotime("+{$durationMinutes} minutes"));
        
        $stmt = $pdo->prepare("
            INSERT INTO qr_codes (module_id, session_date, start_time, end_time, qr_code, is_active, expires_at, created_by)
            VALUES (?, ?, ?, ?, ?, 1, ?, ?)
        ");
        $stmt->execute([
            $moduleId,
            $sessionDate,
            $startTime,
            $endTime,
            $qrCode,
            $expiresAt,
            $user['user_id']
        ]);
        
        $qrId = $pdo->lastInsertId();
        
        sendResponse(true, [
            'qr_id' => $qrId,
            'qr_code' => $qrCode,
            'module_id' => $moduleId,
            'module_name' => $module['module_name'],
            'session_date' => $sessionDate,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'expires_at' => $expiresAt,
            'duration_minutes' => $durationMinutes
        ], 'QR code generated successfully');
    }

    // GET ACTIVE QR FOR A MODULE
    if ($action === 'active-qr' && $method === 'GET') {
        $user = requireAuth(['admin', 'instructor']);
        $moduleId = (int)($_GET['module_id'] ?? 0);
        
        if (!$moduleId) sendResponse(false, null, 'Module ID required', 400);
        
        $stmt = $pdo->prepare("
            SELECT qr_id, qr_code, module_id, session_date, start_time, end_time, expires_at
            FROM qr_codes
            WHERE module_id = ?
              AND is_active = 1
              AND expires_at > NOW()
            ORDER BY qr_id DESC
            LIMIT 1
        ");
        $stmt->execute([$moduleId]);
        $qr = $stmt->fetch();
        
        if (!$qr) {
            sendResponse(true, null, 'No active QR code');
        }
        
        sendResponse(true, $qr, 'Active QR retrieved');
    }

    // STUDENT CHECK-IN via QR
    if ($action === 'attendance' && $method === 'POST' && $subAction === 'checkin') {
        $user = requireAuth(['student']);
        
        $qrCode = trim($input['qr_code'] ?? '');
        if (!$qrCode) sendResponse(false, null, 'QR code required', 400);
        
        // Get student record
        $studentId = getStudentId($user['user_id']);
        if (!$studentId) sendResponse(false, null, 'Student record not found', 404);
        
        // Find the QR code
        $stmt = $pdo->prepare("
            SELECT qr.*, m.module_name
            FROM qr_codes qr
            JOIN modules m ON qr.module_id = m.module_id
            WHERE qr.qr_code = ? AND qr.is_active = 1
        ");
        $stmt->execute([$qrCode]);
        $qr = $stmt->fetch();
        
        if (!$qr) {
            sendResponse(false, null, 'Invalid or expired QR code', 404);
        }
        
        // Check expiry
        if (strtotime($qr['expires_at']) < time()) {
            $pdo->prepare("UPDATE qr_codes SET is_active = 0 WHERE qr_id = ?")->execute([$qr['qr_id']]);
            sendResponse(false, null, 'QR code has expired', 410);
        }
        
        // Check if already checked in
        $stmt = $pdo->prepare("
            SELECT attendance_id, check_in_time
            FROM attendance
            WHERE student_id = ? AND module_id = ? AND date = ?
        ");
        $stmt->execute([$studentId, $qr['module_id'], $qr['session_date']]);
        $existing = $stmt->fetch();
        
        $now = date('H:i:s');
        
        if ($existing) {
            // Already checked in - update check_out if not set
            if (empty($existing['check_in_time'])) {
                $pdo->prepare("
                    UPDATE attendance
                    SET check_in_time = ?, status = 'present', qr_code = ?
                    WHERE attendance_id = ?
                ")->execute([$now, $qrCode, $existing['attendance_id']]);
            } else {
                sendResponse(false, null, 'You have already checked in for this session', 409);
            }
        } else {
            // Determine status (late if past late threshold)
            $lateThresholdMin = 15;
            $stmt = $pdo->prepare("SELECT setting_value FROM system_settings WHERE setting_key = 'late_checkin'");
            $stmt->execute();
            $setting = $stmt->fetch();
            if ($setting) $lateThresholdMin = (int)$setting['setting_value'];
            
            $sessionStart = strtotime($qr['start_time']);
            $nowSeconds = strtotime($now);
            $minutesLate = ($nowSeconds - $sessionStart) / 60;
            
            $status = $minutesLate > $lateThresholdMin ? 'late' : 'present';
            
            $stmt = $pdo->prepare("
                INSERT INTO attendance
                (student_id, module_id, date, check_in_time, status, marked_by, qr_code)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $studentId,
                $qr['module_id'],
                $qr['session_date'],
                $now,
                $status,
                $user['user_id'],
                $qrCode
            ]);
        }
        
        sendResponse(true, [
            'module_name' => $qr['module_name'],
            'check_in_time' => $now,
            'status' => $status ?? 'present'
        ], 'Checked in to ' . $qr['module_name']);
    }

    // STUDENT CHECK-OUT
    if ($action === 'attendance' && $method === 'POST' && $subAction === 'checkout') {
        $user = requireAuth(['student']);
        $studentId = getStudentId($user['user_id']);
        if (!$studentId) sendResponse(false, null, 'Student record not found', 404);
        
        $today = date('Y-m-d');
        $now = date('H:i:s');
        
        // Find today's active check-in without check-out
        $stmt = $pdo->prepare("
            SELECT attendance_id, module_id, check_in_time
            FROM attendance
            WHERE student_id = ? AND date = ? AND check_in_time IS NOT NULL AND check_out_time IS NULL
            ORDER BY check_in_time DESC
            LIMIT 1
        ");
        $stmt->execute([$studentId, $today]);
        $record = $stmt->fetch();
        
        if (!$record) {
            sendResponse(false, null, 'No active check-in found. Please check in first.', 404);
        }
        
        $pdo->prepare("
            UPDATE attendance
            SET check_out_time = ?
            WHERE attendance_id = ?
        ")->execute([$now, $record['attendance_id']]);
        
        sendResponse(true, [
            'check_out_time' => $now,
            'duration' => $record['check_in_time'] . ' - ' . $now
        ], 'Checked out successfully');
    }
    
    
    // INVALID REQUEST
    
    
    sendResponse(false, null, "Unknown action: {$action}", 400);
    
} catch (PDOException $e) {
    logError('API PDO Error', ['action' => $action, 'error' => $e->getMessage()]);
    sendResponse(false, null, 'Database error: ' . $e->getMessage(), 500);
} catch (Exception $e) {
    logError('API Error', ['action' => $action, 'error' => $e->getMessage()]);
    sendResponse(false, null, 'Error: ' . $e->getMessage(), 500);
}
?>