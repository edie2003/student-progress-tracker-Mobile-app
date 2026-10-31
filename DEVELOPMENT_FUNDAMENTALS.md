# Student Progress Tracker Development Fundamentals

This guide explains the main technologies used by this project:

- PHP: server-side web pages and API endpoints
- MySQL: database storage
- React Native: mobile user interface
- TypeScript: typed JavaScript used by the mobile app
- TSX: TypeScript files that contain React JSX interface markup

## 1. Project Structure

```text
student-progress-tracker/
|-- config/
|   |-- config.php          Application settings
|   |-- database.php        PDO database connection
|   |-- email.php           PHPMailer email service
|   |-- security.php        Password hashing and security helpers
|   |-- validation.php      Input validation rules
|   `-- functions.php       Shared PHP functions
|-- api/
|   `-- apis.php            JSON API endpoints
|-- public/
|   |-- login.php           Web login page
|   |-- dashboard.php       Protected web dashboard
|   |-- notifications.php   Web notifications page
|   |-- forgot-password.php Password reset request
|   |-- reset-password.php  Password reset form
|   |-- logout.php          PHP session logout
|   `-- includes/
|       |-- header.php
|       |-- footer.php
|       `-- navbar.php
|-- mobile/
|   |-- App.tsx             React Native application entry point
|   |-- src/screens/        Mobile screens
|   |-- src/components/     Reusable UI components
|   |-- src/navigation/     Mobile navigation
|   |-- src/services/       API service functions
|   |-- src/types/          TypeScript data types
|   `-- src/utils/          Shared mobile utilities
`-- student_progress_tracker.sql
    Database tables and initial data
```

The main data flow is:

```text
React Native screen
        |
        | HTTP request with JSON and JWT token
        v
api/apis.php
        |
        | PDO prepared SQL query
        v
MySQL database
        |
        | JSON response
        v
React Native screen updates its state
```

## 2. Variables

A variable stores a value that can be used later.

### PHP

```php
$studentName = 'Margret';
$age = 20;
$isActive = true;
```

PHP variables always start with `$`. PHP determines the type at runtime.

### TypeScript

```ts
const studentName: string = 'Margret';
let age: number = 20;
const isActive: boolean = true;
```

Use `const` when the variable reference should not be reassigned and `let` when it may change. TypeScript allows the developer to declare the expected type.

### React state

```tsx
const [email, setEmail] = useState<string>('');
```

`email` is the current value. `setEmail` changes it and causes the component to render again.

## 3. Data Types

Common types are:

| Type | PHP example | TypeScript example |
|---|---|---|
| String/text | `$name = 'Edward';` | `const name: string = 'Edward';` |
| Integer | `$count = 5;` | `const count: number = 5;` |
| Decimal | `$gpa = 3.75;` | `const gpa: number = 3.75;` |
| Boolean | `$active = true;` | `const active: boolean = true;` |
| Array/list | `$roles = ['student', 'admin'];` | `const roles: string[] = ['student', 'admin'];` |
| Null | `$photo = null;` | `const photo: string | null = null;` |
| Object | associative array | `type User = { ... }` |

### PHP associative arrays

```php
$user = [
    'user_id' => 3,
    'full_name' => 'Margret',
    'role' => 'student'
];

echo $user['full_name'];
```

### TypeScript object types

```ts
type User = {
  user_id: number;
  full_name: string;
  email: string;
  role: string;
};

const user: User = {
  user_id: 3,
  full_name: 'Margret',
  email: 'margret@example.com',
  role: 'student',
};
```

The TypeScript type documents the expected API response and catches misspelled or incorrectly typed properties.

## 4. Conditional Logic

Conditional logic chooses what code should run.

### PHP if/else

```php
if ($userRole === 'admin') {
    echo 'Open admin dashboard';
} else {
    echo 'Open student dashboard';
}
```

PHP uses `===` for a strict comparison. It checks both value and type.

### TypeScript if/else

```ts
if (user.role === 'admin') {
  setScreen('admin');
} else {
  setScreen('dashboard');
}
```

### TSX conditional rendering

Conditional rendering means showing different interface elements depending on state or data.

```tsx
{loading ? (
  <ActivityIndicator />
) : (
  <Text>Login</Text>
)}
```

Another common pattern is:

```tsx
{notifications.length > 0 ? (
  <NotificationList items={notifications} />
) : (
  <Text>No notifications yet.</Text>
)}
```

The expression before `?` is the condition. The first branch is rendered when it is true. The second branch is rendered when it is false.

## 5. Loops

Loops repeat an operation for a collection of values.

### PHP foreach

```php
foreach ($notifications as $notification) {
    echo htmlspecialchars($notification['title']);
}
```

In PHP templates, `foreach` is commonly used to create repeated HTML elements from database rows.

### TypeScript for...of

```ts
for (const notification of notifications) {
  console.log(notification.title);
}
```

