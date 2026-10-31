<?php
// public/approvals.php - PENDING APPROVALS MANAGEMENT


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
                <i class="fas fa-clipboard-check text-primary me-2"></i>Approvals
            </h2>
            <p class="text-muted mb-0">Review and approve pending user registrations and enrollments.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-success" onclick="approveAll()">
                <i class="fas fa-check-double me-2"></i>Approve All
            </button>
            <button class="btn btn-outline-primary" onclick="refreshData()">
                <i class="fas fa-sync-alt"></i>
            </button>
        </div>
    </div>
    
    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card" data-tab="instructor" onclick="switchTab('instructor')" style="cursor:pointer;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Instructor Applications</div>
                        <div class="stat-value text-success" id="countInstructors">0</div>
                        <div class="stat-change up mt-1">
                            <i class="fas fa-chalkboard-teacher"></i> Pending review
                        </div>
                    </div>
                    <div class="stat-icon green"><i class="fas fa-chalkboard-teacher"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card" data-tab="parent" onclick="switchTab('parent')" style="cursor:pointer;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Parent Applications</div>
                        <div class="stat-value text-warning" id="countParents">0</div>
                        <div class="stat-change up mt-1">
                            <i class="fas fa-user-friends"></i> Pending review
                        </div>
                    </div>
                    <div class="stat-icon orange"><i class="fas fa-user-friends"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card" data-tab="student" onclick="switchTab('student')" style="cursor:pointer;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Student Enrollments</div>
                        <div class="stat-value text-primary" id="countStudents">0</div>
                        <div class="stat-change up mt-1">
                            <i class="fas fa-user-graduate"></i> Pending enrollment
                        </div>
                    </div>
                    <div class="stat-icon blue"><i class="fas fa-user-graduate"></i></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Tabs -->
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <ul class="nav nav-tabs card-header-tabs" id="approvalTabs">
                    <li class="nav-item">
                        <button class="nav-link active" onclick="switchTab('instructor')" data-tab="instructor">
                            <i class="fas fa-chalkboard-teacher me-1"></i>Instructors
                            <span class="badge bg-success ms-1" id="instructorTabBadge">0</span>
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" onclick="switchTab('parent')" data-tab="parent">
                            <i class="fas fa-user-friends me-1"></i>Parents
                            <span class="badge bg-warning ms-1" id="parentTabBadge">0</span>
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" onclick="switchTab('student')" data-tab="student">
                            <i class="fas fa-user-graduate me-1"></i>Students
                            <span class="badge bg-primary ms-1" id="studentTabBadge">0</span>
                        </button>
                    </li>
                </ul>
                <div class="input-group input-group-sm" style="width: 250px;">
                    <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                    <input type="text" class="form-control" id="searchApprovals" placeholder="Search...">
                </div>
            </div>
        </div>
        
        <div class="card-body p-0">
            <div id="approvalsContent">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary"></div>
                    <p class="text-muted mt-2">Loading approvals...</p>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- APPROVE CONFIRMATION MODAL -->

<div class="modal fade" id="approveModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-check-circle me-2"></i>Approve User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Approve <strong id="approveName"></strong>?</p>
                <input type="hidden" id="approve_user_id">
                
                <div class="mb-3" id="enrollField" style="display:none;">
                    <label class="form-label fw-semibold">Assign to Class (optional)</label>
                    <select class="form-select" id="approve_class_id">
                        <option value="">No class assignment</option>
                    </select>
                </div>
                
                <div class="alert alert-info small mb-0">
                    <i class="fas fa-info-circle me-1"></i>
                    The user will be notified and gain access to the system.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" onclick="confirmApprove()">
                    <i class="fas fa-check me-2"></i>Approve
                </button>
            </div>
        </div>
    </div>
</div>


<!-- REJECT MODAL -->

<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-times-circle me-2"></i>Reject User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Reject <strong id="rejectName"></strong>?</p>
                <input type="hidden" id="reject_user_id">
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Reason for Rejection *</label>
                    <textarea class="form-control" id="rejectReason" rows="3" placeholder="Explain why this application is being rejected..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" onclick="confirmReject()">
                    <i class="fas fa-times me-2"></i>Reject
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.approval-card {
    background: white;
    border: 1px solid var(--border-color);
    border-radius: var(--radius-lg);
    padding: 1.25rem;
    margin-bottom: 1rem;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
}

.approval-card:hover {
    border-color: var(--primary);
    box-shadow: var(--shadow-md);
}

.approval-avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1.5rem;
    color: white;
    flex-shrink: 0;
}

