<?php
// public/settings.php - DYNAMIC SYSTEM SETTINGS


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
                <i class="fas fa-cog text-primary me-2"></i>System Settings
            </h2>
            <p class="text-muted mb-0">Configure system behavior and view system information.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" onclick="saveAllSettings()">
                <i class="fas fa-save me-2"></i>Save All Changes
            </button>
            <button class="btn btn-outline-primary" onclick="refreshData()">
                <i class="fas fa-sync-alt"></i>
            </button>
        </div>
    </div>

    <!-- Alert for unsaved changes -->
    <div id="unsavedAlert" class="alert alert-warning d-none d-flex align-items-center justify-content-between" role="alert">
        <div>
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>You have unsaved changes</strong>
        </div>
        <button class="btn btn-sm btn-warning" onclick="saveAllSettings()">
            <i class="fas fa-save me-1"></i>Save Now
        </button>
    </div>

    <div class="row g-4">
        <!-- LEFT: Settings Form (Tabs) -->
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white p-0">
                    <ul class="nav nav-tabs card-header-tabs m-0" role="tablist" id="settingsTabs">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-academic" type="button">
                                <i class="fas fa-graduation-cap me-1"></i>Academic
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-attendance" type="button">
                                <i class="fas fa-calendar-check me-1"></i>Attendance
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-notifications" type="button">
                                <i class="fas fa-bell me-1"></i>Notifications
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-security" type="button">
                                <i class="fas fa-shield-alt me-1"></i>Security
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-system" type="button">
                                <i class="fas fa-server me-1"></i>System
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div id="settingsMessage" class="alert d-none"></div>

                    <div class="tab-content">
                        <!-- Academic Tab -->
                        <div class="tab-pane fade show active" id="tab-academic">
                            <h6 class="text-primary mb-3"><i class="fas fa-graduation-cap me-2"></i>Academic Settings</h6>

                            <div class="setting-row">
                                <div class="setting-info">
                                    <div class="setting-label">Grade Pass Threshold (%)</div>
                                    <div class="setting-desc">Minimum percentage to pass a module</div>
                                </div>
                                <input type="number" class="form-control setting-input" id="setting_grade_threshold" value="50" min="0" max="100" data-key="grade_threshold">
                            </div>

                            <div class="setting-row">
                                <div class="setting-info">
                                    <div class="setting-label">Maximum Credits Per Semester</div>
                                    <div class="setting-desc">Maximum credits a student can take</div>
                                </div>
                                <input type="number" class="form-control setting-input" id="setting_max_credits" value="24" min="1" data-key="max_credits">
                            </div>

                            <div class="setting-row">
                                <div class="setting-info">
                                    <div class="setting-label">Pass Mark for Modules</div>
                                    <div class="setting-desc">Letter grade threshold for pass</div>
                                </div>
                                <select class="form-select setting-input" id="setting_pass_mark" data-key="pass_mark">
                                    <option value="50">50% (D)</option>
                                    <option value="60">60% (C)</option>
                                    <option value="70">70% (B)</option>
                                    <option value="80">80% (A)</option>
                                </select>
                            </div>

                            <div class="setting-row">
                                <div class="setting-info">
                                    <div class="setting-label">Current Academic Year</div>
                                    <div class="setting-desc">Active academic year</div>
                                </div>
                                <input type="text" class="form-control setting-input" id="setting_academic_year" value="2026/2027" data-key="academic_year">
                            </div>

                            <div class="setting-row">
                                <div class="setting-info">
                                    <div class="setting-label">Current Term</div>
                                    <div class="setting-desc">Active academic term</div>
                                </div>
                                <select class="form-select setting-input" id="setting_current_term" data-key="current_term">
                                    <option value="1">Term 1</option>
                                    <option value="2">Term 2</option>
                                    <option value="3">Term 3</option>
                                </select>
                            </div>
                        </div>

                        <!-- Attendance Tab -->
                        <div class="tab-pane fade" id="tab-attendance">
                            <h6 class="text-primary mb-3"><i class="fas fa-calendar-check me-2"></i>Attendance Settings</h6>

                            <div class="setting-row">
                                <div class="setting-info">
                                    <div class="setting-label">Low Attendance Threshold (%)</div>
                                    <div class="setting-desc">Alert threshold for low attendance</div>
                                </div>
                                <input type="number" class="form-control setting-input" id="setting_attendance_threshold" value="75" min="0" max="100" data-key="attendance_threshold">
                            </div>

                            <div class="setting-row">
                                <div class="setting-info">
                                    <div class="setting-label">Late Check-in Window (minutes)</div>
                                    <div class="setting-desc">Grace period before marked late</div>
                                </div>
                                <input type="number" class="form-control setting-input" id="setting_late_checkin" value="15" min="0" data-key="late_checkin">
                            </div>

                            <div class="setting-row">
                                <div class="setting-info">
                                    <div class="setting-label">QR Code Expiry (minutes)</div>
                                    <div class="setting-desc">How long QR codes remain valid</div>
                                </div>
                                <input type="number" class="form-control setting-input" id="setting_qr_expiry" value="15" min="1" data-key="qr_expiry">
                            </div>

                            <div class="setting-row">
                                <div class="setting-info">
                                    <div class="setting-label">Auto-mark Absent After (minutes)</div>
                                    <div class="setting-desc">Mark absent if not checked in</div>
                                </div>
                                <input type="number" class="form-control setting-input" id="setting_auto_absent" value="30" min="0" data-key="auto_absent">
                            </div>

                            <div class="setting-row">
                                <div class="setting-info">
                                    <div class="setting-label">Maximum Leave Days per Request</div>
                                    <div class="setting-desc">Limit for leave requests</div>
                                </div>
                                <input type="number" class="form-control setting-input" id="setting_max_leave" value="5" min="1" data-key="max_leave">
                            </div>
                        </div>

                        <!-- Notifications Tab -->
                        <div class="tab-pane fade" id="tab-notifications">
                            <h6 class="text-primary mb-3"><i class="fas fa-bell me-2"></i>Notification Settings</h6>

                            <div class="setting-row">
                                <div class="setting-info">
                                    <div class="setting-label">Email Notifications</div>
                                    <div class="setting-desc">Send email notifications to users</div>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input setting-input" type="checkbox" id="setting_email_notifications" checked data-key="email_notifications">
                                </div>
                            </div>

                            <div class="setting-row">
                                <div class="setting-info">
                                    <div class="setting-label">Grade Published Alerts</div>
                                    <div class="setting-desc">Notify student/parent when grades are published</div>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input setting-input" type="checkbox" id="setting_grade_alerts" checked data-key="grade_alerts">
                                </div>
                            </div>

                            <div class="setting-row">
                                <div class="setting-info">
                                    <div class="setting-label">Attendance Alerts</div>
                                    <div class="setting-desc">Notify on low attendance</div>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input setting-input" type="checkbox" id="setting_attendance_alerts" checked data-key="attendance_alerts">
                                </div>
                            </div>

                            <div class="setting-row">
                                <div class="setting-info">
                                    <div class="setting-label">Assignment Reminders</div>
                                    <div class="setting-desc">Remind students of upcoming deadlines</div>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input setting-input" type="checkbox" id="setting_assignment_reminders" checked data-key="assignment_reminders">
                                </div>
                            </div>

                            <div class="setting-row">
                                <div class="setting-info">
                                    <div class="setting-label">Days Before Deadline to Remind</div>
                                    <div class="setting-desc">Advance notice for assignments</div>
                                </div>
                                <input type="number" class="form-control setting-input" id="setting_reminder_days" value="2" min="1" data-key="reminder_days">
                            </div>
                        </div>

                        <!-- Security Tab -->
                        <div class="tab-pane fade" id="tab-security">
                            <h6 class="text-primary mb-3"><i class="fas fa-shield-alt me-2"></i>Security Settings</h6>

                            <div class="setting-row">
                                <div class="setting-info">
                                    <div class="setting-label">Require Admin Approval for New Users</div>
                                    <div class="setting-desc">Instructors and parents need approval</div>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input setting-input" type="checkbox" id="setting_require_approval" checked data-key="require_approval">
                                </div>
                            </div>

                            <div class="setting-row">
                                <div class="setting-info">
                                    <div class="setting-label">Password Minimum Length</div>
                                    <div class="setting-desc">Minimum password characters</div>
                                </div>
                                <input type="number" class="form-control setting-input" id="setting_min_password" value="8" min="6" max="32" data-key="min_password">
                            </div>

                            <div class="setting-row">
                                <div class="setting-info">
                                    <div class="setting-label">Session Timeout (minutes)</div>
                                    <div class="setting-desc">Auto-logout after inactivity</div>
                                </div>
                                <input type="number" class="form-control setting-input" id="setting_session_timeout" value="60" min="5" data-key="session_timeout">
                            </div>

                            <div class="setting-row">
                                <div class="setting-info">
                                    <div class="setting-label">Max Login Attempts</div>
                                    <div class="setting-desc">Before temporary lockout</div>
                                </div>
                                <input type="number" class="form-control setting-input" id="setting_max_login_attempts" value="5" min="3" data-key="max_login_attempts">
                            </div>

                            <div class="setting-row">
                                <div class="setting-info">
                                    <div class="setting-label">Rate Limit (requests/min)</div>
                                    <div class="setting-desc">API rate limit per user</div>
                                </div>
                                <input type="number" class="form-control setting-input" id="setting_rate_limit" value="60" min="10" data-key="rate_limit">
                            </div>
                        </div>

                        <!-- System Tab -->
                        <div class="tab-pane fade" id="tab-system">
                            <h6 class="text-primary mb-3"><i class="fas fa-server me-2"></i>System Configuration</h6>

                            <div class="setting-row">
                                <div class="setting-info">
                                    <div class="setting-label">Institution Name</div>
                                    <div class="setting-desc">Displayed throughout the system</div>
                                </div>
                                <input type="text" class="form-control setting-input" id="setting_institution_name" value="Vocational School" data-key="institution_name">
                            </div>

                            <div class="setting-row">
                                <div class="setting-info">
                                    <div class="setting-label">System Timezone</div>
                                    <div class="setting-desc">Used for all timestamps</div>
                                </div>
                                <select class="form-select setting-input" id="setting_timezone" data-key="timezone">
                                    <option value="Africa/Kampala">Africa/Kampala (EAT)</option>
                                    <option value="UTC">UTC</option>
                                    <option value="Africa/Nairobi">Africa/Nairobi</option>
                                    <option value="Africa/Lagos">Africa/Lagos</option>
                                </select>
                            </div>

                            <div class="setting-row">
                                <div class="setting-info">
                                    <div class="setting-label">Maintenance Mode</div>
                                    <div class="setting-desc">Temporarily disable access for non-admins</div>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input setting-input" type="checkbox" id="setting_maintenance_mode" data-key="maintenance_mode">
                                </div>
                            </div>

                            <div class="setting-row">
                                <div class="setting-info">
                                    <div class="setting-label">Allow Student Self-Registration</div>
                                    <div class="setting-desc">Students can register without approval</div>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input setting-input" type="checkbox" id="setting_allow_self_registration" checked data-key="allow_self_registration">
                                </div>
                            </div>

                            <div class="setting-row">
                                <div class="setting-info">
                                    <div class="setting-label">Default Pagination Size</div>
                                    <div class="setting-desc">Records per page in tables</div>
                                </div>
                                <select class="form-select setting-input" id="setting_pagination_size" data-key="pagination_size">
                                    <option value="10">10 rows</option>
                                    <option value="25" selected>25 rows</option>
                                    <option value="50">50 rows</option>
                                    <option value="100">100 rows</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-end gap-2">
                        <button class="btn btn-outline-secondary" onclick="resetToDefaults()">
                            <i class="fas fa-undo me-1"></i>Reset to Defaults
                        </button>
                        <button class="btn btn-primary" onclick="saveAllSettings()">
                            <i class="fas fa-save me-2"></i>Save All Settings
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT: System Info & Stats -->
        <div class="col-lg-4">
            <!-- System Information -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="fas fa-info-circle text-info me-2"></i>System Information</h6>
                </div>
                <div class="card-body">
                    <div class="info-row">
                        <span class="info-label">System Name</span>
                        <span class="info-value">Student Progress Tracker</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Version</span>
                        <span class="info-value"><span class="badge bg-primary">v3.0.0</span></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">PHP Version</span>
                        <span class="info-value"><?php echo phpversion(); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Database</span>
                        <span class="info-value">MariaDB 10.4</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Server</span>
                        <span class="info-value"><?php echo htmlspecialchars($_SERVER['SERVER_SOFTWARE'] ?? 'N/A'); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Timezone</span>
                        <span class="info-value"><?php echo date_default_timezone_get(); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Server Time</span>
                        <span class="info-value" id="serverTime"><?php echo date('H:i:s'); ?></span>
                    </div>
                </div>
            </div>

            <!-- Database Stats -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="fas fa-database text-primary me-2"></i>Database Statistics</h6>
                </div>
                <div class="card-body" id="dbStats">
                    <div class="text-center py-3">
                        <div class="spinner-border spinner-border-sm text-primary"></div>
                        <span class="text-muted ms-2 small">Loading...</span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="fas fa-bolt text-warning me-2"></i>Quick Actions</h6>
                </div>
                <div class="card-body p-0">
                    <a href="manage-users.php" class="quick-action-item">
                        <i class="fas fa-users-cog text-primary"></i>
                        <div>
                            <div class="fw-bold small">Manage Users</div>
                            <div class="text-muted" style="font-size:0.75rem;">Approve and manage accounts</div>
                        </div>
                        <i class="fas fa-chevron-right text-muted ms-auto small"></i>
                    </a>
                    <a href="approvals.php" class="quick-action-item">
                        <i class="fas fa-clipboard-check text-success"></i>
                        <div>
                            <div class="fw-bold small">Pending Approvals</div>
                            <div class="text-muted" style="font-size:0.75rem;">Review new registrations</div>
                        </div>
                        <i class="fas fa-chevron-right text-muted ms-auto small"></i>
                    </a>
                    <a href="reports.php" class="quick-action-item">
                        <i class="fas fa-chart-bar text-warning"></i>
                        <div>
                            <div class="fw-bold small">Reports</div>
                            <div class="text-muted" style="font-size:0.75rem;">Generate system reports</div>
                        </div>
                        <i class="fas fa-chevron-right text-muted ms-auto small"></i>
                    </a>
                    <a href="admin.php" class="quick-action-item">
                        <i class="fas fa-gauge-high text-primary"></i>
                        <div>
                            <div class="fw-bold small">Dashboard</div>
                            <div class="text-muted" style="font-size:0.75rem;">Back to overview</div>
                        </div>
                        <i class="fas fa-chevron-right text-muted ms-auto small"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.setting-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    padding: 0.85rem 0;
    border-bottom: 1px solid var(--border-color);
    flex-wrap: wrap;
}

