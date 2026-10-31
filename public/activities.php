<?php
// public/activities.php - ACTIVITIES MANAGEMENT


session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Admin and Instructor can access
if (!in_array($_SESSION['role'], ['admin', 'instructor'])) {
    header('Location: dashboard.php');
    exit();
}

$userName = $_SESSION['full_name'] ?? 'User';
$userRole = $_SESSION['role'] ?? '';
$canManage = ($userRole === 'admin');
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container-fluid py-4 fade-in">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="fas fa-calendar-star text-primary me-2"></i>Activities
            </h2>
            <p class="text-muted mb-0">Manage academic and extracurricular activities.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#activityModal" onclick="openAddModal()">
                <i class="fas fa-plus-circle me-2"></i>Add Activity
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
                        <div class="stat-label">Total Activities</div>
                        <div class="stat-value" id="statTotal">0</div>
                        <div class="stat-change up mt-1"><i class="fas fa-calendar-check"></i> All time</div>
                    </div>
                    <div class="stat-icon blue"><i class="fas fa-calendar-star"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Upcoming</div>
                        <div class="stat-value" id="statUpcoming">0</div>
                        <div class="stat-change up mt-1"><i class="fas fa-clock"></i> Scheduled</div>
                    </div>
                    <div class="stat-icon green"><i class="fas fa-clock"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">This Month</div>
                        <div class="stat-value" id="statThisMonth">0</div>
                        <div class="stat-change up mt-1"><i class="fas fa-calendar-day"></i> Recent</div>
                    </div>
                    <div class="stat-icon orange"><i class="fas fa-calendar-day"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Participants</div>
                        <div class="stat-value" id="statParticipants">0</div>
                        <div class="stat-change up mt-1"><i class="fas fa-users"></i> Total</div>
                    </div>
                    <div class="stat-icon purple"><i class="fas fa-users"></i></div>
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
                        <input type="text" class="form-control" id="searchActivities" placeholder="Search activities...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="filterType" onchange="renderActivities()">
                        <option value="">All Types</option>
                        <option value="academic">Academic</option>
                        <option value="extracurricular">Extracurricular</option>
                        <option value="sports">Sports</option>
                        <option value="arts">Arts</option>
                        <option value="workshop">Workshop</option>
                        <option value="industrial_visit">Industrial Visit</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="filterTime" onchange="renderActivities()">
                        <option value="">All Time</option>
                        <option value="upcoming">Upcoming</option>
                        <option value="ongoing">Ongoing</option>
                        <option value="past">Past</option>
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
    
    <!-- Activities Grid -->
    <div class="row g-4" id="activitiesGrid">
        <div class="col-12 text-center py-5">
            <div class="spinner-border text-primary"></div>
            <p class="text-muted mt-2">Loading activities...</p>
        </div>
    </div>
</div>


<!-- ACTIVITY MODAL -->

<div class="modal fade" id="activityModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="activityModalTitle">
                    <i class="fas fa-plus-circle me-2"></i>Add New Activity
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="activityMessage" class="alert d-none"></div>
                <form id="activityForm">
                    <input type="hidden" id="activity_id">
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Activity Title *</label>
                        <input type="text" class="form-control" id="title" placeholder="e.g., Annual Science Fair" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Type *</label>
                            <select class="form-select" id="activity_type" required>
                                <option value="academic">Academic</option>
                                <option value="extracurricular">Extracurricular</option>
                                <option value="sports">Sports</option>
                                <option value="arts">Arts</option>
                                <option value="workshop">Workshop</option>
                                <option value="industrial_visit">Industrial Visit</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Class (optional)</label>
                            <select class="form-select" id="class_id">
                                <option value="">All Classes / School-wide</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Start Date</label>
                            <input type="date" class="form-control" id="start_date">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">End Date</label>
                            <input type="date" class="form-control" id="end_date">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Start Time</label>
                            <input type="time" class="form-control" id="start_time">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">End Time</label>
                            <input type="time" class="form-control" id="end_time">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Location</label>
                            <input type="text" class="form-control" id="location" placeholder="e.g., Main Hall">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Max Participants</label>
                            <input type="number" class="form-control" id="max_participants" placeholder="Leave empty for unlimited" min="1">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea class="form-control" id="description" rows="3" placeholder="Brief description of the activity"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveActivity()">
                    <i class="fas fa-save me-2"></i>Save Activity
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.activity-card {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: var(--radius-lg);
    overflow: hidden;
    transition: var(--transition);
    height: 100%;
    display: flex;
    flex-direction: column;
}

.activity-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
}

