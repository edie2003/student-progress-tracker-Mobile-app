# 📋 Configuration Templates for Friend's Project

This file contains all the configuration templates your friend needs to set up their project.

---

## 1️⃣ File: `mobile/.env`

**Location:** `student-progress-tracker/mobile/.env`

```env
# Replace 192.168.X.X with your actual machine IP
EXPO_PUBLIC_API_URL=http://192.168.120.166/student-progress-tracker/api/apis.php
EXPO_PUBLIC_APP_NAME=Student Progress Tracker
EXPO_PUBLIC_DEBUG=true
```

**How to find your IP:**

```bash
# On Windows PowerShell
ipconfig | findstr IPv4

# You'll see something like:
# IPv4 Address . . . . . . . . . . . . : 192.168.X.X
```

---

## 2️⃣ File: `mobile/src/constants/config.ts`

**Location:** `student-progress-tracker/mobile/src/constants/config.ts`

```typescript
// src/constants/config.ts
export const config = {
  // Change 192.168.120.166 to your actual IP address
  API_URL:
    process.env.EXPO_PUBLIC_API_URL ||
    "http://192.168.120.166/student-progress-tracker/api/apis.php",
  JWT_EXPIRY: 7 * 24 * 60 * 60, // 7 days in seconds
  APP_NAME: "Student Progress Tracker",
  APP_VERSION: "1.0.0",
};
```

---

## 3️⃣ File: `config/config.php`

**Location:** `student-progress-tracker/config/config.php`

Update the CORS_ALLOWED_ORIGINS section:

```php
<?php
// config/config.php

// STUDENT PROGRESS TRACKER - APPLICATION CONFIGURATION


// Production-safe application settings
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Timezone
date_default_timezone_set('Africa/Kampala');


// JWT CONFIGURATION

// IMPORTANT: Change this to a long, random string in production
define('JWT_SECRET', 'your_super_secret_key_change_this_in_production_2026');

// JWT Expiry (7 days in seconds)
define('JWT_EXPIRY', 86400 * 7);


// API CONFIGURATION

// Update this to your live domain before hosting the site.
define('APP_BASE_URL', 'https://your-domain.com');
define('API_BASE_URL', APP_BASE_URL . '/student-progress-tracker/api/');


// CORS CONFIGURATION

define('CORS_ALLOWED_ORIGINS', [
    'http://localhost:8081',
    'http://localhost:19000',
    'http://localhost:19006',
    'http://192.168.1.*',        // Change to your network range
    'http://192.168.120.*',      // Example: 192.168.120.0-255
    'http://10.0.0.*',           // If different network
    'http://10.0.2.2:*'          // Android Emulator
]);


// RATE LIMITING

define('RATE_LIMIT', 100);      // Max requests per minute
define('RATE_LIMIT_WINDOW', 60); // Time window in seconds


// UPLOAD CONFIGURATION

define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx']);


// LOGGING

define('LOG_FILE', __DIR__ . '/../logs/error.log');

// Create uploads directory if it doesn't exist
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

// Create logs directory if it doesn't exist
if (!is_dir(dirname(LOG_FILE))) {
    mkdir(dirname(LOG_FILE), 0755, true);
}
?>
```

**Key Change:** Update `CORS_ALLOWED_ORIGINS` with your friend's network IP range.

---

## 4️⃣ File: `config/database.php`

**Location:** `student-progress-tracker/config/database.php`

```php
<?php
// config/database.php

// STUDENT PROGRESS TRACKER - DATABASE CONNECTION


define('DB_HOST', 'localhost');           // Usually localhost
define('DB_NAME', 'student_progress_tracker');  // Database name
define('DB_USER', 'root');                // MySQL username (XAMPP default)
define('DB_PASS', '');                    // MySQL password (XAMPP default empty)

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed: ' . $e->getMessage()
    ]);
    exit();
}
?>
```

**Note:** If XAMPP database uses a password, add it in `DB_PASS`.

---

## 5️⃣ File: `mobile/app.json`

