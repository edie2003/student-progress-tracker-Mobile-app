<?php
session_start();
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container py-5 fade-in">
    <div class="text-center mb-5">
        <span class="badge bg-primary mb-3">FAQ</span>
        <h1 class="display-5 fw-bold text-gradient">Frequently Asked Questions</h1>
        <p class="text-muted">Find answers to the most common questions about the Student Progress Tracker.</p>
    </div>
    
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="accordion" id="faqAccordion">
                <!-- FAQ Item 1 -->
                <div class="accordion-item border-0 shadow-sm mb-3 rounded-3 overflow-hidden">
                    <h2 class="accordion-header">
                        <button class="accordion-button fw-bold bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                            <i class="fas fa-question-circle text-primary me-2"></i>
                            What is Student Progress Tracker?
                        </button>
                    </h2>
                    <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted">
                            Student Progress Tracker is a comprehensive platform designed for vocational institutions to monitor student attendance, grades, and overall academic performance. It provides real-time insights for students, instructors, and administrators.
                        </div>
                    </div>
                </div>
                
                <!-- FAQ Item 2 -->
                <div class="accordion-item border-0 shadow-sm mb-3 rounded-3 overflow-hidden">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-bold bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                            <i class="fas fa-user-plus text-primary me-2"></i>
                            How do I create an account?
                        </button>
                    </h2>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted">
                            Click on the "Register" button in the navigation menu. Fill in your full name, email, password, and select your role (Student, Instructor, or Admin). After registration, you'll be redirected to the login page.
                        </div>
                    </div>
                </div>
                
                <!-- FAQ Item 3 -->
                <div class="accordion-item border-0 shadow-sm mb-3 rounded-3 overflow-hidden">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-bold bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                            <i class="fas fa-qrcode text-primary me-2"></i>
                            How does QR check-in work?
                        </button>
                    </h2>
                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted">
                            Instructors generate a unique QR code for each class session. Students scan the QR code using the mobile app or enter the code manually on the attendance page to check in. The system automatically records attendance with timestamp.
                        </div>
                    </div>
                </div>
                
                <!-- FAQ Item 4 -->
                <div class="accordion-item border-0 shadow-sm mb-3 rounded-3 overflow-hidden">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-bold bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                            <i class="fas fa-graduation-cap text-primary me-2"></i>
                            Who can access grades?
                        </button>
                    </h2>
                    <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted">
                            Students can view their own grades. Instructors can enter and manage grades for their modules. Parents can view their child's grades. Administrators have full access to all grades.
                        </div>
                    </div>
                </div>
                
                <!-- FAQ Item 5 -->
                <div class="accordion-item border-0 shadow-sm mb-3 rounded-3 overflow-hidden">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-bold bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                            <i class="fas fa-shield-alt text-primary me-2"></i>
                            Is my data secure?
                        </button>
                    </h2>
                    <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted">
                            Yes! We use industry-standard security measures including JWT authentication, bcrypt password hashing, PDO prepared statements to prevent SQL injection, and role-based access control. Your data is encrypted and protected.
                        </div>
                    </div>
                </div>
                
                <!-- FAQ Item 6 -->
                <div class="accordion-item border-0 shadow-sm mb-3 rounded-3 overflow-hidden">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-bold bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
                            <i class="fas fa-mobile-alt text-primary me-2"></i>
                            Is there a mobile app?
                        </button>
                    </h2>
                    <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted">
                            Yes! We have a dedicated mobile app built with Expo React Native. It's available for both iOS and Android devices, providing full access to attendance, grades, and notifications on the go.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>