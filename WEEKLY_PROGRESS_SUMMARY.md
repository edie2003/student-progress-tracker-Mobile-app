# Student Progress Tracker - Final Weekly Progress Report

**Name:** KAWUMA EDWARD | **Registration Number:** 24/U/0045/GCS | **Report Period:** 25 November 2026
**Project Status:** Fully integrated and functional

## Executive Summary

The Student Progress Tracker is now a complete cross-platform academic management system. The PHP web application and the Expo React Native mobile application share the same MySQL database and REST-style API, ensuring that students, instructors, parents, and administrators work from consistent information.

The system supports role-based access, account approval, academic records, attendance, grades, assignments, modules, reports, notifications, settings, activity logging, password recovery, and QR-based attendance. Both platforms use the completed backend rather than disconnected mock data.

## Major Achievements

### 1. Integrated Web and Mobile Application

- Developed a PHP web interface for browser-based use.
- Developed a React Native and Expo mobile application.
- Connected both applications to the MySQL database through the PHP API.
- Used a shared authentication system and role-based navigation.
- Added reusable API response and database access functions.
- Restored mobile sessions securely after the app is reopened.

### 2. Authentication and Account Management

- User registration for supported account roles.
- Secure login and logout.
- JWT-based API authentication.
- Password change and password reset with verification codes.
- Profile viewing and profile updating.
- Profile-picture upload support.
- Role-based access for protected screens and API operations.
- Account approval, rejection, suspension, and reactivation for administrators.

### 3. Role-Based Dashboards

**Administrator**

- View system-wide statistics and progress.
- Manage users, classes, subjects, and enrollments.
- Approve or reject accounts and enrollment requests.
- Assign instructors to classes and subjects.
- Generate reports and manage system settings.
- Review activity logs and system audit records.

**Instructor**

- View assigned classes and student rosters.
- Mark and manage attendance.
- Enter, update, and delete grades.
- Create and manage assignments.
- Publish academic modules.
- Generate and manage QR codes for attendance.

**Student**

- View academic progress and dashboard summaries.
- Check grades, attendance, assignments, and reports.
- Submit assignments.
- View modules and academic activities.
- Update profile information and notification preferences.

**Parent**

- View linked children.
- Monitor child attendance and grades.
- Open detailed academic reports for each child.

### 4. Academic Management Features

- Student and instructor registration.
- Class and subject management.
- Student enrollment and bulk enrollment.
- Academic activity management.
- Assignment creation and submission.
- Grade entry, updates, deletion, and grading history.
- GPA calculation and grade conversion.
- Attendance marking and QR check-in/check-out.
- Module publishing and access.
- Academic progress-overview calculations.
- Student reports and detailed report screens.

### 5. Notifications and Communication

- Notification retrieval, updates, and deletion.
- Push-notification support in the mobile application.
- Contact and FAQ screens.
- System feedback for account and academic actions.
- Notification state shared across the mobile application.

### 6. Activity Logging and Auditing

- Login and logout session tracking.
- Grade-change history.
- Attendance-change history.
- Account approval and administrative action logs.
- Settings-change history.
- User and entity activity searches.
- Admin activity summaries.
- CSV and JSON activity export support.
- Traceable system events for testing and maintenance.

### 7. Security and Data Handling

- PDO database access with prepared statements.
- Server-side input validation and sanitization.
- JWT creation and verification for protected API requests.
- Bearer-token extraction from authorization headers.
- Password-reset code generation and verification.
- HTTP status and standard JSON responses.
- Role checks on administrative and academic operations.
- Centralized PHP error and information logging.

## Technical Implementation

### Main Technologies

| Area | Technology |
|---|---|
| Web interface | PHP |
| Mobile interface | React Native, Expo, TypeScript |
| Database | MySQL |
| API | PHP REST-style JSON API |
| Authentication | JWT and secure session storage |
| Database access | PDO prepared statements |
| Navigation | React Navigation |
| Mobile notifications | Expo Notifications |
| Charts and reports | Mobile chart components and API summaries |

### System Architecture

```text
PHP Website
     |
     | HTTP / JSON / JWT
     v
PHP API (api/apis.php)
     |
     | PDO prepared statements
     v
MySQL Database
     ^
     |
Expo React Native Mobile Application
```

The web and mobile applications use the same account roles, API actions, database tables, and academic calculations. This prevents differences in grading, GPA, attendance, and reporting between platforms.

## Database and Backend Coverage

The backend currently provides actions for:

- Registration, login, logout, profile, password reset, and account management.
- Administrator approvals and user suspension.
- Dashboards and progress summaries.
- Classes, subjects, teacher assignments, and enrollments.
- Activities, assignments, modules, grades, and attendance.
- Student reports and parent-child access.
- Notifications and application settings.
- QR-based attendance generation and check-in.
- Activity logs, audit histories, searches, summaries, and exports.

## Testing and Quality Status

The following implementation checks have been completed:

- Core PHP API files are structured with request-method and action checks.
- Database operations use parameterized PDO queries.
- The mobile application has role-specific navigation and protected routes.
- API actions return consistent success and error JSON responses.
- Web and mobile interfaces are connected to the shared backend.
- The project has a complete MySQL schema and migration files.

Final device, browser, and endpoint testing should include:

- Login and logout across every role.
- Registration and account approval.
- Attendance marking and QR check-in/check-out.
- Grade entry, update, and report generation.
- Assignment submission.
- Password reset.
- Parent access to the correct linked child.
- Mobile offline behavior and session restoration.
- Invalid-input and unauthorized-access tests.

## Project Outcome

The Student Progress Tracker now provides a unified and practical digital solution for managing academic progress. It centralizes account administration, attendance, grades, assignments, classes, reports, and notifications across web and mobile platforms.

The system is integrated, complete, and ready for final presentation and live demonstration, subject to the remaining endpoint and device verification listed above.

## Next Week or Final Submission Steps

- Complete end-to-end testing on the web browser and Android devices.
- Test valid and invalid API requests.
- Verify all role permissions and unauthorized-access protection.
- Perform database backup and restore testing.
- Capture final screenshots and demonstration evidence.
- Prepare the final presentation and demonstration script.
- Confirm deployment configuration for the MySQL database and mobile API address.
