<?php
// public/students.php - DYNAMIC STUDENT MANAGEMENT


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

<div class="container-fluid py-4 fade-in">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="fas fa-user-graduate text-primary me-2"></i>Student Management
            </h2>
            <p class="text-muted mb-0">Manage all students, enrollments, and class assignments.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#studentModal" onclick="openAddModal()">
                <i class="fas fa-user-plus me-2"></i>Add Student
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
                        <div class="stat-label">Total Students</div>
                        <div class="stat-value" id="statTotal">0</div>
                        <div class="stat-change up mt-1"><i class="fas fa-users"></i> All registered</div>
                    </div>
                    <div class="stat-icon blue"><i class="fas fa-users"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Active</div>
                        <div class="stat-value text-success" id="statActive">0</div>
                        <div class="stat-change up mt-1"><i class="fas fa-check-circle"></i> Enrolled</div>
                    </div>
                    <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Pending Enrollment</div>
                        <div class="stat-value text-warning" id="statPending">0</div>
                        <div class="stat-change down mt-1"><i class="fas fa-clock"></i> Needs action</div>
                    </div>
                    <div class="stat-icon orange"><i class="fas fa-clock"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Unassigned</div>
                        <div class="stat-value text-danger" id="statUnassigned">0</div>
                        <div class="stat-change down mt-1"><i class="fas fa-exclamation-circle"></i> No class</div>
                    </div>
                    <div class="stat-icon pink"><i class="fas fa-exclamation-circle"></i></div>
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
                        <input type="text" class="form-control" id="searchStudents" placeholder="Search by name, reg number, email...">
                    </div>
                </div>
                <div class="col-md-2">
                    <select class="form-select" id="filterCourse" onchange="renderStudents()">
                        <option value="">All Courses</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select class="form-select" id="filterClass" onchange="renderStudents()">
                        <option value="">All Classes</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select class="form-select" id="filterStatus" onchange="renderStudents()">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="pending">Pending</option>
                        <option value="completed">Completed</option>
                        <option value="dropped">Dropped</option>
                    </select>
                </div>
                <div class="col-md-2 text-end">
                    <button class="btn btn-outline-secondary w-100" onclick="resetFilters()">
                        <i class="fas fa-redo me-1"></i>Reset
                    </button>
                </div>
            </div>

            <!-- Bulk actions bar (appears when items selected) -->
            <div id="bulkBar" class="alert alert-info mt-3 mb-0 d-none d-flex align-items-center justify-content-between">
                <span><i class="fas fa-info-circle me-2"></i><strong id="selectedCount">0</strong> student(s) selected</span>
                <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-success" onclick="openBulkEnrollModal()">
                        <i class="fas fa-user-check me-1"></i>Bulk Enroll
                    </button>
                    <button class="btn btn-sm btn-outline-secondary" onclick="clearSelection()">
                        <i class="fas fa-times"></i> Clear
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Students Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-list me-2"></i>All Students</h5>
            <span class="badge bg-primary" id="studentCount">0 students</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th style="width: 40px;">
                                <input type="checkbox" class="form-check-input" id="selectAll" onchange="toggleSelectAll()">
                            </th>
                            <th>Student</th>
                            <th>Reg Number</th>
                            <th>Course</th>
                            <th>Class</th>
                            <th>Guardian</th>
                            <th>Status</th>
                            <th class="text-center" style="width: 160px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="studentsBody">
                        <tr><td colspan="8" class="text-center py-5">
                            <div class="spinner-border text-primary"></div>
                            <p class="text-muted mt-2">Loading students...</p>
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


<!-- ADD/EDIT STUDENT MODAL -->