### TSX map

React commonly uses `.map()` to render a list:

```tsx
{notifications.map((notification) => (
  <Text key={notification.notification_id}>
    {notification.title}
  </Text>
))}
```

Every rendered list item should have a stable `key`. The key helps React identify which item changed.

## 6. Arrays and Common Operations

### PHP arrays

```php
$grades = [75, 82, 68];
$grades[] = 90;
$total = array_sum($grades);
```

### TypeScript arrays

```ts
const grades: number[] = [75, 82, 68];
const updatedGrades = [...grades, 90];
const total = updatedGrades.reduce((sum, grade) => sum + grade, 0);
```

The spread operator `...` creates a new array. React state should normally be updated by creating a new array rather than mutating the old one.

Useful TypeScript array methods:

```ts
const unread = notifications.filter((item) => item.is_read === 0);
const titles = notifications.map((item) => item.title);
const hasUnread = notifications.some((item) => item.is_read === 0);
```

## 7. Functions

A function is a reusable block of code that can accept inputs and return a result.

### PHP function

```php
function isAdult($age) {
    return $age >= 18;
}
```

### Typed TypeScript function

```ts
function formatPercentage(value: number): string {
  return `${value.toFixed(1)}%`;
}
```

The `: string` after the parentheses says that the function returns a string.

### React component function

A React component is a function that returns interface markup.

```tsx
function Greeting({ name }: { name: string }) {
  return <Text>Hello {name}</Text>;
}
```

The `{ name }: { name: string }` part types the component property.

## 8. PHP and API Concepts

PHP can generate a complete HTML page:

```php
<h1><?php echo htmlspecialchars($userName); ?></h1>
```

PHP can also provide a JSON API. The login endpoint in `api/apis.php` receives JSON:

```json
{
  "email": "student@example.com",
  "password": "Strong1!"
}
```

PHP reads it like this:

```php
$data = json_decode(file_get_contents('php://input'), true);
$email = sanitize($data['email']);
```

The API returns JSON:

```php
sendResponse(true, ['token' => $token, 'user' => $user], 'Login successful');
```

The response has this general structure:

```json
{
  "success": true,
  "data": {
    "token": "...",
    "user": {
      "user_id": 3,
      "full_name": "Margret",
      "role": "student"
    }
  },
  "message": "Login successful"
}
```

## 9. Calling the API from React Native

A mobile service sends an HTTP request to the PHP API:

```ts
const response = await fetch(`${API_URL}?action=notifications`, {
  headers: {
    Authorization: `Bearer ${token}`,
  },
});

const result = await response.json();
```

The mobile app then checks the result:

```ts
if (!result.success) {
  setMessage(result.message || 'Request failed.');
  return;
}

setNotifications(result.data.notifications);
```

The JWT token proves that the user has authenticated. Protected API endpoints use the token before returning private data.

## 10. React Native Components and TSX

React Native uses components instead of HTML elements:

| Web HTML | React Native |
|---|---|
| `div` | `View` |
| `p` or `h1` | `Text` |
| `input` | `TextInput` |
| `button` | `Pressable` or `Button` |
| CSS file | `StyleSheet.create()` |

Example:

```tsx
import { Pressable, Text, View } from 'react-native';

function LoginButton({ onPress }: { onPress: () => void }) {
  return (
    <View>
      <Pressable onPress={onPress}>
        <Text>Sign in</Text>
      </Pressable>
    </View>
  );
}
```

JSX is the interface markup inside the function. TSX is the same JSX plus TypeScript types.

## 11. React Native State and Effects

State stores values that change while the app is running:

```tsx
const [loading, setLoading] = useState(false);
const [message, setMessage] = useState('');
```

When state changes, React renders the component again.

`useEffect` performs work when a dependency changes, such as loading a screen from the API:

```tsx
useEffect(() => {
  if (token && screen === 'notifications') {
    refreshNotifications();
  }
}, [screen, token]);
```

## 12. Database Concepts

A database stores structured application data in tables.

Important tracker tables include:

- `users`: names, email addresses, roles, and password hashes
- `students`: student-specific information linked to `users`
- `instructors`: instructor-specific information linked to `users`
- `courses`: available courses
- `modules`: academic modules linked to courses and instructors
- `attendance`: attendance records linked to students and modules
- `grades`: scores and published academic results
- `notifications`: user messages with read/unread state
- `password_reset_tokens`: one-time password reset tokens

### Primary key

A primary key uniquely identifies a row:

```text
users.user_id
notifications.notification_id
```

### Foreign key

A foreign key connects one table to another:

```text
students.user_id -> users.user_id
notifications.user_id -> users.user_id
```

This allows the application to find the notifications belonging to the logged-in user.

### SQL query example

```sql
SELECT notification_id, title, message, is_read
FROM notifications
WHERE user_id = ?
ORDER BY created_at DESC;
```

