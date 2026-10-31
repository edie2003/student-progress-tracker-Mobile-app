<?php
// public/manage-users.php - UNIFIED USER MANAGEMENT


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

<!-- Include Chart.js for dynamic charts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<div class="container-fluid py-4 fade-in">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="fas fa-users-cog text-primary me-2"></i>Manage Users
            </h2>
            <p class="text-muted mb-0">Manage all users: students, instructors, parents, and administrators.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
                <i class="fas fa-user-plus me-2"></i>Add New User
            </button>
            <button class="btn btn-outline-primary" onclick="refreshData()">
                <i class="fas fa-sync-alt"></i>
            </button>
        </div>
    </div>
    
    <!-- Summary Cards (Dynamic) -->
    <div class="row g-4 mb-4" id="summaryCards">
        <div class="col-md-3 col-6">
            <div class="stat-card" data-role="student" onclick="switchTab('student')">
                <div class="stat-icon blue"><i class="fas fa-user-graduate"></i></div>
                <div class="stat-value" id="statStudents">0</div>
                <div class="stat-label">Students</div>
                <div class="stat-change text-warning small" id="pendingStudents"></div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card" data-role="instructor" onclick="switchTab('instructor')">
                <div class="stat-icon green"><i class="fas fa-chalkboard-teacher"></i></div>
                <div class="stat-value" id="statInstructors">0</div>
                <div class="stat-label">Instructors</div>
                <div class="stat-change text-warning small" id="pendingInstructors"></div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card" data-role="parent" onclick="switchTab('parent')">
                <div class="stat-icon orange"><i class="fas fa-user-friends"></i></div>
                <div class="stat-value" id="statParents">0</div>
                <div class="stat-label">Parents</div>
                <div class="stat-change text-warning small" id="pendingParents"></div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card" data-role="admin" onclick="switchTab('admin')">
                <div class="stat-icon purple"><i class="fas fa-user-shield"></i></div>
                <div class="stat-value" id="statAdmins">0</div>
                <div class="stat-label">Administrators</div>
                <div class="stat-change text-muted small">System access</div>
            </div>
        </div>
    </div>
    
    <!-- Tabs & Search -->
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <ul class="nav nav-tabs card-header-tabs" id="userTabs">
                    <li class="nav-item">
                        <button class="nav-link active" onclick="switchTab('student')" data-tab="student">
                            <i class="fas fa-user-graduate me-1"></i>Students
                            <span class="badge bg-primary ms-1" id="studentTabCount">0</span>
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" onclick="switchTab('instructor')" data-tab="instructor">
                            <i class="fas fa-chalkboard-teacher me-1"></i>Instructors
                            <span class="badge bg-primary ms-1" id="instructorTabCount">0</span>
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" onclick="switchTab('parent')" data-tab="parent">
                            <i class="fas fa-user-friends me-1"></i>Parents
                            <span class="badge bg-primary ms-1" id="parentTabCount">0</span>
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" onclick="switchTab('admin')" data-tab="admin">
                            <i class="fas fa-user-shield me-1"></i>Admins
                        </button>
                    </li>
                </ul>
                
                <div class="d-flex gap-2">
                    <div class="input-group input-group-sm" style="width: 250px;">
                        <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" id="searchUsers" placeholder="Search by name, email, username...">
                    </div>
                    <select class="form-select form-select-sm" id="filterApproval" onchange="renderUsers()" style="width: 150px;">
                        <option value="">All Status</option>
                        <option value="approved">Approved</option>
                        <option value="pending">Pending</option>
                        <option value="rejected">Rejected</option>
                        <option value="suspended">Suspended</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead id="tableHeader"></thead>
                    <tbody id="usersBody">
                        <tr><td colspan="7" class="text-center py-5">
                            <div class="spinner-border text-primary"></div>
                            <p class="text-muted mt-2">Loading users...</p>
                        </td></tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="card-footer bg-white d-flex justify-content-between align-items-center">
            <span class="text-muted small" id="recordCount">Loading...</span>
        </div>
    </div>
</div>


<!-- ADD USER MODAL -->