<div class="modal fade" id="studentModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="studentModalTitle">
                    <i class="fas fa-user-plus me-2"></i>Add New Student
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="studentMessage" class="alert d-none"></div>
                <form id="studentForm">
                    <input type="hidden" id="student_id">

                    <h6 class="text-primary mb-3"><i class="fas fa-user me-2"></i>Personal Information</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Full Name *</label>
                            <input type="text" class="form-control" id="full_name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Email *</label>
                            <input type="email" class="form-control" id="email" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3" id="passwordField">
                            <label class="form-label fw-semibold">Password *</label>
                            <input type="password" class="form-control" id="password" minlength="8">
                            <small class="text-muted">Min 8 chars, uppercase, lowercase, number, special char</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="tel" class="form-control" id="phone">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" class="form-control" id="date_of_birth">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Gender</label>
                            <select class="form-select" id="gender">
                                <option value="">Select</option>
                                <option value="M">Male</option>
                                <option value="F">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" id="address">
                        </div>
                    </div>

                    <h6 class="text-primary mb-3 mt-3"><i class="fas fa-graduation-cap me-2"></i>Academic Information</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Course *</label>
                            <select class="form-select" id="course_id" onchange="filterClassOptions()" required>
                                <option value="">Select Course</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Class</label>
                            <select class="form-select" id="class_id">
                                <option value="">Unassigned</option>
                            </select>
                            <small class="text-muted">Assign a class to enroll the student</small>
                        </div>
                    </div>

                    <h6 class="text-primary mb-3 mt-3"><i class="fas fa-user-friends me-2"></i>Guardian Information</h6>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Guardian Name</label>
                            <input type="text" class="form-control" id="guardian_name">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Guardian Contact</label>
                            <input type="tel" class="form-control" id="guardian_contact">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Guardian Email</label>
                            <input type="email" class="form-control" id="guardian_email">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveStudent()">
                    <i class="fas fa-save me-2"></i>Save Student
                </button>
            </div>
        </div>
    </div>
</div>


<!-- ENROLL STUDENT MODAL (single) -->

<div class="modal fade" id="enrollModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-user-check me-2"></i>Enroll Student</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="enrollMessage" class="alert d-none"></div>
                <p>Enrolling: <strong id="enrollStudentName"></strong></p>
                <input type="hidden" id="enroll_student_id">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Course *</label>
                    <select class="form-select" id="enroll_course_id" onchange="filterEnrollClasses()">
                        <option value="">Select Course</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Class *</label>
                    <select class="form-select" id="enroll_class_id">
                        <option value="">Select Class</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" onclick="submitEnrollment()">
                    <i class="fas fa-check me-2"></i>Enroll Student
                </button>
            </div>
        </div>
    </div>
</div>


<!-- BULK ENROLL MODAL -->

<div class="modal fade" id="bulkEnrollModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-users-cog me-2"></i>Bulk Enroll Students</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="bulkMessage" class="alert d-none"></div>
                <p>Enrolling <strong id="bulkCount">0</strong> student(s) into:</p>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Course *</label>
                    <select class="form-select" id="bulk_course_id" onchange="filterBulkClasses()">
                        <option value="">Select Course</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Class *</label>
                    <select class="form-select" id="bulk_class_id">
                        <option value="">Select Class</option>
                    </select>
                </div>

                <div class="alert alert-warning small mb-0">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    All selected students will be enrolled in this class and marked <strong>active</strong>.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" onclick="submitBulkEnroll()">
                    <i class="fas fa-check-double me-2"></i>Enroll All
                </button>
            </div>
        </div>
    </div>
</div>


<!-- STUDENT DETAIL MODAL (tabs) -->

