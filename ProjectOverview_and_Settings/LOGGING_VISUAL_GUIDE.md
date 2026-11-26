# 🎯 Activity Logging System - Visual Overview

## Architecture Diagram

```
┌─────────────────────────────────────────────────────────────────┐
│                     STUDENT PROGRESS TRACKER                     │
│                   Activity Logging & Audit System                │
└─────────────────────────────────────────────────────────────────┘

                        ┌─────────────────┐
                        │   USER ACTION   │
                        │  (Login, Grade, │
                        │  Attendance,    │
                        │   Approval)     │
                        └────────┬────────┘
                                 │
                    ┌────────────┼────────────┐
                    │            │            │
            ┌───────▼────┐  ┌────▼────┐  ┌──▼──────┐
            │   Mobile   │  │   Web   │  │   API   │
            │   (Expo)   │  │  (PHP)  │  │ (REST)  │
            └───────┬────┘  └────┬────┘  └──┬──────┘
                    │            │           │
                    └────────────┼───────────┘
                                 │
                    ┌────────────▼────────────┐
                    │   api/apis.php          │
                    │   (Main API Router)     │
                    └────────────┬────────────┘
                                 │
                                 │ Calls
                                 ▼
                    ┌────────────────────────┐
                    │  config/logging.php    │
                    │  (Logging Functions)   │
                    └────────────┬───────────┘
                                 │
                    ┌────────────┼────────────┐
                    │            │            │
         ┌──────────▼──────┐ ┌──▼─────────┐ ┌─▼────────────┐
         │ logActivity()   │ │ logGrade   │ │ logAttendance│
         │ logUserSession()│ │ Change()   │ │ Change()     │
         │ logDeletion()   │ │            │ │              │
         │ logSetting      │ │            │ │              │
         │ Change()        │ │            │ │              │
         └──────────┬──────┘ └──┬────────┘ └─┬────────────┘
                    │           │            │
                    └───────────┼────────────┘
                                │
                    ┌───────────▼────────────┐
                    │   MySQL Database       │
                    │   ┌─────────────────┐  │
                    │   │ activity_logs   │  │
                    │   │ grade_history   │  │
                    │   │ attendance_      │  │
                    │   │ history         │  │
                    │   │ user_sessions   │  │
                    │   │ deletion_logs   │  │
                    │   │ settings_change │  │
                    │   └─────────────────┘  │
                    └───────────┬────────────┘
                                │
                    ┌───────────▼────────────┐
                    │ api/activity_logs.php  │
                    │ (Query/Export Logs)    │
                    └───────────┬────────────┘
                                │
                    ┌───────────┴─────────────┐
                    │                         │
         ┌──────────▼──────────┐  ┌──────────▼──────────┐
         │   Mobile App        │  │   Admin Dashboard   │
         │   ActivityLogsScreen│  │   (Web Interface)   │
         │                     │  │                     │
         │ - Search            │  │ - View Logs         │
         │ - Filter by Status  │  │ - Export CSV        │
         │ - View Details      │  │ - Generate Reports  │
         │ - Refresh           │  │ - Analytics         │
         └─────────────────────┘  └─────────────────────┘
```

## Data Flow Diagram

