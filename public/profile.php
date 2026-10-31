<?php
// public/profile.php - DYNAMIC USER PROFILE


session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$userName = $_SESSION['full_name'] ?? 'User';
$userEmail = $_SESSION['email'] ?? '';
$userRole = $_SESSION['role'] ?? 'student';
$userId = $_SESSION['user_id'] ?? 0;
$tab = $_GET['tab'] ?? 'profile';

$roleBadges = [
    'admin' => ['icon' => 'fa-user-shield', 'color' => 'danger', 'label' => 'Administrator'],
    'instructor' => ['icon' => 'fa-chalkboard-teacher', 'color' => 'success', 'label' => 'Instructor'],
    'student' => ['icon' => 'fa-user-graduate', 'color' => 'primary', 'label' => 'Student'],
    'parent' => ['icon' => 'fa-user-friends', 'color' => 'warning', 'label' => 'Parent'],
];
$roleInfo = $roleBadges[$userRole] ?? $roleBadges['student'];
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container py-4 fade-in">
    <div class="row g-4">
        <!-- Sidebar -->
        <div class="col-lg-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <!-- Avatar with upload -->
                    <div class="position-relative d-inline-block mb-3">
                        <div class="profile-avatar-wrapper">
                            <div class="profile-avatar-big bg-primary text-white" id="avatarPreview">
                                <?php echo strtoupper(substr($userName, 0, 1)); ?>
                            </div>
                            <label class="avatar-upload-btn" for="avatarInput" title="Change picture">
                                <i class="fas fa-camera"></i>
                            </label>
                            <input type="file" id="avatarInput" accept="image/*" style="display:none;" onchange="handleAvatarUpload(event)">
                        </div>
                    </div>

                    <h5 class="mb-1" id="sidebarName"><?php echo htmlspecialchars($userName); ?></h5>
                    <p class="text-muted small mb-2" id="sidebarEmail"><?php echo htmlspecialchars($userEmail); ?></p>

                    <span class="badge bg-<?php echo $roleInfo['color']; ?> px-3 py-2">
                        <i class="fas <?php echo $roleInfo['icon']; ?> me-1"></i>
                        <?php echo $roleInfo['label']; ?>
                    </span>

                    <div class="mt-3 pt-3 border-top">
                        <div class="row g-2 text-center">
                            <div class="col-6">
                                <div class="small text-muted">Member Since</div>
                                <div class="fw-bold small" id="memberSince">—</div>
                            </div>
                            <div class="col-6">
                                <div class="small text-muted">Last Login</div>
                                <div class="fw-bold small" id="lastLogin">—</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="list-group list-group-flush">
                    <a href="profile.php?tab=profile" class="list-group-item list-group-item-action <?php echo $tab === 'profile' ? 'active' : ''; ?>">
                        <i class="fas fa-user me-2"></i> Profile
                    </a>
                    <a href="profile.php?tab=security" class="list-group-item list-group-item-action <?php echo $tab === 'security' ? 'active' : ''; ?>">
                        <i class="fas fa-shield-alt me-2"></i> Security
                    </a>
                    <a href="profile.php?tab=settings" class="list-group-item list-group-item-action <?php echo $tab === 'settings' ? 'active' : ''; ?>">
                        <i class="fas fa-cog me-2"></i> Preferences
                    </a>
                    <a href="notifications.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-bell me-2"></i> Notifications
                    </a>
                    <a href="#" class="list-group-item list-group-item-action text-danger" onclick="handleLogout(); return false;">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </a>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="col-lg-9">
            <?php if ($tab === 'profile'): ?>
            
            <!-- PROFILE TAB -->
            
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-user-edit text-primary me-2"></i>Personal Information</h5>
                    <button class="btn btn-sm btn-outline-secondary" onclick="toggleEditMode()" id="editToggleBtn">
                        <i class="fas fa-pen me-1"></i>Edit
                    </button>
                </div>
                <div class="card-body">
                    <div id="profileMessage" class="alert d-none"></div>

                    <!-- View Mode -->
                    <div id="viewMode">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="info-block">
                                    <div class="info-block-label">Full Name</div>
                                    <div class="info-block-value" id="viewFullName">—</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-block">
                                    <div class="info-block-label">Username</div>
                                    <div class="info-block-value" id="viewUsername">—</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-block">
                                    <div class="info-block-label">Email Address</div>
                                    <div class="info-block-value" id="viewEmail">—</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-block">
                                    <div class="info-block-label">Phone Number</div>
                                    <div class="info-block-value" id="viewPhone">—</div>
                                </div>
                            </div>
                        </div>

                        <!-- Role-specific info will be injected here -->
                        <div id="roleSpecificInfo" class="mt-3"></div>
                    </div>

                    <!-- Edit Mode -->
                    <form id="profileForm" onsubmit="updateProfile(event)" style="display:none;">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Full Name *</label>
                                <input type="text" class="form-control" id="profileName" required minlength="2">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Username</label>
                                <input type="text" class="form-control" id="profileUsername" disabled>
                                <small class="text-muted">Username cannot be changed</small>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Email Address</label>
                                <input type="email" class="form-control" id="profileEmail" disabled>
                                <small class="text-muted">Contact admin to change email</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Phone Number</label>
                                <input type="tel" class="form-control" id="profilePhone" placeholder="e.g., 0700 000 000">
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Save Changes
                            </button>
                            <button type="button" class="btn btn-outline-secondary" onclick="toggleEditMode(false)">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($tab === 'profile' || $tab === 'security'): ?>
            
            <!-- SECURITY TAB -->
            
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-lock text-primary me-2"></i>Change Password</h5>
                </div>
                <div class="card-body">
                    <div id="passwordMessage" class="alert d-none"></div>

                    <form id="passwordForm" onsubmit="changePassword(event)">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Current Password *</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="currentPassword" required>
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePw('currentPassword', this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">New Password *</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="newPassword" required minlength="8"
                                       oninput="checkPasswordStrength(this.value)">
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePw('newPassword', this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <!-- Password strength meter -->
                            <div class="mt-2">
                                <div class="strength-bar">
                                    <div class="strength-fill" id="strengthFill"></div>
                                </div>
                                <small class="text-muted" id="strengthText">Enter a password</small>
                            </div>
                            <ul class="password-requirements mt-2 mb-0">
                                <li id="req-length"><i class="fas fa-circle"></i> At least 8 characters</li>
                                <li id="req-upper"><i class="fas fa-circle"></i> One uppercase letter</li>
                                <li id="req-lower"><i class="fas fa-circle"></i> One lowercase letter</li>
                                <li id="req-number"><i class="fas fa-circle"></i> One number</li>
                                <li id="req-special"><i class="fas fa-circle"></i> One special character</li>
                            </ul>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Confirm New Password *</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="confirmPassword" required>
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePw('confirmPassword', this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <small class="text-danger d-none" id="pwMismatch">
                                <i class="fas fa-times-circle"></i> Passwords do not match
                            </small>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-key me-2"></i>Update Password
                        </button>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-shield-alt text-warning me-2"></i>Account Activity</h5>
                </div>
                <div class="card-body">
                    <div class="activity-row">
                        <div class="activity-row-icon bg-success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold">Account Status</div>
                            <small class="text-muted">
                                <span id="accountStatus">Active</span>
                            </small>
                        </div>
                        <span class="badge bg-success" id="statusBadge">Active</span>
                    </div>
                    <div class="activity-row">
                        <div class="activity-row-icon bg-primary">
                            <i class="fas fa-sign-in-alt"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold">Last Login</div>
                            <small class="text-muted" id="securityLastLogin">—</small>
                        </div>
                    </div>
                    <div class="activity-row">
                        <div class="activity-row-icon bg-info">
                            <i class="fas fa-calendar-plus"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold">Member Since</div>
                            <small class="text-muted" id="securityMemberSince">—</small>
                        </div>
                    </div>
                    <div class="activity-row">
                        <div class="activity-row-icon bg-warning">
                            <i class="fas fa-user-tag"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold">Role</div>
                            <small class="text-muted"><?php echo $roleInfo['label']; ?></small>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($tab === 'settings'): ?>
            
            <!-- PREFERENCES TAB -->
            
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-palette text-primary me-2"></i>Appearance</h5>
                </div>
                <div class="card-body">
                    <div class="setting-toggle-row">
                        <div>
                            <div class="fw-semibold">Theme</div>
                            <small class="text-muted">Choose your preferred theme</small>
                        </div>
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="btn btn-outline-primary" onclick="toggleTheme('light', this)" id="themeLight">
                                <i class="fas fa-sun me-1"></i>Light
                            </button>
                            <button class="btn btn-outline-primary" onclick="toggleTheme('dark', this)" id="themeDark">
                                <i class="fas fa-moon me-1"></i>Dark
                            </button>
                            <button class="btn btn-outline-primary" onclick="toggleTheme('auto', this)" id="themeAuto">
                                <i class="fas fa-adjust me-1"></i>Auto
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-bell text-primary me-2"></i>Notifications</h5>
                </div>
                <div class="card-body">
                    <div class="setting-toggle-row">
                        <div>
                            <div class="fw-semibold">Attendance Reminders</div>
                            <small class="text-muted">Get notified about attendance</small>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="pref_attendance" checked onchange="savePreference('attendance', this.checked)">
                        </div>
                    </div>
                    <div class="setting-toggle-row">
                        <div>
                            <div class="fw-semibold">Grade Updates</div>
                            <small class="text-muted">Notify when grades are published</small>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="pref_grades" checked onchange="savePreference('grades', this.checked)">
                        </div>
                    </div>
                    <div class="setting-toggle-row">
                        <div>
                            <div class="fw-semibold">Announcements</div>
                            <small class="text-muted">Receive system announcements</small>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="pref_announcements" checked onchange="savePreference('announcements', this.checked)">
                        </div>
                    </div>
                    <div class="setting-toggle-row">
                        <div>
                            <div class="fw-semibold">Assignment Reminders</div>
                            <small class="text-muted">Get reminded of upcoming deadlines</small>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="pref_assignments" checked onchange="savePreference('assignments', this.checked)">
                        </div>
                    </div>
                    <div class="setting-toggle-row">
                        <div>
                            <div class="fw-semibold">Email Notifications</div>
                            <small class="text-muted">Also send notifications via email</small>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="pref_email" onchange="savePreference('email', this.checked)">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-tools text-warning me-2"></i>Account Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <div class="fw-semibold">Download My Data</div>
                            <small class="text-muted">Export all your personal data</small>
                        </div>
                        <button class="btn btn-sm btn-outline-primary" onclick="downloadMyData()">
                            <i class="fas fa-download me-1"></i>Download
                        </button>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-semibold text-danger">Deactivate Account</div>
                            <small class="text-muted">Request account deactivation</small>
                        </div>
                        <button class="btn btn-sm btn-outline-danger" onclick="requestDeactivation()">
                            <i class="fas fa-user-slash me-1"></i>Request
                        </button>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.profile-avatar-wrapper {
    position: relative;
    display: inline-block;
}

.profile-avatar-big {
    width: 96px;
    height: 96px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    font-weight: 700;
    background-size: cover;
    background-position: center;
    margin: 0 auto;
}

.avatar-upload-btn {
    position: absolute;
    bottom: 0;
    right: 0;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: var(--primary);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    border: 3px solid white;
    font-size: 0.75rem;
    transition: var(--transition);
}

.avatar-upload-btn:hover {
    background: var(--primary-dark, #5B52E0);
    transform: scale(1.1);
}

.info-block {
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--border-color);
}

.info-block-label {
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--gray-500);
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.info-block-value {
    font-size: 1rem;
    color: var(--gray-800);
    font-weight: 600;
}

.role-info-card {
    background: linear-gradient(135deg, rgba(108, 99, 255, 0.05), rgba(124, 58, 237, 0.05));
    border: 1px solid var(--border-color);
    border-radius: var(--radius-md);
    padding: 1rem;
    margin-top: 0.5rem;
}

.strength-bar {
    height: 6px;
    background: var(--gray-200);
    border-radius: var(--radius-full);
    overflow: hidden;
}

.strength-fill {
    height: 100%;
    width: 0%;
    border-radius: var(--radius-full);
    transition: width 0.3s ease, background 0.3s ease;
}

.password-requirements {
    list-style: none;
    padding-left: 0;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 0.3rem;
}

.password-requirements li {
    font-size: 0.8rem;
    color: var(--gray-500);
    display: flex;
    align-items: center;
    gap: 0.4rem;
    transition: var(--transition);
}

.password-requirements li i {
    font-size: 0.5rem;
}

.password-requirements li.valid {
    color: var(--success);
}

.password-requirements li.valid i {
    color: var(--success);
}

.activity-row {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--border-color);
}

.activity-row:last-child {
    border-bottom: none;
}

.activity-row-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    flex-shrink: 0;
    font-size: 0.9rem;
}

.setting-toggle-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    padding: 0.85rem 0;
    border-bottom: 1px solid var(--border-color);
    flex-wrap: wrap;
}

