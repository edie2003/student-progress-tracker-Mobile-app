<?php
// public/reports.php - DYNAMIC REPORTS MANAGEMENT


session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if (!in_array($_SESSION['role'], ['admin', 'instructor'])) {
    header('Location: dashboard.php');
    exit();
}

$userName = $_SESSION['full_name'] ?? 'User';
$userRole = $_SESSION['role'] ?? 'instructor';
$canManage = ($userRole === 'admin');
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
                <i class="fas fa-chart-bar text-primary me-2"></i>Reports
            </h2>
            <p class="text-muted mb-0">Generate, view, and manage academic reports.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" onclick="scrollToGenerator()">
                <i class="fas fa-plus-circle me-2"></i>Generate Report
            </button>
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
                        <div class="stat-label">Total Reports</div>
                        <div class="stat-value" id="statTotal">0</div>
                        <div class="stat-change up mt-1"><i class="fas fa-file-alt"></i> All time</div>
                    </div>
                    <div class="stat-icon blue"><i class="fas fa-file-alt"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">This Month</div>
                        <div class="stat-value text-success" id="statMonth">0</div>
                        <div class="stat-change up mt-1"><i class="fas fa-calendar-day"></i> Recent</div>
                    </div>
                    <div class="stat-icon green"><i class="fas fa-calendar-day"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Students Covered</div>
                        <div class="stat-value text-warning" id="statStudents">0</div>
                        <div class="stat-change up mt-1"><i class="fas fa-user-graduate"></i> Unique</div>
                    </div>
                    <div class="stat-icon orange"><i class="fas fa-user-graduate"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Report Types</div>
                        <div class="stat-value text-purple" id="statTypes">0</div>
                        <div class="stat-change up mt-1"><i class="fas fa-tags"></i> Available</div>
                    </div>
                    <div class="stat-icon purple"><i class="fas fa-tags"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="fas fa-chart-line text-primary me-2"></i>Reports Generated (Last 30 Days)</h6>
                </div>
                <div class="card-body">
                    <canvas id="trendChart" height="110"></canvas>
                    <div id="noTrendData" class="text-center py-5 d-none">
                        <i class="fas fa-chart-line fa-3x text-muted mb-2" style="opacity:0.3"></i>
                        <p class="text-muted small mb-0">No report data yet</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="fas fa-chart-pie text-primary me-2"></i>By Type</h6>
                </div>
                <div class="card-body">
                    <canvas id="typeChart" height="200"></canvas>
                    <div id="noTypeData" class="text-center py-5 d-none">
                        <i class="fas fa-chart-pie fa-3x text-muted mb-2" style="opacity:0.3"></i>
                        <p class="text-muted small mb-0">No data yet</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Report Generator -->
    <div class="row g-4 mb-4" id="generatorSection">
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-plus-circle text-primary me-2"></i>Generate New Report</h5>
                </div>
                <div class="card-body">
                    <div id="reportMessage" class="alert d-none"></div>
                    <form id="reportForm">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Report Type *</label>
                            <div class="row g-2" id="typeSelector">
                                <div class="col-md-6">
                                    <div class="report-type-option" data-type="individual" onclick="selectType('individual')">
                                        <i class="fas fa-user-graduate"></i>
                                        <div>
                                            <div class="fw-bold">Individual</div>
                                            <small class="text-muted">Single student report</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="report-type-option" data-type="class" onclick="selectType('class')">
                                        <i class="fas fa-users"></i>
                                        <div>
                                            <div class="fw-bold">Class</div>
                                            <small class="text-muted">All students in a class</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="report-type-option" data-type="attendance" onclick="selectType('attendance')">
                                        <i class="fas fa-calendar-check"></i>
                                        <div>
                                            <div class="fw-bold">Attendance</div>
                                            <small class="text-muted">Attendance patterns</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="report-type-option" data-type="performance" onclick="selectType('performance')">
                                        <i class="fas fa-chart-line"></i>
                                        <div>
                                            <div class="fw-bold">Performance</div>
                                            <small class="text-muted">Grades analysis</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" id="report_type" required>
                        </div>

                        <!-- Dynamic fields -->
                        <div id="dynamicFields">
                            <div class="mb-3" id="studentField" style="display:none;">
                                <label class="form-label fw-semibold">Student *</label>
                                <select class="form-select" id="report_student_id">
                                    <option value="">Select Student</option>
                                </select>
                            </div>
                            <div class="mb-3" id="classField" style="display:none;">
                                <label class="form-label fw-semibold">Class *</label>
                                <select class="form-select" id="report_class_id">
                                    <option value="">Select Class</option>
                                </select>
                            </div>
                            <div class="mb-3" id="courseField" style="display:none;">
                                <label class="form-label fw-semibold">Course</label>
                                <select class="form-select" id="report_course_id">
                                    <option value="">Select Course</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Date From</label>
                                <input type="date" class="form-control" id="report_date_from">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Date To</label>
                                <input type="date" class="form-control" id="report_date_to">
                            </div>
                        </div>

                        <button type="button" class="btn btn-primary w-100 py-2" onclick="generateReport()">
                            <i class="fas fa-file-export me-2"></i>Generate Report
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-lightbulb text-warning me-2"></i>Quick Templates</h5>
                </div>
                <div class="card-body">
                    <div class="quick-template" onclick="quickGenerate('attendance')">
                        <div class="quick-template-icon bg-primary"><i class="fas fa-calendar-check"></i></div>
                        <div>
                            <div class="fw-bold">Attendance Summary</div>
                            <small class="text-muted">Last 30 days for all students</small>
                        </div>
                        <i class="fas fa-arrow-right text-muted ms-auto"></i>
                    </div>
                    <div class="quick-template" onclick="quickGenerate('performance')">
                        <div class="quick-template-icon bg-success"><i class="fas fa-chart-line"></i></div>
                        <div>
                            <div class="fw-bold">Performance Overview</div>
                            <small class="text-muted">Current term grades</small>
                        </div>
                        <i class="fas fa-arrow-right text-muted ms-auto"></i>
                    </div>
                    <div class="quick-template" onclick="quickGenerate('class')">
                        <div class="quick-template-icon bg-warning"><i class="fas fa-users"></i></div>
                        <div>
                            <div class="fw-bold">Class Snapshot</div>
                            <small class="text-muted">All students in active classes</small>
                        </div>
                        <i class="fas fa-arrow-right text-muted ms-auto"></i>
                    </div>
                    <div class="quick-template" onclick="quickGenerate('individual')">
                        <div class="quick-template-icon bg-info"><i class="fas fa-user-graduate"></i></div>
                        <div>
                            <div class="fw-bold">Student Transcript</div>
                            <small class="text-muted">Full academic record</small>
                        </div>
                        <i class="fas fa-arrow-right text-muted ms-auto"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reports List -->
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="mb-0"><i class="fas fa-history me-2"></i>Report History</h5>
            <div class="d-flex gap-2">
                <div class="input-group input-group-sm" style="width: 220px;">
                    <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                    <input type="text" class="form-control" id="searchReports" placeholder="Search reports...">
                </div>
                <select class="form-select form-select-sm" id="filterType" onchange="renderReports()" style="width: 150px;">
                    <option value="">All Types</option>
                    <option value="individual">Individual</option>
                    <option value="class">Class</option>
                    <option value="attendance">Attendance</option>
                    <option value="performance">Performance</option>
                    <option value="cohort">Cohort</option>
                </select>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th style="width: 100px;">Report ID</th>
                            <th style="width: 120px;">Type</th>
                            <th>Target</th>
                            <th>Generated By</th>
                            <th>Date</th>
                            <th class="text-center" style="width: 140px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="reportsBody">
                        <tr><td colspan="6" class="text-center py-5">
                            <div class="spinner-border text-primary"></div>
                            <p class="text-muted mt-2">Loading reports...</p>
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