The `?` is a prepared-statement placeholder. The value is supplied separately so user input is not directly joined into SQL.

### PDO prepared statement

```php
$stmt = $pdo->prepare(
    'SELECT * FROM notifications WHERE user_id = ?'
);
$stmt->execute([$userId]);
$notifications = $stmt->fetchAll();
```

Prepared statements help prevent SQL injection.

## 13. Authentication and Security

The login flow is:

1. User enters an email and password.
2. The client sends them to `api/apis.php?action=login`.
3. PHP finds the user by email.
4. PHP checks the password with `password_verify()`.
5. PHP creates a server session for the website.
6. PHP creates a JWT for the mobile API.
7. The client stores the token and uses it for protected requests.

Passwords must never be stored as plain text. The tracker uses:

```php
$hash = password_hash($password, PASSWORD_BCRYPT);
$isCorrect = password_verify($password, $hash);
```

Password reset tokens are generated with `random_bytes()`, stored as SHA-256 hashes, expire after one hour, and are marked as used after a successful reset.

## 14. Notification System

A notification row contains:

```text
notification_id
user_id
type
title
message
is_read
link
created_at
```

The web navbar queries the current user's notifications and displays an unread badge. The mobile app calls the `notifications` API endpoint and displays the same information in its Alerts screen.

A notification is marked read only for the matching authenticated user:

```sql
UPDATE notifications
SET is_read = 1
WHERE notification_id = ? AND user_id = ?;
```

The `user_id` condition prevents one user from changing another user's notifications.

## 15. PHP versus React Native Responsibilities

### PHP website

PHP runs on the server and is responsible for:

- Sessions and web redirects
- HTML page generation
- Database queries
- Password verification and hashing
- Email sending
- Authorization and validation

### React Native app

React Native runs on the phone and is responsible for:

- Mobile screen layouts
- User interaction
- Navigation between screens
- Calling the PHP API
- Storing the JWT token
- Displaying loading, error, and success states

### MySQL database

MySQL is responsible for durable storage. It does not create the screen. It stores the users, students, grades, attendance, modules, and notifications used by both clients.

## 16. Defense Questions and Short Answers

### Why use TSX?

TSX combines TypeScript and JSX. JSX describes the React Native interface, while TypeScript adds static types and catches many mistakes before the app runs.

### Why use an API?

The API creates one controlled connection between the mobile app and the database. The mobile app does not connect directly to MySQL, which improves security and keeps database logic on the server.

### Why use prepared statements?

Prepared statements separate SQL instructions from user values and help prevent SQL injection.

### Why hash passwords?

Hashing stores a one-way representation of a password. The original password is not stored, and `password_verify()` checks it safely during login.

### How does the notification badge work?

The application counts rows where `user_id` matches the logged-in user and `is_read` is zero. If the count is greater than zero, the bell displays a badge.

### What is conditional rendering?

Conditional rendering means showing different interface elements depending on data or state, such as displaying a loading spinner while an API request is running or showing “No notifications yet” when the notification list is empty.

### What is the difference between JSX and TSX?

JSX is JavaScript with React markup. TSX is TypeScript with React markup. Both can render the same interface, but TSX also checks data types.

## 17. Suggested Presentation Order

1. Introduce the problem: tracking student progress, attendance, grades, and notifications.
2. Show the project structure.
3. Demonstrate the PHP web login and dashboard.
4. Explain the API and JSON response.
5. Show the MySQL relationships.
6. Demonstrate the React Native mobile app.
7. Explain TSX components, state, and API calls.
8. Demonstrate notifications and unread badges.
9. Demonstrate password reset and security.
10. Explain testing, validation, and future improvements.

## 18. A Practical Learning Path

This guide uses two sides of the same project:

- **Web:** PHP creates pages on the server and sends HTML to the browser.
- **App:** TypeScript and React Native run on the device, call the PHP API, and display the response.

The database is shared. The web pages and mobile app are two clients using the same application data.

### The complete request cycle

Imagine a student opening the mobile notifications screen:

1. The screen starts with an empty `notifications` array and `loading = true`.
2. A service sends an HTTP request containing the user's token.
3. PHP verifies the token and reads the user's ID.
4. PHP runs a prepared SQL query for that user.
5. MySQL returns rows to PHP.
6. PHP converts the rows to JSON.
7. The app receives JSON, stores it in state, and renders the list.
8. If anything fails, the app stores an error message and renders an error state.

The web version follows the same logic, but PHP may query the database and render the HTML during the original page request.

## 19. Variables: Names for Changing Information

A variable is a named place for a value. Good variable names explain what the value means. Compare `x` with `unreadNotificationCount`; the second name is longer but easier to maintain.

### Project-specific variable examples

#### PHP web variables

```php
$userId = (int) $_SESSION['user_id'];
$role = $_SESSION['role'];
$notifications = $stmt->fetchAll();
$averageGrade = calculateGPA($grades);
```

