# 📱 Student Progress Tracker - Complete Setup Guide

## 🎯 Project Overview
This is a hybrid application with:
- **Backend**: PHP + MySQL (XAMPP)
- **Web Frontend**: PHP (Bootstrap)
- **Mobile App**: React Native + Expo (TypeScript)

All share the same API endpoint: `/api/apis.php`

---

## 💾 SYSTEM REQUIREMENTS

### Operating System
- Windows 10/11 (tested) or macOS/Linux equivalent
- Administrator access for XAMPP installation

### Server Software
| Component | Version | Source |
|-----------|---------|--------|
| **XAMPP** | v8.2.12 (PHP 8.2.12) | https://www.apachefriends.org/ |
| **MySQL** | 5.7+ (included in XAMPP) | - |
| **Apache** | 2.4+ (included in XAMPP) | - |

### Development Tools
| Tool | Version | Source |
|------|---------|--------|
| **Node.js** | v24.14.1 (LTS recommended) | https://nodejs.org |
| **npm** | v11.11.0 | Comes with Node.js |
| **Git** | Latest | https://git-scm.com |
| **VS Code** | Latest | https://code.visualstudio.com |
| **Expo CLI** | Latest | npm install -g expo-cli |

### Mobile Testing
- **Expo Go App** - Download from iOS App Store or Google Play Store
- **Phone** - Any iOS or Android device on same Wi-Fi network

---

## 📦 NPM PACKAGES INSTALLED

