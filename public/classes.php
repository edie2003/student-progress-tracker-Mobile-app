<?php
// public/classes.php - CLASSES MANAGEMENT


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
                <i class="fas fa-chalkboard text-primary me-2"></i>Classes
            </h2>
            <p class="text-muted mb-0">Manage all class groups for your programs.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#classModal" onclick="openAddModal()">
                <i class="fas fa-plus-circle me-2"></i>Add New Class
            </button>
            <button class="btn btn-outline-primary" onclick="refreshData()">
                <i class="fas fa-sync-alt"></i>
            </button>
        </div>
    </div>
    
    <!-- Summary Stats (Dynamic) -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Total Classes</div>
                        <div class="stat-value" id="statTotalClasses">0</div>
                        <div class="stat-change up mt-1">
                            <i class="fas fa-layer-group"></i> Active
                        </div>
                    </div>
                    <div class="stat-icon blue"><i class="fas fa-chalkboard"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Total Students Enrolled</div>
                        <div class="stat-value" id="statTotalStudents">0</div>
                        <div class="stat-change up mt-1">
                            <i class="fas fa-user-graduate"></i> Enrolled
                        </div>
                    </div>
                    <div class="stat-icon green"><i class="fas fa-users"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Total Subjects</div>
                        <div class="stat-value" id="statTotalSubjects">0</div>
                        <div class="stat-change up mt-1">
                            <i class="fas fa-book-open"></i> Offered
                        </div>
                    </div>
                    <div class="stat-icon purple"><i class="fas fa-book"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Programs</div>
                        <div class="stat-value" id="statTotalCourses">0</div>
                        <div class="stat-change up mt-1">
                            <i class="fas fa-graduation-cap"></i> Active
                        </div>
                    </div>
                    <div class="stat-icon orange"><i class="fas fa-graduation-cap"></i></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Filters -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" id="searchClasses" placeholder="Search by class name or code...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="filterCourse" onchange="renderClasses()">
                        <option value="">All Programs</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="filterYear" onchange="renderClasses()">
                        <option value="">All Years</option>
                        <option value="1">Year 1</option>
                        <option value="2">Year 2</option>
                        <option value="3">Year 3</option>
                        <option value="4">Year 4</option>
                    </select>
                </div>
                <div class="col-md-1 text-end">
                    <button class="btn btn-outline-secondary" onclick="resetFilters()" title="Reset">
                        <i class="fas fa-redo"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Classes Grid -->
    <div class="row g-4" id="classesGrid">
        <div class="col-12 text-center py-5">
            <div class="spinner-border text-primary"></div>
            <p class="text-muted mt-2">Loading classes...</p>
        </div>
    </div>
</div>


<!-- CLASS MODAL (Add/Edit) -->

<div class="modal fade" id="classModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="classModalTitle">
                    <i class="fas fa-plus-circle me-2"></i>Add New Class
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="classMessage" class="alert d-none"></div>
                <form id="classForm">
                    <input type="hidden" id="class_id">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Class Code *</label>
                            <input type="text" class="form-control" id="class_code" placeholder="e.g., IT-Y1-S1" required>
                            <small class="text-muted">Unique identifier for this class</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Class Name *</label>
                            <input type="text" class="form-control" id="class_name" placeholder="e.g., IT Year 1 - Semester 1" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Program / Course *</label>
                            <select class="form-select" id="course_id" required>
                                <option value="">Select Program</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Academic Year</label>
                            <input type="text" class="form-control" id="academic_year" placeholder="e.g., 2026/2027">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Year Level *</label>
                            <select class="form-select" id="year_level" required>
                                <option value="1">Year 1</option>
                                <option value="2">Year 2</option>
                                <option value="3">Year 3</option>
                                <option value="4">Year 4</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Semester</label>
                            <select class="form-select" id="semester_number">
                                <option value="1">Semester 1</option>
                                <option value="2">Semester 2</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Max Students</label>
                            <input type="number" class="form-control" id="max_students" value="30" min="1">
                        </div>
                    </div>
                    
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="is_active" checked>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveClass()">
                    <i class="fas fa-save me-2"></i>Save Class
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.class-card {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: var(--radius-lg);
    overflow: hidden;
    transition: var(--transition);
    height: 100%;
    display: flex;
    flex-direction: column;
}

