# Student Progress Tracker 
NAME: KAWUMA EDWARD
REG.NO:24/U/0045/GCS


### Work completed this week

The Student Progress Tracker is connected to the MySQL database `student_progress_tracker` through a PHP backend. The PHP website and Expo mobile application use the same API endpoint, database connection, authentication process, and business logic.

The reusable functions in `config/functions.php` now support:

- Standard JSON responses for API requests, so the website and Expo app receive consistent results.
- Secure password-reset code generation, so users can recover their accounts safely.
- JWT creation, verification, and request authentication, so protected system features are only available to logged-in users.
- Bearer-token extraction from HTTP headers, so the backend can identify authenticated API requests.
- User, student, and instructor lookup using the database, so the system can connect accounts to their role-specific records.
- GPA calculation and percentage-to-letter-grade conversion, so academic performance can be summarized consistently.
- Error and information logging, so system events and problems can be traced during testing and maintenance.
- JSON validation and student registration-number generation, so incoming data is checked and students receive unique identifiers.
- Current academic-year and semester calculation, so reports and records use the correct academic period.

The backend API in "api/apis.php" provides registration, login, password reset, dashboards, attendance, grades, modules, students, reports, notifications, settings, and parent-child operations. Registration inserts the account into `users` and creates the relevant student or instructor record. Database queries use PDO prepared statements.


### Plan for next week




Testing every API endpoint with valid and invalid input and implementing strong password hashing like argon 2 and database securities for both expo app and website.