These variables are commonly used in the web dashboard, notifications system, and API handlers.

#### React Native app variables

```tsx
const [loading, setLoading] = useState(false);
const [student, setStudent] = useState<Student | null>(null);
const [notifications, setNotifications] = useState<Notification[]>([]);
```

These values are managed by component state and update the screen when the user changes data.

## 20. App Logo and Branding

The project already includes branding assets for the application in [mobile/assets](mobile/assets):

- `icon.png` — main app icon used by Expo/mobile app packaging
- `splash-icon.png` — splash/loading icon
- `favicon.png` — browser favicon for web presentation
- `android-icon-foreground.png` — Android adaptive icon foreground
- `android-icon-background.png` — Android icon background layer
- `android-icon-monochrome.png` — monochrome Android icon variant

These assets are already present, so no new download is required for the current project. The app logo is therefore available and ready to use in the mobile app and web branding.

## 21. Core Functions in the Project and Their Purpose

The project uses functions in three main layers: server-side PHP, browser JavaScript, and mobile React Native code.

### 21.1 Core PHP functions in `config/functions.php`

| Function | Purpose |
|---|---|
| `sendResponse()` | Sends a JSON success/error response from the API with status code and message. |
| `generateResetCode()` | Creates a six-digit reset code for password recovery. |
| `generateJWT()` | Creates a signed JWT token for authenticated mobile/web requests. |
| `verifyJWT()` | Validates the JWT signature and expiration. |
| `getBearerToken()` | Reads the Authorization header from requests. |
| `authenticate()` | Checks that a valid token exists before allowing access to protected endpoints. |
| `getUserById()` | Fetches the full user row by ID. |
| `getStudentId()` | Finds the current student record for a logged-in user. |
| `getInstructorId()` | Finds the instructor record attached to a user. |
| `calculateGPA()` | Calculates a student's grade-point average using course credits and grade letters. |
| `getLetterGrade()` | Converts a mark percentage into a letter grade like A, B, C, D, or F. |
| `logError()` | Writes errors to the app log file for debugging. |
| `logInfo()` | Writes informational system logs. |
| `isJson()` | Checks whether a value is valid JSON. |
| `generateRegNumber()` | Produces a unique registration number for students. |
| `getAcademicYear()` | Generates the current academic year. |
| `getCurrentSemester()` | Determines the current semester from the current month. |

### 21.2 Security and validation functions

These functions live in the config layer and protect the app.

| Function | Purpose |
|---|---|
| `sanitize()` | Removes dangerous characters from user input before storing or displaying it. |
| `isValidEmail()` | Ensures the email uses a valid format. |
| `isValidPhone()` | Validates phone number format. |
| `isValidPassword()` | Checks password strength rules. |
| `hashPassword()` | Creates a secure password hash using bcrypt. |
| `verifyPassword()` | Compares a plain-text password to the stored hash. |
| `generateCSRFToken()` | Creates a CSRF token to protect forms from cross-site attacks. |
| `verifyCSRFToken()` | Confirms that the CSRF token is valid. |
| `generateSecureToken()` | Creates secure random tokens for sensitive operations. |
| `checkRateLimit()` | Stops repeated requests from the same client. |
| `escapeOutput()` | Prevents HTML injection during output. |
| `isValidDate()` | Validates the date format used by forms. |
| `isValidUUID()` | Validates UUID-format identifiers. |
| `getClientIP()` | Captures the client's IP for logs and security checks. |

### 21.3 Validation functions for forms and records

The project defines form-specific validation rules in `config/validation.php`.

| Function | Purpose |
|---|---|
| `validateRequired()` | Ensures required fields are not empty. |
| `validateStudentRegistration()` | Validates student registration data before account creation. |
| `validateInstructorRegistration()` | Validates instructor registration data. |
| `validateCheckIn()` | Checks attendance check-in values. |
| `validateGradeEntry()` | Confirms that a grade record is valid. |
| `validateLeaveRequest()` | Validates leave application data. |
| `validateCourse()` | Validates course creation or update fields. |
| `validateModule()` | Validates module information before saving. |

### 21.4 API endpoint responsibilities in `api/apis.php`

The main API file is the project’s gateway for both web and mobile clients.

| Endpoint action | Purpose |
|---|---|
| `register` | Creates a new user and role-specific record. |
| `login` | Authenticates the user and returns a JWT token. |
| `logout` | Ends the login session and informs the client. |
| `me` | Returns the authenticated user profile. |
| `forgot-password` | Generates a reset code and email link. |
| `verify-reset-code` | Validates a reset code. |
| `reset-password` | Changes the password after verification. |
| `dashboard` | Returns attendance, grade, and activity metrics for a user. |
| `notifications` | Fetches notifications for the logged-in user. |
| `students`, `modules`, `grades`, `attendance` | Fetch or mutate the app’s academic data. |