<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-user-plus me-2"></i>Add New User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="addUserMessage" class="alert d-none"></div>
                <form id="addUserForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Full Name *</label>
                            <input type="text" class="form-control" id="u_full_name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Username</label>
                            <input type="text" class="form-control" id="u_username" placeholder="Auto-generated if empty">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Email *</label>
                            <input type="email" class="form-control" id="u_email" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Phone</label>
                            <input type="tel" class="form-control" id="u_phone">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Password *</label>
                            <input type="password" class="form-control" id="u_password" required minlength="8">
                            <small class="text-muted">Min 8 chars, uppercase, lowercase, number, special char</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Role *</label>
                            <select class="form-select" id="u_role" onchange="toggleRoleFields()">
                                <option value="student">Student</option>
                                <option value="instructor">Instructor</option>
                                <option value="parent">Parent</option>
                                <option value="admin">Administrator</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Student Fields -->
                    <div id="studentFields">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Course</label>
                                <select class="form-select" id="u_course_id">
                                    <option value="">Select Course</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Class</label>
                                <select class="form-select" id="u_class_id">
                                    <option value="">Select Class</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Guardian Name</label>
                                <input type="text" class="form-control" id="u_guardian_name">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Guardian Contact</label>
                                <input type="text" class="form-control" id="u_guardian_contact">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Parent Fields -->
                    <div id="parentFields" style="display:none;">
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label class="form-label">Linked Child *</label>
                                <select class="form-select" id="u_parent_student_id">
                                    <option value="">Select Child</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Relationship</label>
                                <select class="form-select" id="u_relationship">
                                    <option value="Guardian">Guardian</option>
                                    <option value="Mother">Mother</option>
                                    <option value="Father">Father</option>
                                    <option value="Relative">Relative</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Instructor Fields -->
                    <div id="instructorFields" style="display:none;">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Employee Number</label>
                                <input type="text" class="form-control" id="u_employee_number">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Department</label>
                                <select class="form-select" id="u_department_id">
                                    <option value="">Select Department</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Specialization</label>
                            <input type="text" class="form-control" id="u_specialization">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="submitAddUser()">
                    <i class="fas fa-save me-2"></i>Save User
                </button>
            </div>
        </div>
    </div>
</div>


<!-- TEACHER ASSIGNMENT MODAL (From Screenshot) -->

<div class="modal fade" id="teacherAssignModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-tasks me-2"></i>Assign Classes & Subjects</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="assignMessage" class="alert d-none"></div>
                
                <h6 class="fw-bold mb-2">Teacher: <span id="assignTeacherName" class="text-primary"></span></h6>
                <input type="hidden" id="assign_instructor_id">
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Classes Teaching (select one or more)</label>
                    <select class="form-select" id="assign_class_ids" multiple size="6" onchange="filterSubjects()">
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Subjects Teaching (filtered by selected classes)</label>
                    <select class="form-select" id="assign_subject_ids" multiple size="10">
                    </select>
                </div>
                
                <div class="alert alert-info small mb-0">
                    <i class="fas fa-info-circle me-1"></i>
                    Hold <strong>Ctrl</strong> (Windows) or <strong>Cmd</strong> (Mac) to select multiple items.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveTeacherAssignments()">
                    <i class="fas fa-save me-2"></i>Save Assignments
                </button>
            </div>
        </div>
    </div>
</div>


<!-- ENROLL STUDENT MODAL -->

<div class="modal fade" id="enrollStudentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-user-check me-2"></i>Enroll Student</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="enrollMessage" class="alert d-none"></div>
                <p>Student: <strong id="enrollStudentName"></strong></p>
                <input type="hidden" id="enroll_student_id">
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Course *</label>
                    <select class="form-select" id="enroll_course_id">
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


<!-- LINK PARENT MODAL -->

<div class="modal fade" id="linkParentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="fas fa-link me-2"></i>Link Parent to Child</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="linkParentMessage" class="alert d-none"></div>
                <p>Parent: <strong id="linkParentName"></strong></p>
                <input type="hidden" id="link_parent_user_id">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Child *</label>
                    <select class="form-select" id="link_parent_student_id">
                        <option value="">Select Child</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Relationship</label>
                    <select class="form-select" id="link_relationship">
                        <option value="Guardian">Guardian</option>
                        <option value="Mother">Mother</option>
                        <option value="Father">Father</option>
                        <option value="Relative">Relative</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-info text-white" onclick="submitParentLink()">
                    <i class="fas fa-link me-2"></i>Save Link
                </button>
            </div>
        </div>
    </div>
</div>


