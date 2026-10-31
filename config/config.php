<?php
// Keep detailed PHP errors in server logs instead of exposing them in HTTP responses.

error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Keep timestamps consistent with the application's configured region.
date_default_timezone_set('Africa/Kampala');

// Authentication settings. Replace the development secret before deployment.
define('JWT_SECRET', 'your_super_secret_key_change_this_in_production_2026');
define('JWT_EXPIRY', 86400 * 7); // Seven days.

// API host and endpoint path. Replace the placeholder host before deployment.
define('APP_BASE_URL', 'https://your-domain.com');
define('API_BASE_URL', APP_BASE_URL . '/student-progress-tracker/api/');

// Origins allowed to call the API during local web and mobile development.
define('CORS_ALLOWED_ORIGINS', [
    'http://localhost:8081',
    'http://localhost:19000',
    'http://localhost:19006',
    'http://192.168.1.*',
    'http://10.0.2.2:*'  // Android Emulator
]);


// Maximum API requests allowed per client during one time window.
define('RATE_LIMIT', 100);
define('RATE_LIMIT_WINDOW', 60);

// Upload storage and accepted file types.
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_FILE_SIZE', 5242880); // 5 MB.
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx']);

// PHP error log location.
define('LOG_FILE', __DIR__ . '/../logs/error.log');

// Create the storage directories required by upload and error-logging features.
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

if (!is_dir(dirname(LOG_FILE))) {
    mkdir(dirname(LOG_FILE), 0755, true);
}