```
┌─────────────────┐
│  STUDENT        │
│  (Mobile App)   │
└────────┬────────┘
         │
         │ POST /api/apis.php?action=grades&sub=mark_attendance
         │ + Student ID, Module ID, Status
         │
         ▼
┌──────────────────────────────────┐
│ API ENDPOINT (grades - POST)     │
│ - Validate input                 │
│ - Check permissions              │
│ - Update database                │
│ - Get old/new values             │
└────────┬─────────────────────────┘
         │
         │ Calls
         ▼
┌──────────────────────────────────────────────┐
│ logActivity() Function                       │
│                                              │
│ Parameters:                                  │
│  - $userId: 3                                │
│  - $action: "create"                         │
│  - $entityType: "grade"                      │
│  - $entityId: 123                            │
│  - options:                                  │
│    - resource_name: "Grade - Math Final"    │
│    - old_values: null                        │
│    - new_values: {score: 85, grade: "B"}    │
│    - status: "success"                       │
│    - ip_address: "192.168.1.5"              │
│    - user_agent: "Mobile Safari"            │
│    - api_endpoint: "grades"                  │
│    - created_at: NOW()                       │
└────────┬──────────────────────────────────────┘
         │
         │ Inserts into
         ▼
┌──────────────────────────────────┐
│ activity_logs TABLE              │
│                                  │
│ [123] {                          │
│  log_id: 12345                   │
│  user_id: 3                      │
│  actor_role: "student"           │
│  actor_name: "Margret Nakato"   │
│  action: "create"                │
│  entity_type: "grade"            │
│  entity_id: 123                  │
│  resource_name: "Grade-Math"     │
│  new_values: {...}               │
│  ip_address: "192.168.1.5"       │
│  status_code: 200                │
│  status: "success"               │
│  created_at: "2026-10-02 10:30:15"
│ }                                │
└────────┬──────────────────────────┘
         │
         ▼
┌──────────────────────────────────┐
│ API Query Endpoint               │
│ GET ?action=entity-logs          │
│ &entity_type=grade&entity_id=123 │
└────────┬──────────────────────────┘
         │
         ▼
┌──────────────────────────────────┐
│ Response to Client               │
│                                  │
│ {                                │
│  "success": true,                │
│  "data": {                        │
│   "entity_type": "grade",        │
│   "entity_id": 123,              │
│   "logs": [                       │
│     {                             │
│      "log_id": 12345,             │
│      "actor_name": "Margret",     │
│      "action": "create",          │
│      "status": "success",         │
│      "created_at": "2026-10-02..." │
│     }                             │
│   ]                               │
│  }                                │
│ }                                │
└──────────────────────────────────┘
```

## Database Schema Relationship

```
┌─────────────────────────┐
│      users TABLE        │
│ ───────────────────────│
│ user_id (PK)           │
│ full_name              │
│ email                  │
│ role                   │
│ ...                    │
└───────┬─────────────────┘
        │
        │ FK: user_id
        │
    ┌───┴──────────────────────────────┐
    │                                  │
    ▼                                  ▼
┌─────────────────────────┐  ┌──────────────────────────┐
│  activity_logs TABLE    │  │ user_session_logs TABLE  │
│ ───────────────────────│  │ ────────────────────────│
│ log_id (PK)            │  │ session_id (PK)         │
│ user_id (FK)           │  │ user_id (FK)            │
│ action                 │  │ action (login/logout)   │
│ entity_type            │  │ login_time              │
│ entity_id              │  │ logout_time             │
│ old_values (JSON)      │  │ ip_address              │
│ new_values (JSON)      │  │ browser_info            │
│ ip_address             │  │ session_duration        │
│ status                 │  │ status                  │
│ created_at             │  │ created_at              │
└──────┬──────────────────┘  └──────────────────────────┘
       │
       ├──────────────────┐
       │                  │
       ▼                  ▼
┌─────────────────────────────────┐  ┌──────────────────────────────┐
│ grade_change_history TABLE      │  │ attendance_change_history T. │
│ ─────────────────────────────── │  │ ────────────────────────────│
│ change_id (PK)                  │  │ change_id (PK)              │
│ grade_id (FK)                   │  │ attendance_id (FK)          │
│ student_id (FK)                 │  │ student_id (FK)             │
│ changed_by (FK → users)         │  │ changed_by (FK → users)     │
│ old_score                       │  │ old_status                  │
│ new_score                       │  │ new_status                  │
│ old_letter_grade                │  │ old_check_in_time           │
│ new_letter_grade                │  │ new_check_in_time           │
│ reason                          │  │ reason                      │
│ changed_at                      │  │ changed_at                  │
└─────────────────────────────────┘  └──────────────────────────────┘
       │                                   │
       └──────────────────┬────────────────┘
                          │
                    ┌─────▼────────────┐
                    │  grades TABLE    │
                    │ (affected data)  │
                    └──────────────────┘
```

## Activity Types & Status