<!-- REJECT USER MODAL -->

<div class="modal fade" id="rejectUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-user-times me-2"></i>Reject User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Reject: <strong id="rejectUserName"></strong>?</p>
                <input type="hidden" id="reject_user_id">
                <div class="mb-3">
                    <label class="form-label">Reason (optional)</label>
                    <textarea class="form-control" id="reject_reason" rows="3" placeholder="Explain why this account is being rejected..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" onclick="submitReject()">
                    <i class="fas fa-times me-2"></i>Reject User
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.stat-card {
    cursor: pointer;
    transition: var(--transition);
}
.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
}
.stat-card.active {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(108, 99, 255, 0.15);
}
#assign_class_ids, #assign_subject_ids {
    min-height: 120px;
    border: 2px solid var(--border-color);
    border-radius: var(--radius-md);
    padding: 8px;
}
#assign_class_ids option, #assign_subject_ids option {
    padding: 8px 12px;
    border-radius: var(--radius-sm);
    margin-bottom: 2px;
}
#assign_class_ids option:checked, #assign_subject_ids option:checked {
    background: linear-gradient(0deg, var(--primary) 0%, var(--primary) 100%);
    color: white;
}
</style>

<script>

// STATE

let allUsers = { student: [], instructor: [], parent: [], admin: [] };
let currentTab = 'student';
let classesList = [];
let coursesList = [];
let departmentsList = [];
let subjectsList = [];

const token = localStorage.getItem('token');


// INIT

document.addEventListener('DOMContentLoaded', async () => {
    if (!token) {
        window.location.href = 'login.php';
        return;
    }
    
    await Promise.all([
        loadStats(),
        loadSupportingData()
    ]);
    
    await loadAllUsers();
    await switchTab('student');
    
    // Search listener
    document.getElementById('searchUsers').addEventListener('input', debounce(() => renderUsers(), 300));
});

function debounce(fn, delay) {
    let t;
    return (...args) => { clearTimeout(t); t = setTimeout(() => fn(...args), delay); };
}


// LOAD STATS