.setting-row:last-child {
    border-bottom: none;
}

.setting-info {
    flex: 1;
    min-width: 220px;
}

.setting-label {
    font-weight: 600;
    color: var(--gray-800);
    font-size: 0.9rem;
    margin-bottom: 0.15rem;
}

.setting-desc {
    font-size: 0.78rem;
    color: var(--gray-500);
}

.setting-input {
    width: auto;
    min-width: 120px;
    max-width: 220px;
}

.form-check.form-switch .form-check-input {
    width: 2.5rem;
    height: 1.25rem;
    cursor: pointer;
}

.info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.55rem 0;
    border-bottom: 1px solid var(--border-color);
    font-size: 0.85rem;
}

.info-row:last-child {
    border-bottom: none;
}

.info-label {
    color: var(--gray-500);
    font-weight: 500;
}

.info-value {
    color: var(--gray-800);
    font-weight: 600;
}

.quick-action-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    text-decoration: none;
    color: inherit;
    border-bottom: 1px solid var(--border-color);
    transition: var(--transition);
}

.quick-action-item:last-child {
    border-bottom: none;
}

.quick-action-item:hover {
    background: var(--gray-50);
    color: inherit;
    text-decoration: none;
}

.quick-action-item > i:first-child {
    font-size: 1.1rem;
    width: 24px;
    text-align: center;
}

