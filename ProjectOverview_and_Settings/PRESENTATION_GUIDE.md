# Student Progress Tracker — Code Presentation Guide

This guide is a presentation aid for explaining the project, locating important
code, demonstrating the current progress-tracking behavior, and answering
technical questions. It describes the checked-in application as it is now; it
does not claim that unfinished workflows are complete.

## 1. A concise project explanation

The Student Progress Tracker is a role-based web and mobile system for managing
student academic records and presenting progress information to students,
parents, instructors, and administrators.

- The **web portal** is built with PHP, HTML, CSS, and browser JavaScript.
- The **mobile app** is built with React Native, Expo, and TypeScript.
- Both clients communicate with a **PHP JSON API**.
- The API reads and writes data in a **MariaDB/MySQL database** through PDO.
- User roles determine which screens and API operations are available.

### The important data flow

```text
User action in web or mobile client
       ↓
Client performs available input checks and sends an HTTP request
       ↓
PHP API checks authentication/role and validates the request
       ↓
PDO query reads or changes MySQL/MariaDB data
       ↓
API returns a JSON success/error response
       ↓
Client updates its screen or shows an error
```

### What “student progress” currently means

The system currently summarizes recorded data rather than automatically
evaluating every aspect of a student's development:

1. An instructor records attendance, manually or through the QR attendance
   flow. Records are saved in `attendance`.
2. An instructor enters assessment scores. The database calculates the
   percentage; staff can publish grades. Records are saved in `grades`.
3. Student dashboard/API requests retrieve attendance and published grades,
   then calculate/display attendance rate, GPA, grade average/trend, and
   assignment completion information where available.
4. The `progress-overview` API also reads configured targets, open alerts,
   interventions, and visibility-appropriate comments for the relevant role.
   Instructors see assigned-student cohort indicators and follow-up counts.

**Current limitations to state clearly:** the progress tables exist, and
dashboards can read some saved progress-related records, but the complete
workflow to create/manage targets, calculate and persist snapshots, generate
threshold alerts, manage interventions, record outcomes/comments, and review
history is not yet implemented end-to-end. Activity logging helpers and log
retrieval exist, but log writes are not consistently connected to every action.
Student and parent report screens exist, but the reports API currently limits
report retrieval to administrator and instructor roles. The instructor mobile
Activities screen is read-only even though the API supports activity creation
and deletion. Check those role/UI mismatches before presenting these as complete
workflows.

## 2. Project structure and where to find code

The maintained, annotated directory map is also in the root file named
[`structure`](./structure). The files below are the ones most useful to locate
and explain during a code presentation.

```text
student-progress-tracker/
├── api/
│   ├── apis.php                 Main JSON API router; actions, authorization,
│   │                            CRUD, dashboards, attendance, grades, QR
│   └── activity_logs.php        Activity-log query endpoints
├── config/
│   ├── config.php               App settings, JWT expiry/secret, CORS, paths
│   ├── database.php             PDO connection to student_progress_tracker
│   ├── email.php                Email/reset-password delivery configuration
│   ├── functions.php            Shared auth, JWT, GPA, grade, response helpers
│   ├── logging.php              Audit/log history helper functions
│   ├── security.php             Password hashing and security utilities
│   └── validation.php           Server-side input validation functions
├── migrations/
│   ├── add_password_reset_codes.sql
│   ├── add_student_progress_tracking.sql
│   └── create_activity_logs.sql
├── mobile/
│   ├── App.tsx                  Providers and app root
│   ├── app.json                 Expo application configuration
│   ├── package.json             Mobile dependencies and npm scripts
│   └── src/
│       ├── components/          Reusable UI widgets and layout
│       ├── constants/           API host, colors, route names
│       ├── context/             Authentication, app, notification state
│       ├── hooks/               Shared React hooks, including useAuth
│       ├── navigation/          Auth flow and role-based tab/stack routes
│       ├── screens/             Role-specific and shared app screens
│       ├── services/            API and feature-specific service functions
│       ├── types/               TypeScript data/API type declarations
│       └── utils/               Storage, validation, formatting, helpers
├── public/
│   ├── includes/
│   │   ├── auth_check.php       Web-page login/role guard helper
│   │   ├── header.php           Shared HTML head and page start
│   │   ├── navbar.php           Role-aware navigation, alerts, profile menu
│   │   └── footer.php           Shared page footer
│   ├── assets/
│   │   ├── css/                 Web styling
│   │   ├── images/              Web images
│   │   └── js/                  Shared web JavaScript
│   ├── admin.php               Admin dashboard and charts
│   ├── dashboard.php            Student/instructor web dashboard
│   ├── parent-dashboard.php     Parent and linked-child dashboard
│   ├── attendance.php           Web attendance interface
│   ├── grades.php               Web grades interface
│   ├── assignments.php          Web assignment interface
│   ├── approvals.php            Account/enrollment approvals
│   ├── manage-users.php         User administration
│   ├── classes.php              Class administration
│   ├── subjects.php             Subject administration
│   ├── modules.php              Module administration
│   ├── reports.php              Report management
│   ├── settings.php             System settings
│   ├── login.php                Web login form/client handling
│   ├── register.php             Web registration
│   ├── forgot-password.php      Password reset request UI
│   ├── reset-password.php       Password reset completion UI
│   ├── notifications.php        Notification management
│   └── profile.php              Profile management
├── uploads/                     User-uploaded files (runtime data)
├── logs/                        Runtime logs (do not commit private data)
├── database/schema.sql
│                               Database schema and sample/seed data dump
└── structure                    Annotated project directory map
```

