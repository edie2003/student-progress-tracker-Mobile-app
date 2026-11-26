# Student Progress Tracker

Student Name:KAWUMA EDWARD
Reg.No: 24/U/0045/GCS
studentNumber:2401000045
Course Unit: MOBILE APP DEVELOPMENT

A web and mobile academic-management system for tracking student progress. Administrators, instructors, students, and parents use role-specific views to manage or review academic information.

## Features

- Role-based authentication and account approval.
- Student, instructor, parent, class, subject, and enrollment management.
- Grade and attendance tracking, including QR-based attendance.
- Assignments, activities, academic modules, and student reports.
- Parent access to linked students' grades and attendance.
- Notifications, account settings, and activity/audit logs.
- PHP web portal and Expo React Native mobile application using a shared API and MySQL database.

## Technology

- **Web and API:** PHP
- **Mobile:** React Native, Expo, TypeScript
- **Database:** MySQL
- **Database access:** PDO prepared statements

## Local Setup

1. Install XAMPP, Node.js, and npm.
2. Place the project folder in XAMPP's `htdocs` directory and start Apache and MySQL.
3. Create a local MySQL database and import `../database/schema.sql` into it.
4. Configure the local database connection and application URL in `../config/database.php` and `../config/config.php`. Set a unique JWT secret and use your local API address.
5. From `../mobile/`, run `npm install`, configure `EXPO_PUBLIC_API_URL` for your computer, then run `npm start`.

The mobile app and PHP API must point to the same running backend. Do not use the development configuration as-is for a public deployment; set production secrets and deployment-specific values first. Local email configuration, uploads, logs, dependencies, and generated native build files are intentionally excluded from version control.

## Project Layout

- `api/` - PHP JSON API endpoints.
- `config/` - Database, authentication, validation, and shared backend helpers.
- `database/` and `migrations/` - Database schema and schema updates.
- `public/` - PHP web application and its assets.
- `mobile/` - Expo React Native application.

## Use-Case Diagram

![Student Progress Tracker use-case diagram](../student_tracker_usecase_diagram.png)

See [PROJECT_SETUP_GUIDE.md](PROJECT_SETUP_GUIDE.md) and [the mobile deployment guide](../mobile/DEPLOYMENT_GUIDE.md) for additional setup guidance.