**Location:** `student-progress-tracker/mobile/app.json`

```json
{
  "expo": {
    "name": "Student Progress Tracker",
    "slug": "student-progress-tracker",
    "version": "1.0.0",
    "orientation": "portrait",
    "icon": "./assets/icon.png",
    "userInterfaceStyle": "light",
    "splash": {
      "image": "./assets/icon.png",
      "resizeMode": "contain",
      "backgroundColor": "#E6F4FE"
    },
    "assetBundlePatterns": ["**/*"],
    "ios": {
      "supportsTablet": true,
      "bundleIdentifier": "com.studentprogresstracker.mobile"
    },
    "android": {
      "adaptiveIcon": {
        "backgroundColor": "#E6F4FE",
        "foregroundImage": "./assets/android-icon-foreground.png",
        "backgroundImage": "./assets/android-icon-background.png",
        "monochromeImage": "./assets/android-icon-monochrome.png"
      },
      "predictiveBackGestureEnabled": false,
      "package": "com.studentprogresstracker.mobile"
    },
    "web": {
      "favicon": "./assets/favicon.png"
    },
    "plugins": ["expo-secure-store"]
  }
}
```

---

## 6️⃣ File: `mobile/tsconfig.json`

**Location:** `student-progress-tracker/mobile/tsconfig.json`

```json
{
  "extends": "expo/tsconfig.base",
  "compilerOptions": {
    "strict": true,
    "types": ["node"],
    "skipLibCheck": true,
    "moduleResolution": "bundler",
    "allowJs": true,
    "esModuleInterop": true
  }
}
```

---

## 7️⃣ File: `mobile/.env.example`

**Location:** `student-progress-tracker/mobile/.env.example`

```env
# Rename this to .env and update with your actual IP

# Your computer's IP address on the network
# Find it with: ipconfig | findstr IPv4
EXPO_PUBLIC_API_URL=http://192.168.X.X/student-progress-tracker/api/apis.php

# App name and debug settings
EXPO_PUBLIC_APP_NAME=Student Progress Tracker
EXPO_PUBLIC_DEBUG=true
```

---

## 8️⃣ File: `mobile/package.json`

**Location:** `student-progress-tracker/mobile/package.json`

See **PACKAGE_JSON_TEMPLATE.json** in this repository.

---

## 9️⃣ Database Setup Script

Password setup is handled through registration and the Forgot Password link. The old web-accessible password update script has been removed.

---

## 🔑 Finding Your IP Address

### On Windows (PowerShell):

```powershell
ipconfig | findstr IPv4
```

Look for output like:

```
IPv4 Address . . . . . . . . . . . . : 192.168.120.166
```

### On macOS/Linux:

```bash
ifconfig | grep "inet " | grep -v "127.0.0.1"
```

### On Command Prompt (Windows):

```cmd
ipconfig
```

---

## ⚠️ Important Notes

1. **Network Range**: Update `CORS_ALLOWED_ORIGINS` in `config/config.php` to match your network
   - If IP is `192.168.1.X` → use `192.168.1.*`
   - If IP is `192.168.120.X` → use `192.168.120.*`

2. **Same WiFi**: Phone and computer MUST be on the same network

3. **Firewall**: Windows Firewall might block connections. Test with it disabled first.

4. **Port Conflicts**: If port 8081 is busy, Expo will use 8082, 8083, etc.

5. **Environment Variables**: Always update `.env` before running `npm start`

---

## ✅ Verification Checklist

- [ ] All config files created in correct locations
- [ ] IP address updated in `.env` and `config.ts`
- [ ] CORS origins updated in `config/config.php`
- [ ] Database created and SQL imported
- [ ] Account registered or password reset completed
- [ ] `npm install` completed
- [ ] Phone and computer on same WiFi
- [ ] Firewall allows localhost connections
- [ ] Expo started with: `expo start --lan`
- [ ] QR code scans successfully

---

**Copy these configurations to your friend's project and update the IP address!**