### Key-file directory

| Concern | Files to open | What to explain |
|---|---|---|
| Database connection | `config/database.php` | PDO connects to the configured DB; exception mode makes query failures visible to PHP handling. |
| API configuration | `config/config.php` | Environment-wide settings, JWT configuration, CORS and upload/log paths. |
| API request routing | `api/apis.php` | Reads `action`, HTTP method, request body and token; routes to the matching operation. |
| Authentication and calculations | `config/functions.php` | JWT generation/verification, Bearer-token extraction, role ID lookup, GPA and letter-grade helpers. |
| Validation | `config/validation.php` | Required fields and domain checks such as grade boundaries. |
| SQL protection utilities | `config/security.php` | Password hashing/verification, validation and escaping utilities. Use prepared SQL for injection protection. |
| Progress summary | `api/apis.php` actions `dashboard` and `progress-overview` | Retrieves role-scoped academic data and derives summaries. |
| Audit infrastructure | `config/logging.php`, `api/activity_logs.php` | Defines log writes and reads; explain the incomplete coverage honestly. |
| Core schema | `database/schema.sql` | Database tables, relationships, and indexes (the checked-in schema does not include demo users). |
| Progress schema | `migrations/add_student_progress_tracking.sql` | Targets, snapshots, history, interventions, comments, and alerts tables. |
| Audit schema | `migrations/create_activity_logs.sql` | Activity and change-history tables. |
| Web dashboard | `public/admin.php`, `public/dashboard.php`, `public/parent-dashboard.php` | Web screen markup plus JavaScript requests/rendering. |
| Web shared navigation | `public/includes/navbar.php` | Role-aware menu and shared notification/profile elements. |
| Mobile app root | `mobile/App.tsx` | Wraps the app in providers and starts navigation. |
| Mobile role routing | `mobile/src/navigation/AppNavigator.tsx` | Selects app navigation based on authenticated role. |
| Mobile API | `mobile/src/services/api.ts` | Axios requests, API URL construction, Bearer token, response/error handling. |
| Mobile API address | `mobile/src/constants/config.ts` | API URL/host selection; physical devices must reach the development computer over the LAN. |
| Mobile auth state | `mobile/src/context/AuthContext.tsx`, `mobile/src/utils/storage.ts` | Login/logout, current user/token, and persistent session storage. |
| Mobile role screens | `mobile/src/screens/{admin,instructor,parent,student}/` | Screen UI and feature-specific request handling. |

### Database tables worth knowing

The base SQL dump defines these core areas:

- **Accounts and access:** `users`, `students`, `instructors`, `parents`.
- **Academic structure:** `departments`, `courses`, `classes`, `subjects`,
  `modules`, `student_classes`, `teacher_classes`, `teacher_subjects`.
- **Progress source records:** `attendance`, `grades`, `assignments`,
  `assignment_submissions`, `activities`, `student_activities`.
- **Workflow/support:** `notifications`, `reports`, `approval_log`,
  `password_reset_tokens`, `qr_codes`, `rate_limits`, `leave_requests`,
  `system_settings`.
- **Progress migration:** `student_progress_targets`,
  `student_progress_metrics`, `student_progress_history`,
  `student_interventions`, `student_progress_comments`,
  `student_progress_alerts`.