.db-stat-row {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem 0;
    font-size: 0.85rem;
    border-bottom: 1px solid var(--border-color);
}

.db-stat-row:last-child {
    border-bottom: none;
}
</style>

<script>

// STATE

const token = localStorage.getItem('token');
let originalSettings = {};
let hasChanges = false;


// INIT

document.addEventListener('DOMContentLoaded', async () => {
    if (!token) { window.location.href = 'login.php'; return; }

    await Promise.all([loadSettings(), loadDbStats()]);

    // Track changes
    document.querySelectorAll('.setting-input').forEach(el => {
        el.addEventListener('change', () => {
            hasChanges = true;
            document.getElementById('unsavedAlert').classList.remove('d-none');
        });
    });

    // Update server time every second
    setInterval(() => {
        const el = document.getElementById('serverTime');
        if (el) {
            const now = new Date();
            el.textContent = now.toLocaleTimeString('en-GB', { hour12: false });
        }
    }, 1000);
});


// LOAD SETTINGS

async function loadSettings() {
    try {
        const res = await fetch('../api/apis.php?action=settings', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();

        if (data.success && Array.isArray(data.data)) {
            originalSettings = {};
            data.data.forEach(s => {
                originalSettings[s.setting_key] = s.setting_value;
                const input = document.getElementById(`setting_${s.setting_key}`);
                if (input) {
                    if (input.type === 'checkbox') {
                        input.checked = s.setting_value === '1' || s.setting_value === 'true';
                    } else {
                        input.value = s.setting_value;
                    }
                }
            });
        }
    } catch (e) { console.error('Load settings error:', e); }
}


// SAVE SETTINGS

async function saveAllSettings() {
    const msg = document.getElementById('settingsMessage');
    msg.classList.add('d-none');

    const inputs = document.querySelectorAll('.setting-input[data-key]');
    const settings = [];

    inputs.forEach(el => {
        const key = el.dataset.key;
        let value;
        if (el.type === 'checkbox') {
            value = el.checked ? '1' : '0';
        } else {
            value = el.value;
        }
        settings.push({ key, value });
    });

    let success = 0, failed = 0;

    // Show loading
    const btns = document.querySelectorAll('button[onclick="saveAllSettings()"]');
    btns.forEach(b => {
        b.disabled = true;
        b.dataset.original = b.innerHTML;
        b.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';
    });

    for (const s of settings) {
        try {
            const res = await fetch('../api/apis.php?action=settings', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': 'Bearer ' + token
                },
                body: JSON.stringify({
                    setting_key: s.key,
                    setting_value: s.value
                })
            });
            const data = await res.json();
            if (data.success) success++;
            else failed++;
        } catch (e) {
            failed++;
        }
    }

    // Restore buttons
    btns.forEach(b => {
        b.disabled = false;
        b.innerHTML = b.dataset.original;
    });

    if (failed === 0) {
        msg.className = 'alert alert-success';
        msg.innerHTML = `<i class="fas fa-check-circle me-2"></i>All ${success} settings saved successfully!`;
        msg.classList.remove('d-none');
        hasChanges = false;
        document.getElementById('unsavedAlert').classList.add('d-none');
        setTimeout(() => msg.classList.add('d-none'), 3000);
    } else {
        msg.className = 'alert alert-warning';
        msg.innerHTML = `<i class="fas fa-exclamation-triangle me-2"></i>${success} saved, ${failed} failed. Please retry.`;
        msg.classList.remove('d-none');
    }
}


