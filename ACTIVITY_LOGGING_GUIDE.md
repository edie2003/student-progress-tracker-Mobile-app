# Activity Logging & Audit Trail System

## Overview

The Student Progress Tracker now includes a comprehensive **Activity Logging & Audit Trail System** that tracks all user actions, data changes, and system events. This ensures complete accountability, security compliance, and the ability to trace who did what, when, and why.

---

## 🎯 Key Features

### 1. **Comprehensive Activity Tracking**
- Logs all API requests and responses
- Tracks user login/logout sessions
- Records all CRUD operations (Create, Read, Update, Delete)
- Monitors who changed what data

### 2. **Change History**
- **Grade Changes** - Track all grade modifications with old and new values
- **Attendance Changes** - Record attendance status changes and reasons
- **Settings Changes** - Monitor system configuration updates

### 3. **Security & Compliance**
- IP address tracking for all activities
- User Agent logging for device/browser information
- Rate limiting audit trail
- Failed login attempt logging
- Data deletion backup and recovery tracking

### 4. **Advanced Features**
- Full-text search across activity logs
- Export to CSV for external analysis
- Date range filtering
- Role-based activity filtering
- Real-time activity dashboard for admins

---

## 📊 Database Tables

### 1. `activity_logs` - Main Activity Log
Stores all system activities with comprehensive details:

```sql
Fields:
- log_id: Unique log identifier
- user_id: Who performed the action
- actor_role: Role of the user (admin, instructor, student, parent)
- actor_name: Full name of the user
- action: What was done (create, update, delete, view, login, approve, etc.)
- entity_type: What was affected (student, grade, attendance, etc.)
- entity_id: ID of the affected entity
- resource_name: Human-readable name of the resource
- resource_details: JSON details of the resource
- old_values: Previous values (for updates)
- new_values: New values (for updates)
- ip_address: IP address of the user
- user_agent: Browser/device information
- http_method: GET, POST, PUT, DELETE
- api_endpoint: Which API endpoint was called
- status_code: HTTP response code
- status: success, failure, warning
- message: Success or error message
- created_at: When the action occurred
```

### 2. `grade_change_history` - Grade Modifications
Tracks all changes to student grades:

```sql
Fields:
- change_id: Unique change identifier
- grade_id: Which grade was changed
- student_id: Student affected
- module_id: Module/subject
- changed_by: Who made the change
- old_score: Previous score
- new_score: New score
- old_letter_grade: Previous letter grade (A, B, C, etc.)
- new_letter_grade: New letter grade
- old_published: Was it published before?
- new_published: Is it published now?
- reason: Why the change was made
- changed_at: When the change occurred
```

### 3. `attendance_change_history` - Attendance Modifications
Tracks all changes to attendance records:

```sql
Fields:
- change_id: Unique change identifier
- attendance_id: Which attendance record was changed
- student_id: Student affected
- changed_by: Who made the change
- old_status: Previous status (present, absent, late, excused)
- new_status: New status
- old_check_in_time: Previous check-in time
- new_check_in_time: New check-in time
- old_check_out_time: Previous check-out time
- new_check_out_time: New check-out time
- reason: Why the change was made
- changed_at: When the change occurred
```

### 4. `user_session_logs` - User Sessions
Tracks login/logout and session activities:

```sql
Fields:
- session_id: Unique session identifier
- user_id: Which user
- action: login, logout, failed_login, password_reset
- ip_address: Where they logged in from
- device_info: Device information
- browser_info: Browser information
- login_time: When they logged in
- logout_time: When they logged out
- session_duration_minutes: How long the session lasted
- status: success or failure
- reason: Reason for failure/logout
```

### 5. `deletion_logs` - Deletions with Backup
Tracks all deletions and backs up deleted data:

```sql
Fields:
- deletion_id: Unique deletion identifier
- entity_type: What was deleted (student, grade, etc.)
- entity_id: ID of deleted entity
- entity_name: Name of deleted entity
- deleted_by: Who deleted it
- deleted_at: When it was deleted
- deletion_reason: Why it was deleted
- deleted_data: JSON backup of the deleted record
- is_recoverable: Can it be restored?
```

### 6. `settings_change_history` - System Settings
Tracks all changes to system configuration:

```sql
Fields:
- change_id: Unique change identifier
- setting_id: Which setting was changed
- setting_key: Setting name
- old_value: Previous value
- new_value: New value
- changed_by: Who made the change
- changed_at: When the change occurred
```

---

## 🔧 How to Use

### Step 1: Run the Migration

Execute the migration to create all logging tables:

```bash
# In phpMyAdmin, run:
# Copy contents of migrations/create_activity_logs.sql and execute

# OR via MySQL CLI:
mysql -u root -p student_progress_tracker < migrations/create_activity_logs.sql
```

### Step 2: Import Logging Functions

The logging functions are already imported in `api/apis.php`:

```php
require_once '../config/logging.php';
```

### Step 3: Log Activities Throughout Your Code

