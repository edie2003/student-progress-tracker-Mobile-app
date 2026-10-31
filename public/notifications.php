<?php
// public/notifications.php - DYNAMIC NOTIFICATIONS CENTER


session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$userName = $_SESSION['full_name'] ?? 'User';
$userRole = $_SESSION['role'] ?? 'student';
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container-fluid py-4 fade-in">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="fas fa-bell text-primary me-2"></i>Notifications
            </h2>
            <p class="text-muted mb-0">Stay updated with your account and academic activities.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary" id="markAllBtn" onclick="markAllRead()">
                <i class="fas fa-check-double me-2"></i>Mark All Read
            </button>
            <button class="btn btn-outline-secondary" onclick="refreshData()">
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
                        <div class="stat-label">Total</div>
                        <div class="stat-value" id="statTotal">0</div>
                        <div class="stat-change up mt-1"><i class="fas fa-bell"></i> All</div>
                    </div>
                    <div class="stat-icon blue"><i class="fas fa-bell"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Unread</div>
                        <div class="stat-value text-danger" id="statUnread">0</div>
                        <div class="stat-change down mt-1"><i class="fas fa-circle"></i> New</div>
                    </div>
                    <div class="stat-icon pink"><i class="fas fa-envelope"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">This Week</div>
                        <div class="stat-value text-success" id="statWeek">0</div>
                        <div class="stat-change up mt-1"><i class="fas fa-calendar-week"></i> Recent</div>
                    </div>
                    <div class="stat-icon green"><i class="fas fa-calendar-week"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label">Types</div>
                        <div class="stat-value text-purple" id="statTypes">0</div>
                        <div class="stat-change up mt-1"><i class="fas fa-tags"></i> Categories</div>
                    </div>
                    <div class="stat-icon purple"><i class="fas fa-tags"></i></div>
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
                        <input type="text" class="form-control" id="searchNotifications" placeholder="Search notifications...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="filterType" onchange="renderNotifications()">
                        <option value="">All Types</option>
                        <option value="attendance">📅 Attendance</option>
                        <option value="grade">📚 Grade</option>
                        <option value="announcement">📢 Announcement</option>
                        <option value="reminder">⏰ Reminder</option>
                        <option value="system">⚙️ System</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="filterRead" onchange="renderNotifications()">
                        <option value="">All Status</option>
                        <option value="unread">Unread Only</option>
                        <option value="read">Read Only</option>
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

    <!-- Notifications List -->
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-inbox me-2"></i>Your Notifications</h5>
            <span class="badge bg-primary" id="notifCount">0 notifications</span>
        </div>
        <div class="card-body p-0" id="notificationsList">
            <div class="text-center py-5">
                <div class="spinner-border text-primary"></div>
                <p class="text-muted mt-2">Loading notifications...</p>
            </div>
        </div>
    </div>
</div>

<style>
.notification-card {
    display: flex;
    gap: 1rem;
    padding: 1rem 1.25rem;
    border-bottom: 1px solid var(--border-color);
    transition: var(--transition);
    cursor: pointer;
    position: relative;
}

.notification-card:last-child {
    border-bottom: none;
}

.notification-card:hover {
    background: var(--gray-50);
}

.notification-card.unread {
    background: rgba(108, 99, 255, 0.04);
    border-left: 4px solid var(--primary);
}

.notification-card.unread:hover {
    background: rgba(108, 99, 255, 0.08);
}

.notification-icon {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: white;
    font-size: 1.1rem;
}

