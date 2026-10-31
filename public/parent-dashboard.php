<?php
// public/parent-dashboard.php - DYNAMIC PARENT DASHBOARD


session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SESSION['role'] !== 'parent') {
    header('Location: dashboard.php');
    exit();
}

$userName = $_SESSION['full_name'] ?? 'Parent';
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
                <i class="fas fa-user-friends text-primary me-2"></i>Parent Dashboard
            </h2>
            <p class="text-muted mb-0">Welcome back, <?php echo htmlspecialchars($userName); ?>! Monitor your child's progress.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary" onclick="refreshData()">
                <i class="fas fa-sync-alt me-1"></i>Refresh
            </button>
        </div>
    </div>

    <!-- Child Selector -->
    <div class="row mb-4">
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="select-child-icon">
                            <i class="fas fa-child"></i>
                        </div>
                        <div class="flex-grow-1">
                            <label class="form-label fw-semibold mb-1">Select Child</label>
                            <select class="form-select" id="childSelect" onchange="loadChildData()">
                                <option value="">Loading...</option>
                            </select>
                        </div>
                        <span class="badge bg-primary" id="childCount">—</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3" id="childQuickInfo">
                    <div class="text-muted small">Select a child to see their info</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Empty State (no children) -->
    <div id="noChildrenState" class="d-none">
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <i class="fas fa-user-friends fa-4x text-muted mb-3" style="opacity:0.3"></i>
                <h5 class="text-muted">No children linked yet</h5>
                <p class="text-muted small mb-0">Contact the administrator to link your child's account to yours.</p>
            </div>
        </div>
    </div>

    <!-- Loading -->
    <div id="loadingState" class="d-none">
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <div class="spinner-border text-primary"></div>
                <p class="text-muted mt-2 mb-0">Loading child data...</p>
            </div>
        </div>
    </div>

    <!-- Main Content (populated dynamically) -->
    <div id="mainContent" style="display:none;">
        <!-- Stats Cards -->
        <div class="row g-4 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-label">Attendance Rate</div>
                            <div class="stat-value" id="childAttendance">0%</div>
                            <div class="stat-change up mt-1" id="attendanceChange">
                                <i class="fas fa-calendar-check"></i> —
                            </div>
                        </div>
                        <div class="stat-icon blue"><i class="fas fa-calendar-check"></i></div>
                    </div>
                    <div class="mt-3">
                        <div class="progress" style="height:6px;background:var(--gray-200);">
                            <div class="progress-bar bg-primary" id="attendanceBar" style="width:0%;border-radius:var(--radius-full);"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-label">Current GPA</div>
                            <div class="stat-value" id="childGPA">0.00</div>
                            <div class="stat-change up mt-1" id="gpaChange">
                                <i class="fas fa-star"></i> —
                            </div>
                        </div>
                        <div class="stat-icon green"><i class="fas fa-star"></i></div>
                    </div>
                    <div class="mt-3 small text-muted">
                        Based on <span id="gradesCount">0</span> graded assessments
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-label">Modules</div>
                            <div class="stat-value" id="childModules">0</div>
                            <div class="stat-change up mt-1">
                                <i class="fas fa-layer-group"></i> Enrolled
                            </div>
                        </div>
                        <div class="stat-icon purple"><i class="fas fa-layer-group"></i></div>
                    </div>
                    <div class="mt-3 small text-muted">
                        <span id="classInfo">—</span>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-label">Assignments</div>
                            <div class="stat-value" id="childAssignments">0</div>
                            <div class="stat-change up mt-1" id="assignmentChange">
                                <i class="fas fa-tasks"></i> —
                            </div>
                        </div>
                        <div class="stat-icon orange"><i class="fas fa-tasks"></i></div>
                    </div>
                    <div class="mt-3 small text-muted">
                        <span id="assignmentInfo">—</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4" id="childProgressPanel">
            <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="mb-1"><i class="fas fa-chart-pie text-primary me-2"></i>Progress Overview</h5>
                    <small class="text-muted">Recorded indicators, goals, and current support</small>
                </div>
                <span class="badge bg-primary">Weighted composite</span>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-3 col-6"><div class="progress-indicator"><span>Overall progress</span><strong id="childOverallProgress">—</strong><small id="childProgressStatus">Not assessed</small></div></div>
                    <div class="col-md-3 col-6"><div class="progress-indicator"><span>Average published grade</span><strong id="childAverageGrade">—</strong><small id="childPublishedGrades">No published assessments</small></div></div>
                    <div class="col-md-3 col-6"><div class="progress-indicator"><span>Assignments submitted</span><strong id="childAssignmentCompletion">—</strong><small id="childAssignmentOutstanding">No assignment data</small></div></div>
                    <div class="col-md-3 col-6"><div class="progress-indicator"><span>Open support items</span><strong id="childSupportCount">0</strong><small id="childSupportDetail">No open alerts or actions</small></div></div>
                </div>
                <div class="row g-3">
                    <div class="col-lg-6"><h6 class="fw-bold">Goals</h6><div id="childProgressTargets" class="progress-list"><span class="text-muted small">Loading goals…</span></div></div>
                    <div class="col-lg-6"><h6 class="fw-bold">Alerts and support</h6><div id="childProgressSupport" class="progress-list"><span class="text-muted small">Loading updates…</span></div></div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row g-4 mb-4">
            <div class="col-lg-8">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-chart-line text-primary me-2"></i>Performance Trend</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="performanceChart" height="120"></canvas>
                        <div id="noPerformanceData" class="text-center py-5 d-none">
                            <i class="fas fa-chart-line fa-3x text-muted mb-2" style="opacity:0.3"></i>
                            <p class="text-muted small mb-0">No performance data yet</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-chart-pie text-primary me-2"></i>Attendance Breakdown</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="attendanceChart" height="200"></canvas>
                        <div id="noAttendanceData" class="text-center py-5 d-none">
                            <i class="fas fa-chart-pie fa-3x text-muted mb-2" style="opacity:0.3"></i>
                            <p class="text-muted small mb-0">No attendance records</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs: Grades / Attendance / Activities / Assignments -->
        <div class="card shadow-sm">
            <div class="card-header bg-white p-0">
                <ul class="nav nav-tabs card-header-tabs m-0" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-grades" type="button">
                            <i class="fas fa-book me-1"></i>Grades <span class="badge bg-primary ms-1" id="gradesTabBadge">0</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-attendance" type="button">
                            <i class="fas fa-calendar-check me-1"></i>Attendance <span class="badge bg-primary ms-1" id="attendanceTabBadge">0</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-activities" type="button">
                            <i class="fas fa-calendar-star me-1"></i>Activities <span class="badge bg-primary ms-1" id="activitiesTabBadge">0</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-assignments" type="button">
                            <i class="fas fa-tasks me-1"></i>Assignments <span class="badge bg-primary ms-1" id="assignmentsTabBadge">0</span>
                        </button>
                    </li>
                </ul>
            </div>
            <div class="card-body p-0">
                <div class="tab-content">
                    <!-- Grades Tab -->
                    <div class="tab-pane fade show active" id="tab-grades">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead>
                                    <tr>
                                        <th>Module</th>
                                        <th>Assessment</th>
                                        <th>Type</th>
                                        <th>Score</th>
                                        <th>%</th>
                                        <th>Grade</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody id="gradesBody">
                                    <tr><td colspan="7" class="text-center text-muted py-4">No grades</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Attendance Tab -->
                    <div class="tab-pane fade" id="tab-attendance">
                        <div class="p-3">
                            <div class="row g-3 mb-3">
                                <div class="col-md-3 col-6">
                                    <div class="mini-stat success">
                                        <div class="mini-stat-label">Present</div>
                                        <div class="mini-stat-value" id="attPresent">0</div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="mini-stat danger">
                                        <div class="mini-stat-label">Absent</div>
                                        <div class="mini-stat-value" id="attAbsent">0</div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="mini-stat warning">
                                        <div class="mini-stat-label">Late</div>
                                        <div class="mini-stat-value" id="attLate">0</div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="mini-stat info">
                                        <div class="mini-stat-label">Excused</div>
                                        <div class="mini-stat-value" id="attExcused">0</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Module</th>
                                        <th>Status</th>
                                        <th>Check In</th>
                                        <th>Check Out</th>
                                    </tr>
                                </thead>
                                <tbody id="attendanceBody">
                                    <tr><td colspan="5" class="text-center text-muted py-4">No attendance records</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Activities Tab -->
                    <div class="tab-pane fade" id="tab-activities">
                        <div class="p-3" id="activitiesList">
                            <div class="text-center py-4 text-muted small">Loading activities...</div>
                        </div>
                    </div>

                    <!-- Assignments Tab -->
                    <div class="tab-pane fade" id="tab-assignments">
                        <div class="p-3" id="assignmentsList">
                            <div class="text-center py-4 text-muted small">Loading assignments...</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.select-child-icon {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: var(--primary-gradient);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    flex-shrink: 0;
}

