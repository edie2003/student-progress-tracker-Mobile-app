<?php

/**
 * Normalize text for safe HTML output. SQL safety comes from prepared statements, not this helper.
 */
function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email format
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Validate phone number (Ugandan format)
 */
function isValidPhone($phone) {
    return preg_match('/^0[0-9]{9}$/', $phone);
}

/**
 * Enforce the password policy before creating or changing an account password.
 */
function isValidPassword($password) {
    return preg_match('/^(?=.{8,16}$)(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d])\S+$/', $password) === 1;
}

/**
 * Store a one-way bcrypt hash; the original password is never written to the database.
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

/**
 * Compare a submitted password with its stored one-way hash.
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Generate CSRF token
 */
function generateCSRFToken() {
    return bin2hex(random_bytes(32));
}

/**
 * Verify CSRF token
 */
function verifyCSRFToken($token, $sessionToken) {
    if (empty($token) || empty($sessionToken)) {
        return false;
    }
    return hash_equals($sessionToken, $token);
}

/**
 * Generate secure random string
 */
function generateSecureToken($length = 32) {
    return bin2hex(random_bytes($length));
}

/**
 * Count recent requests for an identifier and reject requests above the configured limit.
 */
function checkRateLimit($identifier, $limit = RATE_LIMIT, $window = RATE_LIMIT_WINDOW) {
    global $pdo;
    
    $table = 'rate_limits';
    $stmt = $pdo->prepare("SELECT * FROM $table WHERE identifier = ? AND created_at > DATE_SUB(NOW(), INTERVAL ? SECOND)");
    $stmt->execute([$identifier, $window]);
    $requests = $stmt->fetchAll();
    
    if (count($requests) >= $limit) {
        return false;
    }
    
    // Log this request
    $stmt = $pdo->prepare("INSERT INTO $table (identifier, created_at) VALUES (?, NOW())");
    $stmt->execute([$identifier]);
    
    return true;
}

/**
 * Escape output for HTML
 */
function escapeOutput($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Validate date format
 */
function isValidDate($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

/**
 * Validate UUID format
 */
function isValidUUID($uuid) {
    return preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/', $uuid);
}

/**
 * Get client IP address
 */
function getClientIP() {
    $ipaddress = '';
    if (isset($_SERVER['HTTP_CLIENT_IP']))
        $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
    else if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
        $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
    else if(isset($_SERVER['HTTP_X_FORWARDED']))
        $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
    else if(isset($_SERVER['HTTP_FORWARDED_FOR']))
        $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
    else if(isset($_SERVER['HTTP_FORWARDED']))
        $ipaddress = $_SERVER['HTTP_FORWARDED'];
    else if(isset($_SERVER['REMOTE_ADDR']))
        $ipaddress = $_SERVER['REMOTE_ADDR'];
    else
        $ipaddress = 'UNKNOWN';
    return $ipaddress;
}
?>