### Project Location
`C:\xampp\htdocs\student-progress-tracker\mobile\`

### Dependencies (Runtime)
```json
{
  "@react-native-async-storage/async-storage": "2.2.0",
  "@react-navigation/bottom-tabs": "^7.18.18",
  "@react-navigation/native": "^7.3.18",
  "@react-navigation/native-stack": "^7.18.10",
  "axios": "^1.20.0",
  "expo": "~54.0.37",
  "expo-secure-store": "~15.0.8",
  "expo-status-bar": "~3.0.9",
  "react": "19.1.0",
  "react-native": "0.81.5",
  "react-native-gesture-handler": "~2.28.0",
  "react-native-reanimated": "~4.1.1",
  "react-native-safe-area-context": "~5.6.0",
  "react-native-screens": "~4.16.0",
  "react-native-vector-icons": "^10.3.0"
}
```

### Development Dependencies
```json
{
  "@types/node": "^26.4.0",
  "@types/react": "~19.1.10",
  "typescript": "~5.9.2"
}
```

### What Each Package Does

#### Navigation & UI
- **@react-navigation/native** - Core navigation framework
- **@react-navigation/bottom-tabs** - Bottom tab navigation
- **@react-navigation/native-stack** - Stack navigation
- **react-native-gesture-handler** - Touch handling
- **react-native-reanimated** - Smooth animations
- **react-native-screens** - Optimized screen management
- **react-native-safe-area-context** - Safe area detection (notches, etc.)
- **react-native-vector-icons** - Icon library

#### Storage & State
- **@react-native-async-storage/async-storage** - Local persistent storage (tokens, user data)
- **expo-secure-store** - Encrypted secure storage (passwords, sensitive data)

#### Networking
- **axios** - HTTP client for API calls (alternative to fetch)

#### Expo Framework
- **expo** - The framework for building React Native apps
- **expo-status-bar** - Status bar styling
- **expo-secure-store** - Secure credential storage

#### Core React
- **react** - React library
- **react-native** - React Native framework

#### TypeScript
- **typescript** - Type safety for JavaScript
- **@types/react** - React type definitions
- **@types/node** - Node.js type definitions

---

## 🗄️ DATABASE SETUP

### Requirements
- MySQL 5.7 or higher (included in XAMPP)
- Character Set: `utf8mb4`

### Database Name
```
student_progress_tracker
```

### Tables Created
1. `users` - User accounts (admin, instructor, student, parent)
2. `students` - Student enrollment data
3. `modules` - Course modules
4. `courses` - Courses/Programs
5. `departments` - Departments
6. `attendance` - Attendance records
7. `grades` - Student grades
8. `leave_requests` - Leave applications
9. `instructors` - Instructor profiles
10. `parents` - Parent/Guardian info
11. `notifications` - System notifications
12. `qr_codes` - QR codes for attendance
13. `reports` - Generated reports
14. `system_settings` - Application settings
15. `rate_limits` - Rate limiting tracking

### Database Restoration
Run `student_progress_tracker.sql` in phpMyAdmin:
1. Open http://localhost/phpmyadmin
2. Create new database: `student_progress_tracker`
3. Import `student_progress_tracker.sql`

---

## 🔑 DEMO LOGIN CREDENTIALS

Use the credentials created during registration, or use the Forgot Password link to set a new password:

| Role | Email | Password |
|------|-------|----------|
| **Admin** | admin@vocschool.ac.ug | admin123 |
| **Instructor** | okello@vocschool.ac.ug | teacher123 |
| **Student** | margret@vocschool.ac.ug | student123 |
| **Parent** | nakato@vocschool.ac.ug | parent123 |

---

## 📂 PROJECT FILE STRUCTURE

```
student-progress-tracker/
│
├── config/
│   ├── config.php          # App configuration (JWT, CORS, etc.)
│   ├── database.php        # MySQL connection
│   ├── functions.php       # Helper functions
│   ├── security.php        # Security functions
│   └── validation.php      # Input validation
│
├── api/
│   └── apis.php            # ⭐ Single API endpoint file
│
├── public/                 # Web app (PHP)
│   ├── index.php          # Landing page
│   ├── login.php          # Web login
│   ├── dashboard.php
│   ├── assets/
│   │   ├── css/
│   │   └── js/
│   └── includes/
│
├── mobile/                 # Expo mobile app
│   ├── App.tsx            # Main app component
│   ├── index.ts           # Entry point
│   ├── app.json           # Expo configuration
│   ├── package.json       # NPM dependencies
│   ├── tsconfig.json      # TypeScript config
│   ├── .env               # Environment variables
│   ├── src/
│   │   ├── screens/       # UI screens
│   │   ├── components/    # Reusable components
│   │   ├── services/      # API calls
│   │   ├── hooks/         # Custom React hooks
│   │   ├── context/       # State management
│   │   ├── types/         # TypeScript types
│   │   ├── utils/         # Helper functions
│   │   └── constants/     # App constants
│   └── assets/            # Icons & images
│
├── uploads/               # File uploads
├── logs/                  # Error logs
└── student_progress_tracker.sql  # Database dump
```

---

## 🚀 INSTALLATION STEPS FOR FRIEND'S PROJECT

### Step 1: Setup Backend (PHP + MySQL)

```bash
# 1. Download XAMPP 8.2.x from https://www.apachefriends.org/
# 2. Install XAMPP to default location (C:\xampp)
# 3. Start Apache and MySQL from XAMPP Control Panel
# 4. Copy project to C:\xampp\htdocs\<project-name>
# 5. Create database in phpMyAdmin
#    - Go to http://localhost/phpmyadmin
#    - Create: student_progress_tracker
#    - Import SQL file
```

### Step 2: Setup Mobile App

```bash
# In the mobile/ folder

# Install Node.js v24.14.1 or higher from https://nodejs.org

# Install npm dependencies
npm install

# Install Expo CLI globally (one time)
npm install -g expo-cli

# Create .env file in mobile/ folder
# Add: EXPO_PUBLIC_API_URL=http://<YOUR_IP>/student-progress-tracker/api/apis.php

# Update mobile/src/constants/config.ts with correct IP

# Run development server
npm start
# or
expo start --clear --lan

# Scan QR code with Expo Go app on phone
```

### Step 3: Update Configuration Files

**File: `mobile/.env`**
```
EXPO_PUBLIC_API_URL=http://192.168.X.X/student-progress-tracker/api/apis.php
EXPO_PUBLIC_APP_NAME=Student Progress Tracker
EXPO_PUBLIC_DEBUG=true
```

**File: `mobile/src/constants/config.ts`**
```typescript
export const config = {
  API_URL: process.env.EXPO_PUBLIC_API_URL || 'http://192.168.X.X/student-progress-tracker/api/apis.php',
  JWT_EXPIRY: 7 * 24 * 60 * 60,
  APP_NAME: 'Student Progress Tracker',
  APP_VERSION: '1.0.0',
};
```

**File: `config/config.php`** (update CORS origins)
```php
define('CORS_ALLOWED_ORIGINS', [
    'http://localhost:8081',
    'http://localhost:19000',
    'http://localhost:19006',
    'http://192.168.120.*',      // Your network range
    'http://10.0.2.2:*'          // Android Emulator
]);
```

---

## 🔄 Development Workflow

### Terminal 1: Start Backend
```bash
# No action needed - XAMPP runs automatically
# Check: http://localhost/student-progress-tracker/public/index.php
```

### Terminal 2: Start Mobile App
```bash
cd C:\xampp\htdocs\student-progress-tracker\mobile
npm start
# or
expo start --clear --lan
```

### Terminal 3: (Optional) Watch Database
```bash
# Monitor database with MySQL CLI or phpMyAdmin
http://localhost/phpmyadmin
```

---

## 🔌 API ENDPOINT

All requests go to: `http://<YOUR_IP>/student-progress-tracker/api/apis.php`