.activity-card-header {
    padding: 1.25rem;
    position: relative;
    color: white;
    min-height: 110px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.activity-type-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.35rem 0.75rem;
    background: rgba(255, 255, 255, 0.2);
    border-radius: var(--radius-full);
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    backdrop-filter: blur(10px);
    width: fit-content;
}

.activity-card-title {
    font-size: 1.1rem;
    font-weight: 700;
    margin-top: 0.75rem;
    line-height: 1.3;
}

.activity-card-body {
    padding: 1rem 1.25rem;
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.activity-meta {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.85rem;
    color: var(--gray-600);
}

.activity-meta i {
    width: 16px;
    color: var(--primary);
    text-align: center;
}

.activity-desc {
    font-size: 0.85rem;
    color: var(--gray-500);
    padding: 0.5rem 0;
    border-top: 1px solid var(--border-color);
    margin-top: auto;
}

.activity-card-footer {
    padding: 0.75rem 1.25rem;
    background: var(--gray-50);
    border-top: 1px solid var(--border-color);
    display: flex;
    gap: 0.5rem;
}

.status-badge {
    position: absolute;
    top: 1rem;
    right: 1rem;
    padding: 0.3rem 0.65rem;
    border-radius: var(--radius-full);
    font-size: 0.7rem;
    font-weight: 700;
    backdrop-filter: blur(10px);
    background: rgba(255, 255, 255, 0.25);
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.3);
}
</style>

<script>

// STATE

const token = localStorage.getItem('token');
const canManage = <?php echo $canManage ? 'true' : 'false'; ?>;
let activities = [];
let classes = [];

// Colors for activity types
const typeColors = {
    academic: 'linear-gradient(135deg, #6C63FF, #7C3AED)',
    extracurricular: 'linear-gradient(135deg, #22C55E, #16A34A)',
    sports: 'linear-gradient(135deg, #F59E0B, #D97706)',
    arts: 'linear-gradient(135deg, #EC4899, #DB2777)',
    workshop: 'linear-gradient(135deg, #06B6D4, #0891B2)',
    industrial_visit: 'linear-gradient(135deg, #F97316, #EA580C)',
    other: 'linear-gradient(135deg, #64748B, #475569)'
};

const typeIcons = {
    academic: 'fa-book',
    extracurricular: 'fa-users',
    sports: 'fa-futbol',
    arts: 'fa-palette',
    workshop: 'fa-tools',
    industrial_visit: 'fa-industry',
    other: 'fa-star'
};

const typeLabels = {
    academic: 'Academic',
    extracurricular: 'Extracurricular',
    sports: 'Sports',
    arts: 'Arts',
    workshop: 'Workshop',
    industrial_visit: 'Industrial Visit',
    other: 'Other'
};


// INIT

document.addEventListener('DOMContentLoaded', async () => {
    if (!token) {
        window.location.href = 'login.php';
        return;
    }
    
    await loadClasses();
    await loadActivities();
    
    document.getElementById('searchActivities').addEventListener('input', debounce(renderActivities, 300));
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
            const select = document.getElementById('class_id');
            select.innerHTML = '<option value="">All Classes / School-wide</option>' +
                classes.map(c => `<option value="${c.class_id}">${escapeHtml(c.class_name)}</option>`).join('');
        }
    } catch (e) { console.error(e); }
}


// LOAD ACTIVITIES