.notification-icon.attendance { background: linear-gradient(135deg, #F59E0B, #D97706); }
.notification-icon.grade { background: linear-gradient(135deg, #6C63FF, #7C3AED); }
.notification-icon.announcement { background: linear-gradient(135deg, #EC4899, #DB2777); }
.notification-icon.reminder { background: linear-gradient(135deg, #06B6D4, #0891B2); }
.notification-icon.system { background: linear-gradient(135deg, #64748B, #475569); }

.notification-content {
    flex: 1;
    min-width: 0;
}

.notification-title {
    font-weight: 600;
    color: var(--gray-800);
    font-size: 0.95rem;
    margin-bottom: 0.25rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.notification-title .new-badge {
    background: var(--danger);
    color: white;
    font-size: 0.65rem;
    padding: 0.15rem 0.45rem;
    border-radius: var(--radius-full);
    font-weight: 700;
    letter-spacing: 0.5px;
}

.notification-message {
    font-size: 0.88rem;
    color: var(--gray-600);
    line-height: 1.5;
    margin-bottom: 0.5rem;
}

.notification-meta {
    display: flex;
    align-items: center;
    gap: 1rem;
    font-size: 0.75rem;
    color: var(--gray-400);
    flex-wrap: wrap;
}

.notification-meta .meta-item {
    display: flex;
    align-items: center;
    gap: 0.3rem;
}

.notification-type-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    padding: 0.2rem 0.6rem;
    border-radius: var(--radius-full);
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.notification-type-badge.attendance { background: rgba(245, 158, 11, 0.15); color: #D97706; }
.notification-type-badge.grade { background: rgba(108, 99, 255, 0.15); color: #6C63FF; }
.notification-type-badge.announcement { background: rgba(236, 72, 153, 0.15); color: #DB2777; }
.notification-type-badge.reminder { background: rgba(6, 182, 212, 0.15); color: #0891B2; }
.notification-type-badge.system { background: rgba(100, 116, 139, 0.15); color: #475569; }

.notification-actions {
    display: flex;
    flex-direction: column;
    gap: 0.35rem;
    align-items: flex-end;
    flex-shrink: 0;
}

.action-btn {
    background: transparent;
    border: 1px solid var(--border-color);
    border-radius: var(--radius-sm);
    padding: 0.3rem 0.5rem;
    color: var(--gray-500);
    font-size: 0.75rem;
    cursor: pointer;
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    white-space: nowrap;
}

.action-btn:hover {
    background: var(--gray-100);
    color: var(--gray-800);
}

.action-btn.danger:hover {
    background: rgba(239, 68, 68, 0.1);
    border-color: var(--danger);
    color: var(--danger);
}

.action-btn.primary:hover {
    background: rgba(108, 99, 255, 0.1);
    border-color: var(--primary);
    color: var(--primary);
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
    .notification-card {
        flex-wrap: wrap;
    }
    .notification-actions {
        flex-direction: row;
        width: 100%;
        justify-content: flex-end;
        margin-top: 0.5rem;
    }
}
</style>

<script>

// STATE

const token = localStorage.getItem('token');
let notifications = [];
let currentUnreadCount = 0;

// Type config
const typeConfig = {
    attendance: { icon: 'fa-calendar-check', label: 'Attendance' },
    grade: { icon: 'fa-book', label: 'Grade' },
    announcement: { icon: 'fa-bullhorn', label: 'Announcement' },
    reminder: { icon: 'fa-clock', label: 'Reminder' },
    system: { icon: 'fa-cog', label: 'System' }
};


// INIT

document.addEventListener('DOMContentLoaded', async () => {
    if (!token) { window.location.href = 'login.php'; return; }

    await loadNotifications();

    document.getElementById('searchNotifications').addEventListener('input', debounce(renderNotifications, 300));
});

function debounce(fn, delay) {
    let t;
    return (...args) => { clearTimeout(t); t = setTimeout(() => fn(...args), delay); };
}


// LOAD NOTIFICATIONS

async function loadNotifications() {
    try {
        const res = await fetch('../api/apis.php?action=notifications', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();

        if (data.success) {
            notifications = data.data.notifications || [];
            currentUnreadCount = data.data.unread_count || 0;

            // Sync with navbar badge
            const dot = document.querySelector('.badge-dot');
            const mobileBadge = document.querySelector('.mobile-bottom-nav b');
            if (currentUnreadCount > 0) {
                if (dot) dot.style.display = 'block';
                if (mobileBadge) mobileBadge.textContent = currentUnreadCount;
            } else {
                if (dot) dot.style.display = 'none';
                if (mobileBadge) mobileBadge.remove();
            }

            computeStats();
            renderNotifications();
        } else {
            document.getElementById('notificationsList').innerHTML =
                '<div class="text-center py-5 text-danger">Failed to load notifications</div>';
        }
    } catch (e) {
        console.error(e);
        document.getElementById('notificationsList').innerHTML =
            '<div class="text-center py-5 text-danger">Network error</div>';
    }
}


// STATS

function computeStats() {
    const now = new Date();
    const weekAgo = new Date(now.getTime() - 7 * 24 * 60 * 60 * 1000);

    document.getElementById('statTotal').textContent = notifications.length;
    document.getElementById('statUnread').textContent = currentUnreadCount;
    document.getElementById('statWeek').textContent =
        notifications.filter(n => new Date(n.created_at) >= weekAgo).length;
    document.getElementById('statTypes').textContent =
        new Set(notifications.map(n => n.type)).size;
}


// RENDER

function renderNotifications() {
    const search = (document.getElementById('searchNotifications').value || '').toLowerCase();
    const typeFilter = document.getElementById('filterType').value;
    const readFilter = document.getElementById('filterRead').value;

    let filtered = [...notifications];

    if (search) {
        filtered = filtered.filter(n =>
            (n.title || '').toLowerCase().includes(search) ||
            (n.message || '').toLowerCase().includes(search)
        );
    }
    if (typeFilter) filtered = filtered.filter(n => n.type === typeFilter);
    if (readFilter === 'unread') filtered = filtered.filter(n => parseInt(n.is_read) === 0);
    if (readFilter === 'read') filtered = filtered.filter(n => parseInt(n.is_read) === 1);

    const container = document.getElementById('notificationsList');
    document.getElementById('notifCount').textContent = `${filtered.length} notification(s)`;

    if (filtered.length === 0) {
        container.innerHTML = `
            <div class="empty-state">
                <i class="fas ${notifications.length === 0 ? 'fa-bell-slash' : 'fa-filter'}"></i>
                <h5>${notifications.length === 0 ? 'No notifications yet' : 'No matching notifications'}</h5>
                <p>${notifications.length === 0 ? "When you receive notifications, they'll appear here." : 'Try adjusting your filters'}</p>
            </div>
        `;
        return;
    }

    let html = '';
    filtered.forEach(n => {
        const isUnread = parseInt(n.is_read) === 0;
        const cfg = typeConfig[n.type] || typeConfig.system;
        const timeAgo = getTimeAgo(n.created_at);
        const exactDate = new Date(n.created_at).toLocaleString('en-US', {
            month: 'short', day: 'numeric', year: 'numeric',
            hour: '2-digit', minute: '2-digit'
        });

        html += `
            <div class="notification-card ${isUnread ? 'unread' : ''}" data-id="${n.notification_id}">
                <div class="notification-icon ${n.type}">
                    <i class="fas ${cfg.icon}"></i>
                </div>
                <div class="notification-content">
                    <div class="notification-title">
                        ${isUnread ? '<span class="new-badge">NEW</span>' : ''}
                        ${escapeHtml(n.title || '')}
                    </div>
                    <div class="notification-message">${escapeHtml(n.message || '')}</div>
                    <div class="notification-meta">
                        <span class="notification-type-badge ${n.type}">
                            <i class="fas ${cfg.icon}"></i>${cfg.label}
                        </span>
                        <span class="meta-item">
                            <i class="far fa-clock"></i>${timeAgo}
                        </span>
                        <span class="meta-item">
                            <i class="far fa-calendar"></i>${exactDate}
                        </span>
                        ${n.link ? `
                        <a href="${escapeHtml(n.link)}" class="meta-item text-primary text-decoration-none">
                            <i class="fas fa-external-link-alt"></i>Open link
                        </a>` : ''}
                    </div>
                </div>
                <div class="notification-actions">
                    ${isUnread ? `
                    <button class="action-btn primary" onclick="event.stopPropagation(); markRead(${n.notification_id})">
                        <i class="fas fa-check"></i>Mark Read
                    </button>` : `
                    <span class="action-btn" style="cursor:default;color:var(--success);border-color:var(--success);">
                        <i class="fas fa-check-double"></i>Read
                    </span>`}
                    <button class="action-btn danger" onclick="event.stopPropagation(); deleteNotification(${n.notification_id})">
                        <i class="fas fa-trash"></i>Delete
                    </button>
                </div>
            </div>
        `;
    });

    container.innerHTML = html;
}


// MARK READ

async function markRead(id) {
    try {
        const res = await fetch('../api/apis.php?action=notifications', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': 'Bearer ' + token
            },
            body: JSON.stringify({ notification_id: id })
        });
        const data = await res.json();

        if (data.success) {
            const n = notifications.find(x => x.notification_id === id);
            if (n) n.is_read = 1;
            currentUnreadCount = Math.max(0, currentUnreadCount - 1);
            computeStats();
            renderNotifications();
            updateNavbarBadge();
            showToast('Marked as read', 'success');
        }
    } catch (e) {
        showToast('Network error', 'error');
    }
}


// MARK ALL READ

async function markAllRead() {
    if (currentUnreadCount === 0) {
        showToast('No unread notifications', 'info');
        return;
    }

    if (!confirm(`Mark all ${currentUnreadCount} unread notification(s) as read?`)) return;

    try {
        const res = await fetch('../api/apis.php?action=notifications', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': 'Bearer ' + token
            },
            body: JSON.stringify({ mark_all: true })
        });
        const data = await res.json();

        if (data.success) {
            notifications.forEach(n => n.is_read = 1);
            currentUnreadCount = 0;
            computeStats();
            renderNotifications();
            updateNavbarBadge();
            showToast('All marked as read', 'success');
        }
    } catch (e) {
        showToast('Network error', 'error');
    }
}


// DELETE

async function deleteNotification(id) {
    if (!confirm('Delete this notification?')) return;
    try {
        const res = await fetch(`../api/apis.php?action=notifications&id=${id}`, {
            method: 'DELETE',
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();

        if (data.success) {
            const n = notifications.find(x => x.notification_id === id);
            const wasUnread = n && parseInt(n.is_read) === 0;
            notifications = notifications.filter(x => x.notification_id !== id);
            if (wasUnread) currentUnreadCount = Math.max(0, currentUnreadCount - 1);
            computeStats();
            renderNotifications();
            updateNavbarBadge();
            showToast('Notification deleted', 'success');
        } else {
            showToast(data.message || 'Delete failed', 'error');
        }
    } catch (e) {
        showToast('Network error', 'error');
    }
}


// NAVBAR BADGE SYNC

function updateNavbarBadge() {
    const dot = document.querySelector('.badge-dot');
    const mobileBadge = document.querySelector('.mobile-bottom-nav b');

    if (currentUnreadCount > 0) {
        if (dot) dot.style.display = 'block';
        if (mobileBadge) mobileBadge.textContent = currentUnreadCount;
    } else {
        if (dot) dot.style.display = 'none';
        if (mobileBadge) mobileBadge.remove();
    }
}


// REFRESH / RESET

async function refreshData() {
    document.getElementById('notificationsList').innerHTML =
        '<div class="text-center py-5"><div class="spinner-border text-primary"></div></div>';
    await loadNotifications();
    showToast('Refreshed', 'success');
}

function resetFilters() {
    document.getElementById('searchNotifications').value = '';
    document.getElementById('filterType').value = '';
    document.getElementById('filterRead').value = '';
    renderNotifications();
}


// HELPERS

function getTimeAgo(dateStr) {
    if (!dateStr) return '';
    const date = new Date(dateStr);
    const now = new Date();
    const diff = Math.floor((now - date) / 1000);

    if (diff < 60) return 'Just now';
    if (diff < 3600) return Math.floor(diff / 60) + 'm ago';
    if (diff < 86400) return Math.floor(diff / 3600) + 'h ago';
    if (diff < 604800) return Math.floor(diff / 86400) + 'd ago';
    if (diff < 2592000) return Math.floor(diff / 604800) + 'w ago';
    return Math.floor(diff / 2592000) + 'mo ago';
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