### Example Request (Login)
```bash
curl -X POST http://192.168.120.166/student-progress-tracker/api/apis.php?action=login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@vocschool.ac.ug","password":"admin123"}'
```

### Response
```json
{
  "success": true,
  "data": {
    "user": {
      "user_id": 1,
      "full_name": "Admin User",
      "email": "admin@vocschool.ac.ug",
      "role": "admin"
    },
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
  },
  "message": "Login successful"
}
```

---

## 🛠️ Troubleshooting

### Issue: "Cannot reach API"
**Solution:**
1. Check XAMPP Apache is running
2. Verify IP address: `ipconfig | findstr IPv4`
3. Update `.env` with correct IP
4. Phone and computer on same Wi-Fi
5. Disable Windows Firewall temporarily for testing

### Issue: "Database connection failed"
**Solution:**
1. Check MySQL is running in XAMPP
2. Verify credentials in `config/database.php`
3. Check database exists in phpMyAdmin
4. Import SQL file if tables missing

### Issue: "Invalid credentials"
**Solution:**
1. Register an account or use the Forgot Password link
2. Verify users in phpMyAdmin: `SELECT * FROM users`
3. Use the credentials for that account

### Issue: CORS errors
**Solution:**
1. Check `config/config.php` CORS_ALLOWED_ORIGINS
2. Add your IP to the whitelist
3. Restart Apache

---

## 📋 CHECKLIST FOR YOUR FRIEND

- [ ] XAMPP installed with PHP 8.2.12
- [ ] Node.js v24.14.1+ installed
- [ ] npm v11.11+ installed
- [ ] Database created and SQL imported
- [ ] `npm install` run in mobile/ folder
- [ ] `.env` file created with correct API URL
- [ ] `config.php` CORS origins updated
- [ ] Account registered or password reset completed
- [ ] Expo Go app downloaded on phone
- [ ] Both computer and phone on same Wi-Fi
- [ ] `expo start --lan` running
- [ ] QR code scanned successfully
- [ ] Login works with demo credentials

---

## 📚 Additional Resources

### Official Documentation
- Expo: https://docs.expo.dev
- React Native: https://reactnative.dev
- React Navigation: https://reactnavigation.org
- XAMPP: https://www.apachefriends.org

### Useful Commands

```bash
# Check Node version
node --version

# Check npm version
npm --version

# Clear npm cache
npm cache clean --force

# Reinstall all packages
rm -r node_modules package-lock.json
npm install

# Run with verbose logging
expo start --verbose

# Clear Expo cache and reinstall
expo start --clear

# Tunnel mode (better network traversal)
expo start --tunnel
```

---

## ✅ VERIFICATION STEPS

1. **Backend Running**
   ```
   http://localhost/student-progress-tracker/public/index.php → Status 200
   ```

2. **API Reachable**
   ```
   http://192.168.X.X/student-progress-tracker/api/apis.php?action=login → Should return JSON
   ```

3. **Mobile App Running**
   ```
   expo start → QR code displayed
   ```

4. **Login Works**
   ```
   Use admin@vocschool.ac.ug / admin123 → Dashboard loads
   ```

---

## 📞 SUPPORT

If issues arise:
1. Check `.env` and `config.ts` have matching IP
2. Ensure XAMPP is running (check Control Panel)
3. Verify phone on same Wi-Fi
4. Clear npm cache: `npm cache clean --force`
5. Restart Expo: `Ctrl+C` then `expo start --clear`

---

**Last Updated**: 2026-09-01
**Project Version**: 1.0.0
**Status**: ✅ Production Ready