async function loadActivities() {
    try {
        const res = await fetch('../api/apis.php?action=activities', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();
        
        if (data.success) {
            activities = data.data || [];
            computeStats();
        }
    } catch (e) { console.error(e); }
}


// STATS

function computeStats() {
    const now = new Date();
    const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
    
    let upcoming = 0, thisMonth = 0, participants = 0;
    
    activities.forEach(a => {
        if (a.start_date) {
            const startDate = new Date(a.start_date);
            if (startDate >= today) upcoming++;
            if (startDate.getMonth() === now.getMonth() && startDate.getFullYear() === now.getFullYear()) {
                thisMonth++;
            }
        }
        participants += parseInt(a.participant_count) || 0;
    });
    
    document.getElementById('statTotal').textContent = activities.length;
    document.getElementById('statUpcoming').textContent = upcoming;
    document.getElementById('statThisMonth').textContent = thisMonth;
    document.getElementById('statParticipants').textContent = participants;
}


// REFRESH

async function refreshData() {
    document.getElementById('activitiesGrid').innerHTML = 
        '<div class="col-12 text-center py-5"><div class="spinner-border text-primary"></div></div>';
    
    await loadActivities();
    renderActivities();
    showToast('Data refreshed', 'success');
}


// RENDER ACTIVITIES

function renderActivities() {
    const search = (document.getElementById('searchActivities').value || '').toLowerCase();
    const typeFilter = document.getElementById('filterType').value;
    const timeFilter = document.getElementById('filterTime').value;
    const now = new Date();
    const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
    
    let filtered = [...activities];
    
    if (search) {
        filtered = filtered.filter(a => 
            (a.title || '').toLowerCase().includes(search) ||
            (a.description || '').toLowerCase().includes(search)
        );
    }
    if (typeFilter) {
        filtered = filtered.filter(a => a.activity_type === typeFilter);
    }
    if (timeFilter) {
        filtered = filtered.filter(a => {
            if (!a.start_date) return timeFilter === 'past';
            const start = new Date(a.start_date);
            const end = a.end_date ? new Date(a.end_date) : start;
            
            if (timeFilter === 'upcoming') return start > today;
            if (timeFilter === 'ongoing') return start <= today && end >= today;
            if (timeFilter === 'past') return end < today;
            return true;
        });
    }
    
    // Sort: upcoming first, then past
    filtered.sort((a, b) => {
        const aDate = a.start_date ? new Date(a.start_date) : new Date(0);
        const bDate = b.start_date ? new Date(b.start_date) : new Date(0);
        return bDate - aDate;
    });
    
    const grid = document.getElementById('activitiesGrid');
    
    if (filtered.length === 0) {
        grid.innerHTML = `
            <div class="col-12 text-center py-5">
                <i class="fas fa-calendar-times fa-4x text-muted mb-3" style="opacity:0.3"></i>
                <h5 class="text-muted">No activities found</h5>
                <p class="text-muted small">${activities.length === 0 ? 'Create your first activity' : 'Try adjusting your filters'}</p>
                <button class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#activityModal" onclick="openAddModal()">
                    <i class="fas fa-plus me-2"></i>Add Activity
                </button>
            </div>
        `;
        return;
    }
    
    let html = '';
    filtered.forEach(a => {
        const start = a.start_date ? new Date(a.start_date) : null;
        const end = a.end_date ? new Date(a.end_date) : start;
        const isUpcoming = start && start > today;
        const isOngoing = start && end && start <= today && end >= today;
        
        let statusLabel = 'Past';
        let statusIcon = 'fa-check';
        if (isUpcoming) { statusLabel = 'Upcoming'; statusIcon = 'fa-clock'; }
        else if (isOngoing) { statusLabel = 'Ongoing'; statusIcon = 'fa-play-circle'; }
        
        const type = a.activity_type || 'other';
        const bgGradient = typeColors[type] || typeColors.other;
        const icon = typeIcons[type] || 'fa-star';
        const typeLabel = typeLabels[type] || 'Other';
        const participants = parseInt(a.participant_count) || 0;
        
        let dateRange = 'No date set';
        if (a.start_date) {
            dateRange = formatDate(a.start_date);
            if (a.end_date && a.end_date !== a.start_date) {
                dateRange += ' - ' + formatDate(a.end_date);
            }
        }
        
        let timeRange = '';
        if (a.start_time) {
            timeRange = formatTime(a.start_time);
            if (a.end_time) timeRange += ' - ' + formatTime(a.end_time);
        }
        
        html += `
            <div class="col-xl-4 col-lg-6">
                <div class="activity-card">
                    <div class="activity-card-header" style="background: ${bgGradient};">
                        <span class="status-badge">
                            <i class="fas ${statusIcon} me-1"></i>${statusLabel}
                        </span>
                        <span class="activity-type-badge">
                            <i class="fas ${icon}"></i> ${typeLabel}
                        </span>
                        <div class="activity-card-title">${escapeHtml(a.title)}</div>
                    </div>
                    
                    <div class="activity-card-body">
                        <div class="activity-meta">
                            <i class="fas fa-calendar"></i>
                            <span>${dateRange}</span>
                        </div>
                        ${timeRange ? `
                        <div class="activity-meta">
                            <i class="fas fa-clock"></i>
                            <span>${timeRange}</span>
                        </div>` : ''}
                        ${a.location ? `
                        <div class="activity-meta">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>${escapeHtml(a.location)}</span>
                        </div>` : ''}
                        ${a.class_name ? `
                        <div class="activity-meta">
                            <i class="fas fa-chalkboard"></i>
                            <span>${escapeHtml(a.class_name)}</span>
                        </div>` : ''}
                        <div class="activity-meta">
                            <i class="fas fa-users"></i>
                            <span>${participants} participant(s)${a.max_participants ? ' / ' + a.max_participants : ''}</span>
                        </div>
                        ${a.description ? `
                        <div class="activity-desc">
                            ${escapeHtml(a.description.substring(0, 80))}${a.description.length > 80 ? '...' : ''}
                        </div>` : ''}
                    </div>
                    
                    <div class="activity-card-footer">
                        <button class="btn btn-sm btn-outline-primary flex-grow-1" onclick="viewActivity(${a.activity_id})">
                            <i class="fas fa-eye me-1"></i>Details
                        </button>
                        ${canManage ? `
                        <button class="btn btn-sm btn-outline-warning" onclick="editActivity(${a.activity_id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deleteActivity(${a.activity_id}, '${escapeHtml(a.title)}')">
                            <i class="fas fa-trash"></i>
                        </button>` : ''}
                    </div>
                </div>
            </div>
        `;
    });
    
    grid.innerHTML = html;
}


// MODAL

function openAddModal() {
    document.getElementById('activityModalTitle').innerHTML = '<i class="fas fa-plus-circle me-2"></i>Add New Activity';
    document.getElementById('activityForm').reset();
    document.getElementById('activity_id').value = '';
    document.getElementById('activityMessage').classList.add('d-none');
}

function editActivity(id) {
    const a = activities.find(x => x.activity_id === id);
    if (!a) return;
    
    document.getElementById('activityModalTitle').innerHTML = '<i class="fas fa-edit me-2"></i>Edit Activity';
    document.getElementById('activity_id').value = a.activity_id;
    document.getElementById('title').value = a.title || '';
    document.getElementById('activity_type').value = a.activity_type || 'academic';
    document.getElementById('class_id').value = a.class_id || '';
    document.getElementById('start_date').value = a.start_date || '';
    document.getElementById('end_date').value = a.end_date || '';
    document.getElementById('start_time').value = a.start_time || '';
    document.getElementById('end_time').value = a.end_time || '';
    document.getElementById('location').value = a.location || '';
    document.getElementById('max_participants').value = a.max_participants || '';
    document.getElementById('description').value = a.description || '';
    document.getElementById('activityMessage').classList.add('d-none');
    
    new bootstrap.Modal(document.getElementById('activityModal')).show();
}


// SAVE ACTIVITY

async function saveActivity() {
    const msg = document.getElementById('activityMessage');
    msg.classList.add('d-none');
    
    const data = {
        title: document.getElementById('title').value.trim(),
        activity_type: document.getElementById('activity_type').value,
        class_id: document.getElementById('class_id').value,
        start_date: document.getElementById('start_date').value,
        end_date: document.getElementById('end_date').value,
        start_time: document.getElementById('start_time').value,
        end_time: document.getElementById('end_time').value,
        location: document.getElementById('location').value.trim(),
        max_participants: document.getElementById('max_participants').value,
        description: document.getElementById('description').value.trim(),
    };
    
    if (!data.title || !data.activity_type) {
        msg.className = 'alert alert-danger';
        msg.textContent = 'Title and type are required';
        msg.classList.remove('d-none');
        return;
    }
    
    try {
        const res = await fetch('../api/apis.php?action=activities', {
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
            msg.textContent = 'Activity saved successfully!';
            msg.classList.remove('d-none');
            
            setTimeout(() => {
                bootstrap.Modal.getInstance(document.getElementById('activityModal')).hide();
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


// DELETE ACTIVITY

async function deleteActivity(id, title) {
    if (!confirm(`Delete activity "${title}"?`)) return;
    
    try {
        const res = await fetch(`../api/apis.php?action=activities&id=${id}`, {
            method: 'DELETE',
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const result = await res.json();
        
        if (result.success) {
            showToast('Activity deleted', 'success');
            refreshData();
        } else {
            showToast(result.message || 'Delete failed', 'error');
        }
    } catch (e) {
        showToast('Network error', 'error');
    }
}


// VIEW ACTIVITY

function viewActivity(id) {
    const a = activities.find(x => x.activity_id === id);
    if (!a) return;
    
    alert(`Activity Details:\n\nTitle: ${a.title}\nType: ${typeLabels[a.activity_type]}\nDate: ${a.start_date || 'N/A'}\nLocation: ${a.location || 'N/A'}\nParticipants: ${a.participant_count || 0}\n\n${a.description || 'No description'}`);
}


// HELPERS

function formatDate(dateStr) {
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

function resetFilters() {
    document.getElementById('searchActivities').value = '';
    document.getElementById('filterType').value = '';
    document.getElementById('filterTime').value = '';
    renderActivities();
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