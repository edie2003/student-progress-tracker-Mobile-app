<?php
// public/admin.php - DYNAMIC ADMIN DASHBOARD


session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SESSION['role'] !== 'admin') {
    header('Location: dashboard.php');
    exit();
}

$userName = $_SESSION['full_name'] ?? 'Admin';
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<div class="container-fluid py-4 fade-in">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="fas fa-gauge-high text-primary me-2"></i>Admin Dashboard
            </h2>
            <p class="text-muted mb-0">Welcome back, <?php echo htmlspecialchars($userName); ?>! Here's your institution overview.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary" onclick="refreshDashboard()">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
            <button class="btn btn-primary" onclick="window.location.href='reports.php'">
                <i class="fas fa-file-alt"></i> Generate Report
            </button>
        </div>
    </div>

    <div id="dashboardLoadError" class="alert alert-danger d-none" role="alert"></div>
    
    
    <!-- PENDING APPROVALS ALERT (Dynamic) -->
    
    <div id="pendingAlert" class="alert alert-warning d-none d-flex align-items-center justify-content-between" role="alert">
        <div>
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong id="pendingText">You have pending approvals</strong>
        </div>
        <a href="approvals.php" class="btn btn-sm btn-warning">
            Review Now <i class="fas fa-arrow-right ms-1"></i>
        </a>
    </div>
    
    
    <!-- STATS CARDS (Dynamic) -->
    
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-lg-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Total Students</div>
                        <div class="stat-value" id="totalStudents">0</div>
                        <div class="stat-change up mt-1" id="pendingStudentsBadge">
                            <i class="fas fa-check-circle"></i> Active
                        </div>
                    </div>
                    <div class="stat-icon blue">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <div class="mt-3 small text-muted">
                    <i class="fas fa-user-plus me-1"></i> <span id="newStudentsMonth">0</span> new this month
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-lg-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Total Instructors</div>
                        <div class="stat-value" id="totalInstructors">0</div>
                        <div class="stat-change up mt-1" id="pendingInstructorsBadge">
                            <i class="fas fa-check-circle"></i> Active
                        </div>
                    </div>
                    <div class="stat-icon green">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                </div>
                <div class="mt-3 small text-muted">
                    <i class="fas fa-chalkboard me-1"></i> <span id="totalClasses">0</span> active classes
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-lg-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Total Modules</div>
                        <div class="stat-value" id="totalModules">0</div>
                        <div class="stat-change up mt-1">
                            <i class="fas fa-book-open"></i> <span id="totalSubjects">0</span> subjects
                        </div>
                    </div>
                    <div class="stat-icon purple">
                        <i class="fas fa-layer-group"></i>
                    </div>
                </div>
                <div class="mt-3 small text-muted">
                    <i class="fas fa-graduation-cap me-1"></i> <span id="totalCourses">0</span> programs
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-lg-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Total Parents</div>
                        <div class="stat-value" id="totalParents">0</div>
                        <div class="stat-change up mt-1" id="pendingParentsBadge">
                            <i class="fas fa-check-circle"></i> Active
                        </div>
                    </div>
                    <div class="stat-icon orange">
                        <i class="fas fa-user-friends"></i>
                    </div>
                </div>
                <div class="mt-3 small text-muted">
                    <i class="fas fa-users me-1"></i> <span id="totalActivities">0</span> activities
                </div>
            </div>
        </div>
    </div>
    
    
    <!-- QUICK ACTIONS (6 cards as per your screenshot) -->
    
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-bolt text-warning me-2"></i>Quick Actions</h5>
                    <span class="badge bg-primary">Admin</span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-xl-4 col-lg-4 col-md-6">
                            <a href="manage-users.php" class="quick-action-card">
                                <div class="quick-icon blue">
                                    <i class="fas fa-users-cog fa-2x"></i>
                                </div>
                                <div class="quick-info">
                                    <h6 class="mb-0">Manage Users</h6>
                                    <small class="text-muted">Add, edit, or remove user accounts</small>
                                </div>
                                <i class="fas fa-chevron-right text-muted"></i>
                            </a>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6">
                            <a href="classes.php" class="quick-action-card">
                                <div class="quick-icon green">
                                    <i class="fas fa-chalkboard fa-2x"></i>
                                </div>
                                <div class="quick-info">
                                    <h6 class="mb-0">Manage Classes</h6>
                                    <small class="text-muted">Organize year levels and semesters</small>
                                </div>
                                <i class="fas fa-chevron-right text-muted"></i>
                            </a>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6">
                            <a href="subjects.php" class="quick-action-card">
                                <div class="quick-icon purple">
                                    <i class="fas fa-book-open fa-2x"></i>
                                </div>
                                <div class="quick-info">
                                    <h6 class="mb-0">Manage Subjects</h6>
                                    <small class="text-muted">Subjects per class</small>
                                </div>
                                <i class="fas fa-chevron-right text-muted"></i>
                            </a>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6">
                            <a href="activities.php" class="quick-action-card">
                                <div class="quick-icon pink">
                                    <i class="fas fa-calendar-star fa-2x"></i>
                                </div>
                                <div class="quick-info">
                                    <h6 class="mb-0">Manage Activities</h6>
                                    <small class="text-muted">Track academic & extracurricular</small>
                                </div>
                                <i class="fas fa-chevron-right text-muted"></i>
                            </a>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6">
                            <a href="assignments.php" class="quick-action-card">
                                <div class="quick-icon teal">
                                    <i class="fas fa-tasks fa-2x"></i>
                                </div>
                                <div class="quick-info">
                                    <h6 class="mb-0">Manage Assignments</h6>
                                    <small class="text-muted">Create, track, and grade</small>
                                </div>
                                <i class="fas fa-chevron-right text-muted"></i>
                            </a>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-6">
                            <a href="settings.php" class="quick-action-card">
                                <div class="quick-icon orange">
                                    <i class="fas fa-cog fa-2x"></i>
                                </div>
                                <div class="quick-info">
                                    <h6 class="mb-0">System Settings</h6>
                                    <small class="text-muted">Configure system parameters</small>
                                </div>
                                <i class="fas fa-chevron-right text-muted"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    
    <!-- CHARTS SECTION (Dynamic) -->
    
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-chart-line text-primary me-2"></i>Attendance Trend (Last 7 Days)</h5>
                    <span class="badge bg-success" id="overallAttendance">0%</span>
                </div>
                <div class="card-body">
                    <canvas id="attendanceChart" height="100"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-chart-pie text-primary me-2"></i>User Distribution</h5>
                </div>
                <div class="card-body">
                    <canvas id="usersChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    
    <!-- RECENT ACTIVITY & QUICK STATS (Dynamic) -->
    
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-clock text-primary me-2"></i>Recent Activity</h5>
                    <a href="reports.php" class="text-decoration-none small">View all</a>
                </div>
                <div class="card-body" id="activityList">
                    <div class="text-center py-4">
                        <div class="spinner-border spinner-border-sm text-primary"></div>
                        <span class="text-muted ms-2">Loading activity...</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-chart-pie text-primary me-2"></i>Quick Stats</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Attendance Rate</span>
                        <span class="fw-bold text-success" id="quickAttendance">0%</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Average GPA</span>
                        <span class="fw-bold text-primary" id="quickGpa">0.00</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Pass Rate</span>
                        <span class="fw-bold text-success" id="quickPassRate">0%</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Total Grades</span>
                        <span class="fw-bold text-primary" id="quickGrades">0</span>
                    </div>
                    <div class="d-flex justify-content-between py-2">
                        <span class="text-muted">Pending Approvals</span>
                        <span class="fw-bold text-warning" id="quickPending">0</span>
                    </div>
                </div>
            </div>
            
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-bell text-warning me-2"></i>Alerts</h5>
                </div>
                <div class="card-body p-0" id="alertsList">
                    <div class="p-3 text-muted small">Loading alerts...</div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.quick-action-card {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem 1.25rem;
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: var(--radius-md);
    text-decoration: none;
    color: var(--gray-800);
    transition: var(--transition);
    height: 100%;
}
.quick-action-card:hover {
    transform: translateX(4px);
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
    flex-shrink: 0;
}
.quick-icon.blue { background: rgba(108, 99, 255, 0.1); color: var(--primary); }
.quick-icon.green { background: rgba(34, 197, 94, 0.1); color: var(--success); }
.quick-icon.purple { background: rgba(124, 58, 237, 0.1); color: var(--purple); }
.quick-icon.pink { background: rgba(236, 72, 153, 0.1); color: var(--pink); }
.quick-icon.teal { background: rgba(20, 184, 166, 0.1); color: var(--teal); }
.quick-icon.orange { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
.quick-info { flex: 1; }
.quick-info h6 { font-weight: 600; color: var(--gray-800); margin-bottom: 0; }

.activity-item {
    display: flex;
    gap: 1rem;
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--border-color);
}
.activity-item:last-child { border-bottom: none; }
.activity-icon {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 0.85rem;
    color: white;
}
.activity-content { flex: 1; }
.activity-title { font-weight: 600; color: var(--gray-800); font-size: 0.9rem; }
.activity-text { font-size: 0.85rem; color: var(--gray-500); }
.activity-time { font-size: 0.75rem; color: var(--gray-400); margin-top: 0.15rem; }