.child-info-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.4rem 0.85rem;
    background: var(--gray-100);
    border-radius: var(--radius-full);
    font-size: 0.85rem;
    color: var(--gray-700);
    font-weight: 600;
}

.child-info-pill i {
    color: var(--primary);
}

.mini-stat {
    padding: 0.75rem 1rem;
    border-radius: var(--radius-md);
    border: 1px solid var(--border-color);
    text-align: center;
}

.mini-stat.success { background: rgba(34, 197, 94, 0.08); border-color: rgba(34, 197, 94, 0.2); }
.mini-stat.danger { background: rgba(239, 68, 68, 0.08); border-color: rgba(239, 68, 68, 0.2); }
.mini-stat.warning { background: rgba(245, 158, 11, 0.08); border-color: rgba(245, 158, 11, 0.2); }
.mini-stat.info { background: rgba(6, 182, 212, 0.08); border-color: rgba(6, 182, 212, 0.2); }

.mini-stat-label {
    font-size: 0.75rem;
    text-transform: uppercase;
    font-weight: 600;
    color: var(--gray-500);
    letter-spacing: 0.5px;
}

.mini-stat-value {
    font-size: 1.5rem;
    font-weight: 700;
    margin-top: 0.15rem;
}

.mini-stat.success .mini-stat-value { color: var(--success); }
.mini-stat.danger .mini-stat-value { color: var(--danger); }
.mini-stat.warning .mini-stat-value { color: var(--warning); }
.mini-stat.info .mini-stat-value { color: var(--info, #06B6D4); }

.activity-card-mini {
    background: var(--gray-50);
    border: 1px solid var(--border-color);
    border-radius: var(--radius-md);
    padding: 1rem;
    margin-bottom: 0.75rem;
    display: flex;
    align-items: center;
    gap: 1rem;
}

.activity-card-mini:last-child { margin-bottom: 0; }

.activity-icon-mini {
    width: 44px;
    height: 44px;
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    flex-shrink: 0;
    font-size: 1rem;
}

.activity-icon-mini.academic { background: linear-gradient(135deg, #6C63FF, #7C3AED); }
.activity-icon-mini.sports { background: linear-gradient(135deg, #F59E0B, #D97706); }
.activity-icon-mini.arts { background: linear-gradient(135deg, #EC4899, #DB2777); }
.activity-icon-mini.workshop { background: linear-gradient(135deg, #06B6D4, #0891B2); }
.activity-icon-mini.extracurricular { background: linear-gradient(135deg, #22C55E, #16A34A); }
.activity-icon-mini.industrial_visit { background: linear-gradient(135deg, #F97316, #EA580C); }
.activity-icon-mini.other { background: linear-gradient(135deg, #64748B, #475569); }

.assignment-card-mini {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-left: 4px solid var(--primary);
    border-radius: var(--radius-md);
    padding: 0.85rem 1rem;
    margin-bottom: 0.75rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
}

.assignment-card-mini.overdue { border-left-color: var(--danger); }
.assignment-card-mini.due-soon { border-left-color: var(--warning); }
.assignment-card-mini.graded { border-left-color: var(--success); }
.assignment-card-mini.submitted { border-left-color: #06B6D4; }

.assignment-card-mini:last-child { margin-bottom: 0; }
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
let children = [];
let currentChild = null;
let charts = { performance: null, attendance: null };


// INIT

document.addEventListener('DOMContentLoaded', async () => {
    if (!token) { window.location.href = 'login.php'; return; }
    await loadChildren();
});


// LOAD CHILDREN

async function loadChildren() {
    const select = document.getElementById('childSelect');

    try {
        const res = await fetch('../api/apis.php?action=children', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();

        if (data.success) {
            children = data.data || [];

            if (children.length === 0) {
                document.getElementById('noChildrenState').classList.remove('d-none');
                select.innerHTML = '<option value="">No children linked</option>';
                document.getElementById('childCount').textContent = '0';
                return;
            }

            select.innerHTML = '<option value="">Select a child...</option>' +
                children.map(c => `<option value="${c.student_id}">${escapeHtml(c.full_name)} (${escapeHtml(c.reg_number || '')})</option>`).join('');

            document.getElementById('childCount').textContent = children.length + ' child(ren)';

            // Auto-select first child
            if (children.length > 0) {
                select.value = children[0].student_id;
                loadChildData();
            }
        } else {
            document.getElementById('noChildrenState').classList.remove('d-none');
            select.innerHTML = '<option value="">Failed to load</option>';
        }
    } catch (e) {
        console.error(e);
        select.innerHTML = '<option value="">Error loading</option>';
        document.getElementById('noChildrenState').classList.remove('d-none');
    }
}


// LOAD CHILD DATA

async function loadChildData() {
    const studentId = document.getElementById('childSelect').value;

    if (!studentId) {
        document.getElementById('mainContent').style.display = 'none';
        return;
    }

    currentChild = children.find(c => String(c.student_id) === String(studentId));
    if (!currentChild) return;

    document.getElementById('loadingState').classList.remove('d-none');
    document.getElementById('mainContent').style.display = 'none';

    renderChildQuickInfo();

    try {
        // Load all child data in parallel
        await Promise.all([
            loadChildAttendance(studentId),
            loadChildGrades(studentId),
            loadChildActivities(studentId),
            loadChildAssignments(studentId),
            loadChildProgress(studentId)
        ]);

        document.getElementById('loadingState').classList.add('d-none');
        document.getElementById('mainContent').style.display = 'block';
    } catch (e) {
        console.error(e);
        document.getElementById('loadingState').classList.add('d-none');
        document.getElementById('mainContent').style.display = 'block';
    }

    async function loadChildProgress(studentId) {
        try {
            const res = await fetch(`../api/apis.php?action=progress-overview&student_id=${encodeURIComponent(studentId)}`, {
                headers: { 'Authorization': 'Bearer ' + token }
            });
            const response = await res.json();
            if (!response.success) throw new Error(response.message || 'Unable to load child progress');

            const overview = response.data || {};
            const metrics = overview.metrics || {};
            const assignments = metrics.assignments || {};
            const alerts = overview.alerts || [];
            const interventions = overview.interventions || [];
            const comments = overview.comments || [];

            document.getElementById('childOverallProgress').textContent =
                metrics.overall_progress_score == null ? '—' : `${metrics.overall_progress_score}%`;
            document.getElementById('childProgressStatus').textContent =
                metrics.progress_status ? metrics.progress_status.replace(/_/g, ' ') : 'Not assessed';
            document.getElementById('childAverageGrade').textContent =
                metrics.average_grade_percent == null ? '—' : `${metrics.average_grade_percent}%`;
            document.getElementById('childPublishedGrades').textContent =
                `${metrics.published_grades || 0} published assessment(s)`;
            document.getElementById('childAssignmentCompletion').textContent =
                `${assignments.submitted || 0}/${assignments.total || 0}`;
            document.getElementById('childAssignmentOutstanding').textContent =
                assignments.completion_rate == null
                    ? 'No assignment data'
                    : `${assignments.completion_rate}% submitted · ${assignments.outstanding || 0} overdue`;
            document.getElementById('childSupportCount').textContent = alerts.length + interventions.length;
            document.getElementById('childSupportDetail').textContent =
                `${alerts.length} open alert(s) · ${interventions.length} active support action(s)`;

            const targets = overview.targets || [];
            document.getElementById('childProgressTargets').innerHTML = targets.length
                ? targets.map(target => `
                    <div class="progress-list-item">
                        <i class="fas fa-flag"></i>
                        <div><strong>${escapeHtml(String(target.metric_key).replace(/_/g, ' '))}: ${escapeHtml(target.target_value)}${target.unit ? ` ${escapeHtml(target.unit)}` : ''}</strong>
                        <small>${escapeHtml(target.academic_year)}${target.term ? ` · Term ${escapeHtml(target.term)}` : ''}</small></div>
                    </div>`).join('')
                : '<div class="text-muted small py-2">No goals have been set yet.</div>';

            const items = [
                ...alerts.map(alert => ({
                    icon: 'fa-triangle-exclamation',
                    title: alert.message,
                    detail: `${alert.severity} alert · ${formatDate(alert.created_at)}`
                })),
                ...interventions.map(item => ({
                    icon: 'fa-hand-holding-heart',
                    title: item.title,
                    detail: `${item.status} · ${item.priority}${item.due_date ? ` · Due ${formatDate(item.due_date)}` : ''}`
                })),
                ...comments.map(comment => ({
                    icon: 'fa-comment-dots',
                    title: comment.body,
                    detail: `Update from school · ${formatDate(comment.created_at)}`
                }))
            ];
            document.getElementById('childProgressSupport').innerHTML = items.length
                ? items.slice(0, 6).map(item => `
                    <div class="progress-list-item"><i class="fas ${item.icon}"></i>
                    <div><strong>${escapeHtml(item.title)}</strong><small>${escapeHtml(item.detail)}</small></div></div>`).join('')
                : '<div class="text-muted small py-2">No open alerts or support actions.</div>';
        } catch (error) {
            console.error('Child progress load error:', error);
            document.getElementById('childSupportCount').textContent = '—';
            document.getElementById('childSupportDetail').textContent = 'Progress unavailable';
            document.getElementById('childProgressTargets').innerHTML =
                '<div class="text-danger small py-2">Progress details could not be loaded.</div>';
            document.getElementById('childProgressSupport').innerHTML =
                '<div class="text-danger small py-2">Progress details could not be loaded.</div>';
        }
    }
}


// CHILD QUICK INFO

function renderChildQuickInfo() {
    const container = document.getElementById('childQuickInfo');
    const c = currentChild;

    const initial = (c.full_name || 'S').charAt(0).toUpperCase();

    container.innerHTML = `
        <div class="user-avatar-small" style="width:48px;height:48px;font-size:1.1rem;">${initial}</div>
        <div class="flex-grow-1">
            <div class="fw-bold">${escapeHtml(c.full_name || '')}</div>
            <div class="small text-muted mb-1">
                <i class="fas fa-hashtag me-1"></i>${escapeHtml(c.reg_number || '—')}
            </div>
            <div class="d-flex gap-2 flex-wrap">
                ${c.course_name ? `<span class="child-info-pill"><i class="fas fa-graduation-cap"></i>${escapeHtml(c.course_name)}</span>` : ''}
                ${c.class_name ? `<span class="child-info-pill"><i class="fas fa-chalkboard"></i>${escapeHtml(c.class_name)}</span>` : '<span class="child-info-pill"><i class="fas fa-exclamation-circle text-warning"></i>No class</span>'}
            </div>
        </div>
        <span class="badge bg-${c.enrollment_status === 'active' ? 'success' : 'warning'}">${escapeHtml(c.enrollment_status || 'pending')}</span>
    `;
}


// ATTENDANCE

async function loadChildAttendance(studentId) {
    try {
        const res = await fetch(`../api/apis.php?action=child-attendance&student_id=${studentId}`, {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();

        if (!data.success) return;

        const records = data.data.records || [];
        const summary = data.data.summary || {};

        // Stats card
        document.getElementById('childAttendance').textContent = (summary.percentage || 0) + '%';
        document.getElementById('attendanceBar').style.width = (summary.percentage || 0) + '%';
        document.getElementById('attendanceChange').innerHTML =
            `<i class="fas fa-calendar-check"></i> ${summary.present || 0}/${summary.total || 0}`;

        // Badges
        document.getElementById('attendanceTabBadge').textContent = records.length;

        // Mini stats
        document.getElementById('attPresent').textContent = summary.present || 0;
        document.getElementById('attAbsent').textContent = summary.absent || 0;
        document.getElementById('attLate').textContent = summary.late || 0;
        document.getElementById('attExcused').textContent = summary.excused || 0;

        // Table
        const tbody = document.getElementById('attendanceBody');
        if (records.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">No attendance records</td></tr>';
        } else {
            let html = '';
            records.slice(0, 50).forEach(r => {
                const badgeClass = r.status === 'present' ? 'success' : r.status === 'absent' ? 'danger' : r.status === 'late' ? 'warning' : 'info';
                html += `
                    <tr>
                        <td>${formatDate(r.date)}</td>
                        <td>${escapeHtml(r.module_name || '')}</td>
                        <td><span class="badge bg-${badgeClass}">${escapeHtml(r.status)}</span></td>
                        <td>${formatTime(r.check_in_time) || '—'}</td>
                        <td>${formatTime(r.check_out_time) || '—'}</td>
                    </tr>
                `;
            });
            tbody.innerHTML = html;
        }

        // Chart
        renderAttendanceChart(summary);
    } catch (e) {
        console.error('Attendance error:', e);
    }
}


// GRADES

async function loadChildGrades(studentId) {
    try {
        const res = await fetch(`../api/apis.php?action=child-grades&student_id=${studentId}`, {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();

        if (!data.success) return;

        const grades = data.data.grades || [];
        const gpa = data.data.gpa || 0;

        // Stats
        document.getElementById('childGPA').textContent = gpa.toFixed(2);
        document.getElementById('gradesCount').textContent = grades.length;
        document.getElementById('gradesTabBadge').textContent = grades.length;

        const avg = grades.length > 0
            ? (grades.reduce((s, g) => s + parseFloat(g.percentage || 0), 0) / grades.length).toFixed(1)
            : 0;
        document.getElementById('gpaChange').innerHTML = `<i class="fas fa-percentage"></i> ${avg}% avg`;

        // Modules count
        const moduleIds = new Set(grades.map(g => g.module_id));
        document.getElementById('childModules').textContent = moduleIds.size;
        document.getElementById('classInfo').textContent = currentChild.class_name || 'No class assigned';

        // Table
        const tbody = document.getElementById('gradesBody');
        if (grades.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-4">No grades available</td></tr>';
        } else {
            let html = '';
            grades.forEach(g => {
                const pct = parseFloat(g.percentage || 0);
                const pctClass = pct >= 70 ? 'text-success' : pct >= 50 ? 'text-warning' : 'text-danger';
                html += `
                    <tr>
                        <td><strong>${escapeHtml(g.module_name || '')}</strong></td>
                        <td>${escapeHtml(g.assessment_title || '—')}</td>
                        <td><span class="badge bg-light text-dark border">${escapeHtml(g.assessment_type || '')}</span></td>
                        <td>${g.score}/${g.total_marks}</td>
                        <td class="${pctClass} fw-bold">${pct}%</td>
                        <td><span class="badge bg-primary">${g.letter_grade || '—'}</span></td>
                        <td><small class="text-muted">${formatDate(g.date_entered)}</small></td>
                    </tr>
                `;
            });
            tbody.innerHTML = html;
        }

        // Performance chart
        renderPerformanceChart(grades);
    } catch (e) {
        console.error('Grades error:', e);
    }
}


// ACTIVITIES

async function loadChildActivities(studentId) {
    try {
        const res = await fetch('../api/apis.php?action=activities', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();

        if (!data.success) return;

        // Filter to child's class or school-wide
        const classId = currentChild.class_id;
        const activities = (data.data || []).filter(a =>
            !a.class_id || String(a.class_id) === String(classId)
        );

        document.getElementById('activitiesTabBadge').textContent = activities.length;

        const container = document.getElementById('activitiesList');

        if (activities.length === 0) {
            container.innerHTML = `
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-calendar-times fa-3x mb-3" style="opacity:0.3"></i>
                    <p class="mb-0">No activities for this child yet</p>
                </div>`;
            return;
        }

        const iconMap = {
            academic: 'fa-book',
            extracurricular: 'fa-users',
            sports: 'fa-futbol',
            arts: 'fa-palette',
            workshop: 'fa-tools',
            industrial_visit: 'fa-industry',
            other: 'fa-star'
        };

        let html = '';
        activities.slice(0, 20).forEach(a => {
            const icon = iconMap[a.activity_type] || 'fa-star';
            html += `
                <div class="activity-card-mini">
                    <div class="activity-icon-mini ${a.activity_type}">
                        <i class="fas ${icon}"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-bold">${escapeHtml(a.title || '')}</div>
                        <div class="small text-muted">
                            <i class="fas fa-calendar me-1"></i>${formatDate(a.start_date) || 'No date'}
                            ${a.location ? ` • <i class="fas fa-map-marker-alt me-1"></i>${escapeHtml(a.location)}` : ''}
                        </div>
                    </div>
                    <span class="badge bg-primary">${escapeHtml((a.activity_type || '').replace('_', ' '))}</span>
                </div>
            `;
        });
        container.innerHTML = html;
    } catch (e) {
        console.error('Activities error:', e);
        document.getElementById('activitiesList').innerHTML =
            '<div class="text-center py-4 text-muted small">Failed to load activities</div>';
    }
}


// ASSIGNMENTS

async function loadChildAssignments(studentId) {
    try {
        const res = await fetch('../api/apis.php?action=assignments', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();

        if (!data.success) return;

        // Filter to child's class
        const classId = currentChild.class_id;
        const assignments = (data.data || []).filter(a =>
            String(a.class_id) === String(classId)
        );

        document.getElementById('assignmentsTabBadge').textContent = assignments.length;

        // Stats
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        const overdue = assignments.filter(a => a.due_date && new Date(a.due_date) < today).length;
        const upcoming = assignments.filter(a => a.due_date && new Date(a.due_date) >= today).length;

        document.getElementById('childAssignments').textContent = assignments.length;
        document.getElementById('assignmentChange').innerHTML =
            overdue > 0
                ? `<i class="fas fa-exclamation-triangle text-danger"></i> ${overdue} overdue`
                : `<i class="fas fa-clock"></i> ${upcoming} upcoming`;
        document.getElementById('assignmentInfo').textContent = `${upcoming} upcoming • ${overdue} overdue`;

        // List
        const container = document.getElementById('assignmentsList');

        if (assignments.length === 0) {
            container.innerHTML = `
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-tasks fa-3x mb-3" style="opacity:0.3"></i>
                    <p class="mb-0">No assignments for this child yet</p>
                </div>`;
            return;
        }

        // Sort: overdue first, then upcoming
        assignments.sort((a, b) => new Date(a.due_date) - new Date(b.due_date));

        let html = '';
        assignments.forEach(a => {
            const due = a.due_date ? new Date(a.due_date) : null;
            const daysLeft = due ? Math.floor((due - today) / (1000 * 60 * 60 * 24)) : null;

            let status = 'upcoming';
            let statusText = '';
            let statusBadge = 'bg-primary';

            if (daysLeft !== null) {
                if (daysLeft < 0) {
                    status = 'overdue';
                    statusText = `${Math.abs(daysLeft)}d overdue`;
                    statusBadge = 'bg-danger';
                } else if (daysLeft === 0) {
                    status = 'due-soon';
                    statusText = 'Due today';
                    statusBadge = 'bg-warning';
                } else if (daysLeft <= 3) {
                    status = 'due-soon';
                    statusText = `${daysLeft}d left`;
                    statusBadge = 'bg-warning';
                } else {
                    statusText = `${daysLeft}d left`;
                    statusBadge = 'bg-primary';
                }
            }

            html += `
                <div class="assignment-card-mini ${status}">
                    <div class="flex-grow-1">
                        <div class="fw-bold">${escapeHtml(a.title || '')}</div>
                        <div class="small text-muted">
                            <i class="fas fa-book me-1"></i>${escapeHtml(a.subject_name || '')}
                            ${a.assignment_type ? ` • ${escapeHtml(a.assignment_type.replace('_', ' '))}` : ''}
                        </div>
                    </div>
                    <div class="text-end">
                        <span class="badge ${statusBadge} d-block mb-1">${statusText}</span>
                        <small class="text-muted">${due ? formatDate(a.due_date) : 'No due date'}</small>
                    </div>
                </div>
            `;
        });
        container.innerHTML = html;
    } catch (e) {
        console.error('Assignments error:', e);
        document.getElementById('assignmentsList').innerHTML =
            '<div class="text-center py-4 text-muted small">Failed to load assignments</div>';
    }
}


// CHARTS

function renderPerformanceChart(grades) {
    if (!grades || grades.length === 0) {
        document.getElementById('noPerformanceData').classList.remove('d-none');
        document.getElementById('performanceChart').style.display = 'none';
        return;
    }

    document.getElementById('noPerformanceData').classList.add('d-none');
    document.getElementById('performanceChart').style.display = 'block';

    // Sort by date ascending
    const sorted = [...grades].sort((a, b) => new Date(a.date_entered || 0) - new Date(b.date_entered || 0));
    const recent = sorted.slice(-10);

    const ctx = document.getElementById('performanceChart');
    if (charts.performance) charts.performance.destroy();

    charts.performance = new Chart(ctx, {
        type: 'line',
        data: {
            labels: recent.map(g => g.assessment_title || g.assessment_type || ''),
            datasets: [{
                label: 'Score %',
                data: recent.map(g => parseFloat(g.percentage || 0)),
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
                    beginAtZero: true, max: 100,
                    ticks: { callback: v => v + '%' }
                }
            }
        }
    });
}

function renderAttendanceChart(summary) {
    const total = summary.total || 0;
    if (total === 0) {
        document.getElementById('noAttendanceData').classList.remove('d-none');
        document.getElementById('attendanceChart').style.display = 'none';
        return;
    }

    document.getElementById('noAttendanceData').classList.add('d-none');
    document.getElementById('attendanceChart').style.display = 'block';

    const ctx = document.getElementById('attendanceChart');
    if (charts.attendance) charts.attendance.destroy();

    charts.attendance = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Present', 'Absent', 'Late', 'Excused'],
            datasets: [{
                data: [
                    summary.present || 0,
                    summary.absent || 0,
                    summary.late || 0,
                    summary.excused || 0
                ],
                backgroundColor: ['#22C55E', '#EF4444', '#F59E0B', '#06B6D4'],
                borderWidth: 0,
                cutout: '65%'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 12, padding: 10 } }
            }
        }
    });
}


// REFRESH

async function refreshData() {
    document.getElementById('loadingState').classList.remove('d-none');
    document.getElementById('mainContent').style.display = 'none';
    await loadChildData();
    showToast('Refreshed', 'success');
}


// HELPERS

function formatDate(dateStr) {
    if (!dateStr) return '';
    const d = new Date(dateStr);
    return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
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

function showToast(message, type = 'info') {
    const colors = { success: '#22C55E', error: '#EF4444', info: '#6C63FF', warning: '#F59E0B' };
    const toast = document.createElement('div');
    toast.style.cssText = `position:fixed;top:90px;right:20px;padding:14px 24px;
        background:${colors[type]};color:white;border-radius:10px;font-weight:600;
        z-index:9999;box-shadow:0 8px 32px rgba(0,0,0,0.2);`;
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}
</script>

<?php include 'includes/footer.php'; ?>