<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-user-circle me-2"></i>
                    <span id="detailStudentName">Student Details</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <!-- Tabs -->
                <ul class="nav nav-tabs px-3 pt-3" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-overview" type="button">
                            <i class="fas fa-info-circle me-1"></i>Overview
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-attendance" type="button">
                            <i class="fas fa-calendar-check me-1"></i>Attendance
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-grades" type="button">
                            <i class="fas fa-book me-1"></i>Grades
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-activities" type="button">
                            <i class="fas fa-calendar-star me-1"></i>Activities
                        </button>
                    </li>
                </ul>

                <div class="tab-content p-3">
                    <div class="tab-pane fade show active" id="tab-overview">
                        <div id="detailOverview" class="row g-3"></div>
                    </div>
                    <div class="tab-pane fade" id="tab-attendance">
                        <div id="detailAttendance"></div>
                    </div>
                    <div class="tab-pane fade" id="tab-grades">
                        <div id="detailGrades"></div>
                    </div>
                    <div class="tab-pane fade" id="tab-activities">
                        <div id="detailActivities"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.user-avatar-small {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--primary-gradient);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.9rem;
    flex-shrink: 0;
}
.detail-card {
    background: var(--gray-50);
    border-radius: var(--radius-md);
    padding: 1rem;
    height: 100%;
}
.detail-label {
    font-size: 0.75rem;
    text-transform: uppercase;
    color: var(--gray-500);
    font-weight: 600;
    letter-spacing: 0.5px;
}
.detail-value {
    font-weight: 600;
    color: var(--gray-800);
    font-size: 1rem;
}
</style>

<script>

// STATE

const token = localStorage.getItem('token');
let students = [];
let classes = [];
let courses = [];
let selectedIds = new Set();


// INIT

document.addEventListener('DOMContentLoaded', async () => {
    if (!token) { window.location.href = 'login.php'; return; }

    await Promise.all([loadCourses(), loadClasses()]);
    await loadStudents();

    document.getElementById('searchStudents').addEventListener('input', debounce(renderStudents, 300));
});

function debounce(fn, delay) {
    let t;
    return (...args) => { clearTimeout(t); t = setTimeout(() => fn(...args), delay); };
}


// LOAD SUPPORTING DATA

async function loadCourses() {
    try {
        const res = await fetch('../api/apis.php?action=courses', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();
        if (data.success) {
            courses = data.data || [];
            const opts = '<option value="">Select Course</option>' +
                courses.map(c => `<option value="${c.course_id}">${escapeHtml(c.course_name)}</option>`).join('');

            ['course_id', 'enroll_course_id', 'bulk_course_id'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.innerHTML = opts;
            });

            const filterEl = document.getElementById('filterCourse');
            if (filterEl) {
                filterEl.innerHTML = '<option value="">All Courses</option>' +
                    courses.map(c => `<option value="${c.course_id}">${escapeHtml(c.course_name)}</option>`).join('');
            }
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
            const filterEl = document.getElementById('filterClass');
            if (filterEl) {
                filterEl.innerHTML = '<option value="">All Classes</option>' +
                    classes.map(c => `<option value="${c.class_id}">${escapeHtml(c.class_name)}</option>`).join('');
            }
        }
    } catch (e) { console.error(e); }
}


// LOAD STUDENTS

