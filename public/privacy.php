<?php
// public/privacy.php - PRIVACY POLICY

session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$fromApp = ($_GET['from'] ?? '') === 'app';
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container py-5 fade-in">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <!-- Header -->
            <div class="text-center mb-5">
                <span class="badge bg-primary mb-3">Legal</span>
                <h1 class="display-5 fw-bold text-gradient">Privacy Policy</h1>
                <p class="text-muted">Last updated: <?php echo date('F d, Y'); ?></p>
            </div>

            <!-- Content Card -->
            <div class="card shadow-sm">
                <div class="card-body p-4 p-md-5">
                    
                    <div class="alert alert-success mb-4">
                        <i class="fas fa-shield-alt me-2"></i>
                        <strong>Your privacy matters.</strong> This policy explains how we collect, use, and protect your data.
                    </div>

                    <section class="mb-4">
                        <h4 class="fw-bold mb-3"><i class="fas fa-info-circle text-primary me-2"></i>1. Information We Collect</h4>
                        <p class="text-muted"><strong>Personal Information:</strong></p>
                        <ul class="text-muted">
                            <li>Full name</li>
                            <li>Email address</li>
                            <li>Phone number</li>
                            <li>Date of birth</li>
                            <li>Address</li>
                            <li>Guardian information (for students)</li>
                        </ul>
                        <p class="text-muted"><strong>Academic Information:</strong></p>
                        <ul class="text-muted">
                            <li>Grades and assessments</li>
                            <li>Attendance records</li>
                            <li>Course enrollment</li>
                            <li>Assignments and submissions</li>
                        </ul>
                        <p class="text-muted"><strong>Technical Information:</strong></p>
                        <ul class="text-muted">
                            <li>IP address</li>
                            <li>Browser type</li>
                            <li>Device information</li>
                            <li>Usage patterns</li>
                        </ul>
                    </section>

                    <section class="mb-4">
                        <h4 class="fw-bold mb-3"><i class="fas fa-cogs text-primary me-2"></i>2. How We Use Your Information</h4>
                        <ul class="text-muted">
                            <li>Provide and maintain the Service</li>
                            <li>Track academic progress</li>
                            <li>Generate reports and analytics</li>
                            <li>Send notifications about grades and attendance</li>
                            <li>Communicate with parents/guardians</li>
                            <li>Improve the Service</li>
                            <li>Comply with legal obligations</li>
                        </ul>
                    </section>

                    <section class="mb-4">
                        <h4 class="fw-bold mb-3"><i class="fas fa-lock text-primary me-2"></i>3. Data Security</h4>
                        <p class="text-muted">
                            We implement industry-standard security measures to protect your personal information:
                        </p>
                        <ul class="text-muted">
                            <li><strong>Encryption:</strong> Passwords are hashed using bcrypt (cost factor 12)</li>
                            <li><strong>Authentication:</strong> JWT tokens with 7-day expiry</li>
                            <li><strong>SQL Injection Protection:</strong> PDO prepared statements</li>
                            <li><strong>Input Sanitization:</strong> All inputs are sanitized against XSS</li>
                            <li><strong>Role-Based Access:</strong> Users only access data appropriate to their role</li>
                            <li><strong>HTTPS:</strong> All communications are encrypted in transit</li>
                            <li><strong>Rate Limiting:</strong> Prevents brute force attacks</li>
                        </ul>
                    </section>

                    <section class="mb-4">
                        <h4 class="fw-bold mb-3"><i class="fas fa-share-alt text-primary me-2"></i>4. Information Sharing</h4>
                        <p class="text-muted">
                            We do NOT sell, trade, or rent your personal information. We may share information only:
                        </p>
                        <ul class="text-muted">
                            <li>With instructors to track your progress</li>
                            <li>With parents/guardians (for student accounts)</li>
                            <li>With administrators for academic management</li>
                            <li>When required by law</li>
                            <li>To protect rights and safety</li>
                        </ul>
                    </section>

                    <section class="mb-4">
                        <h4 class="fw-bold mb-3"><i class="fas fa-cookie-bite text-primary me-2"></i>5. Cookies and Tracking</h4>
                        <p class="text-muted">
                            We use cookies and similar tracking technologies to:
                        </p>
                        <ul class="text-muted">
                            <li>Keep you logged in</li>
                            <li>Remember your preferences</li>
                            <li>Analyze usage patterns</li>
                            <li>Improve user experience</li>
                        </ul>
                        <p class="text-muted">You can control cookies through your browser settings.</p>
                    </section>

                    <section class="mb-4">
                        <h4 class="fw-bold mb-3"><i class="fas fa-user-shield text-primary me-2"></i>6. Your Rights</h4>
                        <p class="text-muted">You have the right to:</p>
                        <ul class="text-muted">
                            <li><strong>Access:</strong> Request a copy of your personal data</li>
                            <li><strong>Correction:</strong> Update or correct your information</li>
                            <li><strong>Deletion:</strong> Request deletion of your account and data</li>
                            <li><strong>Portability:</strong> Receive your data in a machine-readable format</li>
                            <li><strong>Object:</strong> Object to certain processing activities</li>
                            <li><strong>Withdraw Consent:</strong> Withdraw consent at any time</li>
                        </ul>
                    </section>

                    <section class="mb-4">
                        <h4 class="fw-bold mb-3"><i class="fas fa-child text-primary me-2"></i>7. Children's Privacy</h4>
                        <p class="text-muted">
                            Our Service is designed for students of all ages, including minors. For users under 18, we require 
                            parental or guardian consent. Parents have the right to review, update, or delete their child's information.
                        </p>
                    </section>

                    <section class="mb-4">
                        <h4 class="fw-bold mb-3"><i class="fas fa-clock text-primary me-2"></i>8. Data Retention</h4>
                        <p class="text-muted">
                            We retain your personal information for as long as your account is active or as needed to provide the 
                            Service. Academic records may be retained longer to comply with educational regulations.
                        </p>
                    </section>

                    <section class="mb-4">
                        <h4 class="fw-bold mb-3"><i class="fas fa-globe text-primary me-2"></i>9. International Transfers</h4>
                        <p class="text-muted">
                            Your information may be transferred to and maintained on servers located outside your jurisdiction. 
                            We ensure appropriate safeguards are in place for such transfers.
                        </p>
                    </section>

                    <section class="mb-4">
                        <h4 class="fw-bold mb-3"><i class="fas fa-sync-alt text-primary me-2"></i>10. Updates to This Policy</h4>
                        <p class="text-muted">
                            We may update this Privacy Policy from time to time. We will notify you of any material changes 
                            by posting the new policy on this page and updating the "Last updated" date.
                        </p>
                    </section>

                    <section class="mb-4">
                        <h4 class="fw-bold mb-3"><i class="fas fa-envelope text-primary me-2"></i>11. Contact Us</h4>
                        <p class="text-muted">
                            For privacy-related questions or to exercise your rights, contact our Data Protection Officer:
                        </p>
                        <ul class="text-muted">
                            <li><i class="fas fa-envelope me-2"></i>privacy@studentprogresstracker.com</li>
                            <li><i class="fas fa-phone me-2"></i>+256 (0) 709042834</li>
                        </ul>
                    </section>

                    <hr class="my-4">

                    <div class="text-center">
                        <a href="<?php echo $fromApp ? '#' : 'register.php'; ?>"<?php echo $fromApp ? ' onclick="window.history.back(); return false;"' : ''; ?> class="btn btn-primary">
                            <i class="fas fa-arrow-left me-2"></i><?php echo $fromApp ? 'Back to App' : 'Back to Register'; ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>