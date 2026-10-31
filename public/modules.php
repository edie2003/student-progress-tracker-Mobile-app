<?php
// public/modules.php - DYNAMIC MODULES MANAGEMENT (Grouped by Subject)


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

<div class="container-fluid py-4 fade-in">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="fas fa-layer-group text-primary me-2"></i>Module Management
            </h2>
            <p class="text-muted mb-0">Manage modules organized under their parent subjects.</p>
        </div>
        <div class="d-flex gap-2">
            <?php if ($canManage): ?>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#moduleModal" onclick="openAddModal()">
                <i class="fas fa-plus-circle me-2"></i>Add Module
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
                        <div class="stat-label">Total Modules</div>
                        <div class="stat-value" id="statTotal">0</div>
                        <div class="stat-change up mt-1"><i class="fas fa-layer-group"></i> All modules</div>
                    </div>
                    <div class="stat-icon blue"><i class="fas fa-layer-group"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">With Subject</div>
                        <div class="stat-value text-success" id="statWithSubject">0</div>
                        <div class="stat-change up mt-1"><i class="fas fa-link"></i> Linked</div>
                    </div>
                    <div class="stat-icon green"><i class="fas fa-link"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Unlinked</div>
                        <div class="stat-value text-warning" id="statUnlinked">0</div>
                        <div class="stat-change down mt-1"><i class="fas fa-unlink"></i> Need subject</div>
                    </div>
                    <div class="stat-icon orange"><i class="fas fa-unlink"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Total Credits</div>
                        <div class="stat-value text-purple" id="statCredits">0</div>
                        <div class="stat-change up mt-1"><i class="fas fa-award"></i> Awarded</div>
                    </div>
                    <div class="stat-icon purple"><i class="fas fa-award"></i></div>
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
                        <input type="text" class="form-control" id="searchModules" placeholder="Search modules...">
                    </div>
                </div>
                <div class="col-md-2">
                    <select class="form-select" id="filterCourse" onchange="renderModules()">
                        <option value="">All Courses</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select class="form-select" id="filterSubject" onchange="renderModules()">
                        <option value="">All Subjects</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select class="form-select" id="filterInstructor" onchange="renderModules()">
                        <option value="">All Instructors</option>
                    </select>
                </div>
                <div class="col-md-2 text-end">
                    <button class="btn btn-outline-secondary w-100" onclick="resetFilters()">
                        <i class="fas fa-redo me-1"></i>Reset
                    </button>
                </div>
            </div>

            <!-- View toggle -->
            <div class="mt-3 d-flex align-items-center gap-3">
                <span class="text-muted small">View:</span>
                <div class="btn-group btn-group-sm" role="group">
                    <button class="btn btn-outline-primary active" id="viewGrouped" onclick="setView('grouped')">
                        <i class="fas fa-layer-group me-1"></i>By Subject
                    </button>
                    <button class="btn btn-outline-primary" id="viewTable" onclick="setView('table')">
                        <i class="fas fa-list me-1"></i>Flat List
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Content: Grouped or Table -->
    <div id="groupedView"></div>
    <div id="tableView" style="display:none;"></div>
</div>


<!-- MODULE MODAL (Add/Edit) -->

<div class="modal fade" id="moduleModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="moduleModalTitle">
                    <i class="fas fa-plus-circle me-2"></i>Add New Module
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="moduleMessage" class="alert d-none"></div>
                <form id="moduleForm">
                    <input type="hidden" id="module_id">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Module Code *</label>
                            <input type="text" class="form-control" id="module_code" placeholder="e.g., IT-101-M1" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Module Name *</label>
                            <input type="text" class="form-control" id="module_name" placeholder="e.g., Database Fundamentals" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Course *</label>
                            <select class="form-select" id="course_id" onchange="filterSubjectOptions()" required>
                                <option value="">Select Course</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Subject (Parent)</label>
                            <select class="form-select" id="subject_id">
                                <option value="">No subject (unlinked)</option>
                            </select>
                            <small class="text-muted">Link this module to a subject</small>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Instructor *</label>
                            <select class="form-select" id="instructor_id" required>
                                <option value="">Select Instructor</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Credits</label>
                            <input type="number" class="form-control" id="credits" value="3" min="0" max="20">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Semester</label>
                            <select class="form-select" id="semester">
                                <option value="1">Semester 1</option>
                                <option value="2">Semester 2</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea class="form-control" id="description" rows="3" placeholder="Enter module description"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveModule()">
                    <i class="fas fa-save me-2"></i>Save Module
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.subject-group {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: var(--radius-lg);
    margin-bottom: 1.5rem;
    overflow: hidden;
    transition: var(--transition);
}

