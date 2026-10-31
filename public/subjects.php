<?php
// public/subjects.php - SUBJECTS MANAGEMENT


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
$preClassId = isset($_GET['class_id']) ? (int)$_GET['class_id'] : 0;
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container-fluid py-4 fade-in">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="fas fa-book-open text-primary me-2"></i>Subjects
            </h2>
            <p class="text-muted mb-0">Manage subjects offered in each class.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#subjectModal" onclick="openAddModal()">
                <i class="fas fa-plus-circle me-2"></i>Add New Subject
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
                        <div class="stat-label">Total Subjects</div>
                        <div class="stat-value" id="statTotalSubjects">0</div>
                        <div class="stat-change up mt-1"><i class="fas fa-book-open"></i> Across classes</div>
                    </div>
                    <div class="stat-icon blue"><i class="fas fa-book-open"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Core Subjects</div>
                        <div class="stat-value" id="statCore">0</div>
                        <div class="stat-change up mt-1"><i class="fas fa-check-circle"></i> Required</div>
                    </div>
                    <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Electives</div>
                        <div class="stat-value" id="statElective">0</div>
                        <div class="stat-change up mt-1"><i class="fas fa-star"></i> Optional</div>
                    </div>
                    <div class="stat-icon purple"><i class="fas fa-star"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Total Credits</div>
                        <div class="stat-value" id="statCredits">0</div>
                        <div class="stat-change up mt-1"><i class="fas fa-award"></i> Awarded</div>
                    </div>
                    <div class="stat-icon orange"><i class="fas fa-award"></i></div>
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
                        <input type="text" class="form-control" id="searchSubjects" placeholder="Search by name or code...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="filterClass" onchange="renderSubjects()">
                        <option value="">All Classes</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="filterType" onchange="renderSubjects()">
                        <option value="">All Types</option>
                        <option value="1">Core</option>
                        <option value="0">Elective</option>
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
    
    <!-- Subjects Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-list me-2"></i>All Subjects</h5>
            <span class="badge bg-primary" id="subjectCount">0 subjects</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Subject Name</th>
                            <th>Class</th>
                            <th>Credits</th>
                            <th>Hours (T/P)</th>
                            <th>Teachers</th>
                            <th>Type</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="subjectsBody">
                        <tr><td colspan="8" class="text-center py-5">
                            <div class="spinner-border text-primary"></div>
                            <p class="text-muted mt-2">Loading subjects...</p>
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


<!-- SUBJECT MODAL -->

<div class="modal fade" id="subjectModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="subjectModalTitle">
                    <i class="fas fa-plus-circle me-2"></i>Add New Subject
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="subjectMessage" class="alert d-none"></div>
                <form id="subjectForm">
                    <input type="hidden" id="subject_id">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Subject Code *</label>
                            <input type="text" class="form-control" id="subject_code" placeholder="e.g., IT-Y1S1-DB" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Subject Name *</label>
                            <input type="text" class="form-control" id="subject_name" placeholder="e.g., Database Fundamentals" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Class *</label>
                        <select class="form-select" id="class_id" required>
                            <option value="">Select Class</option>
                        </select>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Credits</label>
                            <input type="number" class="form-control" id="credits" value="3" min="1" max="10">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Theory Hours</label>
                            <input type="number" class="form-control" id="theory_hours" value="30" min="0">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Practical Hours</label>
                            <input type="number" class="form-control" id="practical_hours" value="30" min="0">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Type</label>
                            <select class="form-select" id="is_core">
                                <option value="1">Core</option>
                                <option value="0">Elective</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea class="form-control" id="subject_description" rows="3" placeholder="Brief description of this subject"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveSubject()">
                    <i class="fas fa-save me-2"></i>Save Subject
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.hours-badge {
    display: inline-flex;
    gap: 0.25rem;
    font-size: 0.75rem;
}
.hours-badge .badge {
    padding: 0.3rem 0.5rem;
}
</style>

<script>

// STATE

const token = localStorage.getItem('token');
const preClassId = <?php echo $preClassId; ?>;
let subjects = [];
let classes = [];


// INIT

document.addEventListener('DOMContentLoaded', async () => {
    if (!token) {
        window.location.href = 'login.php';
        return;
    }
    
    await loadClasses();
    await loadSubjects();
    
    // Apply pre-filter if coming from classes page
    if (preClassId) {
        document.getElementById('filterClass').value = preClassId;
    }
    
    renderSubjects();
    
    document.getElementById('searchSubjects').addEventListener('input', debounce(renderSubjects, 300));
});