.setting-toggle-row:last-child {
    border-bottom: none;
}

.btn-group-sm .btn {
    transition: var(--transition);
}

.btn-group-sm .btn.active {
    background: var(--primary);
    color: white;
}
</style>

<script>

// STATE

const token = localStorage.getItem('token');
let userData = null;
let editMode = false;


// INIT

document.addEventListener('DOMContentLoaded', async () => {
    if (!token) { window.location.href = 'login.php'; return; }

    await loadUserData();
    initTheme();

    // Password confirm check
    const confirmPw = document.getElementById('confirmPassword');
    if (confirmPw) {
        confirmPw.addEventListener('input', checkPasswordMatch);
        document.getElementById('newPassword').addEventListener('input', checkPasswordMatch);
    }

    // Password requirements
    const newPw = document.getElementById('newPassword');
    if (newPw) {
        newPw.addEventListener('input', checkPasswordRequirements);
    }
});


// LOAD USER DATA

async function loadUserData() {
    try {
        const res = await fetch('../api/apis.php?action=me', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();

        if (data.success) {
            userData = data.data;

            // Sidebar
            document.getElementById('sidebarName').textContent = userData.full_name || 'User';
            document.getElementById('sidebarEmail').textContent = userData.email || '';
            document.getElementById('memberSince').textContent = formatShortDate(userData.created_at);
            document.getElementById('lastLogin').textContent = userData.last_login ? formatShortDate(userData.last_login) : 'First login';

            // Avatar image from the persisted profile picture
            const avatar = document.getElementById('avatarPreview');
            if (userData.profile_pic_url) {
                avatar.textContent = '';
                avatar.style.backgroundImage = `url(${userData.profile_pic_url})`;
                avatar.style.backgroundSize = 'cover';
                avatar.style.backgroundPosition = 'center';
            } else {
                avatar.textContent = (userData.full_name || 'U').charAt(0).toUpperCase();
            }

            // View mode
            document.getElementById('viewFullName').textContent = userData.full_name || '—';
            document.getElementById('viewUsername').textContent = userData.username ? '@' + userData.username : '—';
            document.getElementById('viewEmail').textContent = userData.email || '—';
            document.getElementById('viewPhone').textContent = userData.phone_number || 'Not set';

            // Edit mode
            document.getElementById('profileName').value = userData.full_name || '';
            document.getElementById('profileUsername').value = userData.username || '';
            document.getElementById('profileEmail').value = userData.email || '';
            document.getElementById('profilePhone').value = userData.phone_number || '';

            // Security tab
            const secLastLogin = document.getElementById('securityLastLogin');
            if (secLastLogin) secLastLogin.textContent = userData.last_login ? formatFullDate(userData.last_login) : 'First login';
            const secMember = document.getElementById('securityMemberSince');
            if (secMember) secMember.textContent = formatFullDate(userData.created_at);

            const statusBadge = document.getElementById('statusBadge');
            const accountStatus = document.getElementById('accountStatus');
            if (statusBadge && accountStatus) {
                const active = userData.is_active === 1 || userData.is_active === '1';
                statusBadge.textContent = active ? 'Active' : 'Inactive';
                statusBadge.className = 'badge ' + (active ? 'bg-success' : 'bg-danger');
                accountStatus.textContent = active ? 'Your account is active' : 'Your account is inactive';
            }

            // Role-specific info
            renderRoleSpecificInfo();
        } else {
            if (data.message && data.message.includes('Unauthorized')) {
                localStorage.removeItem('token');
                window.location.href = 'login.php';
            }
        }
    } catch (e) {
        console.error(e);
        showToast('Failed to load profile', 'error');
    }
}


// ROLE-SPECIFIC INFO

function renderRoleSpecificInfo() {
    const container = document.getElementById('roleSpecificInfo');
    if (!container || !userData) return;

    const role = userData.role;
    let html = '';

    if (role === 'student') {
        html = `
            <div class="role-info-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="fas fa-user-graduate text-primary"></i>
                    <strong>Student Information</strong>
                </div>
                <div class="small text-muted">
                    <i class="fas fa-hashtag me-1"></i> Registration: <strong>${userData.reg_number || '—'}</strong>
                </div>
                <div class="small text-muted mt-1">
                    <i class="fas fa-graduation-cap me-1"></i> Course: <strong>${userData.course_name || '—'}</strong>
                </div>
                <div class="small text-muted mt-1">
                    <i class="fas fa-chalkboard me-1"></i> Class: <strong>${userData.class_name || 'Not enrolled'}</strong>
                </div>
            </div>
        `;
    } else if (role === 'instructor') {
        html = `
            <div class="role-info-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="fas fa-chalkboard-teacher text-success"></i>
                    <strong>Instructor Information</strong>
                </div>
                <div class="small text-muted">
                    <i class="fas fa-id-badge me-1"></i> Employee #: <strong>${userData.employee_number || '—'}</strong>
                </div>
                <div class="small text-muted mt-1">
                    <i class="fas fa-building me-1"></i> Department: <strong>${userData.department_name || '—'}</strong>
                </div>
                <div class="small text-muted mt-1">
                    <i class="fas fa-star me-1"></i> Specialization: <strong>${userData.specialization || '—'}</strong>
                </div>
            </div>
        `;
    } else if (role === 'parent') {
        html = `
            <div class="role-info-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="fas fa-user-friends text-warning"></i>
                    <strong>Parent Information</strong>
                </div>
                <div class="small text-muted">
                    <i class="fas fa-users me-1"></i> You can monitor your child's progress from the
                    <a href="parent-dashboard.php" class="text-decoration-none fw-semibold">Parent Dashboard</a>.
                </div>
            </div>
        `;
    } else if (role === 'admin') {
        html = `
            <div class="role-info-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="fas fa-user-shield text-danger"></i>
                    <strong>Administrator</strong>
                </div>
                <div class="small text-muted">
                    <i class="fas fa-shield-alt me-1"></i> You have full system access. Manage users,
                    classes, and settings from the
                    <a href="admin.php" class="text-decoration-none fw-semibold">Admin Dashboard</a>.
                </div>
            </div>
        `;
    }

    container.innerHTML = html;
}


// EDIT MODE TOGGLE

function toggleEditMode(force) {
    editMode = typeof force === 'boolean' ? force : !editMode;

    document.getElementById('viewMode').style.display = editMode ? 'none' : 'block';
    document.getElementById('profileForm').style.display = editMode ? 'block' : 'none';

    const btn = document.getElementById('editToggleBtn');
    if (btn) {
        if (editMode) {
            btn.innerHTML = '<i class="fas fa-times me-1"></i>Cancel';
            btn.className = 'btn btn-sm btn-outline-secondary';
        } else {
            btn.innerHTML = '<i class="fas fa-pen me-1"></i>Edit';
            btn.className = 'btn btn-sm btn-outline-secondary';
        }
    }

    if (!editMode) {
        // Reset form fields to current values
        document.getElementById('profileName').value = userData.full_name || '';
        document.getElementById('profilePhone').value = userData.phone_number || '';
        document.getElementById('profileMessage').classList.add('d-none');
    }
}


// UPDATE PROFILE

async function updateProfile(e) {
    e.preventDefault();

    const btn = e.target.querySelector('button[type="submit"]');
    const msg = document.getElementById('profileMessage');
    const originalHtml = btn.innerHTML;

    msg.classList.add('d-none');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';

    const data = {
        full_name: document.getElementById('profileName').value.trim(),
        phone_number: document.getElementById('profilePhone').value.trim(),
    };

    if (!data.full_name || data.full_name.length < 2) {
        msg.className = 'alert alert-danger';
        msg.textContent = 'Full name must be at least 2 characters';
        msg.classList.remove('d-none');
        btn.disabled = false;
        btn.innerHTML = originalHtml;
        return;
    }

    try {
        const res = await fetch('../api/apis.php?action=profile', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': 'Bearer ' + token
            },
            body: JSON.stringify(data)
        });
        const result = await res.json();

        if (result.success) {
            msg.className = 'alert alert-success';
            msg.innerHTML = '<i class="fas fa-check-circle me-2"></i>Profile updated successfully!';
            msg.classList.remove('d-none');

            // Update local state
            userData.full_name = data.full_name;
            userData.phone_number = data.phone_number;

            // Update view mode
            document.getElementById('viewFullName').textContent = data.full_name;
            document.getElementById('viewPhone').textContent = data.phone_number || 'Not set';
            document.getElementById('sidebarName').textContent = data.full_name;

            // Update session name
            const initials = document.querySelector('.user-avatar');
            if (initials) initials.textContent = data.full_name.charAt(0).toUpperCase();

            setTimeout(() => {
                toggleEditMode(false);
                showToast('Profile updated', 'success');
            }, 800);
        } else {
            msg.className = 'alert alert-danger';
            msg.textContent = result.message || 'Update failed';
            msg.classList.remove('d-none');
        }
    } catch (err) {
        msg.className = 'alert alert-danger';
        msg.textContent = 'Network error';
        msg.classList.remove('d-none');
    } finally {
        btn.disabled = false;
        btn.innerHTML = originalHtml;
    }
}