async function loadStudents() {
    try {
        const res = await fetch('../api/apis.php?action=manage-users&role=student', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();
        if (data.success) {
            students = data.data || [];
            computeStats();
            renderStudents();
        }
    } catch (e) {
        console.error(e);
        document.getElementById('studentsBody').innerHTML =
            '<tr><td colspan="8" class="text-center py-4 text-danger">Failed to load students</td></tr>';
    }
}

function computeStats() {
    document.getElementById('statTotal').textContent = students.length;
    document.getElementById('statActive').textContent = students.filter(s => s.enrollment_status === 'active').length;
    document.getElementById('statPending').textContent = students.filter(s => s.enrollment_status === 'pending' || !s.enrollment_status).length;
    document.getElementById('statUnassigned').textContent = students.filter(s => !s.class_id).length;
}


// RENDER STUDENTS

function renderStudents() {
    const search = (document.getElementById('searchStudents').value || '').toLowerCase();
    const courseF = document.getElementById('filterCourse').value;
    const classF = document.getElementById('filterClass').value;
    const statusF = document.getElementById('filterStatus').value;

    let filtered = [...students];

    if (search) {
        filtered = filtered.filter(s =>
            (s.full_name || '').toLowerCase().includes(search) ||
            (s.reg_number || '').toLowerCase().includes(search) ||
            (s.email || '').toLowerCase().includes(search)
        );
    }
    if (courseF) filtered = filtered.filter(s => String(s.course_id) === String(courseF));
    if (classF) filtered = filtered.filter(s => String(s.class_id) === String(classF));
    if (statusF) filtered = filtered.filter(s => s.enrollment_status === statusF);

    const tbody = document.getElementById('studentsBody');

    if (filtered.length === 0) {
        tbody.innerHTML = `<tr><td colspan="8" class="text-center py-5">
            <i class="fas fa-user-graduate fa-4x text-muted mb-3" style="opacity:0.3"></i>
            <h5 class="text-muted">No students found</h5>
            <button class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#studentModal" onclick="openAddModal()">
                <i class="fas fa-plus me-2"></i>Add Student
            </button>
        </td></tr>`;
        document.getElementById('recordCount').textContent = '0 students';
        return;
    }

    let html = '';
    filtered.forEach(s => {
        const initial = (s.full_name || 'S').charAt(0).toUpperCase();
        const status = s.enrollment_status || 'pending';
        const statusBadge = {
            active: '<span class="badge bg-success">Active</span>',
            pending: '<span class="badge bg-warning">Pending</span>',
            completed: '<span class="badge bg-primary">Completed</span>',
            dropped: '<span class="badge bg-danger">Dropped</span>'
        }[status] || '<span class="badge bg-secondary">Unknown</span>';

        const checked = selectedIds.has(parseInt(s.student_id)) ? 'checked' : '';

        html += `
            <tr>
                <td>
                    <input type="checkbox" class="form-check-input row-check" value="${s.student_id}"
                           ${checked} onchange="toggleSelect(${s.student_id}, this.checked)">
                </td>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <div class="user-avatar-small">${initial}</div>
                        <div>
                            <strong>${escapeHtml(s.full_name || '')}</strong>
                            <div class="small text-muted">${escapeHtml(s.email || '')}</div>
                        </div>
                    </div>
                </td>
                <td><code>${escapeHtml(s.reg_number || '-')}</code></td>
                <td>${escapeHtml(s.course_name || '<span class="text-muted">Not set</span>')}</td>
                <td>${s.class_name ? escapeHtml(s.class_name) : '<span class="text-danger small"><i class="fas fa-exclamation-circle"></i> Unassigned</span>'}</td>
                <td>
                    ${s.guardian_name ? `<div class="small"><i class="fas fa-user me-1"></i>${escapeHtml(s.guardian_name)}</div>` : '<span class="text-muted small">-</span>'}
                    ${s.guardian_contact ? `<div class="small text-muted"><i class="fas fa-phone me-1"></i>${escapeHtml(s.guardian_contact)}</div>` : ''}
                </td>
                <td>${statusBadge}</td>
                <td class="text-center">
                    <button class="btn btn-sm btn-outline-primary me-1" onclick="viewDetails(${s.student_id})" title="Details">
                        <i class="fas fa-eye"></i>
                    </button>
                    ${!s.class_id ? `<button class="btn btn-sm btn-outline-success me-1" onclick="openEnrollModal(${s.student_id}, '${escapeHtml(s.full_name || '')}', ${s.course_id || 0})" title="Enroll"><i class="fas fa-user-check"></i></button>` : ''}
                    <button class="btn btn-sm btn-outline-warning me-1" onclick="editStudent(${s.student_id})" title="Edit"><i class="fas fa-edit"></i></button>
                    <button class="btn btn-sm btn-outline-danger" onclick="deleteStudent(${s.student_id}, '${escapeHtml(s.full_name || '')}')" title="Delete"><i class="fas fa-trash"></i></button>
                </td>
            </tr>
        `;
    });

    tbody.innerHTML = html;
    document.getElementById('recordCount').textContent = `Showing ${filtered.length} of ${students.length} student(s)`;
    updateBulkBar();
}


// SELECTION

function toggleSelect(id, checked) {
    if (checked) selectedIds.add(id);
    else selectedIds.delete(id);
    updateBulkBar();
}

function toggleSelectAll() {
    const all = document.getElementById('selectAll').checked;
    const checks = document.querySelectorAll('.row-check');
    checks.forEach(c => {
        c.checked = all;
        const id = parseInt(c.value);
        if (all) selectedIds.add(id);
        else selectedIds.delete(id);
    });
    updateBulkBar();
}

function clearSelection() {
    selectedIds.clear();
    document.querySelectorAll('.row-check').forEach(c => c.checked = false);
    document.getElementById('selectAll').checked = false;
    updateBulkBar();
}

function updateBulkBar() {
    const bar = document.getElementById('bulkBar');
    const count = document.getElementById('selectedCount');
    if (selectedIds.size > 0) {
        bar.classList.remove('d-none');
        count.textContent = selectedIds.size;
    } else {
        bar.classList.add('d-none');
    }
}


// ADD / EDIT

function openAddModal() {
    document.getElementById('studentModalTitle').innerHTML = '<i class="fas fa-user-plus me-2"></i>Add New Student';
    document.getElementById('studentForm').reset();
    document.getElementById('student_id').value = '';
    document.getElementById('passwordField').style.display = 'block';
    document.getElementById('password').required = true;
    document.getElementById('studentMessage').classList.add('d-none');
}

function editStudent(id) {
    const s = students.find(x => x.student_id === id);
    if (!s) return;

    document.getElementById('studentModalTitle').innerHTML = '<i class="fas fa-edit me-2"></i>Edit Student';
    document.getElementById('student_id').value = s.user_id;
    document.getElementById('full_name').value = s.full_name || '';
    document.getElementById('email').value = s.email || '';
    document.getElementById('phone').value = s.phone_number || '';
    document.getElementById('date_of_birth').value = s.date_of_birth || '';
    document.getElementById('gender').value = s.gender || '';
    document.getElementById('address').value = s.address || '';
    document.getElementById('course_id').value = s.course_id || '';
    document.getElementById('guardian_name').value = s.guardian_name || '';
    document.getElementById('guardian_contact').value = s.guardian_contact || '';
    document.getElementById('guardian_email').value = s.guardian_email || '';
    document.getElementById('passwordField').style.display = 'none';
    document.getElementById('password').required = false;
    document.getElementById('studentMessage').classList.add('d-none');

    filterClassOptions(s.class_id);
    new bootstrap.Modal(document.getElementById('studentModal')).show();
}

function filterClassOptions(preselect) {
    const courseId = document.getElementById('course_id').value;
    const classSelect = document.getElementById('class_id');
    const filtered = courseId ? classes.filter(c => String(c.course_id) === String(courseId)) : classes;

    classSelect.innerHTML = '<option value="">Unassigned</option>' +
        filtered.map(c => `<option value="${c.class_id}">${escapeHtml(c.class_name)}</option>`).join('');

    if (preselect) classSelect.value = preselect;
}

async function saveStudent() {
    const msg = document.getElementById('studentMessage');
    msg.classList.add('d-none');

    const id = document.getElementById('student_id').value;
    const isEdit = !!id;

    const data = {
        full_name: document.getElementById('full_name').value.trim(),
        email: document.getElementById('email').value.trim(),
        phone: document.getElementById('phone').value.trim(),
        course_id: document.getElementById('course_id').value,
        class_id: document.getElementById('class_id').value,
        date_of_birth: document.getElementById('date_of_birth').value,
        gender: document.getElementById('gender').value,
        address: document.getElementById('address').value.trim(),
        guardian_name: document.getElementById('guardian_name').value.trim(),
        guardian_contact: document.getElementById('guardian_contact').value.trim(),
        guardian_email: document.getElementById('guardian_email').value.trim(),
        role: 'student',
    };

    if (!data.full_name || !data.email || !data.course_id) {
        msg.className = 'alert alert-danger';
        msg.textContent = 'Name, email, and course are required';
        msg.classList.remove('d-none');
        return;
    }

    if (!isEdit) {
        data.password = document.getElementById('password').value;
        if (!data.password || data.password.length < 8) {
            msg.className = 'alert alert-danger';
            msg.textContent = 'Password must be at least 8 characters';
            msg.classList.remove('d-none');
            return;
        }
    } else {
        data.user_id = id;
    }

    const url = '../api/apis.php?action=manage-users';
    const method = isEdit ? 'PUT' : 'POST';

    try {
        const res = await fetch(url, {
            method,
            headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token },
            body: JSON.stringify(data)
        });
        const result = await res.json();

        if (result.success) {
            // If class selected and creating, auto-enroll
            if (!isEdit && data.class_id && result.data && result.data.user_id) {
                // handled by API on create
            }
            msg.className = 'alert alert-success';
            msg.textContent = isEdit ? 'Student updated!' : 'Student added!';
            msg.classList.remove('d-none');
            setTimeout(() => {
                bootstrap.Modal.getInstance(document.getElementById('studentModal')).hide();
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


// DELETE

async function deleteStudent(id, name) {
    if (!confirm(`Delete student "${name}"? This cannot be undone.`)) return;

    try {
        const res = await fetch(`../api/apis.php?action=manage-users&id=${id}`, {
            method: 'DELETE',
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const result = await res.json();

        if (result.success) {
            showToast('Student deleted', 'success');
            refreshData();
        } else {
            showToast(result.message || 'Delete failed', 'error');
        }
    } catch (e) {
        showToast('Network error', 'error');
    }
}


// ENROLL (single)

function openEnrollModal(studentId, name, courseId) {
    document.getElementById('enroll_student_id').value = studentId;
    document.getElementById('enrollStudentName').textContent = name;
    document.getElementById('enrollMessage').classList.add('d-none');
    document.getElementById('enroll_course_id').value = courseId || '';
    filterEnrollClasses();
    new bootstrap.Modal(document.getElementById('enrollModal')).show();
}

function filterEnrollClasses() {
    const courseId = document.getElementById('enroll_course_id').value;
    const classSelect = document.getElementById('enroll_class_id');
    const filtered = courseId ? classes.filter(c => String(c.course_id) === String(courseId)) : classes;

    classSelect.innerHTML = '<option value="">Select Class</option>' +
        filtered.map(c => `<option value="${c.class_id}">${escapeHtml(c.class_name)}</option>`).join('');
}

async function submitEnrollment() {
    const msg = document.getElementById('enrollMessage');
    const studentId = parseInt(document.getElementById('enroll_student_id').value);
    const courseId = parseInt(document.getElementById('enroll_course_id').value) || 0;
    const classId = parseInt(document.getElementById('enroll_class_id').value);

    if (!classId) {
        msg.className = 'alert alert-danger';
        msg.textContent = 'Please select a class';
        msg.classList.remove('d-none');
        return;
    }

    try {
        const res = await fetch('../api/apis.php?action=enroll-student', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token },
            body: JSON.stringify({ student_id: studentId, class_id: classId, course_id: courseId })
        });
        const result = await res.json();

        if (result.success) {
            msg.className = 'alert alert-success';
            msg.textContent = 'Student enrolled successfully!';
            msg.classList.remove('d-none');
            setTimeout(() => {
                bootstrap.Modal.getInstance(document.getElementById('enrollModal')).hide();
                refreshData();
            }, 800);
        } else {
            msg.className = 'alert alert-danger';
            msg.textContent = result.message || 'Enrollment failed';
            msg.classList.remove('d-none');
        }
    } catch (e) {
        msg.className = 'alert alert-danger';
        msg.textContent = 'Network error';
        msg.classList.remove('d-none');
    }
}


// BULK ENROLL

function openBulkEnrollModal() {
    if (selectedIds.size === 0) return;
    document.getElementById('bulkCount').textContent = selectedIds.size;
    document.getElementById('bulkMessage').classList.add('d-none');
    document.getElementById('bulk_course_id').value = '';
    document.getElementById('bulk_class_id').innerHTML = '<option value="">Select Class</option>';
    new bootstrap.Modal(document.getElementById('bulkEnrollModal')).show();
}

function filterBulkClasses() {
    const courseId = document.getElementById('bulk_course_id').value;
    const classSelect = document.getElementById('bulk_class_id');
    const filtered = courseId ? classes.filter(c => String(c.course_id) === String(courseId)) : classes;

    classSelect.innerHTML = '<option value="">Select Class</option>' +
        filtered.map(c => `<option value="${c.class_id}">${escapeHtml(c.class_name)}</option>`).join('');
}

async function submitBulkEnroll() {
    const msg = document.getElementById('bulkMessage');
    const courseId = parseInt(document.getElementById('bulk_course_id').value) || 0;
    const classId = parseInt(document.getElementById('bulk_class_id').value);

    if (!classId) {
        msg.className = 'alert alert-danger';
        msg.textContent = 'Please select a class';
        msg.classList.remove('d-none');
        return;
    }

    const ids = Array.from(selectedIds);
    let success = 0, failed = 0;

    for (const studentId of ids) {
        try {
            const res = await fetch('../api/apis.php?action=enroll-student', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token },
                body: JSON.stringify({ student_id: studentId, class_id: classId, course_id: courseId })
            });
            const result = await res.json();
            if (result.success) success++;
            else failed++;
        } catch (e) {
            failed++;
        }
    }

    msg.className = failed === 0 ? 'alert alert-success' : 'alert alert-warning';
    msg.textContent = `Enrolled ${success} student(s)${failed > 0 ? `, ${failed} failed` : ''}`;
    msg.classList.remove('d-none');

    setTimeout(() => {
        bootstrap.Modal.getInstance(document.getElementById('bulkEnrollModal')).hide();
        clearSelection();
        refreshData();
    }, 1200);
}


// STUDENT DETAIL

async function viewDetails(studentId) {
    const s = students.find(x => x.student_id === studentId);
    if (!s) return;

    document.getElementById('detailStudentName').textContent = s.full_name || 'Student';
    document.getElementById('detailOverview').innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary"></div></div>';
    document.getElementById('detailAttendance').innerHTML = '<div class="text-center py-3"><div class="spinner-border spinner-border-sm text-primary"></div></div>';
    document.getElementById('detailGrades').innerHTML = '<div class="text-center py-3"><div class="spinner-border spinner-border-sm text-primary"></div></div>';
    document.getElementById('detailActivities').innerHTML = '<div class="text-center py-3"><div class="spinner-border spinner-border-sm text-primary"></div></div>';

    new bootstrap.Modal(document.getElementById('detailModal')).show();

    // Overview
    const initial = (s.full_name || 'S').charAt(0).toUpperCase();
    document.getElementById('detailOverview').innerHTML = `
        <div class="col-md-3">
            <div class="detail-card text-center">
                <div class="user-avatar-small mx-auto mb-2" style="width:60px;height:60px;font-size:1.5rem;">${initial}</div>
                <div class="detail-value">${escapeHtml(s.full_name || '')}</div>
                <div class="small text-muted">${escapeHtml(s.email || '')}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="detail-card">
                <div class="detail-label">Registration</div>
                <div class="detail-value">${escapeHtml(s.reg_number || '-')}</div>
                <div class="detail-label mt-2">Status</div>
                <div class="detail-value">
                    <span class="badge bg-${s.enrollment_status === 'active' ? 'success' : 'warning'}">${s.enrollment_status || 'pending'}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="detail-card">
                <div class="detail-label">Course</div>
                <div class="detail-value">${escapeHtml(s.course_name || '-')}</div>
                <div class="detail-label mt-2">Class</div>
                <div class="detail-value">${escapeHtml(s.class_name || 'Unassigned')}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="detail-card">
                <div class="detail-label">Guardian</div>
                <div class="detail-value">${escapeHtml(s.guardian_name || '-')}</div>
                <div class="detail-value small text-muted">${escapeHtml(s.guardian_contact || '')}</div>
            </div>
        </div>
    `;

    // Attendance
    try {
        const res = await fetch(`../api/apis.php?action=attendance&student_id=${studentId}`, {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();
        if (data.success && data.data.records.length > 0) {
            let html = `<div class="alert alert-info mb-3">
                <strong>Attendance Rate:</strong> ${data.data.summary.percentage}%
                (${data.data.summary.present}/${data.data.summary.total})
            </div>
            <div class="table-responsive"><table class="table table-sm table-hover">
                <thead><tr><th>Date</th><th>Module</th><th>Status</th><th>Check In</th></tr></thead><tbody>`;
            data.data.records.slice(0, 20).forEach(r => {
                const statusClass = r.status === 'present' ? 'success' : r.status === 'absent' ? 'danger' : 'warning';
                html += `<tr>
                    <td>${r.date}</td>
                    <td>${escapeHtml(r.module_name || '')}</td>
                    <td><span class="badge bg-${statusClass}">${r.status}</span></td>
                    <td>${r.check_in_time || '-'}</td>
                </tr>`;
            });
            html += '</tbody></table></div>';
            document.getElementById('detailAttendance').innerHTML = html;
        } else {
            document.getElementById('detailAttendance').innerHTML = '<p class="text-center text-muted py-3">No attendance records</p>';
        }
    } catch (e) {
        document.getElementById('detailAttendance').innerHTML = '<p class="text-center text-danger py-3">Failed to load</p>';
    }

    // Grades
    try {
        const res = await fetch(`../api/apis.php?action=grades&student_id=${studentId}`, {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();
        if (data.success && data.data.grades.length > 0) {
            let html = `<div class="alert alert-info mb-3"><strong>GPA:</strong> ${(data.data.gpa || 0).toFixed(2)}</div>
            <div class="table-responsive"><table class="table table-sm table-hover">
                <thead><tr><th>Module</th><th>Assessment</th><th>Score</th><th>%</th><th>Grade</th></tr></thead><tbody>`;
            data.data.grades.forEach(g => {
                html += `<tr>
                    <td>${escapeHtml(g.module_name || '')}</td>
                    <td>${escapeHtml(g.assessment_title || g.assessment_type)}</td>
                    <td>${g.score}/${g.total_marks}</td>
                    <td>${g.percentage}%</td>
                    <td><span class="badge bg-primary">${g.letter_grade || '-'}</span></td>
                </tr>`;
            });
            html += '</tbody></table></div>';
            document.getElementById('detailGrades').innerHTML = html;
        } else {
            document.getElementById('detailGrades').innerHTML = '<p class="text-center text-muted py-3">No grades available</p>';
        }
    } catch (e) {
        document.getElementById('detailGrades').innerHTML = '<p class="text-center text-danger py-3">Failed to load</p>';
    }

    // Activities
    document.getElementById('detailActivities').innerHTML = '<p class="text-center text-muted py-3">Activity tracking coming soon</p>';
}


// HELPERS

function resetFilters() {
    document.getElementById('searchStudents').value = '';
    document.getElementById('filterCourse').value = '';
    document.getElementById('filterClass').value = '';
    document.getElementById('filterStatus').value = '';
    renderStudents();
}

async function refreshData() {
    document.getElementById('studentsBody').innerHTML =
        '<tr><td colspan="8" class="text-center py-5"><div class="spinner-border text-primary"></div></td></tr>';
    await loadStudents();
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