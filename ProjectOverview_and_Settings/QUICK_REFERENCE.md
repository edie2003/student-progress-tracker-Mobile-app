# 🚀 QUICK REFERENCE - Setup Checklist

## System Versions
```
PHP:       8.2.12
Node.js:   v24.14.1 (LTS)
npm:       v11.11.0
MySQL:     5.7+ (XAMPP)
React:     19.1.0
React Native: 0.81.5
Expo:      ~54.0.37
TypeScript: ~5.9.2
```

## Directory Location
```
C:\xampp\htdocs\student-progress-tracker\
```

## NPM Packages to Install

### Core Framework
```
expo@~54.0.37
react@19.1.0
react-native@0.81.5
```

### Navigation
```
@react-navigation/native@^7.3.18
@react-navigation/bottom-tabs@^7.18.18
@react-navigation/native-stack@^7.18.10
react-native-gesture-handler@~2.28.0
react-native-screens@~4.16.0
react-native-safe-area-context@~5.6.0
```

### Storage & Security
```
@react-native-async-storage/async-storage@2.2.0
expo-secure-store@~15.0.8
```

### Utilities
```
axios@^1.20.0
react-native-reanimated@~4.1.1
react-native-vector-icons@^10.3.0
expo-status-bar@~3.0.9
```

### Development
```
typescript@~5.9.2
@types/react@~19.1.10
@types/node@^26.4.0
```

## Setup Commands

```bash
# 1. Install XAMPP v8.2.x
https://www.apachefriends.org/

# 2. Install Node.js
https://nodejs.org (v24.14.1 or higher)

# 3. Navigate to project
cd C:\xampp\htdocs\student-progress-tracker\mobile

# 4. Install packages
npm install

# 5. Copy mobile/.env.example to mobile/.env and set:
# EXPO_PUBLIC_API_URL=http://<YOUR_COMPUTER_IP>/student-progress-tracker/api/apis.php

# 6. Run app using the local Expo CLI
npm start

# 7. Scan QR with Expo Go on phone
```

## Database Setup

```bash
# 1. Start XAMPP (Apache + MySQL)
# 2. Go to http://localhost/phpmyadmin
# 3. Create database: student_progress_tracker
# 4. Import ../database/schema.sql from the project root (schema only; no demo users)
# 5. Register or provision an account for the local database
```

## Key Configuration Files

| File | Purpose |
|------|---------|
| `mobile/.env.example` | Template for local mobile API settings |
| `mobile/src/constants/config.ts` | Fallback API URL |
| `config/config.php` | CORS & JWT config |
| `config/database.php` | MySQL connection |
| `api/apis.php` | Backend endpoint |

## Verification

```bash
# Check PHP version
C:\xampp\php\php.exe -v

# Check Node version
node --version

# Check npm version
npm --version

# Test backend
http://localhost/student-progress-tracker/public/index.php

# Test API
http://192.168.X.X/student-progress-tracker/api/apis.php?action=login

# Start Expo
npx expo start --lan
```

## Ports Used

- Apache: `80`
- MySQL: `3306`
- Expo Dev Server: `8081`, `8082`, etc.
- Expo Web: `19006`
- Expo Android: `19000`
- Expo iOS: `19000`

## If Something Breaks

```bash
# Clear npm cache
npm cache clean --force

# Reinstall everything
rm -r node_modules package-lock.json
npm install

# Clear Expo cache
npx expo start --clear

# Check all requirements
C:\xampp\php\php.exe -v
node --version
npm --version
```

---

**Print this page or save as PDF for quick reference!**



