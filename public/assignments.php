<?php
// public/assignments.php - ASSIGNMENTS MANAGEMENT


session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$userName = $_SESSION['full_name'] ?? 'User';
$userRole = $_SESSION['role'] ?? '';
$canManage = in_array($userRole, ['admin', 'instructor']);
$isStudent = ($userRole === 'student');
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<!-- Chart.js for analytics -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<div class="container-fluid py-4 fade-in">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="fas fa-tasks text-primary me-2"></i>Assignments
            </h2>
            <p class="text-muted mb-0">
                <?php echo $canManage ? 'Create and track assignments' : 'View your assignments and submissions'; ?>
            </p>
        </div>
        <div class="d-flex gap-2">
            <?php if ($canManage): ?>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#assignmentModal" onclick="openAddModal()">
                <i class="fas fa-plus-circle me-2"></i>New Assignment
            </button>
            <?php endif; ?>
            <button class="btn btn-outline-primary" onclick="refreshData()">
                <i class="fas fa-sync-alt"></i>
            </button>
        </div>
    </div>
    
    <!-- Summary Stats -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Total Assignments</div>
                        <div class="stat-value" id="statTotal">0</div>
                        <div class="stat-change up mt-1"><i class="fas fa-list-check"></i> All</div>
                    </div>
                    <div class="stat-icon blue"><i class="fas fa-tasks"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Completed</div>
                        <div class="stat-value text-success" id="statCompleted">0</div>
                        <div class="stat-change up mt-1"><i class="fas fa-check"></i> Submitted</div>
                    </div>
                    <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Pending</div>
                        <div class="stat-value text-warning" id="statPending">0</div>
                        <div class="stat-change up mt-1"><i class="fas fa-clock"></i> Due soon</div>
                    </div>
                    <div class="stat-icon orange"><i class="fas fa-clock"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Overdue</div>
                        <div class="stat-value text-danger" id="statOverdue">0</div>
                        <div class="stat-change down mt-1"><i class="fas fa-exclamation-triangle"></i> Missed</div>
                    </div>
                    <div class="stat-icon pink"><i class="fas fa-exclamation-circle"></i></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Charts Row -->
    <div class="row g-4 mb-4">
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="fas fa-chart-pie text-primary me-2"></i>Status Breakdown</h6>
                </div>
                <div class="card-body">
                    <canvas id="statusChart" height="200"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="fas fa-chart-bar text-success me-2"></i>By Course</h6>
                </div>
                <div class="card-body">
                    <canvas id="courseChart" height="200"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="fas fa-chart-line text-warning me-2"></i>By Grade</h6>
                </div>
                <div class="card-body">
                    <canvas id="gradeChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Filters -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-center">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" id="searchAssignments" placeholder="Search assignments...">
                    </div>
                </div>
                <div class="col-md-2">
                    <select class="form-select" id="filterClass" onchange="renderAssignments()">
                        <option value="">All Classes</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select class="form-select" id="filterSubject" onchange="renderAssignments()">
                        <option value="">All Subjects</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select class="form-select" id="filterStatus" onchange="renderAssignments()">
                        <option value="">All Status</option>
                        <option value="overdue">Overdue</option>
                        <option value="due-soon">Due Soon</option>
                        <option value="upcoming">Upcoming</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
                <div class="col-md-2 text-end">
                    <button class="btn btn-outline-secondary w-100" onclick="resetFilters()">
                        <i class="fas fa-redo me-1"></i>Reset
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Assignments Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-list me-2"></i>All Assignments</h5>
            <span class="badge bg-primary" id="assignmentCount">0 assignments</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th style="width: 100px;">Due Date</th>
                            <th style="width: 90px;">Days Left</th>
                            <th>Assignment</th>
                            <th>Subject</th>
                            <th>Class</th>
                            <th style="width: 90px;">Type</th>
                            <th style="width: 110px;">Status</th>
                            <th style="width: 100px;" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="assignmentsBody">
                        <tr><td colspan="8" class="text-center py-5">
                            <div class="spinner-border text-primary"></div>
                            <p class="text-muted mt-2">Loading assignments...</p>
                        </td></tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white">
            <span class="text-muted small" id="recordCount">Loading...</span>
        </div>
    </div>
