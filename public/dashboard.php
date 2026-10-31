<?php
// public/dashboard.php - DYNAMIC STUDENT/INSTRUCTOR DASHBOARD


session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$userName = $_SESSION['full_name'] ?? 'User';
$userRole = $_SESSION['role'] ?? 'student';

// Redirect admins to admin dashboard
if ($userRole === 'admin') {
    header('Location: admin.php');
    exit();
}

// Redirect parents to parent dashboard
if ($userRole === 'parent') {
    header('Location: parent-dashboard.php');
    exit();
}
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<div class="container-fluid py-4 fade-in">
    <!-- Welcome Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="fas fa-home text-primary me-2"></i>
                <?php echo $userRole === 'instructor' ? 'Instructor Dashboard' : 'Student Dashboard'; ?>
            </h2>
            <p class="text-muted mb-0">
                Welcome back, <?php echo htmlspecialchars($userName); ?>! 
                <span id="greetingTime"></span>
            </p>
        </div>
        <div class="d-flex gap-2">
            <?php if ($userRole === 'student'): ?>
                <a href="attendance.php" class="btn btn-primary">
                    <i class="fas fa-qrcode me-2"></i> Check In
                </a>
                <a href="grades.php" class="btn btn-outline-primary">
                    <i class="fas fa-book me-2"></i> View Grades
                </a>
            <?php else: ?>
                <a href="assignments.php" class="btn btn-primary">
                    <i class="fas fa-tasks me-2"></i> Assignments
                </a>
                <a href="grades.php" class="btn btn-outline-primary">
                    <i class="fas fa-edit me-2"></i> Enter Grades
                </a>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Student Info Banner (Student only) -->
    <?php if ($userRole === 'student'): ?>
    <div class="row mb-4" id="studentInfoBanner">
        <div class="col-12">
            <div class="card shadow-sm" style="background: linear-gradient(135deg, #6C63FF 0%, #7C3AED 100%); color: white;">
                <div class="card-body d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div style="width: 60px; height: 60px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 700; backdrop-filter: blur(10px);">
                            <span id="studentInitial">S</span>
                        </div>
                        <div>
                            <h5 class="mb-1" id="studentName">Loading...</h5>
                            <p class="mb-0 opacity-75 small">
                                <span id="studentReg">-</span> • 
                                <span id="studentCourse">-</span> • 
                                <span id="studentClass">-</span>
                            </p>
                        </div>
                    </div>
                    <div class="d-flex gap-3">
                        <div class="text-center">
                            <div class="small opacity-75">Enrolled</div>
                            <div class="fw-bold" id="enrollmentDate">-</div>
                        </div>
                        <div class="text-center">
                            <div class="small opacity-75">Status</div>
                            <div class="fw-bold"><span class="badge bg-light text-dark" id="enrollmentStatus">Active</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- STATS CARDS -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-lg-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label"><?php echo $userRole === 'instructor' ? 'Average Attendance' : 'Attendance Rate'; ?></div>
                        <div class="stat-value" id="attendancePercent">0%</div>
                        <div class="stat-change up mt-1" id="attendanceChange">
                            <i class="fas fa-calendar-check"></i> <span id="attendanceCount">0/0</span>
                        </div>
                    </div>
                    <div class="stat-icon blue">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="progress" style="height: 6px; background: var(--gray-200);">
                        <div class="progress-bar bg-primary" id="attendanceBar" style="width: 0%; border-radius: var(--radius-full);"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-lg-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label"><?php echo $userRole === 'instructor' ? 'Average Grade' : 'Current GPA'; ?></div>
                        <div class="stat-value" id="gpaValue">0.00</div>
                        <div class="stat-change up mt-1" id="gpaChange">
                            <i class="fas fa-star"></i> <span id="gradesCount">0 grades</span>
                        </div>
                    </div>
                    <div class="stat-icon green">
                        <i class="fas fa-star"></i>
                    </div>
                </div>
                <div class="mt-3 small text-muted">
                    <i class="fas fa-book me-1"></i> Based on <span id="modulesCount">0</span> modules
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-lg-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label"><?php echo $userRole === 'instructor' ? 'My Classes' : 'Enrolled Modules'; ?></div>
                        <div class="stat-value" id="coursesCount">0</div>
                        <div class="stat-change up mt-1">
                            <i class="fas fa-layer-group"></i> Active
                        </div>
                    </div>
                    <div class="stat-icon purple">
                        <i class="fas fa-layer-group"></i>
                    </div>
                </div>
                <div class="mt-3 small text-muted">
                    <i class="fas fa-check-circle me-1"></i> <span id="subjectsCount">0</span> subjects
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-lg-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Notifications</div>
                        <div class="stat-value" id="notificationCount">0</div>
                        <div class="stat-change down mt-1">
                            <i class="fas fa-bell"></i> <span id="unreadCount">0 unread</span>
                        </div>
                    </div>
                    <div class="stat-icon orange">
                        <i class="fas fa-bell"></i>
                    </div>
                </div>
                <div class="mt-3 small text-muted">
                    <a href="notifications.php" class="text-muted text-decoration-none">
                        <i class="fas fa-envelope me-1"></i> View notifications
                    </a>
                </div>
            </div>
        </div>
    </div>

    <?php if ($userRole === 'student'): ?>
    <div class="card shadow-sm mb-4" id="studentProgressPanel">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-1"><i class="fas fa-chart-pie text-primary me-2"></i>Progress Snapshot</h5>
                <small class="text-muted">Recorded indicators, targets, and support actions</small>
            </div>
            <span class="badge bg-primary">Weighted composite</span>
        </div>
        <div class="card-body">
            <div class="row g-3 mb-3">
                <div class="col-md-3 col-6"><div class="progress-indicator"><span>Overall progress</span><strong id="progressOverall">—</strong><small id="progressStatus">Not assessed</small></div></div>
                <div class="col-md-3 col-6"><div class="progress-indicator"><span>Average published grade</span><strong id="progressAverageGrade">—</strong><small id="progressGradeCount">No published assessments</small></div></div>
                <div class="col-md-3 col-6"><div class="progress-indicator"><span>Assignments submitted</span><strong id="progressAssignments">—</strong><small id="progressAssignmentRate">No assignment data</small></div></div>
                <div class="col-md-3 col-6"><div class="progress-indicator"><span>Attendance breakdown</span><strong id="progressAttendanceDetail">—</strong><small id="progressAttendanceRate">No attendance data</small></div></div>
            </div>
            <p class="text-muted small mb-3">Composite formula: attendance 20% × available rate + tests 50% × grade average + assignments 30% × completion. Missing categories are excluded, so denominators are renormalized.</p>
            <div class="mb-4"><canvas id="overallProgressChart" height="90"></canvas></div>
            <div class="row g-3">
                <div class="col-lg-6"><h6 class="fw-bold">My goals</h6><div id="studentProgressTargets" class="progress-list"><span class="text-muted small">Loading goals…</span></div></div>
                <div class="col-lg-6"><h6 class="fw-bold">Alerts and support</h6><div id="studentProgressSupport" class="progress-list"><span class="text-muted small">Loading support updates…</span></div></div>
            </div>
        </div>
    </div>
    <?php elseif ($userRole === 'instructor'): ?>
    <div class="card shadow-sm mb-4" id="teacherProgressPanel">
        <div class="card-header bg-white">
            <h5 class="mb-1"><i class="fas fa-users-viewfinder text-primary me-2"></i>Class Progress & Follow-up</h5>
            <small class="text-muted">Cohort averages use the attendance 20%, test 50%, and assignment 30% student composite.</small>
        </div>
        <div class="card-body">
            <div class="row g-3 mb-3">
                <div class="col-md-4"><div class="progress-indicator"><span>Students with open alerts</span><strong id="teacherStudentsWithAlerts">0</strong><small id="teacherAlertCount">0 open alerts</small></div></div>
                <div class="col-md-4"><div class="progress-indicator"><span>Active support actions</span><strong id="teacherOpenInterventions">0</strong><small>Across assigned classes</small></div></div>
                <div class="col-md-4"><div class="progress-indicator"><span>Average weighted progress</span><strong id="teacherOverallProgress">—</strong><small id="teacherStudentCount">0 assigned students</small></div></div>
            </div>
            <h6 class="fw-bold">Students needing follow-up</h6>
            <div id="teacherProgressStudents" class="progress-list"><span class="text-muted small">Loading class progress…</span></div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- QUICK ACTIONS -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-bolt text-warning me-2"></i>Quick Actions</h5>
                    <span class="badge bg-primary"><?php echo ucfirst($userRole); ?></span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <?php if ($userRole === 'student'): ?>
                            <div class="col-md-3 col-6">
                                <a href="attendance.php" class="quick-action-card text-center">
                                    <div class="quick-icon blue mx-auto">
                                        <i class="fas fa-calendar-check fa-2x"></i>
                                    </div>
                                    <h6 class="mb-0 mt-2">Attendance</h6>
                                    <small class="text-muted">Check in/out</small>
                                </a>
                            </div>
                            <div class="col-md-3 col-6">
                                <a href="grades.php" class="quick-action-card text-center">
                                    <div class="quick-icon green mx-auto">
                                        <i class="fas fa-book fa-2x"></i>
                                    </div>
                                    <h6 class="mb-0 mt-2">Grades</h6>
                                    <small class="text-muted">View performance</small>
                                </a>
                            </div>
                            <div class="col-md-3 col-6">
                                <a href="assignments.php" class="quick-action-card text-center">
                                    <div class="quick-icon teal mx-auto">
                                        <i class="fas fa-tasks fa-2x"></i>
                                    </div>
                                    <h6 class="mb-0 mt-2">Assignments</h6>
                                    <small class="text-muted">My tasks</small>
                                </a>
                            </div>
                            <div class="col-md-3 col-6">
                                <a href="activities.php" class="quick-action-card text-center">
                                    <div class="quick-icon pink mx-auto">
                                        <i class="fas fa-calendar-star fa-2x"></i>
                                    </div>
                                    <h6 class="mb-0 mt-2">Activities</h6>
                                    <small class="text-muted">Upcoming</small>
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="col-md-3 col-6">
                                <a href="assignments.php" class="quick-action-card text-center">
                                    <div class="quick-icon teal mx-auto">
                                        <i class="fas fa-tasks fa-2x"></i>
                                    </div>
                                    <h6 class="mb-0 mt-2">Assignments</h6>
                                    <small class="text-muted">Create & grade</small>
                                </a>
                            </div>
                            <div class="col-md-3 col-6">
                                <a href="grades.php" class="quick-action-card text-center">
                                    <div class="quick-icon green mx-auto">
                                        <i class="fas fa-edit fa-2x"></i>
                                    </div>
                                    <h6 class="mb-0 mt-2">Enter Grades</h6>
                                    <small class="text-muted">Manage marks</small>
                                </a>
                            </div>
                            <div class="col-md-3 col-6">
                                <a href="attendance.php" class="quick-action-card text-center">
                                    <div class="quick-icon blue mx-auto">
                                        <i class="fas fa-calendar-check fa-2x"></i>
                                    </div>
                                    <h6 class="mb-0 mt-2">Attendance</h6>
                                    <small class="text-muted">Mark students</small>
                                </a>
                            </div>
                            <div class="col-md-3 col-6">
                                <a href="activities.php" class="quick-action-card text-center">
                                    <div class="quick-icon pink mx-auto">
                                        <i class="fas fa-calendar-star fa-2x"></i>
                                    </div>
                                    <h6 class="mb-0 mt-2">Activities</h6>
                                    <small class="text-muted">Create events</small>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- MAIN CONTENT: Charts + Focus -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-chart-line text-primary me-2"></i>
                        <?php echo $userRole === 'instructor' ? 'Class Performance' : 'My Performance'; ?>
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="performanceChart" height="120"></canvas>
                    <div id="noChartData" class="text-center py-5 d-none">
                        <i class="fas fa-chart-line fa-4x text-muted mb-3" style="opacity:0.3"></i>
                        <p class="text-muted">No performance data available yet</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-tasks text-primary me-2"></i>Focus This Week</h5>
                </div>
                <div class="card-body" id="focusList">
                    <div class="text-center py-3">
                        <div class="spinner-border spinner-border-sm text-primary"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- RECENT ACTIVITY + UPCOMING -->
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-clock text-primary me-2"></i>Recent Activity</h5>
                    <a href="notifications.php" class="text-decoration-none small">View all</a>
                </div>
                <div class="card-body" id="activityList">
                    <div class="text-center py-3">
                        <div class="spinner-border spinner-border-sm text-primary"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-calendar-alt text-primary me-2"></i>Upcoming Assignments</h5>
                    <a href="assignments.php" class="text-decoration-none small">View all</a>
                </div>
                <div class="card-body" id="upcomingList">
                    <div class="text-center py-3">
                        <div class="spinner-border spinner-border-sm text-primary"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.quick-action-card {
    display: block;
    padding: 1rem;
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: var(--radius-md);
    text-decoration: none;
    color: var(--gray-800);
    transition: var(--transition);
}
.quick-action-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-md);
    text-decoration: none;
    color: var(--gray-800);
    border-color: var(--primary);
}
.quick-icon {
    width: 48px;
    height: 48px;
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
}
.quick-icon.blue { background: rgba(108, 99, 255, 0.1); color: var(--primary); }
.quick-icon.green { background: rgba(34, 197, 94, 0.1); color: var(--success); }
.quick-icon.purple { background: rgba(124, 58, 237, 0.1); color: var(--purple); }
.quick-icon.pink { background: rgba(236, 72, 153, 0.1); color: var(--pink); }
.quick-icon.teal { background: rgba(20, 184, 166, 0.1); color: var(--teal); }