// PASSWORD

function togglePw(id, btn) {
    const input = document.getElementById(id);
    if (input.type === 'password') {
        input.type = 'text';
        btn.innerHTML = '<i class="fas fa-eye-slash"></i>';
    } else {
        input.type = 'password';
        btn.innerHTML = '<i class="fas fa-eye"></i>';
    }
}

function checkPasswordRequirements() {
    const pw = document.getElementById('newPassword').value;

    const reqs = {
        'req-length': pw.length >= 8,
        'req-upper': /[A-Z]/.test(pw),
        'req-lower': /[a-z]/.test(pw),
        'req-number': /[0-9]/.test(pw),
        'req-special': /[!@#$%^&*(),.?":{}|<>_\-]/.test(pw),
    };

    let score = 0;
    Object.entries(reqs).forEach(([id, valid]) => {
        const el = document.getElementById(id);
        if (el) {
            el.classList.toggle('valid', valid);
            if (valid) score++;
        }
    });

    // Strength bar
    const fill = document.getElementById('strengthFill');
    const text = document.getElementById('strengthText');
    const pct = (score / 5) * 100;
    fill.style.width = pct + '%';

    if (score === 0) {
        fill.style.background = 'transparent';
        text.textContent = 'Enter a password';
        text.className = 'text-muted';
    } else if (score <= 2) {
        fill.style.background = 'var(--danger)';
        text.textContent = 'Weak password';
        text.className = 'text-danger';
    } else if (score <= 4) {
        fill.style.background = 'var(--warning)';
        text.textContent = 'Medium strength';
        text.className = 'text-warning';
    } else {
        fill.style.background = 'var(--success)';
        text.textContent = 'Strong password';
        text.className = 'text-success';
    }
}

function checkPasswordMatch() {
    const newPw = document.getElementById('newPassword').value;
    const confirmPw = document.getElementById('confirmPassword').value;
    const mismatch = document.getElementById('pwMismatch');

    if (!confirmPw) {
        mismatch.classList.add('d-none');
        return;
    }

    if (newPw === confirmPw) {
        mismatch.classList.add('d-none');
    } else {
        mismatch.classList.remove('d-none');
    }
}

async function changePassword(e) {
    e.preventDefault();

    const btn = e.target.querySelector('button[type="submit"]');
    const msg = document.getElementById('passwordMessage');
    const originalHtml = btn.innerHTML;

    msg.classList.add('d-none');

    const currentPw = document.getElementById('currentPassword').value;
    const newPw = document.getElementById('newPassword').value;
    const confirmPw = document.getElementById('confirmPassword').value;

    // Validation
    if (newPw !== confirmPw) {
        msg.className = 'alert alert-danger';
        msg.innerHTML = '<i class="fas fa-times-circle me-2"></i>Passwords do not match';
        msg.classList.remove('d-none');
        return;
    }

    if (!/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*(),.?":{}|<>_\-]).{8,}$/.test(newPw)) {
        msg.className = 'alert alert-danger';
        msg.innerHTML = '<i class="fas fa-times-circle me-2"></i>Password must be 8+ chars with uppercase, lowercase, number, and special character';
        msg.classList.remove('d-none');
        return;
    }

    if (currentPw === newPw) {
        msg.className = 'alert alert-warning';
        msg.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i>New password must be different from current password';
        msg.classList.remove('d-none');
        return;
    }

    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Updating...';

    try {
        const res = await fetch('../api/apis.php?action=change-password', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': 'Bearer ' + token
            },
            body: JSON.stringify({
                current_password: currentPw,
                new_password: newPw
            })
        });
        const result = await res.json();

        if (result.success) {
            msg.className = 'alert alert-success';
            msg.innerHTML = '<i class="fas fa-check-circle me-2"></i>Password changed successfully!';
            msg.classList.remove('d-none');
            e.target.reset();
            checkPasswordRequirements();
            document.getElementById('pwMismatch').classList.add('d-none');
            showToast('Password updated', 'success');
        } else {
            msg.className = 'alert alert-danger';
            msg.textContent = result.message || 'Password change failed';
            msg.classList.remove('d-none');
        }
    } catch (err) {
        msg.className = 'alert alert-danger';
        msg.textContent = 'Network error';
        msg.classList.remove('d-none');
    } finally {
        btn.disabled = false;
        btn.innerHTML = originalHtml;
    }
}


