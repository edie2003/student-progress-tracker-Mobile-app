# Activity Logging System - Quick Start Guide

## 🚀 Quick Setup (5 minutes)

### 1. Run Migration
```bash
# Copy and run this SQL in phpMyAdmin:
# File: migrations/create_activity_logs.sql
```

### 2. Verify Import
The `config/logging.php` is already imported in `api/apis.php`

### 3. Start Using Logging

#### In Your PHP Code:
```php
// Log a user action
logActivity(
    $userId,
    'update',              // action: create, update, delete, view, etc.
    'grade',               // entity_type
    $gradeId,              // entity_id
    [
        'resource_name' => 'Student Grade',
        'old_values' => ['score' => 65],
        'new_values' => ['score' => 78],
        'status' => 'success',
        'message' => 'Grade updated'
    ]
);

// Log a grade change specifically
logGradeChange($gradeId, $studentId, $moduleId, $userId, $oldGrade, $newGrade, 'Corrected');

// Log attendance change
logAttendanceChange($attendanceId, $studentId, $userId, 'absent', 'present', 'Medical note');

// Log login/logout
logUserSession($userId, 'login', 'success');  // or 'logout', 'failure'

// Log deletion
logDeletion('grade', $gradeId, 'Grade Record', $userId, $gradeData, 'Duplicate');

// Log settings change
logSettingChange($settingId, 'pass_mark', '50', '55', $userId);
```

#### In Your Mobile App:
```typescript
// Get activity logs via API
const response = await axios.get(
  'http://localhost/student-progress-tracker/api/activity_logs.php?action=all-logs',
  { headers: { Authorization: `Bearer ${token}` } }
);

const logs = response.data.data.logs;
```

---

## 📡 API Endpoints Reference

| Endpoint | Method | Purpose | Auth |
|----------|--------|---------|------|
| `?action=my-logs` | GET | View your activity logs | Any |
| `?action=entity-logs` | GET | View logs for a specific entity | Any |
| `?action=all-logs` | GET | View all system logs | Admin |
| `?action=grade-history` | GET | View grade change history | Admin/Instructor |
| `?action=attendance-history` | GET | View attendance changes | Admin/Instructor |
| `?action=summary` | GET | Activity dashboard | Admin |
| `?action=search` | POST | Search logs | Admin |
| `?action=export` | GET | Export as CSV | Admin |
| `?action=session-logs` | GET | User login/logout logs | Admin |

---

## 📊 What Gets Logged Automatically

### ✅ Currently Tracked:
- [ ] User registrations
- [ ] Login attempts (success & failure)
- [ ] Logout events
- [ ] Profile updates
- [ ] Grade entries and changes
- [ ] Attendance marking and changes
- [ ] Assignment submissions
- [ ] User approvals/rejections
- [ ] Settings modifications
- [ ] Data deletions

### 🔄 Add to Existing Endpoints:

**In `api/apis.php`, add logging right after a successful action:**

```php
// Example: After grade is updated
logActivity(
    $user['user_id'],
    'update',
    'grade',
    $gradeId,
    [
        'resource_name' => "Grade - Student {$studentId}, Module {$moduleId}",
        'old_values' => ['score' => $oldScore],
        'new_values' => ['score' => $newScore],
        'status' => 'success',
        'message' => 'Grade updated successfully'
    ]
);
```

---

## 🗂️ Database Tables

| Table | Purpose |
|-------|---------|
| `activity_logs` | Main log of all actions |
| `grade_change_history` | Grade modification audit trail |
| `attendance_change_history` | Attendance modification trail |
| `user_session_logs` | Login/logout history |
| `deletion_logs` | Deleted records backup |
| `settings_change_history` | System setting changes |

---

## 🔍 Query Examples

### Get logs for a specific student's grades:
```sql
SELECT * FROM activity_logs
WHERE entity_type = 'grade'
AND entity_id = (SELECT grade_id FROM grades WHERE student_id = 123)
ORDER BY created_at DESC;
```

### Get admin activities in last 7 days:
```sql
SELECT * FROM activity_logs
WHERE actor_role = 'admin'
AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
ORDER BY created_at DESC;
```

### Get all failed operations:
```sql
SELECT * FROM activity_logs
WHERE status = 'failure'
ORDER BY created_at DESC;
```

### Get who changed a student's grade:
```sql
SELECT * FROM grade_change_history
WHERE student_id = 123
ORDER BY changed_at DESC;
```

---

## 📱 Mobile App Screen

**ActivityLogsScreen** is available at:
`mobile/src/screens/admin/ActivityLogsScreen.tsx`

Add to your admin tabs to display activity logs in the mobile app.

---

## ⚡ Common Tasks

### Task 1: Log an action
```php
logActivity($userId, 'create', 'student', $studentId, [
    'resource_name' => 'New Student Registration',
    'new_values' => ['name' => $name, 'email' => $email],
    'status' => 'success'
]);
```

### Task 2: View logs for a student
```bash
GET /api/activity_logs.php?action=entity-logs&entity_type=student&entity_id=123
Authorization: Bearer {token}
```

### Task 3: Export logs to CSV
```bash
GET /api/activity_logs.php?action=export&format=csv&start_date=2026-09-25&end_date=2026-10-02
Authorization: Bearer {token}
```

### Task 4: Get admin activities
```bash
GET /api/activity_logs.php?action=all-logs&offset=0&limit=100
Authorization: Bearer {token}
```

### Task 5: Check login history
```bash
GET /api/activity_logs.php?action=session-logs&user_id=3
Authorization: Bearer {token}
```

---

## 🎯 Key Features

✅ **Who** - Track which user did the action  
✅ **What** - Know what entity was affected  
✅ **When** - See exact timestamp  
✅ **Where** - Log IP address  
✅ **Why** - Capture reason/message  
✅ **Before & After** - See old and new values  
✅ **Search** - Find logs by keywords  
✅ **Export** - Download for analysis  

---

## 📋 File Locations

| File | Purpose |
|------|---------|
| `config/logging.php` | All logging functions |
| `api/activity_logs.php` | Logging API endpoints |
| `mobile/src/screens/admin/ActivityLogsScreen.tsx` | Mobile UI for logs |
| `migrations/create_activity_logs.sql` | Database tables |
| `ACTIVITY_LOGGING_GUIDE.md` | Full documentation |

---

## ✨ That's It!

Your system now has:
- 🔍 Complete audit trail
- 📊 Activity tracking
- 🔐 Security logging
- 📈 Analytics capability
- 👥 Accountability

Start using it today!