function debounce(fn, delay) {
    let t;
    return (...args) => { clearTimeout(t); t = setTimeout(() => fn(...args), delay); };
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
            
            const options = classes.map(c => 
                `<option value="${c.class_id}">${escapeHtml(c.class_name)} (${escapeHtml(c.class_code)})</option>`
            ).join('');
            
            // Filter dropdown
            document.getElementById('filterClass').innerHTML = 
                '<option value="">All Classes</option>' + options;
            
            // Modal dropdown
            document.getElementById('class_id').innerHTML = 
                '<option value="">Select Class</option>' + options;
            
            // Pre-select if from URL
            if (preClassId) {
                document.getElementById('filterClass').value = preClassId;
            }
        }
    } catch (e) { console.error(e); }
}


// LOAD SUBJECTS

async function loadSubjects() {
    try {
        const res = await fetch('../api/apis.php?action=subjects', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();
        
        if (data.success) {
            subjects = data.data || [];
            
            document.getElementById('statTotalSubjects').textContent = subjects.length;
            document.getElementById('statCore').textContent = subjects.filter(s => String(s.is_core) === '1').length;
            document.getElementById('statElective').textContent = subjects.filter(s => String(s.is_core) === '0').length;
            document.getElementById('statCredits').textContent = 
                subjects.reduce((sum, s) => sum + (parseInt(s.credits) || 0), 0);
        }
    } catch (e) { console.error(e); }
}


// REFRESH

async function refreshData() {
    document.getElementById('subjectsBody').innerHTML = 
        '<tr><td colspan="8" class="text-center py-5"><div class="spinner-border text-primary"></div></td></tr>';
    
    await loadSubjects();
    renderSubjects();
    showToast('Data refreshed', 'success');
}


// RENDER SUBJECTS

function renderSubjects() {
    const search = (document.getElementById('searchSubjects').value || '').toLowerCase();
    const classFilter = document.getElementById('filterClass').value;
    const typeFilter = document.getElementById('filterType').value;
    
    let filtered = [...subjects];
    
    if (search) {
        filtered = filtered.filter(s => 
            (s.subject_name || '').toLowerCase().includes(search) ||
            (s.subject_code || '').toLowerCase().includes(search)
        );
    }
    if (classFilter) {
        filtered = filtered.filter(s => String(s.class_id) === String(classFilter));
    }
    if (typeFilter !== '') {
        filtered = filtered.filter(s => String(s.is_core) === typeFilter);
    }
    
    const tbody = document.getElementById('subjectsBody');
    document.getElementById('subjectCount').textContent = filtered.length + ' subject(s)';
    
    if (filtered.length === 0) {
        tbody.innerHTML = `
            <tr><td colspan="8" class="text-center py-5">
                <i class="fas fa-book fa-3x text-muted mb-3" style="opacity:0.3"></i>
                <p class="text-muted">No subjects found</p>
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#subjectModal" onclick="openAddModal()">
                    <i class="fas fa-plus me-1"></i>Add Subject
                </button>
            </td></tr>`;
        document.getElementById('recordCount').textContent = '0 subjects';
        return;
    }
    
    let html = '';
    filtered.forEach(s => {
        const isCore = String(s.is_core) === '1';
        const teacherCount = parseInt(s.teacher_count) || 0;
        
        html += `
            <tr>
                <td><span class="badge bg-secondary">${escapeHtml(s.subject_code)}</span></td>
                <td>
                    <strong>${escapeHtml(s.subject_name)}</strong>
                    ${s.subject_description ? `<div class="small text-muted">${escapeHtml(s.subject_description.substring(0, 50))}${s.subject_description.length > 50 ? '...' : ''}</div>` : ''}
                </td>
                <td>
                    <i class="fas fa-chalkboard me-1 text-muted"></i>
                    ${escapeHtml(s.class_name || 'N/A')}
                </td>
                <td><span class="badge bg-info">${s.credits || 0} cr</span></td>
                <td>
                    <div class="hours-badge">
                        <span class="badge bg-primary">${s.theory_hours || 0}h T</span>
                        <span class="badge bg-success">${s.practical_hours || 0}h P</span>
                    </div>
                </td>
                <td>
                    ${teacherCount > 0 
                        ? `<span class="badge bg-primary"><i class="fas fa-chalkboard-teacher me-1"></i>${teacherCount}</span>`
                        : '<span class="text-muted small">None</span>'}
                </td>
                <td>
                    <span class="badge ${isCore ? 'bg-success' : 'bg-warning'}">
                        <i class="fas ${isCore ? 'fa-check-circle' : 'fa-star'} me-1"></i>
                        ${isCore ? 'Core' : 'Elective'}
                    </span>
                </td>
                <td class="text-center">
                    <button class="btn btn-sm btn-outline-warning me-1" onclick="editSubject(${s.subject_id})" title="Edit">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="deleteSubject(${s.subject_id}, '${escapeHtml(s.subject_name)}')" title="Delete">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    
    tbody.innerHTML = html;
    document.getElementById('recordCount').textContent = `Showing ${filtered.length} of ${subjects.length} subject(s)`;
}


// MODAL

function openAddModal() {
    document.getElementById('subjectModalTitle').innerHTML = '<i class="fas fa-plus-circle me-2"></i>Add New Subject';
    document.getElementById('subjectForm').reset();
    document.getElementById('subject_id').value = '';
    document.getElementById('credits').value = 3;
    document.getElementById('theory_hours').value = 30;
    document.getElementById('practical_hours').value = 30;
    document.getElementById('is_core').value = '1';
    document.getElementById('subjectMessage').classList.add('d-none');
    
    // Pre-select class if filter is active
    const filterClass = document.getElementById('filterClass').value;
    if (filterClass) {
        document.getElementById('class_id').value = filterClass;
    }
}

function editSubject(id) {
    const s = subjects.find(x => x.subject_id === id);
    if (!s) return;
    
    document.getElementById('subjectModalTitle').innerHTML = '<i class="fas fa-edit me-2"></i>Edit Subject';
    document.getElementById('subject_id').value = s.subject_id;
    document.getElementById('subject_code').value = s.subject_code || '';
    document.getElementById('subject_name').value = s.subject_name || '';
    document.getElementById('class_id').value = s.class_id || '';
    document.getElementById('credits').value = s.credits || 3;
    document.getElementById('theory_hours').value = s.theory_hours || 30;
    document.getElementById('practical_hours').value = s.practical_hours || 30;
    document.getElementById('is_core').value = String(s.is_core) === '1' ? '1' : '0';
    document.getElementById('subject_description').value = s.subject_description || '';
    document.getElementById('subjectMessage').classList.add('d-none');
    
    new bootstrap.Modal(document.getElementById('subjectModal')).show();
}


// SAVE SUBJECT

async function saveSubject() {
    const msg = document.getElementById('subjectMessage');
    msg.classList.add('d-none');
    
    const data = {
        subject_id: document.getElementById('subject_id').value,
        subject_code: document.getElementById('subject_code').value.trim(),
        subject_name: document.getElementById('subject_name').value.trim(),
        class_id: document.getElementById('class_id').value,
        credits: document.getElementById('credits').value,
        theory_hours: document.getElementById('theory_hours').value,
        practical_hours: document.getElementById('practical_hours').value,
        is_core: document.getElementById('is_core').value,
        subject_description: document.getElementById('subject_description').value.trim(),
    };
    
    if (!data.subject_code || !data.subject_name || !data.class_id) {
        msg.className = 'alert alert-danger';
        msg.textContent = 'Code, name, and class are required';
        msg.classList.remove('d-none');
        return;
    }
    
    const isEdit = !!data.subject_id;
    const method = isEdit ? 'PUT' : 'POST';
    
    if (!isEdit) delete data.subject_id;
    
    try {
        const res = await fetch('../api/apis.php?action=subjects', {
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
            msg.textContent = isEdit ? 'Subject updated!' : 'Subject created!';
            msg.classList.remove('d-none');
            
            setTimeout(() => {
                bootstrap.Modal.getInstance(document.getElementById('subjectModal')).hide();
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


// DELETE SUBJECT

async function deleteSubject(id, name) {
    if (!confirm(`Delete subject "${name}"?`)) return;
    
    try {
        const res = await fetch(`../api/apis.php?action=subjects&id=${id}`, {
            method: 'DELETE',
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const result = await res.json();
        
        if (result.success) {
            showToast('Subject deleted', 'success');
            refreshData();
        } else {
            showToast(result.message || 'Delete failed', 'error');
        }
    } catch (e) {
        showToast('Network error', 'error');
    }
}


// HELPERS

function resetFilters() {
    document.getElementById('searchSubjects').value = '';
    document.getElementById('filterClass').value = '';
    document.getElementById('filterType').value = '';
    renderSubjects();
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