- **Audit migration:** `activity_logs`, `grade_change_history`,
  `attendance_change_history`, `user_session_logs`, `deletion_logs`,
  `settings_change_history`.

Primary keys identify records. Foreign keys connect related records—for
example, a grade connects a student and a module. Indexes support common lookup
patterns. The SQL dump is a schema/seed file; migrations are additional schema
changes and should be applied to the target database when required.

## 3. How to present a feature from UI to database

### Example: instructor records a grade

1. The instructor opens the Grades screen/web page.
2. The UI collects student, module, assessment type, score and total marks.
3. The client sends a `POST` request to `apis.php?action=grades`.
4. The API requires an authenticated instructor/admin and validates the
   score-related fields.
5. A prepared PDO statement inserts the grade into `grades`.
6. The database-generated `percentage` column derives
   `score / total_marks * 100`.
7. The API returns JSON. Published grades become visible to the student and
   appear in relevant progress summaries.

### Example: attendance and QR check-in

- Staff can mark attendance through the attendance API and web/mobile screens.
- The instructor can generate a session QR code; the student scans/enters it
  and submits a check-in request.
- The API validates the QR/session, identifies the authenticated student,
  writes attendance data, and supports checkout.
- The saved records are later counted by student dashboards and progress
  calculations.

### Role scoping

- A student summary uses the authenticated student's own student record.
- A parent must be linked to the requested student in the `parents` table.
- Instructor cohort views use instructor/class/student relationship tables.
- Admin API actions use the administrator role guard.

The key design principle to state: **the server must enforce access**. Hiding a
button in the UI is not sufficient authorization.

## 4. Code fundamentals with project-relevant examples

### PHP variables, arrays and associative arrays

```php
$score = 18;                         // variable; $ is PHP's variable prefix
$roles = ['student', 'instructor']; // indexed array
$user = ['user_id' => 7, 'role' => 'instructor']; // associative array
$role = $user['role'] ?? 'student'; // null-coalescing default
```

An indexed array uses numeric positions; an associative array uses named keys.
PHP uses `.` for string concatenation:

```php
$message = 'Welcome, ' . $user['role'];
```

### PHP conditionals, loops and functions

```php
if ($score < 0 || $score > $totalMarks) {
    sendResponse(false, null, 'Score is outside the valid range', 400);
}

$sum = 0;
foreach ($grades as $grade) {
    $sum += (float)$grade['percentage'];
}

function getLetterGrade($percentage) {
    if ($percentage >= 80) return 'A';
    if ($percentage >= 70) return 'B';
    return 'F';
}
```

- `if` chooses a branch based on a Boolean condition.
- `foreach` processes each item in an array.
- A function groups reusable logic; parameters are its inputs and `return`
  supplies a result.

### HTML form and JavaScript submission

The web login illustrates a form handled by JavaScript. The handler prevents a
full-page form post, reads values, sends JSON, and reacts to the response:

```js
async function handleLogin(event) {
  event.preventDefault();
  const email = document.getElementById('email').value.trim();
  const password = document.getElementById('password').value;

  const response = await fetch('../api/apis.php?action=login', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ email, password })
  });
  const result = await response.json();
  if (!response.ok || !result.success) {
    throw new Error(result.message || 'Login failed');
  }
}
```

`event.preventDefault()` stops the browser's default submit behavior.
`JSON.stringify` turns a JavaScript object into JSON text. On the server,
`json_decode(file_get_contents('php://input'), true)` converts the request JSON
into a PHP associative array.

### SQL CRUD and prepared statements

CRUD means **Create, Read, Update, Delete**. An API action commonly branches by
HTTP method:

```php
if ($action === 'grades' && $method === 'POST') {
    $stmt = $pdo->prepare(
        'INSERT INTO grades (student_id, module_id, score, total_marks)
         VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([$studentId, $moduleId, $score, $totalMarks]);
}
```

- `INSERT` creates, `SELECT` reads, `UPDATE` changes, and `DELETE` removes.
- `?` placeholders bind values separately from SQL text, helping prevent SQL
  injection.
- A prepared statement does **not** replace validation or authorization.
- Do not build SQL by concatenating untrusted input.

### HTTP, API actions and JSON

An API URL may look like:

```text
GET  /api/apis.php?action=admin-stats
POST /api/apis.php?action=grades
```