```
┌──────────────────────────────────────────┐
│          ACTIVITY TYPES                  │
├──────────────────────────────────────────┤
│                                          │
│  ACTION         │  DESCRIPTION           │
│  ────────────── │ ──────────────────────│
│  create         │  New record created    │
│  update         │  Record modified       │
│  delete         │  Record deleted        │
│  view           │  Record accessed       │
│  login          │  User logged in        │
│  logout         │  User logged out       │
│  approve        │  Request approved      │
│  reject         │  Request rejected      │
│  suspend        │  User suspended        │
│  reactivate     │  User reactivated      │
│                 │                        │
└──────────────────────────────────────────┘

┌──────────────────────────────────────────┐
│          ENTITY TYPES                    │
├──────────────────────────────────────────┤
│                                          │
│  ENTITY         │  TRACKS               │
│  ────────────── │ ─────────────────────│
│  student        │  Student records       │
│  grade          │  Grade entries         │
│  attendance     │  Attendance marks      │
│  assignment     │  Assignment records    │
│  class          │  Class management      │
│  user           │  User accounts         │
│  settings       │  System settings       │
│  approval       │  Approval workflows    │
│  report         │  Generated reports     │
│                 │                        │
└──────────────────────────────────────────┘

┌──────────────────────────────────────────┐
│          STATUS TYPES                    │
├──────────────────────────────────────────┤
│                                          │
│  STATUS     │  MEANING                  │
│  ────────── │ ───────────────────────  │
│  success    │  Action completed OK     │
│  failure    │  Action failed/error     │
│  warning    │  Action with warnings    │
│                                          │
└──────────────────────────────────────────┘
```

## API Endpoint Usage Pattern

```
┌──────────────────────────────────────────────────┐
│  GETTING ACTIVITY LOGS                          │
└──────────────────────────────────────────────────┘

API ENDPOINT:
  GET /api/activity_logs.php?action=all-logs

PARAMETERS:
  ?action=all-logs           # Get all logs
  &action_filter=update      # Filter by action
  &entity_type=grade         # Filter by entity
  &user_id=3                 # Filter by user
  &start_date=2026-09-25     # Date range start
  &end_date=2026-10-02       # Date range end
  &status=success            # Filter by status
  &limit=100                 # Records per page
  &offset=0                  # Pagination offset

AUTHORIZATION:
  Header: Authorization: Bearer {JWT_TOKEN}
  Required Role: admin

RESPONSE:
  ✓ 200 OK with logs array
  ✗ 401 Unauthorized - Invalid token
  ✗ 403 Forbidden - Not admin
  ✗ 500 Error - Server error
```

## Integration Points

```
┌──────────────────────────────────┐
│  WHEN TO LOG ACTIVITIES           │
└──────────────────────────────────┘

1. USER AUTHENTICATION
   ✓ Login (success/failure)
   ✓ Logout
   ✓ Password reset request
   ✓ Password change
   → Use: logUserSession()

2. DATA MODIFICATIONS
   ✓ Grade entry/update/delete
   ✓ Attendance marking changes
   ✓ Assignment submission
   → Use: logActivity()
           logGradeChange()
           logAttendanceChange()

3. ADMINISTRATIVE ACTIONS
   ✓ User approval/rejection
   ✓ Student enrollment
   ✓ Settings changes
   → Use: logActivity()
           logApprovalAction()
           logSettingChange()

4. DATA DELETION
   ✓ Delete grade
   ✓ Delete attendance record
   ✓ Delete user
   → Use: logDeletion()

5. SECURITY EVENTS
   ✓ Failed login attempts
   ✓ Unauthorized access attempts
   ✓ Permission denied events
   → Use: logActivity() with status='failure'
```

---

## Summary Table

| Component | File | Purpose |
|-----------|------|---------|
| **Database** | `migrations/create_activity_logs.sql` | 6 logging tables with indexes |
| **Functions** | `config/logging.php` | 14 logging functions + 6 query functions |
| **API** | `api/activity_logs.php` | 9 RESTful endpoints for accessing logs |
| **Mobile UI** | `mobile/src/screens/admin/ActivityLogsScreen.tsx` | Admin activity log viewer |
| **Docs** | `ACTIVITY_LOGGING_GUIDE.md` | Full 15KB documentation |
| **Quick Ref** | `LOGGING_QUICKSTART.md` | 5-minute quick start |

---

**Ready to deploy and start tracking activities!** 🚀