The API is the shared backend for the PHP web dashboard and the React Native mobile app.

### 21.5 JavaScript web functions in `public/assets/js/app.js`

These functions support browser-side interaction for the web platform.

| Function | Purpose |
|---|---|
| `validateForm()` | Checks that all required form fields are filled before submission. |
| `checkPasswordStrength()` | Calculates password quality and gives visual feedback. |
| `apiRequest()` | Makes a fetch request to the PHP API. |
| `showNotification()` | Displays toast-style success/error/info messages. |
| `confirmAction()` | Shows a confirmation popup before sensitive actions. |
| `togglePassword()` | Shows or hides password text in form inputs. |

### 21.6 Key browser actions in `public/*.php`

The web pages use page-level functions for forms and dashboard actions.

| Function | Purpose |
|---|---|
| `handleLogin()` | Submits the login form. |
| `handleRegister()` | Submits registration input. |
| `togglePassword()` | Toggles password visibility. |
| `loadStudents()` | Fetches and displays student records. |
| `addStudent()` | Creates a new student entry. |
| `viewStudent()` | Displays details for a selected student. |
| `editStudent()` | Opens the editing form for a student. |
| `deleteStudent()` | Removes a student from the system. |
| `generateReport()` | Builds a report for academic data. |
| `loadChildData()` | Loads a child’s dashboard info for parents. |
| `markNotificationsRead()` | Marks notification rows as read. |
| `handleLogout()` | Logs the user out from the web interface. |

### 21.7 React Native mobile functions and components

The app is organized into reusable components and screens.

| Component / Function | Purpose |
|---|---|
| `AppProvider` | Stores global app state like dark mode and loading state. |
| `AuthProvider` | Manages login state and token persistence. |
| `NotificationProvider` | Stores notifications and unread updates. |
| `api.request()` | Shared request wrapper for all mobile API calls. |
| `LoginScreen` | Lets the user sign in. |
| `RegisterScreen` | Lets the user create a new account. |
| `DashboardScreen` | Displays main student overview data. |
| `AttendanceScreen` | Shows attendance records and status. |
| `GradesScreen` | Lists results and academic status. |
| `NotificationsScreen` | Shows alerts and messages. |
| `ProfileScreen` | Shows user information and logout. |
| `AdminDashboardScreen` | Displays administrator summary and actions. |
| `ModulesScreen` | Lists and manages academic modules. |
| `StudentsScreen` | Displays student records for admin users. |
| `ReportsScreen` | Shows generated reports. |
| `SettingsScreen` | Updates app configuration and preferences. |
| `FAQScreen` | Shows help information. |
| `ContactScreen` | Sends contact form data. |

## 22. Web and App Summary: How the Project Works Together

The project is built on one shared logic model:

1. The user enters details in a web page or mobile screen.
2. A form or screen calls a PHP API or a web action.
3. The backend validates the request using validation and security functions.
4. The request is processed against the MySQL database.
5. The system returns JSON or generated HTML.
6. The frontend renders the result using conditional logic, loops, and arrays.

This pattern is used in login, registration, notifications, grades, attendance, grades, and profile management.

## 23. Final Concept Review

### Conditional rendering

Used for loading states, empty lists, access control, and display changes.

```tsx
{loading ? <LoadingSpinner /> : <Text>Ready</Text>}
```

### Loops

Used to display multiple rows from the database.

```tsx
{notifications.map((item) => (
  <Text key={item.notification_id}>{item.title}</Text>
))}
```

### Arrays

Used to store lists of students, modules, notifications, and grades.

```ts
const grades: number[] = [75, 80, 88];
const unread = notifications.filter((item) => item.is_read === 0);
```

### Data types

TypeScript uses specific types so code is easier to maintain and debug.

```ts
const user: { user_id: number; email: string; role: string } = {
  user_id: 1,
  email: 'student@example.com',
  role: 'student',
};
```

### Database concepts

The database stores the data that both the web interface and mobile app use.

- `users` stores login and account info
- `students`, `instructors`, and `parents` store role details
- `modules` store academic modules and teaching data
- `attendance` stores attendance records
- `grades` stores marks and results
- `notifications` stores user messages

Prepared statements and validation functions protect the data from unsafe input and SQL injection.

## 24. Conclusion

This project combines PHP, MySQL, JavaScript, and React Native into a complete student management system. The web version handles server-side page rendering and secure API logic, while the mobile app consumes the same API to provide a responsive, cross-platform experience.

The most important idea to remember is this: the same data is shared across both clients, but each client uses its own logic and interface patterns. The backend protects the data, and the frontend renders it clearly for the user.

### Web values with PHP

```php
<?php
$studentName = 'Margret';
$attendanceRate = 88.5;
$isPublished = false;
$selectedModuleId = 1;

echo htmlspecialchars($studentName);
?>
```

