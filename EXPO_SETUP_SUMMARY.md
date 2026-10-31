# Student Progress Tracker - Expo + PHP Setup Summary

## 1. Project architecture

This project has two separate apps working together:

1. PHP web app
   - Main folder: `C:\xampp\htdocs\student-progress-tracker`
   - Browser-based app served by XAMPP + Apache
   - Pages are under the `public/` folder
   - Main entry: `public/index.php`
   - Backend API: `api/apis.php`

2. React Native / Expo mobile app
   - Main folder: `C:\xampp\htdocs\student-progress-tracker\mobile`
   - Runs separately from the PHP app
   - It does not render the PHP pages directly
   - It calls the same backend API at `api/apis.php`

Important: the PHP website and the Expo app are not the same runtime. They are separate frontends connected to the same backend.

---

## 2. How the PHP website is opened on a computer

Open in browser:

- `http://localhost/student-progress-tracker/`
- or `http://localhost/student-progress-tracker/public/index.php`

This works only if:

- XAMPP Apache is running
- the project is inside `C:\xampp\htdocs\student-progress-tracker`
- the browser is opening the URL through localhost, not by opening a file directly

For a phone on the same network:

- `http://YOUR_COMPUTER_IP/student-progress-tracker/public/index.php`

Example:

- `http://192.168.0.12/student-progress-tracker/public/index.php`

The phone and computer must be on the same Wi-Fi network.

---

## 3. Why Expo Go says “Reload” or “Something went wrong”

This is usually caused by one of the following:

1. Metro server issue
   - Expo is still starting or the bundle is stale
   - Fix: run `npx expo start --clear --lan`

2. Phone and computer are not on the same network
   - Expo needs the phone to connect to the same Wi-Fi or local network

3. Wrong IP used for API calls
   - The mobile app uses the backend API URL:
     `http://10.160.2.226/student-progress-tracker/api/apis.php`
   - This must match the actual local network IP of the computer running XAMPP
   - If the IP changes, the app may fail to connect

4. PHP backend not reachable
   - If Apache/XAMPP is not running or the API is not responding, the app can show reload or network-related errors

5. Stale Expo cache/build
   - Clear the start command and restart Expo

---

## 4. Commands used to create and run the Expo app

These are the key command-line steps used to create and start the Expo app.

### Create the Expo app

```bash
npx create-expo-app mobile --template blank-typescript
```

This creates a new React Native Expo app with TypeScript support.

### Enter the app folder

```bash
cd C:\xampp\htdocs\student-progress-tracker\mobile
```

### Start Expo in LAN mode for phone testing

```bash
cd C:\xampp\htdocs\student-progress-tracker\mobile
npx expo start --clear --lan
```

This is the safest command for phone testing on the same network.

### Type-check the mobile app

```bash
cd C:\xampp\htdocs\student-progress-tracker\mobile
npx tsc --noEmit
```

This checked that the React Native/TypeScript app compiled without errors.

### Start the app normally

```bash
cd C:\xampp\htdocs\student-progress-tracker\mobile
npx expo start
```

This is the standard Expo launch command when you are testing from a local emulator or if your environment does not require LAN mode.

This checked that the React Native/TypeScript code compiled without errors.

### PHP syntax validation

```bash
& "C:\xampp\php\php.exe" -l "C:\xampp\htdocs\student-progress-tracker\api\apis.php"
& "C:\xampp\php\php.exe" -l "C:\xampp\htdocs\student-progress-tracker\public\login.php"
& "C:\xampp\php\php.exe" -l "C:\xampp\htdocs\student-progress-tracker\public\index.php"
```

This checks that the PHP files are syntactically valid.

---

## 5. What was fixed in the code

### A. Duplicate session warning fix

Issue:

- `session_start()` was being called multiple times
- Warning showed: `session_start(): Ignoring session_start() because a session is already active`

Fix:

```php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
```

This was added in the shared navbar logic so sessions are not started twice.

### B. Login flow issue in mobile app

Issue:

- On login, the app sometimes stayed on the same page
- The app was not validating the API response strongly enough

Fix:

- check that `result.success` is true
- check that `token` and `user` exist
- then set `token` and `user` and move to the dashboard

### C. Eye toggle for password visibility

Added in the mobile login and register forms:

- Show/Hide button on password field
- works on both login and registration screens

### D. PHP login session fix

Issue:

- PHP web pages rely on `$_SESSION['user_id']`
- API login was returning JWT token but not creating php session values

Fix:

```php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$_SESSION['user_id'] = $user['user_id'];
$_SESSION['full_name'] = $user['full_name'];
$_SESSION['email'] = $user['email'];
$_SESSION['role'] = $user['role'];
$_SESSION['token'] = $token;
```

This helps the PHP pages recognize the user as logged in.

---

## 6. Why the app sometimes worked and sometimes not

The most likely reasons are:

- Expo Metro server was stale and needed a clear restart
- the backend API URL was not pointing to the correct local machine IP
- the PHP server (Apache/XAMPP) was not always running
- session state between web and mobile was not consistent
- app cache or project reload became stale

So the project was not “broken all the time,” but it was sensitive to local connectivity and stale runtime state.

---

## 7. Best procedure to use when testing

### For the PHP web app

1. Start XAMPP Apache
2. Open the browser and go to:
   - `http://localhost/student-progress-tracker/public/index.php`
3. If testing from phone:
   - open `http://YOUR_COMPUTER_IP/student-progress-tracker/public/index.php`

### For the Expo app

1. In the mobile folder, run:

```bash
npx expo start --clear --lan
```

2. Make sure the phone is on the same Wi-Fi
3. Scan the QR code
4. Keep the backend server running

### For debugging

- verify XAMPP is active
- verify API URL matches actual device IP
- restart Expo if the reload message appears
- check the PHP API manually with browser or Postman if needed

---

## 8. Key files involved

- `index.php` — project root redirect
- `public/index.php` — landing page
- `public/login.php` — browser login page
- `public/includes/navbar.php` — shared navbar and session guard
- `api/apis.php` — backend API for login, dashboard, attendance, reports, etc.
- `mobile/App.tsx` — Expo React Native app

---

## 9. Final conclusion

The project works as a hybrid system:

- PHP pages run in the browser through XAMPP
- Expo mobile app runs separately on the phone
- both use the same backend API

The reload issue in Expo Go is usually environmental and not necessarily a code crash. The most common fix is:

```bash
cd C:\xampp\htdocs\student-progress-tracker\mobile
npx expo start --clear --lan
```

And making sure the backend API is online, reachable, and using the correct local IP.

---

## 10. Recommended preparation for tomorrow

Be ready to explain:

- why PHP and Expo are separate apps
- why the browser URL is different from the phone URL
- why the API URL matters
- why sessions are different in PHP and JWT in mobile
- why Metro cache and network connectivity affect Expo Go
- how the session fix and login fix were done

This is the core of the system explanation your supervisor may ask about.