The HTTP method describes the operation. The query parameter selects the API
action. A successful response follows the project's JSON envelope:

```json
{
  "success": true,
  "data": { "total_students": 3 },
  "message": "Admin stats retrieved"
}
```

The mobile client sends authenticated calls with an Authorization header
using the Bearer scheme. The API validates the token and checks the user's
role before returning protected information.

### TypeScript types, React state and arrays

```tsx
type Grade = { grade_id: number; percentage: number };

const [grades, setGrades] = useState<Grade[]>([]);
const [loading, setLoading] = useState(true);

const gradeRows = grades.map((grade) => (
  <Text key={grade.grade_id}>{grade.percentage}%</Text>
));
```

- `type Grade` defines the expected shape of a grade object.
- `Grade[]` means an array of grades.
- `useState` stores a screen value and causes a re-render when it changes.
- `.map()` transforms every array entry into a display element. React list
  elements need a stable `key`.

Updating an object immutably:

```tsx
setForm((current) => ({ ...current, score: newScore }));
```

`...current` copies existing fields; `score: newScore` replaces only that
field.

### SQL aggregation for progress

```sql
SELECT COUNT(*) AS total,
       SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) AS present
FROM attendance
WHERE student_id = ?;
```

- `COUNT(*)` counts matching records.
- `CASE` counts only records meeting the condition.
- `AS` names a result field.
- The application can calculate attendance percentage as
  `present / total * 100`, handling `total = 0` separately.

The current system derives progress summaries from recorded attendance and
published grades. A dashboard number is only as complete and current as the
records entered and published.

## 5. Suggested presentation flow (about 5–7 minutes)

1. **Problem and purpose (30 seconds):** academic records are spread across
   attendance, assessment and enrolment; this system centralizes them and
   presents role-appropriate summaries.
2. **Architecture (1 minute):** point to `public/`, `mobile/`, `api/`,
   `config/database.php`, and the SQL schema. Explain that both clients use the
   shared PHP API and MariaDB database.
3. **Roles (30 seconds):** describe the distinct student, parent, instructor,
   and admin workflows.
4. **Code demonstration (2 minutes):** show one API action, its PDO prepared
   statement, and the screen that calls it. A grade or attendance example is
   easiest to follow.
5. **Progress tracking (1 minute):** explain attendance percentage, published
   grades/GPA, assignment completion, and what the extended progress tables
   currently provide.
6. **Security and data integrity (30 seconds):** demonstrate token/role checks,
   validation, prepared SQL, and database relationships.
7. **Limitations and next work (1 minute):** be transparent about the missing
   progress-management lifecycle, report role restrictions, and incomplete
   activity-log wiring.

### Safe demo checklist

- Start Apache and MySQL/MariaDB in XAMPP.
- Confirm the configured database name in `config/database.php`.
- Open the web app from `http://localhost/student-progress-tracker/public/`.
- For mobile, open a terminal in `mobile/` and run `npm run start`; scan the
  Expo QR code with a prepared test device/emulator.
- Sign in with a prepared presentation account; never put passwords or tokens
  into slides or source control.
- Show a role's screen, then trace a read or write through the API and database.
- If demonstrating mobile on a physical phone, configure the API host to the
  computer's reachable LAN address and keep both devices on the same network.
- Do not invent sample values on the spot; point out when an empty chart is due
  to missing records.

## 6. Likely lecturer questions and strong answers

### Architecture and design

**Q: Why do you have both a web app and a mobile app?**  
A: They serve different client experiences but share the PHP API and database,
so core business data is not independently duplicated between the clients.

**Q: What is the request flow when a student opens the dashboard?**  
A: The screen calls the dashboard and progress API actions. PHP authenticates
the Bearer token, identifies the student, queries that student's attendance
and published grades with PDO, computes summaries, returns JSON, and the
client renders the response.

**Q: Why is the API in one large router file?**  
A: The current project routes many actions through `api/apis.php`. That is
simple to locate for this project, but it creates a maintenance/scaling
limitation. A next refactor could split routes/controllers by domain while
preserving shared authentication and service logic.

### Database and correctness

**Q: How do you stop SQL injection?**  
A: Data values are passed through PDO prepared statements rather than
concatenated into SQL. Input validation and role authorization are also
performed; prepared SQL alone is not the whole security model.