The `$` is required in PHP variable names. The value can be replaced:

```php
$message = 'Loading...';
$message = 'Notifications loaded.';
```

Use `htmlspecialchars()` when displaying user-controlled text in HTML. It prevents text such as `<script>` from being interpreted as page markup.

### App values with TypeScript

```ts
const studentName: string = 'Margret';
let unreadNotificationCount: number = 3;
const isPublished: boolean = false;

unreadNotificationCount = 0;
```

Use `const` when the variable binding will not be reassigned. Use `let` when it will be reassigned. TypeScript documents the expected type and catches many mistakes before the app runs.

### React state

```tsx
const [message, setMessage] = useState('Loading...');

setMessage('Notifications loaded.');
```

`message` is read by the component. `setMessage` changes state and asks React to render the component again.

## 20. Data Types and Type Conversion

| Concept | PHP | TypeScript | Example |
|---|---|---|---|
| Text | `string` | `string` | `'Database Fundamentals'` |
| Whole or decimal number | `int`, `float` | `number` | `18`, `88.5` |
| True or false | `bool` | `boolean` | `isPublished` |
| Empty value | `null` | `null` | `photoUrl = null` |
| Ordered collection | `array` | `Type[]` | `number[]` |
| Record/object | associative array | `type` or `interface` | `Student` |

### Objects and optional values

```ts
type Student = {
  student_id: number;
  full_name: string;
  email: string;
  profile_photo?: string;
};

const student: Student = {
  student_id: 1,
  full_name: 'Margret',
  email: 'margret@example.com',
};

const photoLabel = student.profile_photo ?? 'No photo';
```

The `?` means the property may be absent. The `??` operator supplies a fallback only when the value is `null` or `undefined`.

### Values from forms and APIs

HTML inputs and JSON values often arrive as strings. Convert and validate them before using them:

```php
$score = filter_input(INPUT_POST, 'score', FILTER_VALIDATE_FLOAT);
if ($score === false || $score < 0) {
    $errors[] = 'Enter a valid score.';
}
```

```ts
const scoreText = '18';
const score = Number(scoreText);

if (!Number.isFinite(score) || score < 0) {
  setMessage('Enter a valid score.');
}
```

Never trust the type, range, or shape of data merely because it came from your own screen. A request can be changed outside the screen.

## 21. Conditions and Conditional Rendering

An `if` statement chooses which instructions run. A condition should describe a business decision, such as whether a user is allowed to view a page.

### Web authorization condition

```php
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SESSION['role'] === 'admin') {
    echo '<a href="admin.php">Manage users</a>';
}
```

The `exit()` matters: after redirecting, PHP must stop generating the protected page.

### App rendering conditions

```tsx
if (loading) {
  return <LoadingSpinner />;
}

if (errorMessage) {
  return <Text>{errorMessage}</Text>;
}

return <NotificationList items={notifications} />;
```

Early returns make the three screen states clear: loading, error, and successful content.

Inline conditions are useful for small pieces of UI:

```tsx
<Text>{notification.is_read === 0 ? 'Unread' : 'Read'}</Text>
{notification.link && <Pressable onPress={openNotification}><Text>Open</Text></Pressable>}
```

For multiple choices, use a readable function:

```ts
function getAttendanceLabel(status: string): string {
  if (status === 'present') return 'Present';
  if (status === 'late') return 'Late';
  if (status === 'excused') return 'Excused';
  return 'Absent';
}
```

Put authorization on the server as well as hiding buttons in the app. Hiding an admin button is a user-interface decision; checking the role in PHP is a security decision.

## 22. Loops and Repeated Data

Loops are useful when the number of items is unknown. A database query may return zero, one, or hundreds of notifications.

### PHP `foreach` creates repeated HTML

```php
<?php foreach ($notifications as $notification): ?>
    <article class="notification <?php echo $notification['is_read'] ? '' : 'unread'; ?>">
        <h3><?php echo htmlspecialchars($notification['title']); ?></h3>
        <p><?php echo htmlspecialchars($notification['message']); ?></p>
    </article>
<?php endforeach; ?>
```

The loop runs once per row. `htmlspecialchars()` is still needed inside a loop because database text may originally have come from a user.

### React `.map()` creates repeated components

```tsx
{notifications.map((notification) => (
  <NotificationItem
    key={notification.notification_id}
    title={notification.title}
    message={notification.message}
    unread={notification.is_read === 0}
  />
))}
```

React uses `key` to match an item between renders. Use a stable database ID, not the array index, because items can be inserted, removed, or reordered.

### Filtering before rendering

```tsx
const unreadNotifications = notifications.filter(
  (notification) => notification.is_read === 0,
);

return <NotificationList items={unreadNotifications} />;
```

`filter()` returns a new array and keeps matching items. `map()` changes each item into another value. `forEach()` performs an action but does not create a new array.

