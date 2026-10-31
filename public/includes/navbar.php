<?php
// public/includes/navbar.php - MODERN NAVBAR WITH BACK BUTTON & NEW LINKS


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = isset($_SESSION['user_id']);
$userRole = $_SESSION['role'] ?? '';
$userName = $_SESSION['full_name'] ?? 'User';
$userId = $_SESSION['user_id'] ?? 0;
$userEmail = $_SESSION['email'] ?? '';
$profilePic = null;
$currentPage = basename($_SERVER['PHP_SELF']);

// Determine if we should show back button
$noBackPages = ['index.php', 'login.php', 'register.php'];
$showBackButton = $isLoggedIn && !in_array($currentPage, $noBackPages);

// Get notifications and pending approvals
$notifications = [];
$notificationCount = 0;
$pendingApprovals = 0;

if ($isLoggedIn) {
    require_once __DIR__ . '/../../config/config.php';
    require_once __DIR__ . '/../../config/database.php';

    $profileStmt = $pdo->prepare('SELECT profile_pic FROM users WHERE user_id = ?');
    $profileStmt->execute([$userId]);
    $profilePic = $profileStmt->fetchColumn();
    
    $notificationStmt = $pdo->prepare('SELECT notification_id, type, title, message, link, is_read, created_at FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 10');
    $notificationStmt->execute([$userId]);
    $notifications = $notificationStmt->fetchAll();
    $notificationCount = count(array_filter($notifications, fn($n) => (int)$n['is_read'] === 0));
    
    // Pending approvals count (admin only)
    if ($userRole === 'admin') {
        $pendingStmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE approval_status = 'pending'");
        $pendingStmt->execute();
        $pendingApprovals = (int)$pendingStmt->fetchColumn();
    }
}

// Get page title for back button context
$pageTitles = [
    'dashboard.php' => 'Dashboard',
    'admin.php' => 'Admin Dashboard',
    'students.php' => 'Students',
    'modules.php' => 'Modules',
    'classes.php' => 'Classes',
    'subjects.php' => 'Subjects',
    'activities.php' => 'Activities',
    'assignments.php' => 'Assignments',
    'attendance.php' => 'Attendance',
    'grades.php' => 'Grades',
    'reports.php' => 'Reports',
    'settings.php' => 'Settings',
    'profile.php' => 'Profile',
    'notifications.php' => 'Notifications',
    'manage-users.php' => 'Manage Users',
    'approvals.php' => 'Approvals',
    'parent-dashboard.php' => 'Parent Dashboard',
];
$pageTitle = $pageTitles[$currentPage] ?? 'Page';
?>

<style>
/* ============================================================
   BACK BUTTON
   ============================================================ */
.back-bar {
    background: var(--bg-card);
    border-bottom: 1px solid var(--border-color);
    padding: 0.75rem 0;
    position: sticky;
    top: 68px;
    z-index: 1040;
}

.back-bar .container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
}

.back-button {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: var(--gray-100);
    color: var(--gray-800);
    border: none;
    border-radius: var(--radius-md);
    font-weight: 600;
    font-size: 0.9rem;
    cursor: pointer;
    transition: var(--transition);
    text-decoration: none;
}

.back-button:hover {
    background: var(--primary);
    color: white;
    transform: translateX(-3px);
    text-decoration: none;
}

.back-button i {
    font-size: 0.9rem;
}

.breadcrumb-current {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-weight: 600;
    color: var(--gray-700);
    font-size: 0.9rem;
}

.breadcrumb-current i {
    color: var(--primary);
}

