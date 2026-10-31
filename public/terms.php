<?php
// public/terms.php - TERMS OF SERVICE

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
                <h1 class="display-5 fw-bold text-gradient">Terms of Service</h1>
                <p class="text-muted">Last updated: <?php echo date('F d, Y'); ?></p>
            </div>

            <!-- Content Card -->
            <div class="card shadow-sm">
                <div class="card-body p-4 p-md-5">
                    
                    <div class="alert alert-info mb-4">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Please read these Terms of Service carefully</strong> before using the Student Progress Tracker platform.
                    </div>

                    <section class="mb-4">
                        <h4 class="fw-bold mb-3"><i class="fas fa-check-circle text-primary me-2"></i>1. Acceptance of Terms</h4>
                        <p class="text-muted">
                            By accessing or using the Student Progress Tracker platform ("the Service"), you agree to be bound by these 
                            Terms of Service. If you do not agree to these terms, please do not use the Service.
                        </p>
                    </section>

                    <section class="mb-4">
                        <h4 class="fw-bold mb-3"><i class="fas fa-user-check text-primary me-2"></i>2. User Accounts</h4>
                        <p class="text-muted">
                            To use certain features of the Service, you must register for an account. You agree to:
                        </p>
                        <ul class="text-muted">
                            <li>Provide accurate and complete registration information</li>
                            <li>Maintain the security of your account credentials</li>
                            <li>Notify us immediately of any unauthorized use of your account</li>
                            <li>Be responsible for all activities that occur under your account</li>
                        </ul>
                    </section>

                    <section class="mb-4">
                        <h4 class="fw-bold mb-3"><i class="fas fa-shield-alt text-primary me-2"></i>3. Privacy and Data Protection</h4>
                        <p class="text-muted">
                            Your privacy is important to us. We collect and process personal information in accordance with our 
                            <a href="privacy.php<?php echo $fromApp ? '?from=app' : ''; ?>" class="text-decoration-none fw-semibold">Privacy Policy</a>. By using the Service, 
                            you consent to such processing.
                        </p>
                    </section>

                    <section class="mb-4">
                        <h4 class="fw-bold mb-3"><i class="fas fa-user-graduate text-primary me-2"></i>4. Acceptable Use</h4>
                        <p class="text-muted">You agree NOT to:</p>
                        <ul class="text-muted">
                            <li>Use the Service for any unlawful purpose</li>
                            <li>Attempt to gain unauthorized access to any part of the Service</li>
                            <li>Interfere with or disrupt the Service or servers</li>
                            <li>Impersonate any person or entity</li>
                            <li>Upload viruses or malicious code</li>
                            <li>Collect or harvest information about other users</li>
                        </ul>
                    </section>

                    <section class="mb-4">
                        <h4 class="fw-bold mb-3"><i class="fas fa-book text-primary me-2"></i>5. Academic Records</h4>
                        <p class="text-muted">
                            All academic records, grades, attendance, and related data are the property of the educational institution. 
                            The Service provides a platform to manage this information. We do not own or claim rights to academic data.
                        </p>
                    </section>

                    <section class="mb-4">
                        <h4 class="fw-bold mb-3"><i class="fas fa-copyright text-primary me-2"></i>6. Intellectual Property</h4>
                        <p class="text-muted">
                            The Service and its original content, features, and functionality are owned by the Student Progress Tracker 
                            and are protected by international copyright, trademark, and other intellectual property laws.
                        </p>
                    </section>

                    <section class="mb-4">
                        <h4 class="fw-bold mb-3"><i class="fas fa-ban text-primary me-2"></i>7. Termination</h4>
                        <p class="text-muted">
                            We may terminate or suspend your account immediately, without prior notice, for conduct that we believe 
                            violates these Terms of Service or is harmful to other users, us, or third parties.
                        </p>
                    </section>

                    <section class="mb-4">
                        <h4 class="fw-bold mb-3"><i class="fas fa-exclamation-triangle text-primary me-2"></i>8. Disclaimer</h4>
                        <p class="text-muted">
                            The Service is provided on an "AS IS" and "AS AVAILABLE" basis. We make no warranties, expressed or implied, 
                            regarding the operation of the Service or the information, content, or materials included.
                        </p>
                    </section>

                    <section class="mb-4">
                        <h4 class="fw-bold mb-3"><i class="fas fa-balance-scale text-primary me-2"></i>9. Limitation of Liability</h4>
                        <p class="text-muted">
                            In no event shall Student Progress Tracker, its directors, employees, or agents be liable for any indirect, 
                            incidental, special, consequential, or punitive damages arising out of your use of the Service.
                        </p>
                    </section>

                    <section class="mb-4">
                        <h4 class="fw-bold mb-3"><i class="fas fa-edit text-primary me-2"></i>10. Changes to Terms</h4>
                        <p class="text-muted">
                            We reserve the right to modify these terms at any time. We will notify users of any material changes. 
                            Your continued use of the Service after changes constitutes acceptance of the new terms.
                        </p>
                    </section>

                    <section class="mb-4">
                        <h4 class="fw-bold mb-3"><i class="fas fa-envelope text-primary me-2"></i>11. Contact Information</h4>
                        <p class="text-muted">
                            Questions about these Terms? Contact us at:
                        </p>
                        <ul class="text-muted">
                            <li><i class="fas fa-envelope me-2"></i>legal@studentprogresstracker.com</li>
                            <li><i class="fas fa-phone me-2"></i>+256 (0) 700 000 000</li>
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