.alert-item {
    padding: 0.75rem 1rem;
    border-bottom: 1px solid var(--border-color);
    display: flex;
    align-items: center;
    font-size: 0.85rem;
}
.alert-item:last-child { border-bottom: none; }
.alert-item i.alert-dot { font-size: 8px; margin-right: 0.5rem; }
</style>

<script>

// STATE

const token = localStorage.getItem('token');
let charts = { attendance: null, users: null };


// INIT

document.addEventListener('DOMContentLoaded', async () => {
    if (!token) {
        window.location.href = 'login.php';
        return;
    }
    
    await loadDashboard();
});

async function refreshDashboard() {
    showToast('Refreshing...', 'info');
    await loadDashboard();
    showToast('Dashboard refreshed', 'success');
}


// LOAD DASHBOARD DATA

async function loadDashboard() {
    try {
        const res = await fetch('../api/apis.php?action=admin-stats', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();
        
        if (!data.success) {
            showDashboardLoadError(data.message || 'Dashboard data could not be loaded.');
            return;
        }
        
        document.getElementById('dashboardLoadError').classList.add('d-none');
        const stats = data.data;
        
        // Stats cards
        document.getElementById('totalStudents').textContent = stats.total_students || 0;
        document.getElementById('totalInstructors').textContent = stats.total_instructors || 0;
        document.getElementById('totalModules').textContent = stats.total_modules || 0;
        document.getElementById('totalParents').textContent = stats.total_parents || 0;
        
        document.getElementById('totalCourses').textContent = stats.total_courses || 0;
        document.getElementById('totalClasses').textContent = stats.total_classes || 0;
        document.getElementById('totalSubjects').textContent = stats.total_subjects || 0;
        document.getElementById('totalActivities').textContent = stats.total_activities || 0;
        
        // Pending badges
        updatePendingBadge('pendingStudentsBadge', stats.pending_students);
        updatePendingBadge('pendingInstructorsBadge', stats.pending_instructors);
        updatePendingBadge('pendingParentsBadge', stats.pending_parents);
        
        // New students this month
        document.getElementById('newStudentsMonth').textContent = stats.new_students_month || 0;
        
        // Quick stats
        document.getElementById('quickAttendance').textContent = (stats.attendance_rate || 0) + '%';
        document.getElementById('quickGpa').textContent = (stats.average_gpa || 0).toFixed(2);
        document.getElementById('quickPassRate').textContent = (stats.pass_rate || 0) + '%';
        document.getElementById('quickGrades').textContent = stats.total_grades || 0;
        document.getElementById('quickPending').textContent = stats.total_pending || 0;
        document.getElementById('overallAttendance').textContent = (stats.attendance_rate || 0) + '%';
        
        // Pending alert
        showPendingAlert(stats.total_pending, stats.pending_students, stats.pending_instructors, stats.pending_parents);
        
        // Alerts
        renderAlerts(stats.alerts || []);
        
        // Charts
        renderCharts(stats);
        
        // Recent activity
        renderActivity(stats.recent_activity || []);
        
    } catch (e) {
        console.error(e);
        showDashboardLoadError('Could not reach or render dashboard data. Check the API connection and browser console.');
    }
}

function showDashboardLoadError(message) {
    const errorBanner = document.getElementById('dashboardLoadError');
    errorBanner.textContent = message;
    errorBanner.classList.remove('d-none');

    [
        'totalStudents', 'totalInstructors', 'totalModules', 'totalParents',
        'totalCourses', 'totalClasses', 'totalSubjects', 'totalActivities',
        'newStudentsMonth', 'quickAttendance', 'quickGpa', 'quickPassRate',
        'quickGrades', 'quickPending', 'overallAttendance'
    ].forEach((id) => {
        const element = document.getElementById(id);
        if (element) element.textContent = '—';
    });
}

function updatePendingBadge(elementId, count) {
    const el = document.getElementById(elementId);
    if (!el) return;
    
    if (count > 0) {
        el.className = 'stat-change down mt-1';
        el.innerHTML = `<i class="fas fa-clock"></i> ${count} pending approval`;
    } else {
        el.className = 'stat-change up mt-1';
        el.innerHTML = `<i class="fas fa-check-circle"></i> All active`;
    }
}

function showPendingAlert(total, students, instructors, parents) {
    const alert = document.getElementById('pendingAlert');
    if (!alert) return;
    
    if (total > 0) {
        const parts = [];
        if (students > 0) parts.push(`${students} student(s)`);
        if (instructors > 0) parts.push(`${instructors} instructor(s)`);
        if (parents > 0) parts.push(`${parents} parent(s)`);
        
        document.getElementById('pendingText').textContent = 
            `${total} account(s) awaiting approval: ${parts.join(', ')}`;
        alert.classList.remove('d-none');
        alert.classList.add('d-flex');
    } else {
        alert.classList.add('d-none');
        alert.classList.remove('d-flex');
    }
}


// CHARTS

function renderCharts(stats) {
    // Attendance chart - last 7 days
    const attendanceData = stats.attendance_trend || generatePlaceholderAttendance();
    
    const attCtx = document.getElementById('attendanceChart');
    if (attCtx) {
        if (charts.attendance) charts.attendance.destroy();
        charts.attendance = new Chart(attCtx, {
            type: 'line',
            data: {
                labels: attendanceData.map(d => d.date),
                datasets: [{
                    label: 'Attendance %',
                    data: attendanceData.map(d => d.percentage),
                    borderColor: '#6C63FF',
                    backgroundColor: 'rgba(108, 99, 255, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#6C63FF',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: { callback: v => v + '%' },
                        grid: { color: 'rgba(0,0,0,0.05)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }
    
    // Users distribution chart
    const usersCtx = document.getElementById('usersChart');
    if (usersCtx) {
        if (charts.users) charts.users.destroy();
        charts.users = new Chart(usersCtx, {
            type: 'doughnut',
            data: {
                labels: ['Students', 'Instructors', 'Parents', 'Admins'],
                datasets: [{
                    data: [
                        stats.total_students || 0,
                        stats.total_instructors || 0,
                        stats.total_parents || 0,
                        stats.total_admins || 0
                    ],
                    backgroundColor: ['#6C63FF', '#22C55E', '#F59E0B', '#8B5CF6'],
                    borderWidth: 0,
                    cutout: '65%'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            padding: 12,
                            font: { size: 11 }
                        }
                    }
                }
            }
        });
    }
}

function generatePlaceholderAttendance() {
    const days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
    return days.map(day => ({
        date: day,
        percentage: Math.round(70 + Math.random() * 25)
    }));
}


// RECENT ACTIVITY

function renderActivity(activities) {
    const list = document.getElementById('activityList');
    if (!list) return;
    
    if (activities.length === 0) {
        list.innerHTML = `
            <div class="text-center py-4 text-muted">
                <i class="fas fa-inbox fa-3x mb-2" style="opacity:0.3"></i>
                <p class="mb-0">No recent activity</p>
            </div>`;
        return;
    }
    
    const iconMap = {
        approved: { icon: 'fa-check-circle', color: 'bg-success' },
        rejected: { icon: 'fa-times-circle', color: 'bg-danger' },
        suspended: { icon: 'fa-ban', color: 'bg-warning' },
        reactivated: { icon: 'fa-undo', color: 'bg-info' }
    };
    
    let html = '';
    activities.forEach(a => {
        const config = iconMap[a.action] || { icon: 'fa-bell', color: 'bg-secondary' };
        const timeAgo = getTimeAgo(a.created_at);
        
        html += `
            <div class="activity-item">
                <div class="activity-icon ${config.color} text-white">
                    <i class="fas ${config.icon}"></i>
                </div>
                <div class="activity-content">
                    <div class="activity-title">${a.user_name} - ${a.action}</div>
                    <div class="activity-text">
                        ${a.reason ? `Reason: ${escapeHtml(a.reason)}` : `Action by ${a.performer_name}`}
                    </div>
                    <div class="activity-time">
                        <i class="far fa-clock me-1"></i>${timeAgo}
                    </div>
                </div>
            </div>
        `;
    });
    
    list.innerHTML = html;
}


// ALERTS

function renderAlerts(alerts) {
    const list = document.getElementById('alertsList');
    if (!list) return;
    
    if (alerts.length === 0) {
        list.innerHTML = `
            <div class="p-3 text-center text-muted">
                <i class="fas fa-check-circle text-success fa-2x mb-2"></i>
                <p class="small mb-0">All clear! No alerts at the moment.</p>
            </div>`;
        return;
    }
    
    const colorMap = {
        danger: 'text-danger',
        warning: 'text-warning',
        info: 'text-primary',
        success: 'text-success'
    };
    
    let html = '';
    alerts.forEach(a => {
        html += `
            <div class="alert-item">
                <i class="fas fa-circle ${colorMap[a.type] || 'text-muted'} alert-dot"></i>
                <span>${escapeHtml(a.message)}</span>
            </div>
        `;
    });
    
    list.innerHTML = html;
}


// HELPERS

function getTimeAgo(dateStr) {
    if (!dateStr) return '';
    const date = new Date(dateStr);
    const now = new Date();
    const diff = Math.floor((now - date) / 1000);
    
    if (diff < 60) return 'Just now';
    if (diff < 3600) return Math.floor(diff / 60) + 'm ago';
    if (diff < 86400) return Math.floor(diff / 3600) + 'h ago';
    if (diff < 604800) return Math.floor(diff / 86400) + 'd ago';
    return date.toLocaleDateString();
}

function escapeHtml(str) {
    if (!str) return '';
    return String(str).replace(/[&<>"']/g, m => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[m]));
}

function showToast(message, type = 'info') {
    const colors = { success: '#22C55E', error: '#EF4444', info: '#6C63FF', warning: '#F59E0B' };
    const toast = document.createElement('div');
    toast.style.cssText = `
        position: fixed; top: 90px; right: 20px; padding: 14px 24px;
        background: ${colors[type]}; color: white; border-radius: 10px;
        font-weight: 600; z-index: 9999; box-shadow: 0 8px 32px rgba(0,0,0,0.2);
    `;
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}
</script>

<?php include 'includes/footer.php'; ?>