@media (max-width: 576px) {
    .breadcrumb-current {
        display: none;
    }
    .back-bar {
        top: 60px;
    }
}
</style>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand" href="index.php">
            <img class="brand-icon" src="assets/images/student-progress-tracker.png" alt="">
            <span>ProgressTracker</span>
        </a>
        
        <!-- Mobile Toggle -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-controls="mobileMenu" aria-label="Open menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Navbar Content -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
                
                <?php if (!$isLoggedIn): ?>
                    <!-- Public Navigation -->
                    <li class="nav-item"><a class="nav-link <?php echo $currentPage === 'index.php' ? 'active' : ''; ?>" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo $currentPage === 'about.php' ? 'active' : ''; ?>" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo $currentPage === 'contact.php' ? 'active' : ''; ?>" href="contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo $currentPage === 'faq.php' ? 'active' : ''; ?>" href="faq.php">FAQ</a></li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-primary btn-sm rounded-pill" href="login.php">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-primary btn-sm rounded-pill" href="register.php">
                            <i class="fas fa-user-plus"></i> Register
                        </a>
                    </li>
                    
                <?php else: ?>
                    <!-- Authenticated Navigation -->
                    
                    <!-- ADMIN Navigation -->
                    <?php if ($userRole === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo in_array($currentPage, ['admin.php']) ? 'active' : ''; ?>" href="admin.php">
                                <i class="fas fa-gauge-high"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle <?php echo in_array($currentPage, ['manage-users.php', 'students.php', 'classes.php']) ? 'active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-users"></i> Users
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="manage-users.php"><i class="fas fa-users-cog"></i> Manage Users</a></li>
                                <li><a class="dropdown-item" href="students.php"><i class="fas fa-user-graduate"></i> Students</a></li>
                                <li><a class="dropdown-item" href="classes.php"><i class="fas fa-chalkboard"></i> Classes</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle <?php echo in_array($currentPage, ['modules.php', 'subjects.php']) ? 'active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-book"></i> Academics
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="subjects.php"><i class="fas fa-book-open"></i> Subjects</a></li>
                                <li><a class="dropdown-item" href="modules.php"><i class="fas fa-layer-group"></i> Modules</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $currentPage === 'activities.php' ? 'active' : ''; ?>" href="activities.php">
                                <i class="fas fa-calendar-star"></i> Activities
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $currentPage === 'assignments.php' ? 'active' : ''; ?>" href="assignments.php">
                                <i class="fas fa-tasks"></i> Assignments
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $currentPage === 'reports.php' ? 'active' : ''; ?>" href="reports.php">
                                <i class="fas fa-chart-bar"></i> Reports
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $currentPage === 'approvals.php' ? 'active' : ''; ?>" href="approvals.php">
                                <i class="fas fa-clipboard-check"></i> Approvals
                                <?php if ($pendingApprovals > 0): ?>
                                    <span class="badge bg-warning ms-1"><?php echo $pendingApprovals; ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                    
                    <!-- INSTRUCTOR Navigation -->
                    <?php elseif ($userRole === 'instructor'): ?>
                        <li class="nav-item"><a class="nav-link <?php echo $currentPage === 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo $currentPage === 'attendance.php' ? 'active' : ''; ?>" href="attendance.php"><i class="fas fa-calendar-check"></i> Attendance</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo $currentPage === 'grades.php' ? 'active' : ''; ?>" href="grades.php"><i class="fas fa-book"></i> Grades</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo $currentPage === 'assignments.php' ? 'active' : ''; ?>" href="assignments.php"><i class="fas fa-tasks"></i> Assignments</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo $currentPage === 'activities.php' ? 'active' : ''; ?>" href="activities.php"><i class="fas fa-calendar-star"></i> Activities</a></li>
                    
                    <!-- STUDENT Navigation -->
                    <?php elseif ($userRole === 'student'): ?>
                        <li class="nav-item"><a class="nav-link <?php echo $currentPage === 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo $currentPage === 'attendance.php' ? 'active' : ''; ?>" href="attendance.php"><i class="fas fa-calendar-check"></i> Attendance</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo $currentPage === 'grades.php' ? 'active' : ''; ?>" href="grades.php"><i class="fas fa-book"></i> Grades</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo $currentPage === 'assignments.php' ? 'active' : ''; ?>" href="assignments.php"><i class="fas fa-tasks"></i> Assignments</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo $currentPage === 'activities.php' ? 'active' : ''; ?>" href="activities.php"><i class="fas fa-calendar-star"></i> Activities</a></li>
                    
                    <!-- PARENT Navigation -->
                    <?php elseif ($userRole === 'parent'): ?>
                        <li class="nav-item"><a class="nav-link <?php echo $currentPage === 'parent-dashboard.php' ? 'active' : ''; ?>" href="parent-dashboard.php"><i class="fas fa-user-friends"></i> My Children</a></li>
                    <?php endif; ?>
                    
                    <!-- Notifications -->
                    <li class="nav-item dropdown">
                        <a href="#" class="nav-link notification-bell" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-bell bell-icon"></i>
                            <?php if ($notificationCount > 0): ?>
                                <span class="badge-dot"></span>
                            <?php endif; ?>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end notification-dropdown">
                            <div class="dropdown-header d-flex justify-content-between align-items-center py-2 px-3">
                                <strong>Notifications</strong>
                                <a href="#" class="text-primary text-decoration-none small" onclick="markNotificationsRead(event)">Mark all read</a>
                            </div>
                            <div class="dropdown-divider"></div>
                            <?php if (empty($notifications)): ?>
                                <div class="text-center text-muted py-4">No notifications yet.</div>
                            <?php else: ?>
                                <?php foreach ($notifications as $notif): ?>
                                    <a class="notification-item <?php echo (int)$notif['is_read'] === 0 ? 'unread' : ''; ?>" href="<?php echo htmlspecialchars($notif['link'] ?: 'notifications.php'); ?>">
                                        <div class="notif-icon bg-primary text-white"><i class="fas fa-bell"></i></div>
                                        <div class="notif-content">
                                            <div class="notif-title"><?php echo htmlspecialchars($notif['title']); ?></div>
                                            <div class="notif-text"><?php echo htmlspecialchars($notif['message']); ?></div>
                                            <div class="notif-time"><?php echo date('M d, H:i', strtotime($notif['created_at'])); ?></div>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <div class="dropdown-divider"></div>
                            <div class="text-center py-2">
                                <a href="notifications.php" class="text-decoration-none small">View all</a>
                            </div>
                        </div>
                    </li>
                    
                    <!-- User Dropdown -->
                    <li class="nav-item dropdown ms-lg-2">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown">
                            <div class="user-avatar" <?php echo $profilePic ? 'style="background-image:url(\'../uploads/profile_pictures/' . htmlspecialchars(rawurlencode(basename($profilePic))) . '\');background-size:cover;background-position:center;"' : ''; ?>><?php echo $profilePic ? '' : strtoupper(substr($userName, 0, 1)); ?></div>
                            <span class="d-none d-lg-inline"><?php echo htmlspecialchars($userName); ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user-circle"></i> My Profile</a></li>
                            <li><a class="dropdown-item" href="change-password.php"><i class="fas fa-key"></i> Change Password</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="#" onclick="handleLogout(); return false;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Back Button Bar -->
<?php if ($showBackButton): ?>
<div class="back-bar">
    <div class="container">
        <button class="back-button" onclick="goBack()">
            <i class="fas fa-arrow-left"></i>
            <span>Back</span>
        </button>
        <div class="breadcrumb-current">
            <i class="fas fa-file-alt"></i>
            <span><?php echo htmlspecialchars($pageTitle); ?></span>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Mobile Offcanvas Menu -->
<div class="offcanvas offcanvas-start mobile-menu" tabindex="-1" id="mobileMenu">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title"><i class="fas fa-graduation-cap me-2"></i>ProgressTracker</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <div class="mobile-menu-user mb-3">
            <div class="mobile-user-avatar" <?php echo $profilePic ? 'style="background-image:url(\'../uploads/profile_pictures/' . htmlspecialchars(rawurlencode(basename($profilePic))) . '\');background-size:cover;background-position:center;"' : ''; ?>><?php echo $profilePic ? '' : strtoupper(substr($userName, 0, 1)); ?></div>
            <span><?php echo $isLoggedIn ? htmlspecialchars($userName) : 'Welcome'; ?></span>
        </div>
        <nav class="mobile-menu-links">
            <a href="index.php"><i class="fas fa-home"></i> Home</a>
            <?php if ($isLoggedIn): ?>
                <?php if ($userRole === 'admin'): ?>
                    <a href="admin.php"><i class="fas fa-gauge-high"></i> Dashboard</a>
                    <a href="manage-users.php"><i class="fas fa-users-cog"></i> Manage Users</a>
                    <a href="students.php"><i class="fas fa-user-graduate"></i> Students</a>
                    <a href="classes.php"><i class="fas fa-chalkboard"></i> Classes</a>
                    <a href="subjects.php"><i class="fas fa-book-open"></i> Subjects</a>
                    <a href="modules.php"><i class="fas fa-layer-group"></i> Modules</a>
                    <a href="activities.php"><i class="fas fa-calendar-star"></i> Activities</a>
                    <a href="assignments.php"><i class="fas fa-tasks"></i> Assignments</a>
                    <a href="reports.php"><i class="fas fa-chart-bar"></i> Reports</a>
                    <a href="approvals.php"><i class="fas fa-clipboard-check"></i> Approvals <?php if ($pendingApprovals > 0): ?><span class="badge bg-warning ms-auto"><?php echo $pendingApprovals; ?></span><?php endif; ?></a>
                <?php elseif ($userRole === 'parent'): ?>
                    <a href="parent-dashboard.php"><i class="fas fa-user-friends"></i> My Children</a>
                <?php else: ?>
                    <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
                    <a href="attendance.php"><i class="fas fa-calendar-check"></i> Attendance</a>
                    <a href="grades.php"><i class="fas fa-book"></i> Grades</a>
                    <a href="assignments.php"><i class="fas fa-tasks"></i> Assignments</a>
                    <a href="activities.php"><i class="fas fa-calendar-star"></i> Activities</a>
                <?php endif; ?>
                <a href="notifications.php"><i class="fas fa-bell"></i> Notifications</a>
                <a href="profile.php"><i class="fas fa-user"></i> Profile</a>
                <a href="logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
            <?php else: ?>
                <a href="about.php"><i class="fas fa-info-circle"></i> About</a>
                <a href="contact.php"><i class="fas fa-envelope"></i> Contact</a>
                <a href="faq.php"><i class="fas fa-question-circle"></i> FAQ</a>
                <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                <a href="register.php"><i class="fas fa-user-plus"></i> Register</a>
            <?php endif; ?>
        </nav>
    </div>
</div>

<!-- Mobile Bottom Nav -->
<?php if ($isLoggedIn): ?>
<nav class="mobile-bottom-nav">
    <a href="<?php echo $userRole === 'admin' ? 'admin.php' : ($userRole === 'parent' ? 'parent-dashboard.php' : 'dashboard.php'); ?>">
        <i class="fas fa-home"></i><span>Home</span>
    </a>
    <a href="notifications.php">
        <i class="fas fa-bell"></i><span>Alerts</span>
        <?php if ($notificationCount > 0): ?><b><?php echo $notificationCount; ?></b><?php endif; ?>
    </a>
    <a href="profile.php"><i class="fas fa-user"></i><span>Profile</span></a>
    <button type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
        <i class="fas fa-bars"></i><span>Menu</span>
    </button>
</nav>
<?php endif; ?>

<script>
function goBack() {
    if (window.history.length > 1 && document.referrer) {
        window.history.back();
    } else {
        <?php if ($userRole === 'admin'): ?>
        window.location.href = 'admin.php';
        <?php elseif ($userRole === 'parent'): ?>
        window.location.href = 'parent-dashboard.php';
        <?php else: ?>
        window.location.href = 'dashboard.php';
        <?php endif; ?>
    }
}

function handleLogout() {
    if (confirm('Are you sure you want to logout?')) {
        localStorage.removeItem('token');
        localStorage.removeItem('user');
        window.location.href = 'logout.php';
    }
}

function markNotificationsRead(event) {
    event.preventDefault();
    fetch('../api/apis.php?action=notifications', {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'Authorization': 'Bearer ' + (localStorage.getItem('token') || '')
        },
        body: JSON.stringify({ mark_all: true })
    }).then(() => {
        document.querySelectorAll('.notification-item.unread').forEach(el => el.classList.remove('unread'));
        const dot = document.querySelector('.badge-dot');
        if (dot) dot.remove();
    });
}
</script>