// RESET TO DEFAULTS

function resetToDefaults() {
    if (!confirm('Reset all settings to their default values? This will not save until you click Save.')) return;

    const defaults = {
        grade_threshold: '50',
        max_credits: '24',
        pass_mark: '50',
        academic_year: '2026/2027',
        current_term: '1',
        attendance_threshold: '75',
        late_checkin: '15',
        qr_expiry: '15',
        auto_absent: '30',
        max_leave: '5',
        email_notifications: '1',
        grade_alerts: '1',
        attendance_alerts: '1',
        assignment_reminders: '1',
        reminder_days: '2',
        require_approval: '1',
        min_password: '8',
        session_timeout: '60',
        max_login_attempts: '5',
        rate_limit: '60',
        institution_name: 'Vocational School',
        timezone: 'Africa/Kampala',
        maintenance_mode: '0',
        allow_self_registration: '1',
        pagination_size: '25',
    };

    document.querySelectorAll('.setting-input[data-key]').forEach(el => {
        const key = el.dataset.key;
        const val = defaults[key];
        if (val === undefined) return;

        if (el.type === 'checkbox') {
            el.checked = val === '1';
        } else {
            el.value = val;
        }
    });

    hasChanges = true;
    document.getElementById('unsavedAlert').classList.remove('d-none');
    showToast('Defaults loaded — click Save to apply', 'info');
}