</div>


<!-- ASSIGNMENT MODAL -->

<div class="modal fade" id="assignmentModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="assignmentModalTitle">
                    <i class="fas fa-plus-circle me-2"></i>Create New Assignment
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="assignmentMessage" class="alert d-none"></div>
                <form id="assignmentForm">
                    <input type="hidden" id="assignment_id">
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Assignment Title *</label>
                        <input type="text" class="form-control" id="title" placeholder="e.g., Build a Database Schema" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Class *</label>
                            <select class="form-select" id="class_id" onchange="loadSubjectsForClass()" required>
                                <option value="">Select Class</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Subject *</label>
                            <select class="form-select" id="subject_id" required>
                                <option value="">Select Subject</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Due Date *</label>
                            <input type="date" class="form-control" id="due_date" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Total Marks</label>
                            <input type="number" class="form-control" id="total_marks" value="100" min="1">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Type</label>
                            <select class="form-select" id="assignment_type">
                                <option value="homework">Homework</option>
                                <option value="quiz">Quiz</option>
                                <option value="project">Project</option>
                                <option value="lab">Lab</option>
                                <option value="practical">Practical</option>
                                <option value="presentation">Presentation</option>
                                <option value="industrial_attachment">Industrial Attachment</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description / Instructions</label>
                        <textarea class="form-control" id="description" rows="4" placeholder="Describe the assignment requirements..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveAssignment()">
                    <i class="fas fa-save me-2"></i>Save Assignment
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.days-left-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.35rem 0.65rem;
    border-radius: var(--radius-full);
    font-weight: 700;
    font-size: 0.75rem;
}

.days-left-badge.overdue {
    background: rgba(239, 68, 68, 0.1);
    color: var(--danger);
}

.days-left-badge.today {
    background: rgba(245, 158, 11, 0.15);
    color: var(--warning);
    animation: pulse 1.5s infinite;
}

.days-left-badge.soon {
    background: rgba(245, 158, 11, 0.1);
    color: var(--warning);
}

.days-left-badge.upcoming {
    background: rgba(108, 99, 255, 0.1);
    color: var(--primary);
}

.days-left-badge.completed {
    background: rgba(34, 197, 94, 0.1);
    color: var(--success);
}

.assignment-title {
    font-weight: 600;
    color: var(--gray-800);
}

.assignment-desc {
    font-size: 0.8rem;
    color: var(--gray-500);
    margin-top: 0.25rem;
}

tr.row-overdue {
    background: rgba(239, 68, 68, 0.03);
}

tr.row-overdue:hover {
    background: rgba(239, 68, 68, 0.06);
}
</style>

<script>

// STATE

const token = localStorage.getItem('token');
const canManage = <?php echo $canManage ? 'true' : 'false'; ?>;
const isStudent = <?php echo $isStudent ? 'true' : 'false'; ?>;
let assignments = [];
let classes = [];
let allSubjects = [];
let charts = {};

const typeIcons = {
    homework: 'fa-book',
    quiz: 'fa-question-circle',
    project: 'fa-project-diagram',
    lab: 'fa-flask',
    practical: 'fa-tools',
    presentation: 'fa-chalkboard-teacher',
    industrial_attachment: 'fa-industry'
};


// INIT

document.addEventListener('DOMContentLoaded', async () => {
    if (!token) {
        window.location.href = 'login.php';
        return;
    }
    
    await Promise.all([loadClasses(), loadAllSubjects()]);
    await loadAssignments();
    
    document.getElementById('searchAssignments').addEventListener('input', debounce(renderAssignments, 300));
});

function debounce(fn, delay) {
    let t;
    return (...args) => { clearTimeout(t); t = setTimeout(() => fn(...args), delay); };
}


// LOAD DATA