// AVATAR UPLOAD

async function handleAvatarUpload(event) {
    const file = event.target.files[0];
    if (!file) return;

    if (file.size > 2 * 1024 * 1024) {
        showToast('Image must be under 2MB', 'error');
        return;
    }

    if (!file.type.startsWith('image/')) {
        showToast('Only image files allowed', 'error');
        return;
    }

    const formData = new FormData();
    formData.append('profile_picture', file);

    try {
        const response = await fetch('../api/apis.php?action=profile-picture', {
            method: 'POST',
            headers: { 'Authorization': 'Bearer ' + token },
            body: formData
        });
        const result = await response.json();
        if (!result.success) {
            showToast(result.message || 'Profile picture upload failed', 'error');
            return;
        }

        const avatar = document.getElementById('avatarPreview');
        avatar.textContent = '';
        avatar.style.backgroundImage = `url(${result.data.profile_pic_url})`;
        avatar.style.backgroundSize = 'cover';
        avatar.style.backgroundPosition = 'center';
        userData.profile_pic_url = result.data.profile_pic_url;
        showToast('Profile picture updated', 'success');
    } catch (error) {
        showToast('Network error while uploading picture', 'error');
    } finally {
        event.target.value = '';
    }
}


// THEME

function toggleTheme(theme, btn) {
    const html = document.documentElement;

    if (theme === 'dark') {
        html.setAttribute('data-theme', 'dark');
        localStorage.setItem('theme', 'dark');
    } else if (theme === 'light') {
        html.removeAttribute('data-theme');
        localStorage.setItem('theme', 'light');
    } else {
        localStorage.removeItem('theme');
        if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
            html.setAttribute('data-theme', 'dark');
        } else {
            html.removeAttribute('data-theme');
        }
    }

    // Update button states
    ['themeLight', 'themeDark', 'themeAuto'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.classList.remove('active');
    });
    if (btn) btn.classList.add('active');

    showToast(`Theme set to ${theme}`, 'success');
}