.subject-group:hover {
    box-shadow: var(--shadow-md);
}

.subject-group-header {
    padding: 1rem 1.25rem;
    background: linear-gradient(135deg, rgba(108, 99, 255, 0.08), rgba(124, 58, 237, 0.08));
    border-bottom: 1px solid var(--border-color);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.75rem;
    cursor: pointer;
    user-select: none;
}

.subject-group-header:hover {
    background: linear-gradient(135deg, rgba(108, 99, 255, 0.12), rgba(124, 58, 237, 0.12));
}

.subject-group-title {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-weight: 700;
    color: var(--gray-800);
    font-size: 1.05rem;
}

.subject-group-title .toggle-icon {
    transition: transform 0.3s ease;
    color: var(--primary);
}

.subject-group.collapsed .toggle-icon {
    transform: rotate(-90deg);
}

.subject-group.collapsed .subject-group-body {
    display: none;
}

.subject-group-body {
    padding: 1rem 1.25rem;
}

.module-card {
    background: var(--gray-50);
    border: 1px solid var(--border-color);
    border-radius: var(--radius-md);
    padding: 1rem;
    height: 100%;
    transition: var(--transition);
    display: flex;
    flex-direction: column;
}

.module-card:hover {
    background: var(--bg-card);
    border-color: var(--primary);
    transform: translateY(-2px);
    box-shadow: var(--shadow-sm);
}

.module-code {
    display: inline-block;
    padding: 0.2rem 0.6rem;
    background: var(--primary);
    color: white;
    border-radius: var(--radius-sm);
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.5px;
    margin-bottom: 0.5rem;
}

.module-name {
    font-weight: 700;
    color: var(--gray-800);
    font-size: 0.95rem;
    margin-bottom: 0.5rem;
}

.module-meta {
    font-size: 0.8rem;
    color: var(--gray-500);
    display: flex;
    align-items: center;
    gap: 0.4rem;
    margin-bottom: 0.25rem;
}

.module-meta i {
    width: 14px;
    text-align: center;
    color: var(--primary);
}

.module-actions {
    margin-top: auto;
    padding-top: 0.75rem;
    border-top: 1px solid var(--border-color);
    display: flex;
    gap: 0.5rem;
}

.unlinked-group {
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.05), rgba(217, 119, 6, 0.05));
}
.unlinked-group .subject-group-header {
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), rgba(217, 119, 6, 0.1));
}
</style>

<script>

// STATE

const token = localStorage.getItem('token');
const canManage = <?php echo $canManage ? 'true' : 'false'; ?>;
let modules = [];
let subjects = [];
let courses = [];
let instructors = [];
let currentView = 'grouped';


// INIT

document.addEventListener('DOMContentLoaded', async () => {
    if (!token) { window.location.href = 'login.php'; return; }

    await Promise.all([loadCourses(), loadSubjects(), loadInstructors()]);
    await loadModules();

    document.getElementById('searchModules').addEventListener('input', debounce(renderModules, 300));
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
            document.getElementById('course_id').innerHTML = opts;

            const filterEl = document.getElementById('filterCourse');
            filterEl.innerHTML = '<option value="">All Courses</option>' +
                courses.map(c => `<option value="${c.course_id}">${escapeHtml(c.course_name)}</option>`).join('');
        }
    } catch (e) { console.error(e); }
}