// LOAD DB STATS

async function loadDbStats() {
    try {
        const res = await fetch('../api/apis.php?action=admin-stats', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();

        const container = document.getElementById('dbStats');
        if (!data.success) {
            container.innerHTML = '<p class="text-muted small mb-0">Unable to load</p>';
            return;
        }

        const s = data.data;
        container.innerHTML = `
            <div class="db-stat-row">
                <span class="text-muted">Students</span>
                <span class="fw-bold text-primary">${s.total_students || 0}</span>
            </div>
            <div class="db-stat-row">
                <span class="text-muted">Instructors</span>
                <span class="fw-bold text-success">${s.total_instructors || 0}</span>
            </div>
            <div class="db-stat-row">
                <span class="text-muted">Parents</span>
                <span class="fw-bold text-warning">${s.total_parents || 0}</span>
            </div>
            <div class="db-stat-row">
                <span class="text-muted">Classes</span>
                <span class="fw-bold text-purple">${s.total_classes || 0}</span>
            </div>
            <div class="db-stat-row">
                <span class="text-muted">Subjects</span>
                <span class="fw-bold text-primary">${s.total_subjects || 0}</span>
            </div>
            <div class="db-stat-row">
                <span class="text-muted">Modules</span>
                <span class="fw-bold text-primary">${s.total_modules || 0}</span>
            </div>
            <div class="db-stat-row">
                <span class="text-muted">Activities</span>
                <span class="fw-bold text-warning">${s.total_activities || 0}</span>
            </div>
            <div class="db-stat-row">
                <span class="text-muted">Assignments</span>
                <span class="fw-bold text-info">${s.total_assignments || 0}</span>
            </div>
            <div class="db-stat-row">
                <span class="text-muted">Attendance Rate</span>
                <span class="fw-bold text-success">${s.attendance_rate || 0}%</span>
            </div>
            <div class="db-stat-row">
                <span class="text-muted">Pending Approvals</span>
                <span class="fw-bold text-warning">${s.total_pending || 0}</span>
            </div>
        `;
    } catch (e) {
        console.error(e);
        document.getElementById('dbStats').innerHTML = '<p class="text-muted small mb-0">Error loading stats</p>';
    }
}


// REFRESH

async function refreshData() {
    await Promise.all([loadSettings(), loadDbStats()]);
    hasChanges = false;
    document.getElementById('unsavedAlert').classList.add('d-none');
    showToast('Refreshed', 'success');
}


// WARN BEFORE LEAVING WITH UNSAVED CHANGES

window.addEventListener('beforeunload', (e) => {
    if (hasChanges) {
        e.preventDefault();
        e.returnValue = '';
    }
});


// HELPERS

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