#### Log a General Activity
```php
logActivity(
    userId: $userId,
    action: 'update',
    entityType: 'grade',
    entityId: $gradeId,
    options: [
        'resource_name' => 'Database Module - Student Grade',
        'old_values' => ['score' => 65, 'letter_grade' => 'D'],
        'new_values' => ['score' => 78, 'letter_grade' => 'B'],
        'message' => 'Grade updated successfully',
        'status_code' => 200,
        'status' => 'success'
    ]
);
```

#### Log a Grade Change
```php
logGradeChange(
    gradeId: $gradeId,
    studentId: $studentId,
    moduleId: $moduleId,
    changedBy: $currentUserId,
    oldGrade: ['score' => 65, 'letter_grade' => 'D'],
    newGrade: ['score' => 78, 'letter_grade' => 'B'],
    reason: 'Corrected calculation error'
);
```

#### Log an Attendance Change
```php
logAttendanceChange(
    attendanceId: $attendanceId,
    studentId: $studentId,
    changedBy: $currentUserId,
    oldStatus: 'absent',
    newStatus: 'present',
    reason: 'Student provided medical note'
);
```

#### Log User Session
```php
// On login
logUserSession($userId, 'login', 'success');

// On login failure
logUserSession($userId, 'login', 'failure', 'Invalid credentials');

// On logout
logUserSession($userId, 'logout', 'success', 'User logged out');
```

#### Log a Deletion
```php
logDeletion(
    entityType: 'grade',
    entityId: $gradeId,
    entityName: 'Grade for Student: Margret (Module: Database)',
    deletedBy: $adminId,
    deletedData: $gradeRecord,
    reason: 'Duplicate entry removed'
);
```

---

## 🔍 API Endpoints for Accessing Logs

### 1. Get My Activity Logs
```bash
GET /api/activity_logs.php?action=my-logs&limit=50&offset=0
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": {
    "logs": [...],
    "count": 50,
    "limit": 50,
    "offset": 0
  }
}
```

### 2. Get Entity Activity Logs
```bash
GET /api/activity_logs.php?action=entity-logs&entity_type=grade&entity_id=123&limit=50
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": {
    "entity_type": "grade",
    "entity_id": 123,
    "logs": [...],
    "count": 50
  }
}
```

### 3. Get All Activity Logs (Admin Only)
```bash
GET /api/activity_logs.php?action=all-logs&limit=100&offset=0
Authorization: Bearer {token}

Query Parameters:
- action_filter: Filter by action (create, update, delete, etc.)
- entity_type: Filter by entity type
- user_id: Filter by user
- start_date: Filter from date (YYYY-MM-DD)
- end_date: Filter to date (YYYY-MM-DD)
- status: Filter by status (success, failure)

Response:
{
  "success": true,
  "data": {
    "logs": [...],
    "count": 100,
    "filters": {...},
    "limit": 100,
    "offset": 0
  }
}
```

### 4. Get Grade Change History
```bash
GET /api/activity_logs.php?action=grade-history&grade_id=123
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": {
    "grade_id": 123,
    "history": [
      {
        "change_id": 1,
        "grade_id": 123,
        "old_score": 65,
        "new_score": 78,
        "old_letter_grade": "D",
        "new_letter_grade": "B",
        "changed_by_name": "Admin User",
        "reason": "Corrected calculation",
        "changed_at": "2026-10-02 09:30:00"
      }
    ],
    "count": 1
  }
}
```

### 5. Get Attendance Change History
```bash
GET /api/activity_logs.php?action=attendance-history&attendance_id=456
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": {
    "attendance_id": 456,
    "history": [
      {
        "change_id": 1,
        "attendance_id": 456,
        "old_status": "absent",
        "new_status": "present",
        "changed_by_name": "Admin User",
        "reason": "Medical note provided",
        "changed_at": "2026-10-02 09:30:00"
      }
    ],
    "count": 1
  }
}
```

### 6. Get Activity Summary/Dashboard (Admin)
```bash
GET /api/activity_logs.php?action=summary&start_date=2026-09-25&end_date=2026-10-02
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": {
    "date_range": {"start": "2026-09-25", "end": "2026-10-02"},
    "activity_report": [...],
    "top_actions": [
      {"action": "login", "count": 245},
      {"action": "view", "count": 189}
    ],
    "top_users": [
      {"user_id": 1, "actor_name": "Admin User", "count": 125}
    ],
    "status_breakdown": [
      {"status": "success", "count": 1240},
      {"status": "failure", "count": 8}
    ]
  }
}
```

### 7. Search Activity Logs (Admin)
```bash
POST /api/activity_logs.php?action=search
Authorization: Bearer {token}

Body:
{
  "query": "grade",
  "limit": 50,
  "offset": 0
}

Response:
{
  "success": true,
  "data": {
    "query": "grade",
    "logs": [...],
    "count": 50
  }
}
```

### 8. Export Activity Logs (Admin)
```bash
GET /api/activity_logs.php?action=export&start_date=2026-09-25&end_date=2026-10-02&format=csv
Authorization: Bearer {token}

# Returns CSV file for download
# or JSON if format=json
```