.approval-avatar.instructor { background: linear-gradient(135deg, #22C55E, #16A34A); }
.approval-avatar.parent { background: linear-gradient(135deg, #F59E0B, #D97706); }
.approval-avatar.student { background: linear-gradient(135deg, #6C63FF, #7C3AED); }

.approval-info {
    flex: 1;
    min-width: 200px;
}

.approval-name {
    font-weight: 700;
    font-size: 1.05rem;
    color: var(--gray-800);
    margin-bottom: 0.25rem;
}

.approval-detail {
    font-size: 0.85rem;
    color: var(--gray-500);
    margin-bottom: 0.15rem;
}

.approval-meta {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
    margin-top: 0.5rem;
}

.approval-meta .badge {
    font-size: 0.7rem;
}

.approval-actions {
    display: flex;
    gap: 0.5rem;
    flex-shrink: 0;
}

.empty-state {
    padding: 4rem 2rem;
    text-align: center;
}

.empty-state i {
    font-size: 4rem;
    color: var(--gray-300);
    margin-bottom: 1rem;
}

.empty-state h5 {
    color: var(--gray-600);
    font-weight: 600;
}

.empty-state p {
    color: var(--gray-500);
    font-size: 0.9rem;
}

@media (max-width: 576px) {
    .approval-actions {
        width: 100%;
        justify-content: stretch;
    }
    .approval-actions .btn {
        flex: 1;
    }
}
</style>

<script>

// STATE

const token = localStorage.getItem('token');
let approvals = { instructors: [], parents: [], students: [] };
let currentTab = 'instructor';
let classes = [];


// INIT

document.addEventListener('DOMContentLoaded', async () => {
    if (!token) {
        window.location.href = 'login.php';
        return;
    }
    
    await loadClasses();
    await loadApprovals();
    renderApprovals();
    
    document.getElementById('searchApprovals').addEventListener('input', debounce(renderApprovals, 300));
});

function debounce(fn, delay) {
    let t;
    return (...args) => { clearTimeout(t); t = setTimeout(() => fn(...args), delay); };
}


// LOAD CLASSES (for enrollment)

async function loadClasses() {
    try {
        const res = await fetch('../api/apis.php?action=classes', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();
        if (data.success) {
            classes = data.data || [];
            const select = document.getElementById('approve_class_id');
            select.innerHTML = '<option value="">No class assignment</option>' +
                classes.map(c => `<option value="${c.class_id}">${escapeHtml(c.class_name)}</option>`).join('');
        }
    } catch (e) { console.error(e); }
}


// LOAD APPROVALS

async function loadApprovals() {
    try {
        const res = await fetch('../api/apis.php?action=approvals&type=all', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();
        
        if (data.success) {
            approvals.instructors = data.data.instructors || [];
            approvals.parents = data.data.parents || [];
            approvals.students = data.data.students || [];
            
            updateCounts();
        }
    } catch (e) { console.error(e); }
}

function updateCounts() {
    document.getElementById('countInstructors').textContent = approvals.instructors.length;
    document.getElementById('countParents').textContent = approvals.parents.length;
    document.getElementById('countStudents').textContent = approvals.students.length;
    
    document.getElementById('instructorTabBadge').textContent = approvals.instructors.length;
    document.getElementById('parentTabBadge').textContent = approvals.parents.length;
    document.getElementById('studentTabBadge').textContent = approvals.students.length;
    
    // Hide tab badges if zero
    ['Instructors', 'Parents', 'Students'].forEach((name, i) => {
        const el = document.getElementById(name === 'Instructors' ? 'instructorTabBadge' : 
                                             name === 'Parents' ? 'parentTabBadge' : 'studentTabBadge');
        const count = name === 'Instructors' ? approvals.instructors.length : 
                     name === 'Parents' ? approvals.parents.length : 
                     approvals.students.length;
        el.style.display = count > 0 ? 'inline-block' : 'none';
    });
}


// SWITCH TAB

function switchTab(tab) {
    currentTab = tab;
    document.querySelectorAll('[data-tab]').forEach(el => {
        el.classList.toggle('active', el.dataset.tab === tab);
    });
    renderApprovals();
}


// RENDER APPROVALS

function renderApprovals() {
    const search = (document.getElementById('searchApprovals').value || '').toLowerCase();
    const content = document.getElementById('approvalsContent');
    
    let items = [];
    if (currentTab === 'instructor') items = approvals.instructors;
    else if (currentTab === 'parent') items = approvals.parents;
    else items = approvals.students;
    
    if (search) {
        items = items.filter(u => 
            (u.full_name || '').toLowerCase().includes(search) ||
            (u.email || '').toLowerCase().includes(search) ||
            (u.username || '').toLowerCase().includes(search)
        );
    }
    
    if (items.length === 0) {
        content.innerHTML = `
            <div class="empty-state">
                <i class="fas fa-check-circle text-success"></i>
                <h5>All caught up!</h5>
                <p>No pending ${currentTab} approvals at the moment.</p>
            </div>
        `;
        return;
    }
    
    let html = '<div class="p-3">';
    items.forEach(u => {
        html += renderApprovalCard(u, currentTab);
    });
    html += '</div>';
    
    content.innerHTML = html;
}


// RENDER APPROVAL CARD

function renderApprovalCard(u, type) {
    const initial = (u.full_name || 'U').charAt(0).toUpperCase();
    const submittedDate = u.created_at ? new Date(u.created_at).toLocaleDateString() : 'Unknown';
    const timeAgo = u.created_at ? getTimeAgo(u.created_at) : '';
    
    let metaBadges = '';
    
    if (type === 'instructor') {
        if (u.employee_number) metaBadges += `<span class="badge bg-secondary"><i class="fas fa-id-badge me-1"></i>${escapeHtml(u.employee_number)}</span>`;
        if (u.specialization) metaBadges += `<span class="badge bg-primary"><i class="fas fa-star me-1"></i>${escapeHtml(u.specialization)}</span>`;
        if (u.department_name) metaBadges += `<span class="badge bg-info"><i class="fas fa-building me-1"></i>${escapeHtml(u.department_name)}</span>`;
    } else if (type === 'parent') {
        metaBadges += `<span class="badge bg-warning"><i class="fas fa-user-friends me-1"></i>Parent Account</span>`;
        if (u.is_linked) {
            metaBadges += `<span class="badge bg-success"><i class="fas fa-link me-1"></i>Child linked</span>`;
        } else {
            metaBadges += `<span class="badge bg-danger"><i class="fas fa-unlink me-1"></i>Child not linked</span>`;
        }
    } else if (type === 'student') {
        if (u.reg_number) metaBadges += `<span class="badge bg-secondary"><i class="fas fa-hashtag me-1"></i>${escapeHtml(u.reg_number)}</span>`;
        if (u.course_name) metaBadges += `<span class="badge bg-primary"><i class="fas fa-graduation-cap me-1"></i>${escapeHtml(u.course_name)}</span>`;
        if (u.class_name) metaBadges += `<span class="badge bg-info"><i class="fas fa-chalkboard me-1"></i>${escapeHtml(u.class_name)}</span>`;
    }
    
    return `
        <div class="approval-card">
            <div class="approval-avatar ${type}">${initial}</div>
            <div class="approval-info">
                <div class="approval-name">${escapeHtml(u.full_name || 'Unknown')}</div>
                <div class="approval-detail">
                    <i class="fas fa-envelope me-1"></i>${escapeHtml(u.email || '')}
                </div>
                ${u.username ? `<div class="approval-detail"><i class="fas fa-user me-1"></i>@${escapeHtml(u.username)}</div>` : ''}
                ${u.phone_number ? `<div class="approval-detail"><i class="fas fa-phone me-1"></i>${escapeHtml(u.phone_number)}</div>` : ''}
                ${type === 'parent' && u.is_linked ? `<div class="approval-detail"><i class="fas fa-child me-1"></i>${escapeHtml(u.child_name || 'Unknown child')} (${escapeHtml(u.reg_number || 'No registration number')}) — ${escapeHtml(u.relationship || 'Guardian')}</div>` : ''}
                ${type === 'parent' && !u.is_linked ? `<div class="approval-detail text-danger"><i class="fas fa-exclamation-triangle me-1"></i>Approval is blocked until this parent is linked to a child.</div>` : ''}
                <div class="approval-meta">
                    ${metaBadges}
                </div>
                <div class="approval-detail mt-2 small text-muted">
                    <i class="far fa-clock me-1"></i>Applied ${timeAgo} (${submittedDate})
                </div>
            </div>
            <div class="approval-actions">
                <button class="btn btn-success" onclick="openApproveModal(${u.user_id}, '${escapeHtml(u.full_name || '')}', '${type}', ${u.student_id || 0})">
                    <i class="fas fa-check me-1"></i>Approve
                </button>
                <button class="btn btn-outline-danger" onclick="openRejectModal(${u.user_id}, '${escapeHtml(u.full_name || '')}')">
                    <i class="fas fa-times me-1"></i>Reject
                </button>
            </div>
        </div>
    `;
}


// APPROVE

function openApproveModal(userId, name, type, studentId) {
    document.getElementById('approve_user_id').value = userId;
    document.getElementById('approveName').textContent = name;
    
    // Show enrollment field only for students
    if (type === 'student' && studentId > 0) {
        document.getElementById('enrollField').style.display = 'block';
        document.getElementById('enrollField').dataset.studentId = studentId;
    } else {
        document.getElementById('enrollField').style.display = 'none';
    }
    
    new bootstrap.Modal(document.getElementById('approveModal')).show();
}

async function confirmApprove() {
    const userId = parseInt(document.getElementById('approve_user_id').value);
    const classId = parseInt(document.getElementById('approve_class_id').value) || 0;
    const studentId = parseInt(document.getElementById('enrollField').dataset.studentId) || 0;
    const isStudent = document.getElementById('enrollField').style.display !== 'none';
    
    try {
        if (isStudent && studentId > 0) {
            // Use enrollment endpoint for students
            const res = await fetch('../api/apis.php?action=approve-enrollment', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': 'Bearer ' + token
                },
                body: JSON.stringify({ student_id: studentId, class_id: classId })
            });
            const result = await res.json();
            
            if (result.success) {
                showToast('Student enrolled successfully', 'success');
                bootstrap.Modal.getInstance(document.getElementById('approveModal')).hide();
                refreshData();
            } else {
                showToast(result.message || 'Failed', 'error');
            }
        } else {
            // Use standard approval for instructors/parents
            const res = await fetch('../api/apis.php?action=approve-user', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': 'Bearer ' + token
                },
                body: JSON.stringify({ user_id: userId })
            });
            const result = await res.json();
            
            if (result.success) {
                showToast('User approved successfully', 'success');
                bootstrap.Modal.getInstance(document.getElementById('approveModal')).hide();
                refreshData();
            } else {
                showToast(result.message || 'Failed', 'error');
            }
        }
    } catch (e) {
        showToast('Network error', 'error');
    }
}


// REJECT

function openRejectModal(userId, name) {
    document.getElementById('reject_user_id').value = userId;
    document.getElementById('rejectName').textContent = name;
    document.getElementById('rejectReason').value = '';
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}

async function confirmReject() {
    const userId = parseInt(document.getElementById('reject_user_id').value);
    const reason = document.getElementById('rejectReason').value.trim();
    
    if (!reason) {
        showToast('Please provide a reason', 'warning');
        return;
    }
    
    try {
        const res = await fetch('../api/apis.php?action=reject-user', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': 'Bearer ' + token
            },
            body: JSON.stringify({ user_id: userId, reason })
        });
        const result = await res.json();
        
        if (result.success) {
            showToast('User rejected', 'success');
            bootstrap.Modal.getInstance(document.getElementById('rejectModal')).hide();
            refreshData();
        } else {
            showToast(result.message || 'Failed', 'error');
        }
    } catch (e) {
        showToast('Network error', 'error');
    }
}


// APPROVE ALL

async function approveAll() {
    const items = currentTab === 'instructor' ? approvals.instructors :
                  currentTab === 'parent' ? approvals.parents : approvals.students;
    
    if (items.length === 0) {
        showToast('No pending items to approve', 'info');
        return;
    }
    
    if (!confirm(`Approve ALL ${items.length} pending ${currentTab}(s)?`)) return;
    
    let success = 0;
    let failed = 0;
    
    for (const u of items) {
        try {
            let url, body;
            if (currentTab === 'student' && u.student_id) {
                url = '../api/apis.php?action=approve-enrollment';
                body = { student_id: u.student_id, class_id: 0 };
            } else {
                url = '../api/apis.php?action=approve-user';
                body = { user_id: u.user_id };
            }
            
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': 'Bearer ' + token
                },
                body: JSON.stringify(body)
            });
            const result = await res.json();
            
            if (result.success) success++;
            else failed++;
        } catch (e) {
            failed++;
        }
    }
    
    if (failed === 0) {
        showToast(`✅ Approved ${success} user(s)`, 'success');
    } else {
        showToast(`Approved ${success}, failed ${failed}`, 'warning');
    }
    
    refreshData();
}


// REFRESH

async function refreshData() {
    document.getElementById('approvalsContent').innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border text-primary"></div>
            <p class="text-muted mt-2">Refreshing...</p>
        </div>
    `;
    
    await loadApprovals();
    renderApprovals();
}


// HELPERS

function getTimeAgo(dateStr) {
    if (!dateStr) return '';
    const date = new Date(dateStr);
    const now = new Date();
    const diff = Math.floor((now - date) / 1000);
    
    if (diff < 60) return 'just now';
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
        animation: slideDown 0.3s ease;
    `;
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}
</script>

<?php include 'includes/footer.php'; ?>