## 23. Arrays and Common Operations

An array holds an ordered group of values. The first index is `0`, so `grades[0]` is the first grade.

```ts
const grades: number[] = [18, 15, 20];
const highestGrade = Math.max(...grades);
const total = grades.reduce((sum, grade) => sum + grade, 0);
const average = total / grades.length;
```

Useful operations:

```ts
const passingGrades = grades.filter((grade) => grade >= 10);
const percentages = grades.map((grade) => (grade / 20) * 100);
const hasPerfectGrade = grades.some((grade) => grade === 20);
const firstGrade = grades.find((grade) => grade === 18);
```

In React, do not mutate state directly:

```tsx
setNotifications((current) => [newNotification, ...current]);

setNotifications((current) =>
  current.filter((item) => item.notification_id !== notificationId),
);
```

The PHP equivalent is often a normal array operation:

```php
$grades = [18, 15, 20];
$grades[] = 17;
$average = array_sum($grades) / count($grades);
$passingGrades = array_filter($grades, fn ($grade) => $grade >= 10);
```

## 24. Functions, Parameters, and Return Values

A function gives a piece of logic a name. It can receive parameters and return a result. Small functions are easier to test than one large block inside a page or screen.

### PHP function

```php
function calculatePercentage(float $score, float $totalMarks): float
{
    if ($totalMarks <= 0) {
        return 0;
    }

    return round(($score / $totalMarks) * 100, 2);
}

$percentage = calculatePercentage(18, 20); // 90
```

### TypeScript function

```ts
function formatPercentage(value: number): string {
  return `${value.toFixed(1)}%`;
}

const label = formatPercentage(88.5); // "88.5%"
```

The return type documents what callers receive. A function returning nothing can use `void`.

### Functions passed to components

```tsx
type SaveButtonProps = {
  onSave: () => void;
  disabled: boolean;
};

function SaveButton({ onSave, disabled }: SaveButtonProps) {
  return (
    <Pressable onPress={onSave} disabled={disabled}>
      <Text>Save</Text>
    </Pressable>
  );
}
```

`onSave` is a callback. The parent decides what saving means, while the button only knows when it was pressed.

## 25. Forms and Validation

Forms collect input, but validation has two jobs: give the user quick feedback and protect the server from invalid or malicious input.

### Web form

```html
<form method="post" action="login.php">
    <label for="email">Email</label>
    <input id="email" name="email" type="email" required>

    <label for="password">Password</label>
    <input id="password" name="password" type="password" required>

    <button type="submit">Sign in</button>
</form>
```

PHP should validate the submitted values again:

```php
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$password = $_POST['password'] ?? '';

if ($email === false || $password === '') {
    $errors[] = 'Enter a valid email and password.';
}
```

### App form state

```tsx
const [email, setEmail] = useState('');
const [password, setPassword] = useState('');
const [errorMessage, setErrorMessage] = useState('');

function validateLogin(): boolean {
  if (!email.includes('@')) {
    setErrorMessage('Enter a valid email address.');
    return false;
  }

  if (password.length < 8) {
    setErrorMessage('Password must contain at least 8 characters.');
    return false;
  }

  setErrorMessage('');
  return true;
}
```

Client validation improves experience, but it cannot replace server validation because users can call the API without using your interface.

## 26. Components, Props, and State

React Native screens are built from components. A component should have one understandable responsibility.

- **Props** are values passed into a component by its parent.
- **State** is data owned by a component that can change over time.
- **Events** call functions when the user interacts with the interface.

```tsx
type StatCardProps = {
  label: string;
  value: string;
};

function StatCard({ label, value }: StatCardProps) {
  return (
    <View>
      <Text>{label}</Text>
      <Text>{value}</Text>
    </View>
  );
}

function Dashboard() {
  const [unreadCount] = useState(0);

  return (
    <StatCard label="Unread notifications" value={String(unreadCount)} />
  );
}
```

Props flow down from parent to child. A child should call a callback when it needs the parent to change something; it should not secretly change the parent's state.

## 27. API Calls, Loading, and Errors

Network requests are asynchronous: the app must continue showing a useful interface while waiting.

```ts
type ApiResponse<T> = {
  success: boolean;
  data?: T;
  message?: string;
};

async function loadNotifications(token: string): Promise<ApiResponse<Notification[]>> {
  const response = await fetch(`${API_URL}?action=notifications`, {
    headers: { Authorization: `Bearer ${token}` },
  });

  if (!response.ok) {
    throw new Error(`HTTP error ${response.status}`);
  }

  return response.json();
}
```

The screen should handle loading, error, and successful content:

```tsx
try {
  setLoading(true);
  setErrorMessage('');
  const result = await loadNotifications(token);

  if (!result.success || !result.data) {
    throw new Error(result.message || 'Unable to load notifications.');
  }

  setNotifications(result.data);
} catch (error) {
  setErrorMessage(error instanceof Error ? error.message : 'Request failed.');
} finally {
  setLoading(false);
}
```

