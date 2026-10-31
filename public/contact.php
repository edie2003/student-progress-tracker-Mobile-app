<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container py-5 fade-in">
    <div class="row g-5">
        <div class="col-lg-6">
            <span class="badge bg-primary mb-3">Contact Us</span>
            <h1 class="display-5 fw-bold text-gradient mb-3">Get in Touch</h1>
            <p class="text-muted mb-4">Have questions, feedback, or need support? We're here to help. Reach out to us through any of the channels below.</p>
            
            <div class="d-flex flex-column gap-3">
                <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3">
                    <div class="feature-icon blue" style="width: 44px; height: 44px;">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <div class="fw-bold">Email</div>
                        <div class="text-muted">kawumaedward100@gmail.com</div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3">
                    <div class="feature-icon green" style="width: 44px; height: 44px;">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div>
                        <div class="fw-bold">Phone</div>
                        <div class="text-muted">+254 777752482</div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3">
                    <div class="feature-icon orange" style="width: 44px; height: 44px;">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <div class="fw-bold">Address</div>
                        <div class="text-muted">123 Education Lane, Knowledge City, 10001</div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3">
                    <div class="feature-icon purple" style="width: 44px; height: 44px;">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <div class="fw-bold">Working Hours</div>
                        <div class="text-muted">Mon - Fri: 8:00 AM - 6:00 PM</div>
                    </div>
                </div>
            </div>
            
            <div class="mt-4">
                <div class="d-flex gap-3">
                    <a href="#" class="btn btn-outline-primary rounded-circle" style="width: 44px; height: 44px;">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="btn btn-outline-primary rounded-circle" style="width: 44px; height: 44px;">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="btn btn-outline-primary rounded-circle" style="width: 44px; height: 44px;">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="#" class="btn btn-outline-primary rounded-circle" style="width: 44px; height: 44px;">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="card shadow-lg border-0">
                <div class="card-body p-4">
                    <h5 class="card-title mb-3">Send us a Message</h5>
                    <div id="contactMessage" class="alert d-none"></div>
                    <form id="contactForm" onsubmit="handleContact(event)">
                        <div class="mb-3">
                            <label class="form-label">Your Name *</label>
                            <input type="text" class="form-control" id="contactName" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address *</label>
                            <input type="email" class="form-control" id="contactEmail" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Subject *</label>
                            <select class="form-select" id="contactSubject" required>
                                <option value="">Select a subject</option>
                                <option value="General Inquiry">General Inquiry</option>
                                <option value="Technical Support">Technical Support</option>
                                <option value="Feature Request">Feature Request</option>
                                <option value="Report Issue">Report Issue</option>
                                <option value="Partnership">Partnership</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message *</label>
                            <textarea class="form-control" id="contactMessageText" rows="4" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2" id="contactSubmitBtn">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function handleContact(event) {
    event.preventDefault();
    const btn = document.getElementById('contactSubmitBtn');
    const msgDiv = document.getElementById('contactMessage');
    
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
    btn.disabled = true;
    msgDiv.classList.add('d-none');
    
    setTimeout(() => {
        msgDiv.className = 'alert alert-success';
        msgDiv.textContent = 'Thank you! Your message has been sent. We\'ll get back to you soon.';
        msgDiv.classList.remove('d-none');
        btn.innerHTML = '<i class="fas fa-paper-plane"></i> Send Message';
        btn.disabled = false;
        document.getElementById('contactForm').reset();
    }, 2000);
}
</script>

<?php include 'includes/footer.php'; ?>