.class-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
    border-color: var(--primary);
}

.class-card-header {
    padding: 1.25rem;
    background: linear-gradient(135deg, var(--primary) 0%, var(--purple) 100%);
    color: white;
    position: relative;
}

.class-card-header.inactive {
    background: linear-gradient(135deg, #94a3b8 0%, #64748b 100%);
}

.class-badge-code {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    background: rgba(255, 255, 255, 0.2);
    border-radius: var(--radius-full);
    font-size: 0.75rem;
    font-weight: 700;
    backdrop-filter: blur(10px);
    margin-bottom: 0.5rem;
}

.class-card-title {
    font-size: 1.15rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
}

.class-card-course {
    font-size: 0.85rem;
    opacity: 0.9;
}

.class-card-body {
    padding: 1.25rem;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.class-stat {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.5rem 0;
    border-bottom: 1px solid var(--border-color);
}

.class-stat:last-child {
    border-bottom: none;
}

.class-stat-icon {
    width: 36px;
    height: 36px;
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.85rem;
    flex-shrink: 0;
}

.class-stat-icon.blue { background: rgba(108, 99, 255, 0.1); color: var(--primary); }
.class-stat-icon.green { background: rgba(34, 197, 94, 0.1); color: var(--success); }
.class-stat-icon.orange { background: rgba(245, 158, 11, 0.1); color: var(--warning); }

.class-stat-label {
    flex: 1;
    font-size: 0.85rem;
    color: var(--gray-500);
}

.class-stat-value {
    font-weight: 700;
    color: var(--gray-800);
    font-size: 1rem;
}

.class-card-footer {
    padding: 0.75rem 1.25rem;
    background: var(--gray-50);
    border-top: 1px solid var(--border-color);
    display: flex;
    justify-content: space-between;
    gap: 0.5rem;
}

.progress-mini {
    height: 6px;
    background: var(--gray-200);
    border-radius: var(--radius-full);
    overflow: hidden;
    margin-top: 0.5rem;
}

.progress-mini-bar {
    height: 100%;
    background: linear-gradient(90deg, var(--success), var(--primary));
    border-radius: var(--radius-full);
    transition: width 0.6s ease;
}
</style>

<script>

// STATE

const token = localStorage.getItem('token');
let classes = [];
let courses = [];
let editingClassId = null;


// INIT

document.addEventListener('DOMContentLoaded', async () => {
    if (!token) {
        window.location.href = 'login.php';
        return;
    }
    
    await loadCourses();
    await loadClasses();
    
    document.getElementById('searchClasses').addEventListener('input', debounce(renderClasses, 300));
});

function debounce(fn, delay) {
    let t;
    return (...args) => { clearTimeout(t); t = setTimeout(() => fn(...args), delay); };
}


// LOAD COURSES

async function loadCourses() {
    try {
        const res = await fetch('../api/apis.php?action=courses', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();
        
        if (data.success) {
            courses = data.data || [];
            
            // Populate filters
            const filterEl = document.getElementById('filterCourse');
            filterEl.innerHTML = '<option value="">All Programs</option>' +
                courses.map(c => `<option value="${c.course_id}">${escapeHtml(c.course_name)}</option>`).join('');
            
            // Populate modal
            const modalEl = document.getElementById('course_id');
            modalEl.innerHTML = '<option value="">Select Program</option>' +
                courses.map(c => `<option value="${c.course_id}">${escapeHtml(c.course_name)}</option>`).join('');
            
            document.getElementById('statTotalCourses').textContent = courses.length;
        }
    } catch (e) { console.error(e); }
}


// LOAD CLASSES

async function loadClasses() {
    try {
        const res = await fetch('../api/apis.php?action=classes', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();
        
        if (data.success) {
            classes = data.data || [];
            
            // Compute stats
            document.getElementById('statTotalClasses').textContent = classes.length;
            document.getElementById('statTotalStudents').textContent = 
                classes.reduce((sum, c) => sum + (parseInt(c.student_count) || 0), 0);
            document.getElementById('statTotalSubjects').textContent = 
                classes.reduce((sum, c) => sum + (parseInt(c.subject_count) || 0), 0);
        }
    } catch (e) { console.error(e); }
}


// REFRESH

async function refreshData() {
    document.getElementById('classesGrid').innerHTML = 
        '<div class="col-12 text-center py-5"><div class="spinner-border text-primary"></div></div>';
    
    await loadClasses();
    renderClasses();
    showToast('Data refreshed', 'success');
}


// RENDER CLASSES

function renderClasses() {
    const search = (document.getElementById('searchClasses').value || '').toLowerCase();
    const courseFilter = document.getElementById('filterCourse').value;
    const yearFilter = document.getElementById('filterYear').value;
    
    let filtered = [...classes];
    
    if (search) {
        filtered = filtered.filter(c => 
            (c.class_name || '').toLowerCase().includes(search) ||
            (c.class_code || '').toLowerCase().includes(search)
        );
    }
    if (courseFilter) {
        filtered = filtered.filter(c => String(c.course_id) === String(courseFilter));
    }
    if (yearFilter) {
        filtered = filtered.filter(c => String(c.year_level) === String(yearFilter));
    }
    
    const grid = document.getElementById('classesGrid');
    
    if (filtered.length === 0) {
        grid.innerHTML = `
            <div class="col-12 text-center py-5">
                <i class="fas fa-chalkboard fa-4x text-muted mb-3" style="opacity:0.3"></i>
                <h5 class="text-muted">No classes found</h5>
                <p class="text-muted small">${classes.length === 0 ? 'Create your first class to get started' : 'Try adjusting your filters'}</p>
                <button class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#classModal" onclick="openAddModal()">
                    <i class="fas fa-plus me-2"></i>Add Class
                </button>
            </div>
        `;
        return;
    }
    
    // Sort by year and semester
    filtered.sort((a, b) => {
        if (a.year_level !== b.year_level) return a.year_level - b.year_level;
        return (a.semester_number || 1) - (b.semester_number || 1);
    });
    
    let html = '';
    filtered.forEach(c => {
        const studentCount = parseInt(c.student_count) || 0;
        const subjectCount = parseInt(c.subject_count) || 0;
        const maxStudents = parseInt(c.max_students) || 30;
        const percent = maxStudents > 0 ? Math.min((studentCount / maxStudents) * 100, 100) : 0;
        const isActive = String(c.is_active) === '1';
        
        html += `
            <div class="col-xl-4 col-lg-6">
                <div class="class-card">
                    <div class="class-card-header ${isActive ? '' : 'inactive'}">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <span class="class-badge-code">${escapeHtml(c.class_code)}</span>
                                <div class="class-card-title">${escapeHtml(c.class_name)}</div>
                                <div class="class-card-course">
                                    <i class="fas fa-graduation-cap me-1"></i>${escapeHtml(c.course_name || 'N/A')}
                                </div>
                            </div>
                            ${isActive ? '<i class="fas fa-check-circle fa-lg"></i>' : '<i class="fas fa-pause-circle fa-lg"></i>'}
                        </div>
                    </div>
                    
                    <div class="class-card-body">
                        <div class="class-stat">
                            <div class="class-stat-icon blue"><i class="fas fa-users"></i></div>
                            <div class="class-stat-label">Students</div>
                            <div class="class-stat-value">${studentCount} / ${maxStudents}</div>
                        </div>
                        
                        <div class="progress-mini">
                            <div class="progress-mini-bar" style="width:${percent}%"></div>
                        </div>
                        
                        <div class="class-stat mt-3">
                            <div class="class-stat-icon green"><i class="fas fa-book-open"></i></div>
                            <div class="class-stat-label">Subjects</div>
                            <div class="class-stat-value">${subjectCount}</div>
                        </div>
                        
                        <div class="class-stat">
                            <div class="class-stat-icon orange"><i class="fas fa-calendar"></i></div>
                            <div class="class-stat-label">Academic Year</div>
                            <div class="class-stat-value">${escapeHtml(c.academic_year || 'N/A')}</div>
                        </div>
                        
                        <div class="class-stat">
                            <div class="class-stat-icon blue"><i class="fas fa-layer-group"></i></div>
                            <div class="class-stat-label">Year / Semester</div>
                            <div class="class-stat-value">Y${c.year_level} • S${c.semester_number || 1}</div>
                        </div>
                    </div>
                    
                    <div class="class-card-footer">
                        <button class="btn btn-sm btn-outline-primary flex-grow-1" onclick="viewClass(${c.class_id})">
                            <i class="fas fa-eye me-1"></i>View
                        </button>
                        <button class="btn btn-sm btn-outline-warning" onclick="editClass(${c.class_id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deleteClass(${c.class_id}, '${escapeHtml(c.class_name)}')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
    });
    
    grid.innerHTML = html;
}


// MODAL

function openAddModal() {
    editingClassId = null;
    document.getElementById('classModalTitle').innerHTML = '<i class="fas fa-plus-circle me-2"></i>Add New Class';
    document.getElementById('classForm').reset();
    document.getElementById('class_id').value = '';
    document.getElementById('is_active').checked = true;
    document.getElementById('max_students').value = 30;
    document.getElementById('classMessage').classList.add('d-none');
}

function editClass(id) {
    const c = classes.find(x => x.class_id === id);
    if (!c) return;
    
    editingClassId = id;
    document.getElementById('classModalTitle').innerHTML = '<i class="fas fa-edit me-2"></i>Edit Class';
    document.getElementById('class_id').value = c.class_id;
    document.getElementById('class_code').value = c.class_code || '';
    document.getElementById('class_name').value = c.class_name || '';
    document.getElementById('course_id').value = c.course_id || '';
    document.getElementById('year_level').value = c.year_level || 1;
    document.getElementById('semester_number').value = c.semester_number || 1;
    document.getElementById('academic_year').value = c.academic_year || '';
    document.getElementById('max_students').value = c.max_students || 30;
    document.getElementById('is_active').checked = String(c.is_active) === '1';
    document.getElementById('classMessage').classList.add('d-none');
    
    new bootstrap.Modal(document.getElementById('classModal')).show();
}


// SAVE CLASS

async function saveClass() {
    const msg = document.getElementById('classMessage');
    msg.classList.add('d-none');
    
    const data = {
        class_id: document.getElementById('class_id').value,
        class_code: document.getElementById('class_code').value.trim(),
        class_name: document.getElementById('class_name').value.trim(),
        course_id: document.getElementById('course_id').value,
        year_level: document.getElementById('year_level').value,
        semester_number: document.getElementById('semester_number').value,
        academic_year: document.getElementById('academic_year').value.trim(),
        max_students: document.getElementById('max_students').value,
        is_active: document.getElementById('is_active').checked ? 1 : 0,
    };
    
    if (!data.class_code || !data.class_name || !data.course_id) {
        msg.className = 'alert alert-danger';
        msg.textContent = 'Class code, name, and program are required';
        msg.classList.remove('d-none');
        return;
    }
    
    const isEdit = !!data.class_id;
    const url = '../api/apis.php?action=classes';
    const method = isEdit ? 'PUT' : 'POST';
    
    if (!isEdit) delete data.class_id;
    
    try {
        const res = await fetch(url, {
            method,
            headers: {
                'Content-Type': 'application/json',
                'Authorization': 'Bearer ' + token
            },
            body: JSON.stringify(data)
        });
        const result = await res.json();
        
        if (result.success) {
            msg.className = 'alert alert-success';
            msg.textContent = isEdit ? 'Class updated successfully!' : 'Class created successfully!';
            msg.classList.remove('d-none');
            
            setTimeout(() => {
                bootstrap.Modal.getInstance(document.getElementById('classModal')).hide();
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


// DELETE CLASS

async function deleteClass(id, name) {
    if (!confirm(`Delete class "${name}"? This will remove all related data.`)) return;
    
    try {
        const res = await fetch(`../api/apis.php?action=classes&id=${id}`, {
            method: 'DELETE',
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const result = await res.json();
        
        if (result.success) {
            showToast('Class deleted', 'success');
            refreshData();
        } else {
            showToast(result.message || 'Delete failed', 'error');
        }
    } catch (e) {
        showToast('Network error', 'error');
    }
}


// VIEW CLASS

function viewClass(id) {
    window.location.href = `subjects.php?class_id=${id}`;
}


// HELPERS

function resetFilters() {
    document.getElementById('searchClasses').value = '';
    document.getElementById('filterCourse').value = '';
    document.getElementById('filterYear').value = '';
    renderClasses();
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
        animation: slideDown 0.3s ease;
    `;
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}
</script>

<?php include 'includes/footer.php'; ?>