async function loadStats() {
    try {
        const res = await fetch('../api/apis.php?action=admin-stats', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();
        if (data.success) {
            document.getElementById('statStudents').textContent = data.data.total_students || 0;
            document.getElementById('statInstructors').textContent = data.data.total_instructors || 0;
            document.getElementById('statParents').textContent = data.data.total_parents || 0;
            document.getElementById('statAdmins').textContent = data.data.total_admins || 0;
            
            document.getElementById('pendingStudents').textContent = 
                data.data.pending_students > 0 ? `⚠ ${data.data.pending_students} pending approval` : '';
            document.getElementById('pendingInstructors').textContent = 
                data.data.pending_instructors > 0 ? `⚠ ${data.data.pending_instructors} pending approval` : '';
            document.getElementById('pendingParents').textContent = 
                data.data.pending_parents > 0 ? `⚠ ${data.data.pending_parents} pending approval` : '';
        }
    } catch (e) { console.error(e); }
}


// LOAD SUPPORTING DATA

async function loadSupportingData() {
    try {
        const [classesRes, coursesRes, deptsRes, subjectsRes, parentOptionsRes] = await Promise.all([
            fetch('../api/apis.php?action=classes', { headers: { 'Authorization': 'Bearer ' + token } }),
            fetch('../api/apis.php?action=courses', { headers: { 'Authorization': 'Bearer ' + token } }),
            fetch('../api/apis.php?action=departments', { headers: { 'Authorization': 'Bearer ' + token } }),
            fetch('../api/apis.php?action=subjects', { headers: { 'Authorization': 'Bearer ' + token } }),
            fetch('../api/apis.php?action=parent-link-options', { headers: { 'Authorization': 'Bearer ' + token } })
        ]);
        
        const [cData, coData, dData, sData, parentOptionsData] = await Promise.all([
            classesRes.json(), coursesRes.json(), deptsRes.json(), subjectsRes.json(), parentOptionsRes.json()
        ]);
        
        if (cData.success) classesList = cData.data || [];
        if (coData.success) coursesList = coData.data || [];
        if (dData.success) departmentsList = dData.data || [];
        if (sData.success) subjectsList = sData.data || [];
        
        // Populate dropdowns
        populateSelect('u_course_id', coursesList, 'course_id', 'course_name', 'Select Course');
        populateSelect('u_class_id', classesList, 'class_id', 'class_name', 'Select Class');
        populateSelect('u_department_id', departmentsList, 'department_id', 'department_name', 'Select Department');
        const parentOptions = parentOptionsData.success ? parentOptionsData.data : [];
        populateParentStudentSelect(parentOptions);
        populateParentStudentSelect(parentOptions, 'link_parent_student_id');
        populateSelect('enroll_course_id', coursesList, 'course_id', 'course_name', 'Select Course');
        populateSelect('enroll_class_id', classesList, 'class_id', 'class_name', 'Select Class');
        
        // Populate assign modal
        populateMultiSelect('assign_class_ids', classesList, 'class_id', 'class_name');
    } catch (e) { console.error(e); }
}

function populateSelect(id, list, valueKey, labelKey, placeholder) {
    const el = document.getElementById(id);
    if (!el) return;
    el.innerHTML = `<option value="">${placeholder}</option>` + 
        list.map(item => `<option value="${item[valueKey]}">${item[labelKey]}</option>`).join('');
}

function populateParentStudentSelect(students, elementId = 'u_parent_student_id') {
    const el = document.getElementById(elementId);
    if (!el) return;
    el.innerHTML = '<option value="">Select Child</option>' + students.map(student => {
        const className = student.class_name ? ` - ${student.class_name}` : '';
        return `<option value="${student.student_id}">${escapeHtml(student.reg_number)} - ${escapeHtml(student.full_name)}${escapeHtml(className)}</option>`;
    }).join('');
}

function populateMultiSelect(id, list, valueKey, labelKey) {
    const el = document.getElementById(id);
    if (!el) return;
    el.innerHTML = list.map(item => 
        `<option value="${item[valueKey]}">${item[labelKey]}</option>`
    ).join('');
}


// LOAD ALL USERS

async function loadAllUsers() {
    try {
        const roles = ['student', 'instructor', 'parent', 'admin'];
        const results = await Promise.all(roles.map(role => 
            fetch(`../api/apis.php?action=manage-users&role=${role}`, {
                headers: { 'Authorization': 'Bearer ' + token }
            }).then(r => r.json())
        ));
        
        roles.forEach((role, i) => {
            if (results[i].success) allUsers[role] = results[i].data || [];
        });
        
        document.getElementById('studentTabCount').textContent = allUsers.student.length;
        document.getElementById('instructorTabCount').textContent = allUsers.instructor.length;
        document.getElementById('parentTabCount').textContent = allUsers.parent.length;
    } catch (e) { console.error(e); }
}

async function refreshData() {
    await loadStats();
    await loadAllUsers();
    renderUsers();
    showToast('Data refreshed', 'success');
}


// SWITCH TAB

async function switchTab(role) {
    currentTab = role;
    
    // Update tabs
    document.querySelectorAll('[data-tab]').forEach(t => {
        t.classList.toggle('active', t.dataset.tab === role);
    });
    
    // Update stat cards
    document.querySelectorAll('.stat-card').forEach(c => {
        c.classList.toggle('active', c.dataset.role === role);
    });
    
    renderUsers();
}


// RENDER USERS TABLE

function renderUsers() {
    const search = (document.getElementById('searchUsers')?.value || '').toLowerCase();
    const filterApproval = document.getElementById('filterApproval')?.value || '';
    
    let users = allUsers[currentTab] || [];
    
    // Filter by search
    if (search) {
        users = users.filter(u => 
            (u.full_name || '').toLowerCase().includes(search) ||
            (u.email || '').toLowerCase().includes(search) ||
            (u.username || '').toLowerCase().includes(search)
        );
    }
    
    // Filter by approval
    if (filterApproval) {
        users = users.filter(u => u.approval_status === filterApproval);
    }
    
    // Render header
    const headers = {
        student: ['Student', 'Username', 'Email', 'Reg Number', 'Class', 'Status', 'Actions'],
        instructor: ['Instructor', 'Username', 'Email', 'Employee #', 'Classes', 'Status', 'Actions'],
        parent: ['Parent', 'Username', 'Email', 'Children', 'Status', '', 'Actions'],
        admin: ['Admin', 'Username', 'Email', 'Phone', 'Role', 'Status', 'Actions']
    };
    
    const headerHTML = `<tr>${headers[currentTab].map(h => `<th>${h}</th>`).join('')}</tr>`;
    document.getElementById('tableHeader').innerHTML = headerHTML;
    
    // Render rows
    const tbody = document.getElementById('usersBody');
    
    if (users.length === 0) {
        tbody.innerHTML = `<tr><td colspan="7" class="text-center py-5 text-muted">
            <i class="fas fa-inbox fa-3x mb-3 d-block" style="opacity:0.3"></i>
            No ${currentTab}s found
        </td></tr>`;
        document.getElementById('recordCount').textContent = '0 users';
        return;
    }
    
    let html = '';
    users.forEach(u => {
        const initial = (u.full_name || 'U').charAt(0).toUpperCase();
        const statusBadge = getStatusBadge(u.approval_status || 'approved');
        
        let cells = '';
        
        if (currentTab === 'student') {
            cells = `
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <div class="user-avatar-small">${initial}</div>
                        <div><strong>${escapeHtml(u.full_name || '')}</strong></div>
                    </div>
                </td>
                <td><code>${escapeHtml(u.username || '-')}</code></td>
                <td>${escapeHtml(u.email || '')}</td>
                <td><span class="badge bg-secondary">${escapeHtml(u.reg_number || '-')}</span></td>
                <td>${u.class_name ? escapeHtml(u.class_name) : '<span class="text-muted">Not enrolled</span>'}</td>
                <td>${statusBadge}</td>
                <td>${renderActions(u)}</td>
            `;
        } else if (currentTab === 'instructor') {
            cells = `
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <div class="user-avatar-small">${initial}</div>
                        <div><strong>${escapeHtml(u.full_name || '')}</strong></div>
                    </div>
                </td>
                <td><code>${escapeHtml(u.username || '-')}</code></td>
                <td>${escapeHtml(u.email || '')}</td>
                <td>${escapeHtml(u.employee_number || '-')}</td>
                <td>${u.class_names ? `<span class="badge bg-info">${u.class_names}</span>` : '<span class="text-muted">No classes</span>'}</td>
                <td>${statusBadge}</td>
                <td>${renderActions(u)}</td>
            `;
        } else if (currentTab === 'parent') {
            cells = `
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <div class="user-avatar-small">${initial}</div>
                        <div><strong>${escapeHtml(u.full_name || '')}</strong></div>
                    </div>
                </td>
                <td><code>${escapeHtml(u.username || '-')}</code></td>
                <td>${escapeHtml(u.email || '')}</td>
                <td>${u.children ? `<span class="badge bg-info">${escapeHtml(u.children)}</span>` : '<span class="text-muted">No children linked</span>'}</td>
                <td>${statusBadge}</td>
                <td></td>
                <td>${renderActions(u)}</td>
            `;
        } else {
            cells = `
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <div class="user-avatar-small">${initial}</div>
                        <div><strong>${escapeHtml(u.full_name || '')}</strong></div>
                    </div>
                </td>
                <td><code>${escapeHtml(u.username || '-')}</code></td>
                <td>${escapeHtml(u.email || '')}</td>
                <td>${escapeHtml(u.phone_number || '-')}</td>
                <td><span class="badge bg-purple">${escapeHtml(u.role || '')}</span></td>
                <td>${statusBadge}</td>
                <td>${renderActions(u)}</td>
            `;
        }
        
        html += `<tr>${cells}</tr>`;
    });
    
    tbody.innerHTML = html;
    document.getElementById('recordCount').textContent = `Showing ${users.length} user(s)`;
}

function renderActions(u) {
    const isPending = u.approval_status === 'pending';
    const isSuspended = u.approval_status === 'suspended';
    const isActive = u.approval_status === 'approved' && u.is_active !== 0;
    
    let buttons = '';
    
    if (currentTab === 'parent') {
        buttons += `<button class="btn btn-sm btn-info me-1" onclick="openLinkParentModal(${u.user_id}, '${escapeHtml(u.full_name || '')}')" title="Link to a child"><i class="fas fa-link"></i></button>`;
    }

    if (isPending) {
        buttons += `<button class="btn btn-sm btn-success me-1" onclick="approveUser(${u.user_id})" title="Approve"><i class="fas fa-check"></i></button>`;
        buttons += `<button class="btn btn-sm btn-danger me-1" onclick="showRejectModal(${u.user_id}, '${escapeHtml(u.full_name || '')}')" title="Reject"><i class="fas fa-times"></i></button>`;
    } else if (isSuspended) {
        buttons += `<button class="btn btn-sm btn-success me-1" onclick="reactivateUser(${u.user_id})" title="Reactivate"><i class="fas fa-undo"></i></button>`;
    } else if (isActive) {
        if (currentTab === 'instructor') {
            buttons += `<button class="btn btn-sm btn-info me-1" onclick="openTeacherAssign(${u.instructor_id}, '${escapeHtml(u.full_name || '')}')" title="Assign Classes/Subjects"><i class="fas fa-tasks"></i></button>`;
        }
        if (currentTab === 'student' && !u.class_name) {
            buttons += `<button class="btn btn-sm btn-success me-1" onclick="openEnrollModal(${u.student_id}, '${escapeHtml(u.full_name || '')}')" title="Enroll"><i class="fas fa-user-check"></i></button>`;
        }
        buttons += `<button class="btn btn-sm btn-warning me-1" onclick="suspendUser(${u.user_id})" title="Suspend"><i class="fas fa-ban"></i></button>`;
    }
    
    buttons += `<button class="btn btn-sm btn-outline-danger" onclick="deleteUser(${u.user_id}, '${escapeHtml(u.full_name || '')}')" title="Delete"><i class="fas fa-trash"></i></button>`;
    
    return buttons;
}

function openLinkParentModal(parentUserId, name) {
    document.getElementById('link_parent_user_id').value = parentUserId;
    document.getElementById('linkParentName').textContent = name;
    document.getElementById('link_parent_student_id').value = '';
    document.getElementById('linkParentMessage').classList.add('d-none');
    new bootstrap.Modal(document.getElementById('linkParentModal')).show();
}

async function submitParentLink() {
    const msg = document.getElementById('linkParentMessage');
    const parentUserId = parseInt(document.getElementById('link_parent_user_id').value);
    const studentId = parseInt(document.getElementById('link_parent_student_id').value);
    const relationship = document.getElementById('link_relationship').value;

    if (!studentId) {
        msg.className = 'alert alert-danger';
        msg.textContent = 'Select a child to link';
        msg.classList.remove('d-none');
        return;
    }

    try {
        const response = await fetch('../api/apis.php?action=link-parent', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token },
            body: JSON.stringify({ parent_user_id: parentUserId, student_id: studentId, relationship })
        });
        const result = await response.json();
        if (!result.success) throw new Error(result.message || 'Unable to link parent');
        showToast('Parent linked successfully', 'success');
        bootstrap.Modal.getInstance(document.getElementById('linkParentModal')).hide();
        await refreshData();
    } catch (error) {
        msg.className = 'alert alert-danger';
        msg.textContent = error.message;
        msg.classList.remove('d-none');
    }
}

