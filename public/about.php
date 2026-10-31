<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="about-section fade-in">
    <div class="container">
        <!-- Hero -->
        <div class="row align-items-center g-5 mb-5">
            <div class="col-lg-6">
                <span class="badge bg-primary mb-3">About Us</span>
                <h1 class="display-4 fw-bold text-gradient mb-3">Empowering Student Success</h1>
                <p class="lead text-muted">We're on a mission to transform how vocational institutions track, analyze, and improve student academic performance.</p>
                <p class="text-muted">Student Progress Tracker provides real-time visibility into attendance, grades, and overall progress — helping educators intervene early and students stay on track.</p>
                <div class="d-flex gap-3 mt-4">
                    <a href="#team" class="btn btn-primary"><i class="fas fa-users"></i> Meet Our Team</a>
                    <a href="contact.php" class="btn btn-outline-primary"><i class="fas fa-envelope"></i> Contact Us</a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-image">
                    <img src="assets/images/about-illustration.svg" alt="About" class="img-fluid rounded-4 shadow-lg" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22600%22 height=%22400%22 viewBox=%220 0 600 400%22%3E%3Crect width=%22600%22 height=%22400%22 fill=%22%23f0f0ff%22/%3E%3Ctext x=%22300%22 y=%22200%22 font-family=%22Inter%22 font-size=%2230%22 fill=%22%236C63FF%22 text-anchor=%22middle%22%3EStudent Progress%3C/text%3E%3Ctext x=%22300%22 y=%22240%22 font-family=%22Inter%22 font-size=%2230%22 fill=%22%236C63FF%22 text-anchor=%22middle%22%3ETracker%3C/text%3E%3C/svg%3E'">
                </div>
            </div>
        </div>
        
        <!-- Stats -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="stat-card text-center">
                    <div class="stat-icon blue mx-auto"><i class="fas fa-users"></i></div>
                    <div class="stat-value">5,000+</div>
                    <div class="stat-label">Active Students</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card text-center">
                    <div class="stat-icon green mx-auto"><i class="fas fa-chalkboard"></i></div>
                    <div class="stat-value">200+</div>
                    <div class="stat-label">Qualified Instructors</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card text-center">
                    <div class="stat-icon orange mx-auto"><i class="fas fa-book-open"></i></div>
                    <div class="stat-value">150+</div>
                    <div class="stat-label">Modules Offered</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card text-center">
                    <div class="stat-icon purple mx-auto"><i class="fas fa-check-circle"></i></div>
                    <div class="stat-value">96%</div>
                    <div class="stat-label">Student Satisfaction</div>
                </div>
            </div>
        </div>
        
        <!-- Mission & Vision -->
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="card h-100 p-4">
                    <div class="feature-icon blue" style="width: 48px; height: 48px;">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h4 class="mt-3">Our Mission</h4>
                    <p class="text-muted">To provide institutions with a comprehensive, user-friendly platform that simplifies student progress tracking, enhances academic accountability, and improves learning outcomes.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100 p-4">
                    <div class="feature-icon purple" style="width: 48px; height: 48px;">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h4 class="mt-3">Our Vision</h4>
                    <p class="text-muted">To become the leading academic progress tracking solution in vocational education across Africa, bridging the gap between students, instructors, and administrators.</p>
                </div>
            </div>
        </div>
        
        <!-- Core Values -->
        <div class="mb-5">
            <h3 class="text-center mb-4">Our Core Values</h3>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="card text-center p-3 h-100 border-0 shadow-sm">
                        <div class="feature-icon blue mx-auto" style="width: 48px; height: 48px;">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h6 class="mt-2">Integrity</h6>
                        <p class="small text-muted">We uphold the highest standards of data accuracy and privacy.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center p-3 h-100 border-0 shadow-sm">
                        <div class="feature-icon green mx-auto" style="width: 48px; height: 48px;">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h6 class="mt-2">Innovation</h6>
                        <p class="small text-muted">We continuously improve our platform with cutting-edge features.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center p-3 h-100 border-0 shadow-sm">
                        <div class="feature-icon orange mx-auto" style="width: 48px; height: 48px;">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h6 class="mt-2">Collaboration</h6>
                        <p class="small text-muted">We work closely with institutions to meet their unique needs.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center p-3 h-100 border-0 shadow-sm">
                        <div class="feature-icon pink mx-auto" style="width: 48px; height: 48px;">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h6 class="mt-2">Excellence</h6>
                        <p class="small text-muted">We strive for excellence in everything we do.</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Team Section -->
        <div id="team" class="mb-5">
            <h3 class="text-center mb-4">Meet Our Leadership Team</h3>
            <div class="team-grid">
                <div class="team-card">
                    <div class="team-avatar">JD</div>
                    <div class="team-name">John Doe</div>
                    <div class="team-role">CEO & Founder</div>
                    <div class="small text-muted mt-1">15+ years in EdTech</div>
                </div>
                <div class="team-card">
                    <div class="team-avatar" style="background: linear-gradient(135deg, #22c55e, #16a34a);">JS</div>
                    <div class="team-name">Jane Smith</div>
                    <div class="team-role">Head of Product</div>
                    <div class="small text-muted mt-1">Ex-Google, EdTech specialist</div>
                </div>
                <div class="team-card">
                    <div class="team-avatar" style="background: linear-gradient(135deg, #f59e0b, #d97706);">MK</div>
                    <div class="team-name">Michael K.</div>
                    <div class="team-role">Lead Developer</div>
                    <div class="small text-muted mt-1">Full-stack expert</div>
                </div>
                <div class="team-card">
                    <div class="team-avatar" style="background: linear-gradient(135deg, #ec4899, #db2777);">SN</div>
                    <div class="team-name">Sarah N.</div>
                    <div class="team-role">Customer Success</div>
                    <div class="small text-muted mt-1">10+ years in education</div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>