.focus-item {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--border-color);
}
.focus-item:last-child { border-bottom: none; }
.focus-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    flex-shrink: 0;
    margin-top: 0.4rem;
}
.focus-title { font-weight: 600; color: var(--gray-800); font-size: 0.9rem; }
.focus-sub { font-size: 0.8rem; color: var(--gray-500); }

.activity-item {
    display: flex;
    gap: 1rem;
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--border-color);
}
.activity-item:last-child { border-bottom: none; }
.activity-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 0.9rem;
    color: white;
}
.activity-content { flex: 1; min-width: 0; }
.activity-title { font-weight: 600; color: var(--gray-800); font-size: 0.9rem; }
.activity-text { font-size: 0.85rem; color: var(--gray-500); }
.activity-time { font-size: 0.75rem; color: var(--gray-400); margin-top: 0.15rem; }

.upcoming-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem;
    border-radius: var(--radius-md);
    background: var(--gray-50);
    margin-bottom: 0.5rem;
    text-decoration: none;
    color: inherit;
    transition: var(--transition);
}
.upcoming-item:hover {
    background: var(--gray-100);
    transform: translateX(4px);
    color: inherit;
}
.upcoming-item:last-child { margin-bottom: 0; }
.upcoming-date {
    width: 50px;
    height: 50px;
    border-radius: var(--radius-md);
    background: linear-gradient(135deg, var(--primary), var(--purple));
    color: white;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    flex-shrink: 0;
}
.upcoming-date .day { font-size: 1.1rem; line-height: 1; }
.upcoming-date .month { font-size: 0.65rem; text-transform: uppercase; opacity: 0.9; }
.upcoming-info { flex: 1; min-width: 0; }
.upcoming-title { font-weight: 600; font-size: 0.9rem; color: var(--gray-800); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.upcoming-meta { font-size: 0.75rem; color: var(--gray-500); }
.progress-indicator {
    height: 100%; padding: 1rem; border: 1px solid var(--border-color);
    border-radius: var(--radius-md); background: var(--gray-50);
}
.progress-indicator span, .progress-indicator small { display: block; color: var(--gray-500); font-size: 0.8rem; }
.progress-indicator strong { display: block; color: var(--gray-800); font-size: 1.5rem; margin: 0.35rem 0; }
.progress-list-item {
    display: flex; align-items: flex-start; gap: 0.75rem;
    padding: 0.75rem 0; border-bottom: 1px solid var(--border-color);
}
.progress-list-item:last-child { border-bottom: 0; }
.progress-list-item i { color: var(--primary); margin-top: 0.2rem; }
.progress-list-item strong { display: block; color: var(--gray-800); font-size: 0.9rem; }
.progress-list-item small { color: var(--gray-500); }
</style>

<script>

// STATE

const token = localStorage.getItem('token');
const userRole = '<?php echo $userRole; ?>';
let charts = { performance: null, overallProgress: null };


// INIT

document.addEventListener('DOMContentLoaded', async () => {
    if (!token) {
        window.location.href = 'login.php';
        return;
    }
    
    setGreeting();
    await loadDashboard();
    await loadProgressOverview();
    await loadUpcomingAssignments();
    await loadUserProfile();
});

function setGreeting() {
    const hour = new Date().getHours();
    let greeting = 'Good evening!';
    if (hour < 12) greeting = 'Good morning!';
    else if (hour < 18) greeting = 'Good afternoon!';
    document.getElementById('greetingTime').textContent = greeting;
}


// LOAD USER PROFILE

async function loadUserProfile() {
    if (userRole !== 'student') return;
    
    try {
        const res = await fetch('../api/apis.php?action=me', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();
        
        // Also get student profile if endpoint exists
        // For now use the token payload or dashboard data
    } catch (e) { console.error(e); }
}


// LOAD DASHBOARD

async function loadDashboard() {
    try {
        const res = await fetch('../api/apis.php?action=dashboard', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();
        
        if (!data.success) {
            if (data.message && data.message.includes('Unauthorized')) {
                localStorage.removeItem('token');
                window.location.href = 'login.php';
            }

            return;
        }
        
        const stats = data.data.stats;
        const activities = data.data.activities || [];
        
        // Update stats
        document.getElementById('attendancePercent').textContent = (stats.attendance || 0) + '%';
        document.getElementById('attendanceBar').style.width = (stats.attendance || 0) + '%';
        document.getElementById('attendanceCount').textContent = 
            `${stats.present_count || 0}/${stats.total_classes || 0}`;
        
        document.getElementById('gpaValue').textContent = (stats.gpa || 0).toFixed(2);
        document.getElementById('gradesCount').textContent = `${stats.total_grades || 0} grades`;
        document.getElementById('modulesCount').textContent = stats.modules || 0;
        
        document.getElementById('coursesCount').textContent = stats.courses || 0;
        document.getElementById('subjectsCount').textContent = stats.subjects || stats.courses || 0;
        
        document.getElementById('notificationCount').textContent = stats.notifications || 0;
        document.getElementById('unreadCount').textContent = `${stats.notifications || 0} unread`;
        
        // Student info banner
        if (stats.student_info) {
            document.getElementById('studentName').textContent = stats.student_info.full_name || 'Student';
            document.getElementById('studentInitial').textContent = (stats.student_info.full_name || 'S').charAt(0).toUpperCase();
            document.getElementById('studentReg').textContent = stats.student_info.reg_number || '-';
            document.getElementById('studentCourse').textContent = stats.student_info.course_name || '-';
            document.getElementById('studentClass').textContent = stats.student_info.class_name || 'No class';
            document.getElementById('enrollmentDate').textContent = stats.student_info.enrollment_date || '-';
            document.getElementById('enrollmentStatus').textContent = stats.student_info.enrollment_status || 'Active';
        }
        
        // Render activities
        renderActivity(activities);
        
        // Render focus list
        renderFocusList(activities, stats);
        
        // Render performance chart
        renderPerformanceChart(stats);
        
    } catch (e) {
        console.error('Dashboard load error:', e);
    }
}

async function loadProgressOverview() {
    try {
        const res = await fetch('../api/apis.php?action=progress-overview', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const response = await res.json();
        if (!response.success) throw new Error(response.message || 'Unable to load progress overview');
        const overview = response.data || {};

        if (userRole === 'student') {
            const metrics = overview.metrics || {};
            const attendance = metrics.attendance || {};
            document.getElementById('progressOverall').textContent =
                metrics.overall_progress_score == null ? '—' : `${metrics.overall_progress_score}%`;
            document.getElementById('progressStatus').textContent =
                metrics.progress_status ? metrics.progress_status.replace(/_/g, ' ') : 'Not assessed';
            const assignments = metrics.assignments || {};
            document.getElementById('progressAverageGrade').textContent =
                metrics.average_grade_percent == null ? '—' : `${metrics.average_grade_percent}%`;
            document.getElementById('progressGradeCount').textContent =
                `${metrics.published_grades || 0} published assessment(s)`;
            document.getElementById('progressAssignments').textContent =
                `${assignments.submitted || 0}/${assignments.total || 0}`;
            document.getElementById('progressAssignmentRate').textContent =
                assignments.completion_rate == null ? 'No assignment data' : `${assignments.completion_rate}% submitted`;
            document.getElementById('progressAttendanceDetail').textContent =
                `${attendance.present || 0} present · ${attendance.absent || 0} absent`;
            document.getElementById('progressAttendanceRate').textContent =
                metrics.attendance_rate == null ? 'No attendance data' :
                    `${metrics.attendance_rate}% present · ${attendance.late || 0} late · ${attendance.excused || 0} excused`;
            renderOverallProgressChart(overview.trend || []);

            const targets = overview.targets || [];
            document.getElementById('studentProgressTargets').innerHTML = targets.length
                ? targets.map(target => `
                    <div class="progress-list-item"><i class="fas fa-flag"></i>
                    <div><strong>${escapeHtml(String(target.metric_key).replace(/_/g, ' '))}: ${escapeHtml(target.target_value)}${target.unit ? ` ${escapeHtml(target.unit)}` : ''}</strong>
                    <small>${escapeHtml(target.academic_year)}${target.term ? ` · Term ${escapeHtml(target.term)}` : ''}</small></div></div>`).join('')
                : '<div class="text-muted small py-2">No goals have been set yet.</div>';

            const support = [
                ...(overview.alerts || []).map(alert => ({
                    icon: 'fa-triangle-exclamation',
                    title: alert.message,
                    detail: `${alert.severity} alert · ${formatDate(alert.created_at)}`
                })),
                ...(overview.interventions || []).map(item => ({
                    icon: 'fa-hand-holding-heart',
                    title: item.title,
                    detail: `${item.status} · ${item.priority}${item.due_date ? ` · Due ${formatDate(item.due_date)}` : ''}`
                })),
                ...(overview.comments || []).map(comment => ({
                    icon: 'fa-comment-dots',
                    title: comment.body,
                    detail: `School update · ${formatDate(comment.created_at)}`
                }))
            ];
            document.getElementById('studentProgressSupport').innerHTML = support.length
                ? support.slice(0, 6).map(item => `
                    <div class="progress-list-item"><i class="fas ${item.icon}"></i>
                    <div><strong>${escapeHtml(item.title)}</strong><small>${escapeHtml(item.detail)}</small></div></div>`).join('')
                : '<div class="text-muted small py-2">No open alerts or support actions.</div>';
            return;
        }

        if (userRole === 'instructor') {
            const stats = overview.stats || {};
            document.getElementById('teacherStudentsWithAlerts').textContent = stats.students_with_alerts || 0;
            document.getElementById('teacherAlertCount').textContent = `${stats.open_alerts || 0} open alert(s)`;
            document.getElementById('teacherOpenInterventions').textContent = stats.open_interventions || 0;
            document.getElementById('teacherOverallProgress').textContent =
                stats.average_overall_progress == null ? '—' : `${stats.average_overall_progress}%`;
            document.getElementById('teacherStudentCount').textContent =
                `${stats.students || 0} assigned students`;
            document.getElementById('attendancePercent').textContent =
                stats.average_attendance_rate == null ? '—' : `${stats.average_attendance_rate}%`;
            document.getElementById('attendanceBar').style.width =
                `${Math.min(100, Number(stats.average_attendance_rate) || 0)}%`;
            document.getElementById('attendanceCount').textContent = 'Assigned-student average';
            document.getElementById('gpaValue').textContent =
                stats.average_grade_percent == null ? '—' : `${stats.average_grade_percent}%`;
            document.getElementById('gradesCount').textContent = 'Average published grade';

            const students = (overview.students || []).filter(student =>
                Number(student.alert_count) > 0 || Number(student.intervention_count) > 0
            );
            document.getElementById('teacherProgressStudents').innerHTML = students.length
                ? students.map(student => `
                    <div class="progress-list-item"><i class="fas fa-user-graduate"></i>
                    <div><strong>${escapeHtml(student.full_name)} · ${escapeHtml(student.reg_number)}</strong>
                    <small>${student.overall_progress_score == null ? 'Progress not assessed' : `Progress ${student.overall_progress_score}%`} · ${student.alert_count} alert(s) · ${student.intervention_count} support action(s) · Attendance ${student.attendance_rate == null ? 'not recorded' : `${student.attendance_rate}%`} · Average grade ${student.average_grade_percent == null ? 'not published' : `${student.average_grade_percent}%`}</small></div></div>`).join('')
                : '<div class="text-muted small py-2">No assigned students currently have open alerts or support actions.</div>';
        }
    } catch (error) {
        console.error('Progress overview load error:', error);
        const containerId = userRole === 'instructor' ? 'teacherProgressStudents' : 'studentProgressSupport';
        const container = document.getElementById(containerId);
        if (container) container.innerHTML = '<div class="text-danger small py-2">Progress overview could not be loaded.</div>';
        if (userRole === 'student') {
            const targets = document.getElementById('studentProgressTargets');
            if (targets) targets.innerHTML = '<div class="text-danger small py-2">Progress goals could not be loaded.</div>';
        }
    }
}


// PERFORMANCE CHART

function renderOverallProgressChart(trend) {
    const ctx = document.getElementById('overallProgressChart');
    if (!ctx) return;
    const points = trend.filter(point => point.score !== null);
    if (charts.overallProgress) charts.overallProgress.destroy();
    if (!points.length) {
        ctx.parentElement.innerHTML = '<div class="text-muted small py-3">A trend appears after the first recalculation.</div>';
        return;
    }
    charts.overallProgress = new Chart(ctx, {
        type: 'line',
        data: {
            labels: points.map(point => point.label),
            datasets: [{
                label: 'Overall progress',
                data: points.map(point => point.score),
                borderColor: '#6c63ff',
                backgroundColor: 'rgba(108,99,255,0.12)',
                fill: true,
                tension: 0.35,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, max: 100, ticks: { callback: value => `${value}%` } } },
            plugins: { legend: { display: false } }
        }
    });
}

function renderPerformanceChart(stats) {
    const chartData = stats.performance_trend || [];
    
    if (chartData.length === 0) {
        document.getElementById('noChartData').classList.remove('d-none');
        return;
    }
    
    const ctx = document.getElementById('performanceChart');
    if (!ctx) return;
    
    if (charts.performance) charts.performance.destroy();
    
    charts.performance = new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.map(d => d.label),
            datasets: [{
                label: 'Score %',
                data: chartData.map(d => d.value),
                borderColor: '#6C63FF',
                backgroundColor: 'rgba(108, 99, 255, 0.1)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#6C63FF',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    ticks: { callback: v => v + '%' }
                }
            }
        }
    });
}


// RECENT ACTIVITY

function renderActivity(activities) {
    const list = document.getElementById('activityList');
    
    if (activities.length === 0) {
        list.innerHTML = `
            <div class="text-center py-4 text-muted">
                <i class="fas fa-inbox fa-3x mb-2" style="opacity:0.3"></i>
                <p class="mb-0 small">No recent activities yet</p>
                <a href="attendance.php" class="btn btn-sm btn-primary mt-2">
                    <i class="fas fa-plus me-1"></i>Get Started
                </a>
            </div>`;
        return;
    }
    
    let html = '';
    activities.slice(0, 5).forEach(a => {
        const statusIcon = a.status === 'present' ? 'fa-check' : 
                          a.status === 'absent' ? 'fa-times' : 'fa-clock';
        const statusColor = a.status === 'present' ? 'bg-success' : 
                           a.status === 'absent' ? 'bg-danger' : 'bg-warning';
        
        html += `
            <div class="activity-item">
                <div class="activity-icon ${statusColor}">
                    <i class="fas ${statusIcon}"></i>
                </div>
                <div class="activity-content">
                    <div class="activity-title">${escapeHtml(a.module_name || 'Module')}</div>
                    <div class="activity-text">
                        Marked <strong>${escapeHtml(a.status || '')}</strong>
                        ${a.check_in_time ? ` at ${formatTime(a.check_in_time)}` : ''}
                    </div>
                    <div class="activity-time">
                        <i class="far fa-calendar me-1"></i>${formatDate(a.date)}
                    </div>
                </div>
            </div>
        `;
    });
    
    list.innerHTML = html;
}


// FOCUS LIST

function renderFocusList(activities, stats) {
    const list = document.getElementById('focusList');
    const focusItems = [];
    
    // Dynamic focus based on stats
    if (stats.attendance < 75) {
        focusItems.push({
            color: 'bg-danger',
            title: 'Improve Attendance',
            sub: `Your attendance is ${stats.attendance}%. Aim for 90%.`
        });
    } else if (stats.attendance < 90) {
        focusItems.push({
            color: 'bg-warning',
            title: 'Maintain Attendance',
            sub: `${stats.attendance}% — keep up the good work!`
        });
    } else {
        focusItems.push({
            color: 'bg-success',
            title: 'Excellent Attendance',
            sub: `${stats.attendance}% — outstanding!`
        });
    }
    
    if (stats.gpa < 2.5) {
        focusItems.push({
            color: 'bg-danger',
            title: 'Improve GPA',
            sub: `GPA ${stats.gpa.toFixed(2)} — focus on weak modules`
        });
    } else if (stats.gpa < 3.5) {
        focusItems.push({
            color: 'bg-primary',
            title: 'Boost GPA',
            sub: `GPA ${stats.gpa.toFixed(2)} — aim for 3.5+`
        });
    } else {
        focusItems.push({
            color: 'bg-success',
            title: 'Strong GPA',
            sub: `${stats.gpa.toFixed(2)} — excellent performance`
        });
    }
    
    focusItems.push({
        color: 'bg-primary',
        title: 'Review Assignments',
        sub: 'Check upcoming deadlines'
    });
    
    focusItems.push({
        color: 'bg-warning',
        title: 'Check Notifications',
        sub: `${stats.notifications || 0} unread messages`
    });
    
    let html = '';
    focusItems.forEach(item => {
        html += `
            <div class="focus-item">
                <div class="focus-dot ${item.color}"></div>
                <div>
                    <div class="focus-title">${item.title}</div>
                    <div class="focus-sub">${item.sub}</div>
                </div>
            </div>
        `;
    });
    
    list.innerHTML = html;
}


// UPCOMING ASSIGNMENTS

async function loadUpcomingAssignments() {
    try {
        const res = await fetch('../api/apis.php?action=assignments', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();
        
        const list = document.getElementById('upcomingList');
        
        if (!data.success || !data.data || data.data.length === 0) {
            list.innerHTML = `
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-check-circle fa-3x mb-2 text-success" style="opacity:0.5"></i>
                    <p class="mb-0 small">No upcoming assignments</p>
                </div>`;
            return;
        }
        
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        // Filter to next 7 days
        const upcoming = data.data
            .filter(a => a.due_date)
            .map(a => ({
                ...a,
                due: new Date(a.due_date),
                daysLeft: Math.floor((new Date(a.due_date) - today) / (1000 * 60 * 60 * 24))
            }))
            .filter(a => a.daysLeft >= 0)
            .sort((a, b) => a.daysLeft - b.daysLeft)
            .slice(0, 4);
        
        if (upcoming.length === 0) {
            list.innerHTML = `
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-check-circle fa-3x mb-2 text-success" style="opacity:0.5"></i>
                    <p class="mb-0 small">All assignments are done!</p>
                </div>`;
            return;
        }
        
        let html = '';
        upcoming.forEach(a => {
            const date = a.due;
            const day = date.getDate();
            const month = date.toLocaleString('en', { month: 'short' });
            
            let urgencyClass = 'bg-secondary';
            if (a.daysLeft === 0) urgencyClass = 'bg-danger';
            else if (a.daysLeft <= 3) urgencyClass = 'bg-warning';
            else urgencyClass = 'bg-primary';
            
            const daysText = a.daysLeft === 0 ? 'Due Today' :
                            a.daysLeft === 1 ? '1 day left' :
                            `${a.daysLeft} days left`;
            
            html += `
                <a href="assignments.php" class="upcoming-item">
                    <div class="upcoming-date ${urgencyClass}" style="${urgencyClass !== 'bg-secondary' ? 'background: inherit; background-image: none;' : ''}">
                        <span class="day">${day}</span>
                        <span class="month">${month}</span>
                    </div>
                    <div class="upcoming-info">
                        <div class="upcoming-title">${escapeHtml(a.title)}</div>
                        <div class="upcoming-meta">
                            <i class="fas fa-book me-1"></i>${escapeHtml(a.subject_name || 'N/A')}
                        </div>
                        <div class="upcoming-meta">
                            <i class="fas fa-clock me-1"></i>${daysText}
                        </div>
                    </div>
                </a>
            `;
        });
        
        list.innerHTML = html;
        
    } catch (e) {
        console.error(e);
        document.getElementById('upcomingList').innerHTML = 
            '<p class="text-muted small text-center py-3">Unable to load</p>';
    }
}


// HELPERS

function formatDate(dateStr) {
    if (!dateStr) return '';
    const d = new Date(dateStr);
    const today = new Date();
    const diff = Math.floor((today - d) / (1000 * 60 * 60 * 24));
    
    if (diff === 0) return 'Today';
    if (diff === 1) return 'Yesterday';
    if (diff < 7) return `${diff} days ago`;
    return d.toLocaleDateString();
}

function formatTime(timeStr) {
    if (!timeStr) return '';
    const [h, m] = timeStr.split(':');
    const hour = parseInt(h);
    const ampm = hour >= 12 ? 'PM' : 'AM';
    const h12 = hour % 12 || 12;
    return `${h12}:${m} ${ampm}`;
}

function escapeHtml(str) {
    if (!str) return '';
    return String(str).replace(/[&<>"']/g, m => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[m]));
}
</script>

<?php include 'includes/footer.php'; ?>