**Q: How is attendance percentage calculated?**  
A: It is present attendance records divided by the relevant total attendance
records, multiplied by 100. The zero-record case must be handled to avoid
division by zero. The current summary does not automatically explain why
attendance is low.

**Q: How is GPA calculated?**  
A: Published grades are mapped to grade points and weighted by module credits
where available. The calculation is a summary of recorded grades, not a
prediction or a complete measure of student development.

**Q: Why can there be data in `users` but a zero student/instructor count?**  
A: Student and instructor totals use role-specific tables (`students` and
`instructors`), not only `users`. The account must have its linked profile
record. A mismatch between those tables should be investigated.

**Q: What do foreign keys provide?**  
A: They enforce valid links between records—for example, preventing a grade
from referring to a nonexistent student or module—and can apply delete/update
rules defined in the schema.

**Q: Why are there separate `users`, `students`, and `instructors` tables?**  
A: `users` stores shared identity and login fields. Role-specific tables store
attributes needed only for that role. This avoids repeating common account
fields and lets related academic records use student/instructor identifiers.
The foreign keys and profile links maintain those relationships.

**Q: What is the difference between authentication and authorization?**  
A: Authentication establishes who is making the request, using the token.
Authorization checks what that authenticated role/user is permitted to do.
The API needs both checks for protected actions.

**Q: Why use a database transaction?**  
A: A transaction groups related changes so they can be committed together or
rolled back on failure. The API uses transactions for several multi-step
operations; I would also verify rollback/error handling for each path.

**Q: How are passwords stored?**  
A: The backend hashes passwords with PHP's `password_hash` using bcrypt and
verifies them with `password_verify`. It does not store the submitted password
as plaintext.

### Security and access control

**Q: How is role-based access enforced?**  
A: The API authenticates the token and checks the role server-side. Client
navigation also changes by role, but that is for user experience, not a
security boundary.

**Q: How does the parent avoid seeing another family's student data?**  
A: Parent endpoints verify the parent/student association in the `parents`
table before returning child attendance, grades, or progress.

**Q: Is a JWT encrypted?**  
A: No. A JWT is signed to verify integrity and authenticity; its payload should
not be treated as secret. Sensitive information should not be placed in it.

### Tracking and scope

**Q: Does the system calculate a single overall progress score?**  
A: Yes. PHP calculates a weighted server-authoritative score: 20% attendance,
50% published grade average, and 30% assignment completion. Available components
are renormalized when a component has no source data. The result is stored as a
0–100 snapshot and exposed to the student, parent, and instructor dashboards.
For example, attendance 85, grade 72, and assignment completion 78 produce
76.4: `(85 × 0.20) + (72 × 0.50) + (78 × 0.30)`.

**Q: Are alerts generated automatically?**  
A: Yes, recalculation creates open alerts for low attendance, overall progress
below 60, overdue missing work, and a decline greater than 10 points. Subsequent
calculations prevent duplicates and resolve alerts whose conditions no longer
apply.

**Q: What is the difference between progress data and activity logs?**  
A: Progress data describes academic outcomes and support status. Audit logs
describe who performed an operation and when. They answer different questions.

**Q: Is activity logging complete?**  
A: No. The schema and helper/API infrastructure exist, but log writes are not
connected consistently to every operation, and the admin viewer is not fully
wired into navigation.

**Q: What would you implement next?**  
A: First define authorized progress rules and thresholds with stakeholders.
Then implement role-protected target and intervention APIs, snapshot/alert
calculation, history and comment workflows, audit calls, and tests for student,
parent, instructor and admin access.

### Testing and deployment

**Q: How would you test the system?**  
A: Test validation boundaries, role authorization, parent-child scoping,
prepared database operations, and progress calculations. Add API integration
tests for valid and invalid tokens and empty/populated data, plus client
type-check/build checks.

**Q: What must change before production?**  
A: Replace development secrets and database credentials, configure HTTPS and
the actual domain/API host, restrict CORS, protect uploads and logs, use
least-privilege DB credentials, apply migrations, and run security and
role-access tests.

## 7. Honest current-state summary

The project already demonstrates a functioning layered application: role-based
screens, PHP API operations, relational data storage, attendance and grades,
and dashboard summaries. It has progress-tracking schema and read-side
dashboard support. The most important unfinished work is turning the
progress-related database structures into a complete, tested workflow for
targets, snapshots, threshold alerts, interventions, comments, history, and
consistent audit logging.