async function loadClasses() {
    try {
        const res = await fetch('../api/apis.php?action=classes', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();
        if (data.success) {
            classes = data.data || [];
            const filterEl = document.getElementById('filterClass');
            filterEl.innerHTML = '<option value="">All Classes</option>' +
                classes.map(c => `<option value="${c.class_id}">${escapeHtml(c.class_name)}</option>`).join('');
            
            const modalEl = document.getElementById('class_id');
            if (modalEl) {
                modalEl.innerHTML = '<option value="">Select Class</option>' +
                    classes.map(c => `<option value="${c.class_id}">${escapeHtml(c.class_name)}</option>`).join('');
            }
        }
    } catch (e) { console.error(e); }
}

async function loadAllSubjects() {
    try {
        const res = await fetch('../api/apis.php?action=subjects', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();
        if (data.success) {
            allSubjects = data.data || [];
            const filterEl = document.getElementById('filterSubject');
            filterEl.innerHTML = '<option value="">All Subjects</option>' +
                allSubjects.map(s => `<option value="${s.subject_id}">${escapeHtml(s.subject_name)}</option>`).join('');
        }
    } catch (e) { console.error(e); }
}

function loadSubjectsForClass() {
    const classId = document.getElementById('class_id').value;
    const subjectSelect = document.getElementById('subject_id');
    
    if (!classId) {
        subjectSelect.innerHTML = '<option value="">Select Subject</option>';
        return;
    }
    
    const subjects = allSubjects.filter(s => String(s.class_id) === String(classId));
    subjectSelect.innerHTML = '<option value="">Select Subject</option>' +
        subjects.map(s => `<option value="${s.subject_id}">${escapeHtml(s.subject_name)}</option>`).join('');
}

async function loadAssignments() {
    try {
        const res = await fetch('../api/apis.php?action=assignments', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();
        if (data.success) {
            assignments = data.data || [];
            computeStats();
            renderCharts();
        }
    } catch (e) { console.error(e); }
}


// STATS

function computeStats() {
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    
    let completed = 0, pending = 0, overdue = 0;
    
    assignments.forEach(a => {
        const due = a.due_date ? new Date(a.due_date) : null;
        const daysLeft = due ? Math.floor((due - today) / (1000 * 60 * 60 * 24)) : 0;
        
        if (isStudent) {
            // Student view: check submission status
            const status = a.submission_status;
            if (status === 'graded' || status === 'submitted') completed++;
            else if (daysLeft < 0) overdue++;
            else pending++;
        } else {
            // Admin/instructor view
            if (daysLeft < 0) overdue++;
            else pending++;
            const subCount = parseInt(a.submission_count) || 0;
            if (subCount > 0) completed++;
        }
    });
    
    document.getElementById('statTotal').textContent = assignments.length;
    document.getElementById('statCompleted').textContent = completed;
    document.getElementById('statPending').textContent = pending;
    document.getElementById('statOverdue').textContent = overdue;
}


// CHARTS

function renderCharts() {
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    
    // Status breakdown
    let statusCompleted = 0, statusPending = 0, statusOverdue = 0;
    assignments.forEach(a => {
        const due = a.due_date ? new Date(a.due_date) : null;
        const daysLeft = due ? Math.floor((due - today) / (1000 * 60 * 60 * 24)) : 0;
        if (daysLeft < 0) statusOverdue++;
        else if (daysLeft <= 3) statusPending++;
        else statusCompleted++; // using as "safe"
    });
    
    const statusCtx = document.getElementById('statusChart');
    if (statusCtx) {
        if (charts.status) charts.status.destroy();
        charts.status = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Safe', 'Due Soon', 'Overdue'],
                datasets: [{
                    data: [statusCompleted, statusPending, statusOverdue],
                    backgroundColor: ['#22C55E', '#F59E0B', '#EF4444'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } } }
            }
        });
    }
    
    // By course/subject
    const bySubject = {};
    assignments.forEach(a => {
        const key = a.subject_name || 'Unassigned';
        bySubject[key] = (bySubject[key] || 0) + 1;
    });
    
    const subjectLabels = Object.keys(bySubject).slice(0, 6);
    const subjectData = subjectLabels.map(k => bySubject[k]);
    
    const courseCtx = document.getElementById('courseChart');
    if (courseCtx) {
        if (charts.course) charts.course.destroy();
        charts.course = new Chart(courseCtx, {
            type: 'bar',
            data: {
                labels: subjectLabels,
                datasets: [{
                    label: 'Assignments',
                    data: subjectData,
                    backgroundColor: 'rgba(108, 99, 255, 0.7)',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y',
                plugins: { legend: { display: false } },
                scales: {
                    x: { beginAtZero: true, ticks: { stepSize: 1 } },
                    y: { ticks: { font: { size: 10 } } }
                }
            }
        });
    }
    
    // By grade (only for admin/instructor)
    const gradeRanges = { 'A (80-100)': 0, 'B (70-79)': 0, 'C (60-69)': 0, 'D (50-59)': 0, 'F (0-49)': 0 };
    
    // For now use total_marks as approximation
    assignments.forEach(a => {
        // Skip since no grades yet
    });
    
    // Placeholder - count types
    const byType = {};
    assignments.forEach(a => {
        const key = a.assignment_type || 'other';
        byType[key] = (byType[key] || 0) + 1;
    });
    
    const gradeCtx = document.getElementById('gradeChart');
    if (gradeCtx) {
        if (charts.grade) charts.grade.destroy();
        charts.grade = new Chart(gradeCtx, {
            type: 'bar',
            data: {
                labels: Object.keys(byType).map(t => t.charAt(0).toUpperCase() + t.slice(1)),
                datasets: [{
                    label: 'Count',
                    data: Object.values(byType),
                    backgroundColor: [
                        '#6C63FF', '#22C55E', '#F59E0B', '#EC4899', '#06B6D4', '#F97316', '#64748B'
                    ],
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                }
            }
        });
    }
}


// REFRESH

async function refreshData() {
    document.getElementById('assignmentsBody').innerHTML = 
        '<tr><td colspan="8" class="text-center py-5"><div class="spinner-border text-primary"></div></td></tr>';
    await loadAssignments();
    renderAssignments();
    showToast('Data refreshed', 'success');
}


// RENDER ASSIGNMENTS

function renderAssignments() {
    const search = (document.getElementById('searchAssignments').value || '').toLowerCase();
    const classFilter = document.getElementById('filterClass').value;
    const subjectFilter = document.getElementById('filterSubject').value;
    const statusFilter = document.getElementById('filterStatus').value;
    
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    
    let filtered = [...assignments];
    
    if (search) {
        filtered = filtered.filter(a => 
            (a.title || '').toLowerCase().includes(search) ||
            (a.description || '').toLowerCase().includes(search)
        );
    }
    if (classFilter) filtered = filtered.filter(a => String(a.class_id) === String(classFilter));
    if (subjectFilter) filtered = filtered.filter(a => String(a.subject_id) === String(subjectFilter));
    
    if (statusFilter) {
        filtered = filtered.filter(a => {
            const due = a.due_date ? new Date(a.due_date) : null;
            const daysLeft = due ? Math.floor((due - today) / (1000 * 60 * 60 * 24)) : 0;
            
            if (statusFilter === 'overdue') return daysLeft < 0;
            if (statusFilter === 'due-soon') return daysLeft >= 0 && daysLeft <= 3;
            if (statusFilter === 'upcoming') return daysLeft > 3;
            if (statusFilter === 'completed') return a.submission_status === 'graded';
            return true;
        });
    }
    
    // Sort by due date
    filtered.sort((a, b) => {
        const aDate = a.due_date ? new Date(a.due_date) : new Date(0);
        const bDate = b.due_date ? new Date(b.due_date) : new Date(0);
        return aDate - bDate;
    });
    
    const tbody = document.getElementById('assignmentsBody');
    document.getElementById('assignmentCount').textContent = filtered.length + ' assignment(s)';
    
    if (filtered.length === 0) {
        tbody.innerHTML = `
            <tr><td colspan="8" class="text-center py-5">
                <i class="fas fa-tasks fa-4x text-muted mb-3" style="opacity:0.3"></i>
                <h5 class="text-muted">No assignments found</h5>
                ${canManage ? `<button class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#assignmentModal" onclick="openAddModal()">
                    <i class="fas fa-plus me-2"></i>Create Assignment
                </button>` : ''}
            </td></tr>`;
        document.getElementById('recordCount').textContent = '0 assignments';
        return;
    }
    
    let html = '';
    filtered.forEach(a => {
        const due = a.due_date ? new Date(a.due_date) : null;
        const daysLeft = due ? Math.floor((due - today) / (1000 * 60 * 60 * 24)) : null;
        
        let daysBadge = '';
        let rowClass = '';
        
        if (daysLeft !== null) {
            if (daysLeft < 0) {
                daysBadge = `<span class="days-left-badge overdue"><i class="fas fa-exclamation-triangle"></i>${Math.abs(daysLeft)}d overdue</span>`;
                rowClass = 'row-overdue';
            } else if (daysLeft === 0) {
                daysBadge = `<span class="days-left-badge today"><i class="fas fa-fire"></i>Due Today</span>`;
                rowClass = 'row-overdue';
            } else if (daysLeft <= 3) {
                daysBadge = `<span class="days-left-badge soon"><i class="fas fa-clock"></i>${daysLeft}d left</span>`;
            } else {
                daysBadge = `<span class="days-left-badge upcoming"><i class="fas fa-calendar"></i>${daysLeft}d</span>`;
            }
        }
        
        const type = a.assignment_type || 'homework';
        const typeIcon = typeIcons[type] || 'fa-book';
        
        let statusBadge = '';
        if (isStudent) {
            const subStatus = a.submission_status || 'pending';
            const statusMap = {
                pending: '<span class="badge bg-secondary">Pending</span>',
                submitted: '<span class="badge bg-info">Submitted</span>',
                graded: '<span class="badge bg-success">Graded</span>',
                late: '<span class="badge bg-warning">Late</span>',
                missing: '<span class="badge bg-danger">Missing</span>'
            };
            statusBadge = statusMap[subStatus] || statusMap.pending;
        } else {
            const subCount = parseInt(a.submission_count) || 0;
            statusBadge = subCount > 0 
                ? `<span class="badge bg-info">${subCount} submitted</span>`
                : '<span class="badge bg-secondary">No submissions</span>';
        }
        
        const formattedDate = due ? due.toLocaleDateString('en-US', { month: 'short', day: 'numeric' }) : 'N/A';
        
        html += `
            <tr class="${rowClass}">
                <td><strong>${formattedDate}</strong></td>
                <td>${daysBadge}</td>
                <td>
                    <div class="assignment-title">${escapeHtml(a.title)}</div>
                    ${a.description ? `<div class="assignment-desc">${escapeHtml(a.description.substring(0, 60))}${a.description.length > 60 ? '...' : ''}</div>` : ''}
                </td>
                <td><span class="badge bg-primary">${escapeHtml(a.subject_name || 'N/A')}</span></td>
                <td>${escapeHtml(a.class_name || 'N/A')}</td>
                <td>
                    <span class="badge bg-light text-dark border">
                        <i class="fas ${typeIcon} me-1"></i>${type.charAt(0).toUpperCase() + type.slice(1)}
                    </span>
                </td>
                <td>${statusBadge}</td>
                <td class="text-center">
                    <button class="btn btn-sm btn-outline-primary" onclick="viewAssignment(${a.assignment_id})" title="View">
                        <i class="fas fa-eye"></i>
                    </button>
                    ${canManage ? `
                    <button class="btn btn-sm btn-outline-danger" onclick="deleteAssignment(${a.assignment_id}, '${escapeHtml(a.title)}')" title="Delete">
                        <i class="fas fa-trash"></i>
                    </button>` : ''}
                </td>
            </tr>
        `;
    });
    
    tbody.innerHTML = html;
    document.getElementById('recordCount').textContent = `Showing ${filtered.length} of ${assignments.length} assignment(s)`;
}


// MODAL

function openAddModal() {
    document.getElementById('assignmentModalTitle').innerHTML = '<i class="fas fa-plus-circle me-2"></i>Create New Assignment';
    document.getElementById('assignmentForm').reset();
    document.getElementById('assignment_id').value = '';
    document.getElementById('total_marks').value = 100;
    document.getElementById('subject_id').innerHTML = '<option value="">Select Subject</option>';
    document.getElementById('assignmentMessage').classList.add('d-none');
    
    // Set default due date to 7 days from now
    const d = new Date();
    d.setDate(d.getDate() + 7);
    document.getElementById('due_date').value = d.toISOString().split('T')[0];
}


// SAVE ASSIGNMENT

async function saveAssignment() {
    const msg = document.getElementById('assignmentMessage');
    msg.classList.add('d-none');
    
    const data = {
        title: document.getElementById('title').value.trim(),
        class_id: document.getElementById('class_id').value,
        subject_id: document.getElementById('subject_id').value,
        due_date: document.getElementById('due_date').value,
        total_marks: document.getElementById('total_marks').value,
        assignment_type: document.getElementById('assignment_type').value,
        description: document.getElementById('description').value.trim(),
    };
    
    if (!data.title || !data.class_id || !data.subject_id || !data.due_date) {
        msg.className = 'alert alert-danger';
        msg.textContent = 'Title, class, subject, and due date are required';
        msg.classList.remove('d-none');
        return;
    }
    
    try {
        const res = await fetch('../api/apis.php?action=assignments', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': 'Bearer ' + token
            },
            body: JSON.stringify(data)
        });
        const result = await res.json();
        
        if (result.success) {
            msg.className = 'alert alert-success';
            msg.textContent = 'Assignment created successfully!';
            msg.classList.remove('d-none');
            
            setTimeout(() => {
                bootstrap.Modal.getInstance(document.getElementById('assignmentModal')).hide();
                refreshData();
            }, 800);
        } else {
            msg.className = 'alert alert-danger';
            msg.textContent = result.message || 'Save failed';
            msg.classList.remove('d-none');
        }
    } catch (e) {
        msg.className = 'alert alert-danger';
        msg.textContent = 'Network error';
        msg.classList.remove('d-none');
    }
}


// DELETE ASSIGNMENT

async function deleteAssignment(id, title) {
    if (!confirm(`Delete assignment "${title}"?`)) return;
    
    try {
        const res = await fetch(`../api/apis.php?action=assignments&id=${id}`, {
            method: 'DELETE',
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const result = await res.json();
        
        if (result.success) {
            showToast('Assignment deleted', 'success');
            refreshData();
        } else {
            showToast(result.message || 'Delete failed', 'error');
        }
    } catch (e) {
        showToast('Network error', 'error');
    }
}


// VIEW ASSIGNMENT

function viewAssignment(id) {
    const a = assignments.find(x => x.assignment_id === id);
    if (!a) return;
    
    const due = a.due_date ? new Date(a.due_date).toLocaleDateString() : 'N/A';
    
    alert(`📋 Assignment Details\n\n` +
          `Title: ${a.title}\n` +
          `Subject: ${a.subject_name}\n` +
          `Class: ${a.class_name}\n` +
          `Type: ${a.assignment_type}\n` +
          `Due Date: ${due}\n` +
          `Total Marks: ${a.total_marks}\n` +
          `Submissions: ${a.submission_count || 0}\n\n` +
          `Description:\n${a.description || 'No description'}`);
}


// HELPERS

function resetFilters() {
    document.getElementById('searchAssignments').value = '';
    document.getElementById('filterClass').value = '';
    document.getElementById('filterSubject').value = '';
    document.getElementById('filterStatus').value = '';
    renderAssignments();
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