<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Custom JS -->
<script src="assets/js/app.js"></script>

<!-- Modern Footer -->
<footer class="footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <h5>
                    <i class="fas fa-graduation-cap me-2"></i>
                    ProgressTracker
                </h5>
                <p class="small">Empowering vocational institutions with real-time student progress tracking, attendance management, and academic performance analytics.</p>
                <div class="d-flex gap-3 mt-3">
                    <a href="#" class="text-white-50"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="text-white-50"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-white-50"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="text-white-50"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            
            <div class="col-lg-2 col-md-6">
                <h6 class="text-white">Quick Links</h6>
                <ul class="list-unstyled small">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="faq.php">FAQ</a></li>
                </ul>
            </div>
            
            <div class="col-lg-2 col-md-6">
                <h6 class="text-white">Features</h6>
                <ul class="list-unstyled small">
                    <li><a href="attendance.php">Attendance</a></li>
                    <li><a href="grades.php">Grades</a></li>
                    <li><a href="reports.php">Reports</a></li>
                    <li><a href="dashboard.php">Dashboard</a></li>
                </ul>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <h6 class="text-white">Stay Updated</h6>
                <p class="small">Subscribe to our newsletter for updates and new features.</p>
                <div class="input-group">
                    <input type="email" class="form-control form-control-sm bg-dark border-secondary text-white" placeholder="Your email">
                    <button class="btn btn-primary btn-sm" type="button">Subscribe</button>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="row align-items-center">
                <div class="col-md-6 text-md-start text-center small">
                    &copy; <?php echo date('Y'); ?> Student Progress Tracker. All rights reserved.
                </div>
                <div class="col-md-6 text-md-end text-center small">
                    <a href="privacy.php" class="text-white-50 text-decoration-none me-2">Privacy Policy</a>
                    <a href="terms.php" class="text-white-50 text-decoration-none me-2">Terms of Service</a>
                    <a href="faq.php" class="text-white-50 text-decoration-none">FAQ</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Toast Container -->
<div class="toast-container" id="toastContainer"></div>

<style>
.footer a { color: var(--gray-400); text-decoration: none; transition: var(--transition); }
.footer a:hover { color: var(--white); }
.footer .input-group .form-control { border-color: rgba(255,255,255,0.1); }
.footer .input-group .form-control:focus { border-color: var(--primary); box-shadow: none; }

.toast-container {
    position: fixed;
    top: 1.5rem;
    right: 1.5rem;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    max-width: 420px;
    width: 100%;
}

.toast-custom {
    background: var(--bg-card);
    border-radius: var(--radius-md);
    box-shadow: var(--shadow-xl);
    padding: 1rem 1.25rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    animation: slideDown 0.3s ease;
    border-left: 4px solid var(--primary);
}

.toast-custom .toast-icon { font-size: 1.25rem; flex-shrink: 0; }
.toast-custom .toast-message { flex: 1; font-weight: 500; color: var(--gray-800); }
.toast-custom .toast-close { cursor: pointer; color: var(--gray-400); transition: var(--transition); font-size: 1.1rem; }
.toast-custom .toast-close:hover { color: var(--gray-600); }

.toast-custom.success { border-color: var(--success); }
.toast-custom.error { border-color: var(--danger); }
.toast-custom.warning { border-color: var(--warning); }
.toast-custom.info { border-color: var(--info); }

@keyframes slideDown {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

</body>
</html>