function getStatusBadge(status) {
    const badges = {
        approved: '<span class="badge bg-success">Active</span>',
        pending: '<span class="badge bg-warning">Pending</span>',
        rejected: '<span class="badge bg-danger">Rejected</span>',
        suspended: '<span class="badge bg-secondary">Suspended</span>'
    };
    return badges[status] || '<span class="badge bg-secondary">Unknown</span>';
}

function escapeHtml(str) {
    if (!str) return '';
    return String(str).replace(/[&<>"']/g, m => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[m]));
}


// ADD USER

function toggleRoleFields() {
    const role = document.getElementById('u_role').value;
    document.getElementById('studentFields').style.display = role === 'student' ? 'block' : 'none';
    document.getElementById('parentFields').style.display = role === 'parent' ? 'block' : 'none';
    document.getElementById('instructorFields').style.display = role === 'instructor' ? 'block' : 'none';
}

async function submitAddUser() {
    const msg = document.getElementById('addUserMessage');
    msg.classList.add('d-none');
    
    const data = {
        full_name: document.getElementById('u_full_name').value.trim(),
        username: document.getElementById('u_username').value.trim(),
        email: document.getElementById('u_email').value.trim(),
        phone: document.getElementById('u_phone').value.trim(),
        password: document.getElementById('u_password').value,
        role: document.getElementById('u_role').value,
    };
    
    if (!data.full_name || !data.email || !data.password) {
        msg.className = 'alert alert-danger';
        msg.textContent = 'Name, email, and password are required';
        msg.classList.remove('d-none');
        return;
    }
    
    if (data.role === 'student') {
        data.course_id = document.getElementById('u_course_id').value;
        data.class_id = document.getElementById('u_class_id').value;
        data.guardian_name = document.getElementById('u_guardian_name').value;
        data.guardian_contact = document.getElementById('u_guardian_contact').value;
    } else if (data.role === 'parent') {
        data.student_id = document.getElementById('u_parent_student_id').value;
        data.relationship = document.getElementById('u_relationship').value;
        if (!data.student_id) {
            msg.className = 'alert alert-danger';
            msg.textContent = 'Select a child for the parent account';
            msg.classList.remove('d-none');
            return;
        }
    } else if (data.role === 'instructor') {
        data.employee_number = document.getElementById('u_employee_number').value;
        data.department_id = document.getElementById('u_department_id').value;
        data.specialization = document.getElementById('u_specialization').value;
    }
    
    try {
        const res = await fetch('../api/apis.php?action=manage-users', {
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
            msg.textContent = 'User created successfully!';
            msg.classList.remove('d-none');
            
            setTimeout(() => {
                bootstrap.Modal.getInstance(document.getElementById('addUserModal')).hide();
                document.getElementById('addUserForm').reset();
                refreshData();
            }, 1000);
        } else {
            msg.className = 'alert alert-danger';
            msg.textContent = result.message || 'Failed to create user';
            msg.classList.remove('d-none');
        }
    } catch (e) {
        msg.className = 'alert alert-danger';
        msg.textContent = 'Network error';
        msg.classList.remove('d-none');
    }
}


// APPROVE / REJECT / SUSPEND

async function approveUser(userId) {
    if (!confirm('Approve this user?')) return;
    await performAction('approve-user', { user_id: userId }, 'User approved successfully');
}

function showRejectModal(userId, name) {
    document.getElementById('reject_user_id').value = userId;
    document.getElementById('rejectUserName').textContent = name;
    document.getElementById('reject_reason').value = '';
    new bootstrap.Modal(document.getElementById('rejectUserModal')).show();
}

async function submitReject() {
    const userId = document.getElementById('reject_user_id').value;
    const reason = document.getElementById('reject_reason').value;
    await performAction('reject-user', { user_id: userId, reason }, 'User rejected');
    bootstrap.Modal.getInstance(document.getElementById('rejectUserModal')).hide();
}

async function suspendUser(userId) {
    const reason = prompt('Reason for suspension (optional):');
    if (reason === null) return;
    await performAction('suspend-user', { user_id: userId, reason }, 'User suspended');
}

async function reactivateUser(userId) {
    if (!confirm('Reactivate this user?')) return;
    await performAction('reactivate-user', { user_id: userId }, 'User reactivated');
}

async function deleteUser(userId, name) {
    if (!confirm(`Are you sure you want to DELETE "${name}"? This cannot be undone.`)) return;
    
    try {
        const res = await fetch(`../api/apis.php?action=manage-users&id=${userId}`, {
            method: 'DELETE',
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const result = await res.json();
        
        if (result.success) {
            showToast('User deleted', 'success');
            refreshData();
        } else {
            showToast(result.message || 'Failed', 'error');
        }
    } catch (e) {
        showToast('Network error', 'error');
    }
}

async function performAction(action, data, successMsg) {
    try {
        const res = await fetch(`../api/apis.php?action=${action}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': 'Bearer ' + token
            },
            body: JSON.stringify(data)
        });
        const result = await res.json();
        
        if (result.success) {
            showToast(successMsg, 'success');
            refreshData();
        } else {
            showToast(result.message || 'Action failed', 'error');
        }
    } catch (e) {
        showToast('Network error', 'error');
    }
}


// TEACHER ASSIGNMENTS

async function openTeacherAssign(instructorId, name) {
    document.getElementById('assign_instructor_id').value = instructorId;
    document.getElementById('assignTeacherName').textContent = name;
    document.getElementById('assignMessage').classList.add('d-none');
    
    // Load current assignments
    try {
        const res = await fetch(`../api/apis.php?action=teacher-assignments&instructor_id=${instructorId}`, {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const result = await res.json();
        
        if (result.success) {
            const { class_ids, subject_ids } = result.data;
            
            // Mark selected in multi-selects
            Array.from(document.getElementById('assign_class_ids').options).forEach(opt => {
                opt.selected = class_ids.includes(parseInt(opt.value));
            });
            
            filterSubjects();
            
            Array.from(document.getElementById('assign_subject_ids').options).forEach(opt => {
                opt.selected = subject_ids.includes(parseInt(opt.value));
            });
        }
    } catch (e) { console.error(e); }
    
    new bootstrap.Modal(document.getElementById('teacherAssignModal')).show();
}

function filterSubjects() {
    const selectedClasses = Array.from(document.getElementById('assign_class_ids').selectedOptions)
        .map(o => parseInt(o.value));
    
    const filtered = selectedClasses.length > 0
        ? subjectsList.filter(s => selectedClasses.includes(parseInt(s.class_id)))
        : subjectsList;
    
    const subjectSelect = document.getElementById('assign_subject_ids');
    const currentlySelected = Array.from(subjectSelect.selectedOptions).map(o => parseInt(o.value));
    
    subjectSelect.innerHTML = filtered.map(s => 
        `<option value="${s.subject_id}">${s.subject_name} (${s.class_name || ''})</option>`
    ).join('');
    
    // Restore selection
    Array.from(subjectSelect.options).forEach(opt => {
        opt.selected = currentlySelected.includes(parseInt(opt.value));
    });
}

async function saveTeacherAssignments() {
    const instructorId = parseInt(document.getElementById('assign_instructor_id').value);
    const classIds = Array.from(document.getElementById('assign_class_ids').selectedOptions).map(o => parseInt(o.value));
    const subjectIds = Array.from(document.getElementById('assign_subject_ids').selectedOptions).map(o => parseInt(o.value));
    
    const msg = document.getElementById('assignMessage');
    
    try {
        // Save classes
        await fetch('../api/apis.php?action=assign-classes', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token },
            body: JSON.stringify({ instructor_id: instructorId, class_ids: classIds })
        });
        
        // Save subjects
        await fetch('../api/apis.php?action=assign-subjects', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token },
            body: JSON.stringify({ instructor_id: instructorId, subject_ids: subjectIds })
        });
        
        msg.className = 'alert alert-success';
        msg.textContent = `Assigned ${classIds.length} class(es) and ${subjectIds.length} subject(s)`;
        msg.classList.remove('d-none');
        
        setTimeout(() => {
            bootstrap.Modal.getInstance(document.getElementById('teacherAssignModal')).hide();
            refreshData();
        }, 1200);
    } catch (e) {
        msg.className = 'alert alert-danger';
        msg.textContent = 'Network error';
        msg.classList.remove('d-none');
    }
}


// ENROLL STUDENT

function openEnrollModal(studentId, name) {
    document.getElementById('enroll_student_id').value = studentId;
    document.getElementById('enrollStudentName').textContent = name;
    document.getElementById('enrollMessage').classList.add('d-none');
    document.getElementById('enroll_course_id').value = '';
    document.getElementById('enroll_class_id').value = '';
    new bootstrap.Modal(document.getElementById('enrollStudentModal')).show();
}

async function submitEnrollment() {
    const studentId = parseInt(document.getElementById('enroll_student_id').value);
    const courseId = parseInt(document.getElementById('enroll_course_id').value) || 0;
    const classId = parseInt(document.getElementById('enroll_class_id').value);
    const msg = document.getElementById('enrollMessage');
    
    if (!classId) {
        msg.className = 'alert alert-danger';
        msg.textContent = 'Class is required';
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
                bootstrap.Modal.getInstance(document.getElementById('enrollStudentModal')).hide();
                refreshData();
            }, 1000);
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


// TOAST

function showToast(message, type = 'info') {
    const colors = { success: '#22C55E', error: '#EF4444', info: '#6C63FF', warning: '#F59E0B' };
    const toast = document.createElement('div');
    toast.style.cssText = `
        position: fixed; top: 90px; right: 20px; padding: 14px 24px;
        background: ${colors[type]}; color: white; border-radius: 10px;
        font-weight: 600; z-index: 9999; box-shadow: 0 8px 32px rgba(0,0,0,0.2);
        animation: slideDown 0.3s ease;
    `;
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}
</script>

<style>
.user-avatar-small {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: var(--primary-gradient);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.85rem;
    flex-shrink: 0;
}
</style>

<?php include 'includes/footer.php'; ?>