<style>
.report-type-option {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.85rem 1rem;
    background: var(--bg-card);
    border: 2px solid var(--border-color);
    border-radius: var(--radius-md);
    cursor: pointer;
    transition: var(--transition);
    user-select: none;
}

.report-type-option:hover {
    border-color: var(--primary);
    background: rgba(108, 99, 255, 0.03);
}

.report-type-option.selected {
    border-color: var(--primary);
    background: rgba(108, 99, 255, 0.08);
    box-shadow: 0 0 0 3px rgba(108, 99, 255, 0.1);
}

.report-type-option i {
    font-size: 1.25rem;
    color: var(--primary);
    width: 32px;
    text-align: center;
}

.report-type-option .fw-bold {
    font-size: 0.9rem;
}

.quick-template {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem;
    border-radius: var(--radius-md);
    cursor: pointer;
    transition: var(--transition);
    border: 1px solid transparent;
}

.quick-template:hover {
    background: var(--gray-50);
    border-color: var(--border-color);
    transform: translateX(4px);
}

.quick-template-icon {
    width: 40px;
    height: 40px;
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    flex-shrink: 0;
}

.quick-template-icon.bg-primary { background: var(--primary-gradient); }
.quick-template-icon.bg-success { background: linear-gradient(135deg, #22C55E, #16A34A); }
.quick-template-icon.bg-warning { background: linear-gradient(135deg, #F59E0B, #D97706); }
.quick-template-icon.bg-info { background: linear-gradient(135deg, #06B6D4, #0891B2); }

.type-badge {
    padding: 0.3rem 0.65rem;
    border-radius: var(--radius-full);
    font-size: 0.75rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
}

.type-individual { background: rgba(108, 99, 255, 0.1); color: var(--primary); }
.type-class { background: rgba(34, 197, 94, 0.1); color: var(--success); }
.type-attendance { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
.type-performance { background: rgba(139, 92, 246, 0.1); color: var(--purple); }
.type-cohort { background: rgba(236, 72, 153, 0.1); color: var(--pink); }
</style>

<script>

// STATE

const token = localStorage.getItem('token');
let reports = [];
let students = [];
let classes = [];
let courses = [];
let charts = { trend: null, type: null };


// INIT

document.addEventListener('DOMContentLoaded', async () => {
    if (!token) { window.location.href = 'login.php'; return; }

    await Promise.all([loadStudents(), loadClasses(), loadCourses()]);
    await loadReports();

    document.getElementById('searchReports').addEventListener('input', debounce(renderReports, 300));
});

function debounce(fn, delay) {
    let t;
    return (...args) => { clearTimeout(t); t = setTimeout(() => fn(...args), delay); };
}


// LOAD SUPPORTING DATA

async function loadStudents() {
    try {
        const res = await fetch('../api/apis.php?action=manage-users&role=student', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();
        if (data.success) {
            students = data.data || [];
            const select = document.getElementById('report_student_id');
            select.innerHTML = '<option value="">Select Student</option>' +
                students.map(s => `<option value="${s.student_id}">${escapeHtml(s.full_name)} (${escapeHtml(s.reg_number || '')})</option>`).join('');
        }
    } catch (e) { console.error(e); }
}

async function loadClasses() {
    try {
        const res = await fetch('../api/apis.php?action=classes', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();
        if (data.success) {
            classes = data.data || [];
            const select = document.getElementById('report_class_id');
            select.innerHTML = '<option value="">Select Class</option>' +
                classes.map(c => `<option value="${c.class_id}">${escapeHtml(c.class_name)}</option>`).join('');
        }
    } catch (e) { console.error(e); }
}

async function loadCourses() {
    try {
        const res = await fetch('../api/apis.php?action=courses', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();
        if (data.success) {
            courses = data.data || [];
            const select = document.getElementById('report_course_id');
            select.innerHTML = '<option value="">Select Course</option>' +
                courses.map(c => `<option value="${c.course_id}">${escapeHtml(c.course_name)}</option>`).join('');
        }
    } catch (e) { console.error(e); }
}


// LOAD REPORTS

async function loadReports() {
    try {
        const res = await fetch('../api/apis.php?action=reports', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();
        if (data.success) {
            reports = data.data || [];
            computeStats();
            renderCharts();
            renderReports();
        }
    } catch (e) {
        console.error(e);
        document.getElementById('reportsBody').innerHTML =
            '<tr><td colspan="6" class="text-center py-4 text-danger">Failed to load reports</td></tr>';
    }
}

function computeStats() {
    const now = new Date();
    const thisMonth = reports.filter(r => {
        const d = new Date(r.generated_date);
        return d.getMonth() === now.getMonth() && d.getFullYear() === now.getFullYear();
    }).length;

    const uniqueStudents = new Set(reports.filter(r => r.student_id).map(r => r.student_id)).size;
    const types = new Set(reports.map(r => r.report_type)).size;

    document.getElementById('statTotal').textContent = reports.length;
    document.getElementById('statMonth').textContent = thisMonth;
    document.getElementById('statStudents').textContent = uniqueStudents;
    document.getElementById('statTypes').textContent = types || 5;
}


// CHARTS

function renderCharts() {
    if (reports.length === 0) {
        document.getElementById('noTrendData').classList.remove('d-none');
        document.getElementById('noTypeData').classList.remove('d-none');
        return;
    }

    // Trend chart (last 30 days)
    const days = {};
    const today = new Date();
    for (let i = 29; i >= 0; i--) {
        const d = new Date(today);
        d.setDate(d.getDate() - i);
        days[d.toISOString().split('T')[0]] = 0;
    }
    reports.forEach(r => {
        const key = r.generated_date ? r.generated_date.split(' ')[0] : null;
        if (key && days[key] !== undefined) days[key]++;
    });

    const trendCtx = document.getElementById('trendChart');
    if (trendCtx) {
        if (charts.trend) charts.trend.destroy();
        charts.trend = new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: Object.keys(days).map(k => {
                    const d = new Date(k);
                    return d.getDate() + '/' + (d.getMonth() + 1);
                }),
                datasets: [{
                    label: 'Reports',
                    data: Object.values(days),
                    borderColor: '#6C63FF',
                    backgroundColor: 'rgba(108, 99, 255, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 3,
                    pointBackgroundColor: '#6C63FF'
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

    // Type chart
    const types = {};
    reports.forEach(r => {
        const t = r.report_type || 'unknown';
        types[t] = (types[t] || 0) + 1;
    });

    const colors = {
        individual: '#6C63FF',
        class: '#22C55E',
        attendance: '#F59E0B',
        performance: '#8B5CF6',
        cohort: '#EC4899',
        unknown: '#64748B'
    };

    const typeCtx = document.getElementById('typeChart');
    if (typeCtx) {
        if (charts.type) charts.type.destroy();
        charts.type = new Chart(typeCtx, {
            type: 'doughnut',
            data: {
                labels: Object.keys(types).map(t => t.charAt(0).toUpperCase() + t.slice(1)),
                datasets: [{
                    data: Object.values(types),
                    backgroundColor: Object.keys(types).map(t => colors[t] || '#64748B'),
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
}


// TYPE SELECTOR

function selectType(type) {
    document.querySelectorAll('.report-type-option').forEach(el => {
        el.classList.toggle('selected', el.dataset.type === type);
    });
    document.getElementById('report_type').value = type;

    // Show/hide fields
    document.getElementById('studentField').style.display =
        (type === 'individual' || type === 'attendance') ? 'block' : 'none';
    document.getElementById('classField').style.display =
        (type === 'class' || type === 'performance') ? 'block' : 'none';
    document.getElementById('courseField').style.display =
        (type === 'class') ? 'block' : 'none';
}


// GENERATE REPORT

async function generateReport() {
    const msg = document.getElementById('reportMessage');
    msg.classList.add('d-none');

    const type = document.getElementById('report_type').value;
    if (!type) {
        msg.className = 'alert alert-warning';
        msg.textContent = 'Please select a report type';
        msg.classList.remove('d-none');
        return;
    }

    const data = {
        report_type: type,
        student_id: document.getElementById('report_student_id').value || null,
        class_id: document.getElementById('report_class_id').value || null,
        course_id: document.getElementById('report_course_id').value || null,
        date_from: document.getElementById('report_date_from').value || null,
        date_to: document.getElementById('report_date_to').value || null,
    };

    // Validation
    if (type === 'individual' && !data.student_id) {
        msg.className = 'alert alert-danger';
        msg.textContent = 'Please select a student';
        msg.classList.remove('d-none');
        return;
    }
    if (type === 'class' && !data.class_id) {
        msg.className = 'alert alert-danger';
        msg.textContent = 'Please select a class';
        msg.classList.remove('d-none');
        return;
    }

    try {
        const res = await fetch('../api/apis.php?action=reports', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token },
            body: JSON.stringify(data)
        });
        const result = await res.json();

        if (result.success) {
            msg.className = 'alert alert-success';
            msg.innerHTML = '<i class="fas fa-check-circle me-2"></i>Report generated successfully!';
            msg.classList.remove('d-none');
            setTimeout(() => {
                document.getElementById('reportForm').reset();
                document.querySelectorAll('.report-type-option').forEach(el => el.classList.remove('selected'));
                document.getElementById('dynamicFields').querySelectorAll('.mb-3').forEach(el => el.style.display = 'none');
                refreshData();
            }, 1200);
        } else {
            msg.className = 'alert alert-danger';
            msg.textContent = result.message || 'Generation failed';
            msg.classList.remove('d-none');
        }
    } catch (e) {
        msg.className = 'alert alert-danger';
        msg.textContent = 'Network error';
        msg.classList.remove('d-none');
    }
}


// QUICK TEMPLATES

function quickGenerate(type) {
    selectType(type);
    document.getElementById('generatorSection').scrollIntoView({ behavior: 'smooth' });

    // Pre-fill dates for attendance template
    if (type === 'attendance') {
        const today = new Date();
        const past = new Date();
        past.setDate(past.getDate() - 30);
        document.getElementById('report_date_from').value = past.toISOString().split('T')[0];
        document.getElementById('report_date_to').value = today.toISOString().split('T')[0];
    }
}

function scrollToGenerator() {
    document.getElementById('generatorSection').scrollIntoView({ behavior: 'smooth' });
}


// RENDER REPORTS

function renderReports() {
    const search = (document.getElementById('searchReports').value || '').toLowerCase();
    const typeFilter = document.getElementById('filterType').value;

    let filtered = [...reports];

    if (search) {
        filtered = filtered.filter(r =>
            (r.report_type || '').toLowerCase().includes(search) ||
            (r.generated_by_name || '').toLowerCase().includes(search) ||
            (r.reg_number || '').toLowerCase().includes(search) ||
            (r.course_name || '').toLowerCase().includes(search)
        );
    }
    if (typeFilter) filtered = filtered.filter(r => r.report_type === typeFilter);

    const tbody = document.getElementById('reportsBody');

    if (filtered.length === 0) {
        tbody.innerHTML = `
            <tr><td colspan="6" class="text-center py-5">
                <i class="fas fa-file-alt fa-4x text-muted mb-3" style="opacity:0.3"></i>
                <h5 class="text-muted">No reports found</h5>
                <p class="text-muted small">${reports.length === 0 ? 'Generate your first report above' : 'Try adjusting your filters'}</p>
            </td></tr>`;
        document.getElementById('recordCount').textContent = '0 reports';
        return;
    }

    let html = '';
    filtered.forEach(r => {
        const type = r.report_type || 'unknown';
        const typeIcon = {
            individual: 'fa-user-graduate',
            class: 'fa-users',
            attendance: 'fa-calendar-check',
            performance: 'fa-chart-line',
            cohort: 'fa-layer-group'
        }[type] || 'fa-file-alt';

        let target = '—';
        if (r.reg_number) target = `Student: ${r.reg_number}`;
        else if (r.course_name) target = `Course: ${r.course_name}`;
        else if (r.class_name) target = `Class: ${r.class_name}`;

        const date = r.generated_date ? new Date(r.generated_date).toLocaleString('en-US', {
            month: 'short', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit'
        }) : 'N/A';

        html += `
            <tr>
                <td><span class="badge bg-secondary">#RPT-${String(r.report_id).padStart(3, '0')}</span></td>
                <td>
                    <span class="type-badge type-${type}">
                        <i class="fas ${typeIcon}"></i>${type.charAt(0).toUpperCase() + type.slice(1)}
                    </span>
                </td>
                <td><strong>${escapeHtml(target)}</strong></td>
                <td>${escapeHtml(r.generated_by_name || 'System')}</td>
                <td><small>${date}</small></td>
                <td class="text-center">
                    <button class="btn btn-sm btn-outline-primary me-1" onclick="viewReport(${r.report_id})" title="View">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="deleteReport(${r.report_id})" title="Delete">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });

    tbody.innerHTML = html;
    document.getElementById('recordCount').textContent = `Showing ${filtered.length} of ${reports.length} report(s)`;
}


// VIEW / DELETE

function viewReport(id) {
    const r = reports.find(x => x.report_id === id);
    if (!r) return;

    let params = '';
    try {
        const p = typeof r.parameters === 'string' ? JSON.parse(r.parameters) : r.parameters;
        if (p) params = Object.entries(p).map(([k, v]) => `  • ${k}: ${v}`).join('\n');
    } catch (e) { }

    alert(`📄 Report #${r.report_id}\n\n` +
        `Type: ${r.report_type}\n` +
        `Generated by: ${r.generated_by_name || 'System'}\n` +
        `Date: ${r.generated_date || 'N/A'}\n` +
        `Target: ${r.reg_number || r.course_name || r.class_name || 'N/A'}\n\n` +
        (params ? `Parameters:\n${params}\n\n` : '') +
        `(Full report rendering coming in a future update)`);
}

async function deleteReport(id) {
    if (!confirm('Delete this report?')) return;
    try {
        const res = await fetch(`../api/apis.php?action=reports&id=${id}`, {
            method: 'DELETE',
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const result = await res.json();
        if (result.success) {
            showToast('Report deleted', 'success');
            refreshData();
        } else {
            showToast(result.message || 'Delete failed', 'error');
        }
    } catch (e) {
        showToast('Network error', 'error');
    }
}


// HELPERS

async function refreshData() {
    await loadReports();
    showToast('Refreshed', 'success');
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