`finally` runs after both success and failure, so the spinner does not remain visible forever.

## 28. Database Concepts in Detail

### Tables, rows, and columns

The `students` table is a collection of rows. Each row represents one student. Columns describe properties such as a student ID, registration number, or user ID.

```sql
SELECT student_id, registration_number, user_id
FROM students;
```

### Primary keys and foreign keys

`students.student_id` identifies one student. `grades.student_id` is a foreign key that says which student received a grade.

```sql
SELECT s.registration_number, g.assessment_title, g.percentage
FROM students AS s
JOIN grades AS g ON g.student_id = s.student_id
WHERE s.student_id = ?;
```

The `JOIN` combines related rows. One student can have many grades, attendance records, and notifications. One module can have many grades and attendance records.

### Insert, update, and delete

```sql
INSERT INTO notifications (user_id, type, title, message)
VALUES (?, 'grade', ?, ?);

UPDATE notifications
SET is_read = 1
WHERE notification_id = ? AND user_id = ?;

DELETE FROM notifications
WHERE notification_id = ? AND user_id = ?;
```

The user ID condition is an authorization check. Without it, a logged-in user might alter another user's notification by guessing its ID.

### PDO CRUD example

```php
$stmt = $pdo->prepare(
    'INSERT INTO notifications (user_id, type, title, message)
     VALUES (?, ?, ?, ?)'
);
$stmt->execute([$userId, $type, $title, $message]);
$newId = (int)$pdo->lastInsertId();
```

The values are passed separately from the SQL command. Never build SQL by concatenating request values.

### Transactions

A transaction groups operations that must succeed together. For example, recording attendance and creating its notification should not leave only half the work completed.

```php
try {
    $pdo->beginTransaction();

    $attendanceStmt->execute($attendanceValues);
    $notificationStmt->execute($notificationValues);

    $pdo->commit();
} catch (Throwable $error) {
    $pdo->rollBack();
    throw $error;
}
```

If an operation fails, `rollBack()` returns the database to its previous state.

### Indexes, constraints, and normalization

An index helps MySQL find rows quickly, especially for columns used in `WHERE`, `JOIN`, or `ORDER BY`. A unique constraint prevents duplicates such as two accounts using the same email address. Constraints protect data even when a bug bypasses the interface.

Keep one fact in one appropriate table. Store a student's name in `users` or `students`, not repeated in every grade row. Store the student ID in `grades` and use a `JOIN` when the name is needed. This reduces inconsistent duplicate data.

## 29. Database Design Questions

Before creating a table, ask:

1. What real-world thing does one row represent?
2. What uniquely identifies that thing?
3. Which values are required and which can be `NULL`?
4. Which other table does this row belong to?
5. Can the value be duplicated, or should it be unique?
6. Which queries will be common enough to need an index?
7. Should two related writes be in one transaction?

For a grade, one row represents one assessment result for one student in one module. The score and total marks are required, while a letter grade may be calculated later. That reasoning leads to the existing `grades` columns and its generated `percentage` value.

## 30. Debugging Checklist

When a feature does not work, trace one value through the complete path:

1. **Input:** Did the form or component receive the value?
2. **Validation:** Was it rejected, converted, or defaulted?
3. **Request:** Did the HTTP request use the correct URL, method, headers, and body?
4. **Authentication:** Is the session or JWT present and valid?
5. **PHP:** Did the endpoint choose the expected action and return an error?
6. **SQL:** Did the prepared query use the correct parameters and relationships?
7. **Response:** Does the JSON shape match the TypeScript type?
8. **State:** Did the screen call the correct setter?
9. **Rendering:** Is the condition hiding the result or is the list empty?

Useful temporary checks include:

```php
error_log('Loaded user ID: ' . $userId);
```

```ts
console.log('Notifications response:', result);
```

Remove sensitive values such as passwords and JWTs from logs. A successful database query does not automatically mean the screen will update; every step in the chain must pass the expected data forward.

## 31. Quick Comparison Table

| Task | Web with PHP | Mobile app with React Native |
|---|---|---|
| Display text | `echo htmlspecialchars($name)` | `<Text>{name}</Text>` |
| Repeat records | `foreach ($rows as $row)` | `rows.map((row) => ...)` |
| Keep changing value | PHP variable or session | `useState()` |
| Choose content | `if/else` in PHP | `if`, ternary, or `&&` in TSX |
| Submit data | HTML form `POST` | `fetch()` or Axios request |
| Protect page | PHP session and authorization | API token plus server authorization |
| Store durable data | PDO and MySQL | Calls the API; never direct MySQL access |
| Show failure | Validation message in HTML | Error state in the component |

The important boundary is the API. Both clients may have different screens and code, but they should receive the same authorized data and follow the same validation and security rules.