async function loadSubjects() {
    try {
        const res = await fetch('../api/apis.php?action=subjects', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();
        if (data.success) {
            subjects = data.data || [];
            const filterEl = document.getElementById('filterSubject');
            filterEl.innerHTML = '<option value="">All Subjects</option>' +
                subjects.map(s => `<option value="${s.subject_id}">${escapeHtml(s.subject_name)}</option>`).join('');
        }
    } catch (e) { console.error(e); }
}

async function loadInstructors() {
    try {
        const res = await fetch('../api/apis.php?action=manage-users&role=instructor', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();
        if (data.success) {
            instructors = data.data || [];
            const opts = '<option value="">Select Instructor</option>' +
                instructors.map(i => `<option value="${i.instructor_id}">${escapeHtml(i.full_name)}</option>`).join('');
            document.getElementById('instructor_id').innerHTML = opts;

            const filterEl = document.getElementById('filterInstructor');
            filterEl.innerHTML = '<option value="">All Instructors</option>' +
                instructors.map(i => `<option value="${i.instructor_id}">${escapeHtml(i.full_name)}</option>`).join('');
        }
    } catch (e) { console.error(e); }
}


// LOAD MODULES

async function loadModules() {
    try {
        const res = await fetch('../api/apis.php?action=modules', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();
        if (data.success) {
            modules = data.data || [];
            computeStats();
            renderModules();
        }
    } catch (e) {
        console.error(e);
    }
}

function computeStats() {
    document.getElementById('statTotal').textContent = modules.length;
    document.getElementById('statWithSubject').textContent = modules.filter(m => m.subject_id).length;
    document.getElementById('statUnlinked').textContent = modules.filter(m => !m.subject_id).length;
    document.getElementById('statCredits').textContent = modules.reduce((sum, m) => sum + (parseInt(m.credits) || 0), 0);
}


// FILTER SUBJECT OPTIONS IN MODAL

function filterSubjectOptions(preselect) {
    const courseId = document.getElementById('course_id').value;
    const subjectSelect = document.getElementById('subject_id');
    const filtered = courseId ? subjects.filter(s => {
        // subjects have class_id, classes have course_id
        return true; // show all (since subject->class->course requires lookup)
    }) : subjects;

    subjectSelect.innerHTML = '<option value="">No subject (unlinked)</option>' +
        filtered.map(s => `<option value="${s.subject_id}">${escapeHtml(s.subject_name)}</option>`).join('');

    if (preselect) subjectSelect.value = preselect;
}


// RENDER (main dispatcher)

function renderModules() {
    if (currentView === 'grouped') {
        renderGrouped();
        document.getElementById('groupedView').style.display = 'block';
        document.getElementById('tableView').style.display = 'none';
    } else {
        renderTable();
        document.getElementById('groupedView').style.display = 'none';
        document.getElementById('tableView').style.display = 'block';
    }
}

function setView(view) {
    currentView = view;
    document.getElementById('viewGrouped').classList.toggle('active', view === 'grouped');
    document.getElementById('viewTable').classList.toggle('active', view === 'table');
    renderModules();
}


// FILTER

function getFilteredModules() {
    const search = (document.getElementById('searchModules').value || '').toLowerCase();
    const courseF = document.getElementById('filterCourse').value;
    const subjectF = document.getElementById('filterSubject').value;
    const instructorF = document.getElementById('filterInstructor').value;

    let filtered = [...modules];
    if (search) {
        filtered = filtered.filter(m =>
            (m.module_name || '').toLowerCase().includes(search) ||
            (m.module_code || '').toLowerCase().includes(search)
        );
    }
    if (courseF) filtered = filtered.filter(m => String(m.course_id) === String(courseF));
    if (subjectF) filtered = filtered.filter(m => String(m.subject_id) === String(subjectF));
    if (instructorF) filtered = filtered.filter(m => String(m.instructor_id) === String(instructorF));
    return filtered;
}


// GROUPED VIEW

function renderGrouped() {
    const filtered = getFilteredModules();
    const container = document.getElementById('groupedView');

    if (filtered.length === 0) {
        container.innerHTML = emptyState();
        return;
    }

    // Group by subject
    const groups = {};
    filtered.forEach(m => {
        const key = m.subject_id ? `subject-${m.subject_id}` : 'unlinked';
        if (!groups[key]) {
            groups[key] = {
                subject_id: m.subject_id,
                subject_name: m.subject_name || 'Unlinked Modules',
                subject_code: m.subject_code || '',
                class_name: m.class_name || '',
                modules: []
            };
        }
        groups[key].modules.push(m);
    });

    let html = '';
    Object.values(groups).forEach(g => {
        const isUnlinked = !g.subject_id;
        html += `
            <div class="subject-group ${isUnlinked ? 'unlinked-group' : ''}">
                <div class="subject-group-header" onclick="toggleGroup(this)">
                    <div class="subject-group-title">
                        <i class="fas fa-chevron-down toggle-icon"></i>
                        <i class="fas ${isUnlinked ? 'fa-unlink text-warning' : 'fa-book-open text-primary'}"></i>
                        <span>${escapeHtml(g.subject_name)}</span>
                        ${g.subject_code ? `<span class="badge bg-secondary">${escapeHtml(g.subject_code)}</span>` : ''}
                        ${g.class_name ? `<span class="badge bg-info">${escapeHtml(g.class_name)}</span>` : ''}
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-primary">${g.modules.length} module(s)</span>
                        <span class="text-muted small">
                            <i class="fas fa-award me-1"></i>${g.modules.reduce((s, m) => s + (parseInt(m.credits) || 0), 0)} credits
                        </span>
                    </div>
                </div>
                <div class="subject-group-body">
                    <div class="row g-3">
                        ${g.modules.map(m => renderModuleCard(m)).join('')}
                    </div>
                </div>
            </div>
        `;
    });

    container.innerHTML = html;
}

function renderModuleCard(m) {
    return `
        <div class="col-xl-4 col-lg-6">
            <div class="module-card">
                <span class="module-code">${escapeHtml(m.module_code || '')}</span>
                <div class="module-name">${escapeHtml(m.module_name || '')}</div>
                <div class="module-meta">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <span>${escapeHtml(m.instructor_name || 'No instructor')}</span>
                </div>
                <div class="module-meta">
                    <i class="fas fa-graduation-cap"></i>
                    <span>${escapeHtml(m.course_name || 'No course')}</span>
                </div>
                <div class="module-meta">
                    <i class="fas fa-award"></i>
                    <span>${m.credits || 0} credits • Semester ${m.semester || 1}</span>
                </div>
                ${m.description ? `<div class="module-meta mt-2" style="color:var(--gray-600);font-size:0.8rem;">${escapeHtml(m.description.substring(0, 80))}${m.description.length > 80 ? '...' : ''}</div>` : ''}
                <div class="module-actions">
                    ${canManage ? `
                        <button class="btn btn-sm btn-outline-warning flex-grow-1" onclick="editModule(${m.module_id})">
                            <i class="fas fa-edit me-1"></i>Edit
                        </button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deleteModule(${m.module_id}, '${escapeHtml(m.module_name)}')">
                            <i class="fas fa-trash"></i>
                        </button>
                    ` : `
                        <button class="btn btn-sm btn-outline-primary flex-grow-1" onclick="viewModule(${m.module_id})">
                            <i class="fas fa-eye me-1"></i>View
                        </button>
                    `}
                </div>
            </div>
        </div>
    `;
}

function toggleGroup(header) {
    header.parentElement.classList.toggle('collapsed');
}


// TABLE VIEW

function renderTable() {
    const filtered = getFilteredModules();
    const container = document.getElementById('tableView');

    if (filtered.length === 0) {
        container.innerHTML = emptyState();
        return;
    }

    let html = `
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>All Modules</h5>
                <span class="badge bg-primary">${filtered.length} module(s)</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Module Name</th>
                                <th>Subject</th>
                                <th>Course</th>
                                <th>Instructor</th>
                                <th>Credits</th>
                                <th>Semester</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
    `;

    filtered.forEach(m => {
        html += `
            <tr>
                <td><span class="badge bg-secondary">${escapeHtml(m.module_code || '')}</span></td>
                <td><strong>${escapeHtml(m.module_name || '')}</strong></td>
                <td>${m.subject_name ? `<span class="badge bg-primary">${escapeHtml(m.subject_name)}</span>` : '<span class="text-muted small">Unlinked</span>'}</td>
                <td>${escapeHtml(m.course_name || '-')}</td>
                <td>${escapeHtml(m.instructor_name || '-')}</td>
                <td><span class="badge bg-info">${m.credits || 0}</span></td>
                <td>Semester ${m.semester || 1}</td>
                <td class="text-center">
                    ${canManage ? `
                        <button class="btn btn-sm btn-outline-warning me-1" onclick="editModule(${m.module_id})"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deleteModule(${m.module_id}, '${escapeHtml(m.module_name)}')"><i class="fas fa-trash"></i></button>
                    ` : `
                        <button class="btn btn-sm btn-outline-primary" onclick="viewModule(${m.module_id})"><i class="fas fa-eye"></i></button>
                    `}
                </td>
            </tr>
        `;
    });

    html += `
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    `;

    container.innerHTML = html;
}

function emptyState() {
    return `
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <i class="fas fa-layer-group fa-4x text-muted mb-3" style="opacity:0.3"></i>
                <h5 class="text-muted">No modules found</h5>
                <p class="text-muted small">${modules.length === 0 ? 'Create your first module to get started' : 'Try adjusting your filters'}</p>
                ${canManage ? `
                <button class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#moduleModal" onclick="openAddModal()">
                    <i class="fas fa-plus me-2"></i>Add Module
                </button>` : ''}
            </div>
        </div>
    `;
}


// MODAL

function openAddModal() {
    document.getElementById('moduleModalTitle').innerHTML = '<i class="fas fa-plus-circle me-2"></i>Add New Module';
    document.getElementById('moduleForm').reset();
    document.getElementById('module_id').value = '';
    document.getElementById('credits').value = 3;
    document.getElementById('semester').value = 1;
    document.getElementById('subject_id').innerHTML = '<option value="">No subject (unlinked)</option>' +
        subjects.map(s => `<option value="${s.subject_id}">${escapeHtml(s.subject_name)}</option>`).join('');
    document.getElementById('moduleMessage').classList.add('d-none');
}

function editModule(id) {
    const m = modules.find(x => x.module_id === id);
    if (!m) return;

    document.getElementById('moduleModalTitle').innerHTML = '<i class="fas fa-edit me-2"></i>Edit Module';
    document.getElementById('module_id').value = m.module_id;
    document.getElementById('module_code').value = m.module_code || '';
    document.getElementById('module_name').value = m.module_name || '';
    document.getElementById('course_id').value = m.course_id || '';
    document.getElementById('instructor_id').value = m.instructor_id || '';
    document.getElementById('credits').value = m.credits || 0;
    document.getElementById('semester').value = m.semester || 1;
    document.getElementById('description').value = m.description || '';

    filterSubjectOptions(m.subject_id);
    document.getElementById('moduleMessage').classList.add('d-none');
    new bootstrap.Modal(document.getElementById('moduleModal')).show();
}


// SAVE MODULE

async function saveModule() {
    const msg = document.getElementById('moduleMessage');
    msg.classList.add('d-none');

    const id = document.getElementById('module_id').value;
    const isEdit = !!id;

    const data = {
        module_id: id,
        module_code: document.getElementById('module_code').value.trim(),
        module_name: document.getElementById('module_name').value.trim(),
        course_id: document.getElementById('course_id').value,
        subject_id: document.getElementById('subject_id').value || null,
        instructor_id: document.getElementById('instructor_id').value,
        credits: document.getElementById('credits').value,
        semester: document.getElementById('semester').value,
        description: document.getElementById('description').value.trim(),
    };

    if (!data.module_code || !data.module_name || !data.course_id || !data.instructor_id) {
        msg.className = 'alert alert-danger';
        msg.textContent = 'Code, name, course, and instructor are required';
        msg.classList.remove('d-none');
        return;
    }

    if (!isEdit) delete data.module_id;

    const method = isEdit ? 'PUT' : 'POST';

    try {
        const res = await fetch('../api/apis.php?action=modules', {
            method,
            headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token },
            body: JSON.stringify(data)
        });
        const result = await res.json();

        if (result.success) {
            msg.className = 'alert alert-success';
            msg.textContent = isEdit ? 'Module updated!' : 'Module created!';
            msg.classList.remove('d-none');
            setTimeout(() => {
                bootstrap.Modal.getInstance(document.getElementById('moduleModal')).hide();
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

async function deleteModule(id, name) {
    if (!confirm(`Delete module "${name}"? This will also delete all related grades and attendance.`)) return;

    try {
        const res = await fetch(`../api/apis.php?action=modules&id=${id}`, {
            method: 'DELETE',
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const result = await res.json();
        if (result.success) {
            showToast('Module deleted', 'success');
            refreshData();
        } else {
            showToast(result.message || 'Delete failed', 'error');
        }
    } catch (e) {
        showToast('Network error', 'error');
    }
}

function viewModule(id) {
    const m = modules.find(x => x.module_id === id);
    if (!m) return;
    alert(`Module: ${m.module_name}\nCode: ${m.module_code}\nSubject: ${m.subject_name || 'Unlinked'}\nCourse: ${m.course_name}\nInstructor: ${m.instructor_name}\nCredits: ${m.credits}\nSemester: ${m.semester}\n\n${m.description || ''}`);
}


// HELPERS

async function refreshData() {
    await loadModules();
    showToast('Refreshed', 'success');
}

function resetFilters() {
    document.getElementById('searchModules').value = '';
    document.getElementById('filterCourse').value = '';
    document.getElementById('filterSubject').value = '';
    document.getElementById('filterInstructor').value = '';
    renderModules();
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