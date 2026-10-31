<?php
// public/index.php - Landing Page
session_start();

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

$isLoggedIn = isset($_SESSION['user_id']);
$userRole = $_SESSION['role'] ?? 'student';
$landingPage = ($userRole === 'admin') ? 'admin.php' : 'dashboard.php';


// DYNAMIC STATS FROM DATABASE

$stats = ['students' => 0, 'instructors' => 0, 'attendance_rate' => 0, 'average_gpa' => 0];

try {
    $stats['students'] = (int)$pdo->query("SELECT COUNT(*) FROM students WHERE enrollment_status = 'active'")->fetchColumn();
    $stats['instructors'] = (int)$pdo->query("SELECT COUNT(*) FROM instructors")->fetchColumn();

    $att = $pdo->query("SELECT COUNT(*) t, SUM(CASE WHEN status='present' THEN 1 ELSE 0 END) p FROM attendance")->fetch();
    $stats['attendance_rate'] = $att['t'] > 0 ? round(($att['p'] / $att['t']) * 100, 1) : 0;

    $grades = $pdo->query("
        SELECT g.letter_grade, m.credits 
        FROM grades g JOIN modules m ON g.module_id = m.module_id 
        WHERE g.is_published = 1
    ")->fetchAll();
    $gp = ['A' => 4.0, 'B' => 3.0, 'C' => 2.0, 'D' => 1.0, 'F' => 0.0];
    $tp = 0; $tc = 0;
    foreach ($grades as $g) {
        $tp += ($gp[$g['letter_grade'] ?? 'F'] ?? 0) * ($g['credits'] ?? 1);
        $tc += $g['credits'] ?? 1;
    }
    $stats['average_gpa'] = $tc > 0 ? round($tp / $tc, 2) : 0.0;
} catch (Exception $e) {
    // keep defaults
}
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>


<!-- HERO SECTION — Uganda campus background -->

<section class="hero-section fade-in" style="position:relative; overflow:hidden;">
    <!-- Background image — Ugandan students in classroom -->
    <div style="position:absolute; inset:0; z-index:0; pointer-events:none;">
        <img 
            src="https://images.unsplash.com/photo-1580582932707-520aed937b7b?w=1920&q=80" 
            alt="Students in classroom" 
            style="width:100%; height:100%; object-fit:cover; opacity: 0.4;"
        >
        <div style="position:absolute; inset:0; background: linear-gradient(135deg, rgba(240,240,255,0.75) 0%, rgba(232,228,255,0.65) 40%, rgba(245,240,255,0.75) 100%);"></div>
    </div>

    <div class="container" style="position:relative; z-index:1;">
        <div class="row align-items-center min-vh-75">
            <div class="col-lg-6">
                <div class="hero-content">
                    <div class="hero-badge">
                        <i class="fas fa-graduation-cap me-2"></i> Academic Success Platform
                    </div>
                    <h1 class="hero-title">
                        Track Attendance, Grades &<br>
                        <span class="text-gradient">Student Growth</span>
                    </h1>
                    <p class="hero-subtitle">
                        The all-in-one platform for vocational institutions to monitor performance, 
                        identify at-risk learners, and maintain organized academic records.
                    </p>
                    
                    <div class="d-flex flex-wrap gap-3 mb-4">
                        <?php if ($isLoggedIn): ?>
                            <a href="<?php echo $landingPage; ?>" class="btn btn-primary btn-lg px-4">
                                <i class="fas fa-home me-2"></i> Go to Dashboard
                            </a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-primary btn-lg px-4">
                                <i class="fas fa-sign-in-alt me-2"></i> Get Started
                            </a>
                            <a href="register.php" class="btn btn-outline-primary btn-lg px-4">
                                <i class="fas fa-user-plus me-2"></i> Create Account
                            </a>
                        <?php endif; ?>
                        <a href="#features" class="btn btn-secondary btn-lg px-4">
                            <i class="fas fa-chevron-down me-2"></i> Explore
                        </a>
                    </div>
                    
                    <!-- Dynamic stats from DB -->
                    <div class="d-flex flex-wrap gap-4 mt-4">
                        <div>
                            <div class="fw-bold fs-4 text-primary"><?php echo $stats['students']; ?>+</div>
                            <small class="text-muted">Active Students</small>
                        </div>
                        <div>
                            <div class="fw-bold fs-4 text-success"><?php echo $stats['attendance_rate']; ?>%</div>
                            <small class="text-muted">Attendance Rate</small>
                        </div>
                        <div>
                            <div class="fw-bold fs-4 text-warning"><?php echo number_format($stats['average_gpa'], 2); ?></div>
                            <small class="text-muted">Average GPA</small>
                        </div>
                        <div>
                            <div class="fw-bold fs-4 text-purple"><?php echo $stats['instructors']; ?>+</div>
                            <small class="text-muted">Instructors</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 mt-5 mt-lg-0">
                <div class="hero-illustration">
                    <div class="dashboard-preview">
                        <div class="preview-card">
                            <div class="preview-header">
                                <div class="preview-dots">
                                    <span class="dot red"></span>
                                    <span class="dot yellow"></span>
                                    <span class="dot green"></span>
                                </div>
                                <span class="preview-title">Dashboard Overview</span>
                            </div>
                            <div class="preview-body">
                                <div class="preview-stat">
                                    <div class="preview-stat-label">Attendance</div>
                                    <div class="preview-stat-value text-success"><?php echo $stats['attendance_rate']; ?>%</div>
                                </div>
                                <div class="preview-stat">
                                    <div class="preview-stat-label">Current GPA</div>
                                    <div class="preview-stat-value text-primary"><?php echo number_format($stats['average_gpa'], 2); ?></div>
                                </div>
                                <div class="preview-progress">
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span>Performance Goal</span>
                                        <span><?php echo $stats['attendance_rate']; ?>%</span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-gradient-primary" style="width: <?php echo $stats['attendance_rate']; ?>%;"></div>
                                    </div>
                                </div>
                                <div class="preview-modules mt-3">
                                    <div class="preview-module">
                                        <span class="badge bg-primary"><?php echo $stats['students']; ?></span>
                                        <span class="small">Active Students</span>
                                    </div>
                                    <div class="preview-module">
                                        <span class="badge bg-success"><?php echo $stats['instructors']; ?></span>
                                        <span class="small">Instructors</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="floating-badge badge-1">
                            <i class="fas fa-check-circle text-success me-1"></i>
                            <span>Attendance Marked</span>
                        </div>
                        <div class="floating-badge badge-2">
                            <i class="fas fa-star text-warning me-1"></i>
                            <span>Grade Published</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section (content unchanged) -->
<section id="features" class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-kicker">Why Institutions Choose Us</span>
            <h2 class="display-6 fw-bold mt-2">Built for Real Academic Management</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">
                Everything you need to track, monitor, and improve student academic performance.
            </p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon blue mx-auto">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h5 class="feature-title">Student Visibility</h5>
                    <p class="feature-desc">
                        Students can see attendance, grade trends, and academic progress 
                        in a simple daily dashboard.
                    </p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon green mx-auto">
                        <i class="fas fa-qrcode"></i>
                    </div>
                    <h5 class="feature-title">QR Attendance Tracking</h5>
                    <p class="feature-desc">
                        Quick check-in and check-out reduce manual records and improve 
                        transparency for daily attendance.
                    </p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon purple mx-auto">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h5 class="feature-title">Performance Monitoring</h5>
                    <p class="feature-desc">
                        Instructors and admins can track GPA, module performance, and 
                        improvement areas across classes.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works (content unchanged) -->
<section id="how-it-works" class="section-padding section-soft">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-kicker">Simple & Effective</span>
            <h2 class="display-6 fw-bold mt-2">How It Works</h2>
            <p class="text-muted mx-auto" style="max-width: 500px;">
                Three simple steps to better academic visibility.
            </p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="step-card text-center">
                    <div class="step-number">01</div>
                    <div class="step-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h5 class="fw-bold mt-3">Create Account</h5>
                    <p class="text-muted">
                        Register as a student, instructor, or admin and access your 
                        personalized dashboard.
                    </p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="step-card text-center">
                    <div class="step-number">02</div>
                    <div class="step-icon">
                        <i class="fas fa-chart-simple"></i>
                    </div>
                    <h5 class="fw-bold mt-3">Track Progress</h5>
                    <p class="text-muted">
                        Review attendance, module performance, grades, and 
                        notifications from one central location.
                    </p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="step-card text-center">
                    <div class="step-number">03</div>
                    <div class="step-icon">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <h5 class="fw-bold mt-3">Improve Outcomes</h5>
                    <p class="text-muted">
                        Use data-driven insights to act early, support learners, 
                        and improve academic outcomes.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- CTA SECTION — Uganda graduation background -->

<section id="contact" class="cta-section" style="position:relative; overflow:hidden;">
    <div style="position:absolute; inset:0; z-index:0; pointer-events:none;">
        <img 
            src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?w=1920&q=80" 
            alt="Graduation ceremony" 
            style="width:100%; height:100%; object-fit:cover; opacity: 0.55;"
        >
    </div>
    <div class="container py-5 text-center" style="position:relative; z-index:1;">
        <span class="section-kicker">Ready to Get Started?</span>
        <h2 class="text-white mt-2 mb-3">
            Empower Your Academic Community Today
        </h2>
        <p class="text-white-50 mx-auto" style="max-width: 500px;">
            Bring structure, accountability, and visibility to your student 
            tracking process.
        </p>
        <div class="d-flex justify-content-center flex-wrap gap-3 mt-4">
            <?php if ($isLoggedIn): ?>
                <a href="<?php echo $landingPage; ?>" class="btn btn-light btn-lg px-5">
                    <i class="fas fa-home me-2"></i> Go to Dashboard
                </a>
            <?php else: ?>
                <a href="login.php" class="btn btn-light btn-lg px-5">
                    <i class="fas fa-sign-in-alt me-2"></i> Login
                </a>
                <a href="register.php" class="btn btn-outline-light btn-lg px-5">
                    <i class="fas fa-user-plus me-2"></i> Register
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<style>

.hero-section {
    background: linear-gradient(135deg, #f0f0ff 0%, #e8e4ff 40%, #f5f0ff 100%);
    padding: 4rem 0 5rem;
    position: relative;
    overflow: hidden;
    min-height: 90vh;
    display: flex;
    align-items: center;
}

[data-theme="dark"] .hero-section {
    background: linear-gradient(135deg, #0f0f1a 0%, #1a1a2e 40%, #2d1b3d 100%);
}

.hero-section::before {
    content: '';
    position: absolute;
    top: -40%;
    right: -10%;
    width: 500px;
    height: 500px;
    background: radial-gradient(circle, rgba(108, 99, 255, 0.08) 0%, transparent 70%);
    border-radius: 50%;
    z-index: 1;
}

.hero-section::after {
    content: '';
    position: absolute;
    bottom: -30%;
    left: -5%;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(124, 58, 237, 0.06) 0%, transparent 70%);
    border-radius: 50%;
    z-index: 1;
}

.hero-content { position: relative; z-index: 1; }
.hero-title { font-size: 3.5rem; font-weight: 800; line-height: 1.1; color: var(--gray-900); }
[data-theme="dark"] .hero-title { color: var(--white); }
.hero-subtitle { font-size: 1.15rem; color: var(--gray-600); max-width: 540px; margin-top: 1rem; margin-bottom: 1.5rem; }

/* Dashboard Preview */
.hero-illustration { position: relative; z-index: 1; }
.dashboard-preview { position: relative; padding: 1rem; }

.preview-card {
    background: var(--bg-card);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-2xl);
    overflow: hidden;
    border: 1px solid var(--border-color);
}

.preview-header {
    background: var(--gray-50);
    padding: 1rem 1.25rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    border-bottom: 1px solid var(--border-color);
}
[data-theme="dark"] .preview-header { background: var(--gray-700); }

.preview-dots { display: flex; gap: 6px; }
.preview-dots .dot { width: 12px; height: 12px; border-radius: 50%; display: inline-block; }
.preview-dots .dot.red { background: #ef4444; }
.preview-dots .dot.yellow { background: #f59e0b; }
.preview-dots .dot.green { background: #22c55e; }

.preview-title { font-size: 0.85rem; font-weight: 600; color: var(--gray-600); margin-left: 0.5rem; }
[data-theme="dark"] .preview-title { color: var(--gray-300); }

.preview-body { padding: 1.5rem; }
.preview-stat { display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0; border-bottom: 1px solid var(--border-color); }
.preview-stat:last-child { border-bottom: none; }
.preview-stat-label { color: var(--gray-500); font-size: 0.9rem; }
.preview-stat-value { font-size: 1.25rem; font-weight: 700; }
.preview-progress { margin-top: 1rem; }
.preview-modules { display: flex; gap: 1.5rem; margin-top: 1rem; }
.preview-module { display: flex; align-items: center; gap: 0.5rem; }

.floating-badge {
    position: absolute;
    padding: 0.5rem 1rem;
    background: var(--bg-card);
    border-radius: var(--radius-full);
    box-shadow: var(--shadow-lg);
    font-size: 0.8rem;
    font-weight: 500;
    animation: float 3s ease-in-out infinite;
    border: 1px solid var(--border-color);
}
.floating-badge.badge-1 { top: 5%; right: -10%; animation-delay: 0s; }
.floating-badge.badge-2 { bottom: 10%; left: -8%; animation-delay: 1.5s; }

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

.bg-gradient-primary { background: var(--primary-gradient); }
.text-purple { color: var(--purple); }

/* Responsive */
@media (max-width: 992px) {
    .hero-title { font-size: 2.8rem; }
    .hero-section { min-height: auto; padding: 3rem 0; }
    .floating-badge { display: none; }
}
@media (max-width: 768px) {
    .hero-title { font-size: 2rem; }
    .hero-subtitle { font-size: 1rem; }
    .section-padding { padding: 3rem 0; }
}
@media (max-width: 576px) {
    .hero-title { font-size: 1.75rem; }
}
</style>

<?php include 'includes/footer.php'; ?>