<style>
.user-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: var(--primary-gradient);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
}

.notification-bell {
    position: relative;
    padding: 0.3rem 0.6rem;
    border-radius: 50%;
}

.notification-bell .badge-dot {
    position: absolute;
    top: 2px;
    right: 2px;
    width: 8px;
    height: 8px;
    background: var(--danger);
    border-radius: 50%;
    border: 2px solid var(--white);
    animation: pulse 2s infinite;
}

.notification-dropdown {
    padding: 0;
    max-height: 440px;
    overflow-y: auto;
    border-radius: var(--radius-lg);
    min-width: 360px;
}

.notification-item {
    display: flex;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    border-bottom: 1px solid var(--border-color);
    text-decoration: none;
    color: var(--gray-700);
}

.notification-item:hover { background: var(--gray-50); }
.notification-item.unread { background: rgba(108, 99, 255, 0.05); border-left: 3px solid var(--primary); }

.notif-icon { width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.notif-content { flex: 1; min-width: 0; }
.notif-title { font-weight: 600; font-size: 0.9rem; color: var(--gray-800); }
.notif-text { font-size: 0.8rem; color: var(--gray-500); }
.notif-time { font-size: 0.7rem; color: var(--gray-400); }

.mobile-menu-user { display: flex; align-items: center; gap: 0.75rem; font-weight: 600; padding: 0.5rem 0; }
.mobile-user-avatar { width: 42px; height: 42px; border-radius: 50%; display: grid; place-items: center; color: #fff; background: var(--primary-gradient); font-weight: 700; }
.mobile-menu-links { display: grid; gap: 0.25rem; }
.mobile-menu-links a { display: flex; align-items: center; gap: 0.75rem; padding: 0.7rem 0.9rem; border-radius: var(--radius-md); color: var(--gray-700); text-decoration: none; }
.mobile-menu-links a:hover { background: var(--gray-100); color: var(--primary); }
.mobile-menu-links a i { width: 1.1rem; text-align: center; }

.mobile-bottom-nav { display: none; }
@media (max-width: 991.98px) {
    .mobile-bottom-nav { display: flex; position: fixed; left: 0; right: 0; bottom: 0; z-index: 1040; justify-content: space-around; padding: 0.4rem 0.35rem; background: var(--bg-card); border-top: 1px solid var(--border-color); box-shadow: 0 -4px 18px rgba(0,0,0,0.08); }
    .mobile-bottom-nav a, .mobile-bottom-nav button { position: relative; border: 0; background: transparent; color: var(--gray-600); display: grid; gap: 0.15rem; justify-items: center; font-size: 0.7rem; text-decoration: none; padding: 0.15rem 0.8rem; }
    .mobile-bottom-nav b { position: absolute; top: -0.15rem; right: 0.25rem; min-width: 1.05rem; padding: 0.05rem 0.25rem; border-radius: 50%; background: var(--danger); color: #fff; font-size: 0.6rem; font-weight: 700; }
    body { padding-bottom: 4.25rem; }
}

@media (max-width: 768px) {
    .notification-dropdown { width: 320px; right: -60px !important; }
}
</style>