# Student Progress Tracker

 - **Student:** KAWUMA EDWARD
 - **Registration number:** 24/U/0045/GCS
 - **Student number:** 2401000045
 - **Course unit:** Mobile App Development

A web and mobile academic-management system for tracking student progress. Administrators, instructors, students, and parents use role-specific views to manage or review academic information.

## Features

- Role-based authentication, account approval, and user management.
- Class, subject, student, instructor, parent, and enrollment management.
- Grade and attendance tracking, including QR-based attendance.
- Assignments, activities, modules, and student reports.
- Parent access to linked students' grades and attendance.
- Notifications, account settings, and activity/audit logs.
- PHP web portal and Expo React Native mobile application connected to a shared MySQL database and API.

## Technologies

- PHP web application and JSON API
- MySQL with PDO prepared statements
- React Native, Expo, and TypeScript mobile application

## Project Resources

- [Project overview and supporting guides](ProjectOverview_and_Settings/README.md)
- [Project setup guide](ProjectOverview_and_Settings/PROJECT_SETUP_GUIDE.md)
- [Mobile deployment guide](mobile/DEPLOYMENT_GUIDE.md)
- [Presentation guide](ProjectOverview_and_Settings/PRESENTATION_GUIDE.md)
- [Final progress report](Student_Progress_Tracker_Final_Report.docx)
- [Use-case diagram](student_tracker_usecase_diagram.jpg)

## Local Development

Install XAMPP, Node.js, and npm. Start Apache and MySQL, import `database/schema.sql` into your local MySQL database, and configure the local database and application URL in `config/database.php` and `config/config.php`. From `mobile/`, run `npm install`, configure the API URL for your development computer, and run `npm start`.

Do not use development secrets or local settings for a public deployment. Local credentials, uploads, logs, dependencies, generated native build files, and downloaded course material are excluded from version control.