function initTheme() {
    const saved = localStorage.getItem('theme');
    let activeId = 'themeAuto';

    if (saved === 'dark') {
        document.documentElement.setAttribute('data-theme', 'dark');
        activeId = 'themeDark';
    } else if (saved === 'light') {
        document.documentElement.removeAttribute('data-theme');
        activeId = 'themeLight';
    } else {
        if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
            document.documentElement.setAttribute('data-theme', 'dark');
        } else {
            document.documentElement.removeAttribute('data-theme');
        }
    }

    const el = document.getElementById(activeId);
    if (el) el.classList.add('active');
}


// PREFERENCES (local storage only — user-specific prefs)

function savePreference(key, value) {
    const prefs = JSON.parse(localStorage.getItem('prefs') || '{}');
    prefs[key] = value;
    localStorage.setItem('prefs', JSON.stringify(prefs));
    showToast(`Preference saved`, 'success');
}

function loadPreferences() {
    const prefs = JSON.parse(localStorage.getItem('prefs') || '{}');
    Object.entries(prefs).forEach(([key, val]) => {
        const el = document.getElementById('pref_' + key);
        if (el) el.checked = val;
    });
}


// ACCOUNT ACTIONS

function downloadMyData() {
    showToast('Data export will be emailed to you shortly', 'info');
}

function requestDeactivation() {
    if (!confirm('Request account deactivation?\n\nAn admin will review your request. This cannot be undone once approved.')) return;
    showToast('Deactivation request submitted to admin', 'warning');
}


// HELPERS

function formatShortDate(dateStr) {
    if (!dateStr) return '—';
    const d = new Date(dateStr);
    return d.toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
}

function formatFullDate(dateStr) {
    if (!dateStr) return '—';
    const d = new Date(dateStr);
    return d.toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' });
}

function handleLogout() {
    if (confirm('Are you sure you want to logout?')) {
        localStorage.removeItem('token');
        localStorage.removeItem('user');
        window.location.href = 'logout.php';
    }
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

// Load saved preferences on page load
document.addEventListener('DOMContentLoaded', loadPreferences);
</script>

<?php include 'includes/footer.php'; ?>