### 9. Get User Session Logs (Admin)
```bash
GET /api/activity_logs.php?action=session-logs&user_id=3&limit=100
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": {
    "logs": [
      {
        "session_id": 1,
        "user_id": 3,
        "action": "login",
        "ip_address": "192.168.1.1",
        "browser_info": "Chrome 90",
        "login_time": "2026-10-02 09:00:00",
        "logout_time": "2026-10-02 17:30:00",
        "session_duration_minutes": 510,
        "status": "success"
      }
    ],
    "count": 1
  }
}
```

---

## 📱 Mobile App Integration

The mobile app includes an **ActivityLogsScreen** for administrators to view system logs:

### Features:
- 🔍 Real-time search across logs
- 🔢 Filter by status (success/failure)
- 📊 View detailed log information
- 🔄 Pull-to-refresh functionality
- 📈 Visual indicators for different actions

### Location:
`mobile/src/screens/admin/ActivityLogsScreen.tsx`

### Usage:
Add to Admin Tabs navigation:

```typescript
// In AdminTabs.tsx
import { ActivityLogsScreen } from '../screens/admin/ActivityLogsScreen';

// Add to Tab.Screen
<Tab.Screen 
  name="Logs" 
  component={ActivityLogsScreen}
  options={{
    tabBarIcon: ({ color, size }) => (
      <Icon name="list-outline" size={size} color={color} />
    ),
  }}
/>
```

---

## 📝 Example: Adding Logging to an API Endpoint

Here's how to add logging to an existing endpoint:

```php
// Example: Grade update endpoint
if ($action === 'grades' && $method === 'PUT' && $subAction === 'update') {
    $user = requireAuth(['admin', 'instructor']);
    
    // Get existing grade for comparison
    $oldGradeStmt = $pdo->prepare("SELECT * FROM grades WHERE grade_id = ?");
    $oldGradeStmt->execute([$id]);
    $oldGrade = $oldGradeStmt->fetch();
    
    // Validate and update grade
    $errors = validateGradeEntry($input);
    if (!empty($errors)) {
        sendResponse(false, null, implode(', ', $errors), 400);
    }
    
    // Update the grade
    $stmt = $pdo->prepare("UPDATE grades SET score = ?, ... WHERE grade_id = ?");
    $stmt->execute([...]);
    
    // Get updated grade
    $newGradeStmt = $pdo->prepare("SELECT * FROM grades WHERE grade_id = ?");
    $newGradeStmt->execute([$id]);
    $newGrade = $newGradeStmt->fetch();
    
    // Log the activity
    logActivity(
        $user['user_id'],
        'update',
        'grade',
        $id,
        [
            'resource_name' => "Grade for Student ID: {$newGrade['student_id']} - Module: {$newGrade['module_id']}",
            'old_values' => [
                'score' => $oldGrade['score'],
                'letter_grade' => $oldGrade['letter_grade'],
                'is_published' => $oldGrade['is_published']
            ],
            'new_values' => [
                'score' => $newGrade['score'],
                'letter_grade' => $newGrade['letter_grade'],
                'is_published' => $newGrade['is_published']
            ],
            'status_code' => 200,
            'status' => 'success'
        ]
    );
    
    // Log grade change specifically
    logGradeChange(
        $id,
        $newGrade['student_id'],
        $newGrade['module_id'],
        $user['user_id'],
        $oldGrade,
        $newGrade,
        $input['change_reason'] ?? 'Grade updated'
    );
    
    sendResponse(true, $newGrade, 'Grade updated successfully');
}
```

---

## 🔐 Security Considerations

1. **Access Control** - Only admins can view all logs; users see their own
2. **Data Retention** - Keep logs for at least 1 year (configurable)
3. **IP Logging** - All activities tracked by IP address
4. **Encryption** - Store sensitive data encrypted in production
5. **Audit** - Regular audit of admin activities

---

## 📊 Reports & Analytics

### Generate Activity Report
```php
$report = generateActivityReport('2026-09-25', '2026-10-02');
```

### Export to CSV
```bash
curl -X GET "http://localhost/student-progress-tracker/api/activity_logs.php?action=export&format=csv" \
  -H "Authorization: Bearer {token}"
```

---

## ✅ Implementation Checklist

- [ ] Run migration: `create_activity_logs.sql`
- [ ] Ensure `config/logging.php` is imported in `api/apis.php`
- [ ] Add logging calls to key API endpoints
- [ ] Test logging by viewing `activity_logs.php` endpoints
- [ ] Add ActivityLogsScreen to Admin navigation
- [ ] Configure log retention policy
- [ ] Set up scheduled backup of logs
- [ ] Document any custom logging needs

---

## 🚀 Next Steps

1. Run the database migration
2. Add logging to all critical endpoints
3. Monitor and maintain logs regularly
4. Set up automated reports
5. Implement log archival after retention period

---

## 📞 Support

For issues or questions about the activity logging system, refer to this documentation or contact the system administrator.
