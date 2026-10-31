<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="auth-section py-5 fade-in">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card shadow-lg border-0 overflow-hidden">
                    <div class="auth-header bg-gradient-primary text-white text-center py-4">
                        <div class="auth-icon-wrapper">
                            <div class="auth-icon">
                                <i class="fas fa-user-plus fa-2x"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-0">Create Account</h4>
                        <p class="text-white-50 small mb-0">Join the Student Progress Tracker community</p>
                    </div>
                    
                    <div class="card-body p-4 p-md-5">
                        <div id="registerMessage" class="alert d-none"></div>
                        
                        <form id="registerForm" onsubmit="handleRegister(event)" class="needs-validation">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-user text-primary me-1"></i> Full Name
                                </label>
                                <input type="text" class="form-control form-control-lg" id="full_name" 
                                       placeholder="Enter your full name" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-envelope text-primary me-1"></i> Email Address
                                </label>
                                <input type="email" class="form-control form-control-lg" id="email" 
                                       placeholder="Enter your email" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-lock text-primary me-1"></i> Password
                                </label>
                                <div class="input-group input-group-lg">
                                    <input type="password" class="form-control" id="password" 
                                           placeholder="8-16 characters, upper/lowercase, number and symbol" required minlength="8" maxlength="16">
                                    <button type="button" class="btn btn-outline-secondary" 
                                            onclick="togglePassword('password', this)" aria-label="Show password">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div class="password-strength mt-2">
                                    <div class="progress" style="height: 4px;">
                                        <div id="strengthBar" class="progress-bar" style="width: 0%;"></div>
                                    </div>
                                    <small id="strengthText" class="text-muted">Password strength</small>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-check-circle text-primary me-1"></i> Confirm Password
                                </label>
                                <div class="input-group input-group-lg">
                                    <input type="password" class="form-control" id="confirm_password" 
                                           placeholder="Confirm your password" required>
                                    <button type="button" class="btn btn-outline-secondary" 
                                            onclick="togglePassword('confirm_password', this)" aria-label="Show password">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-user-tag text-primary me-1"></i> Register as
                                </label>
                                <select class="form-select form-select-lg" id="role">
                                    <option value="student">Student</option>
                                    <option value="instructor">Instructor</option>
                                    <option value="parent">Parent/Guardian</option>
                                </select>
                            </div>

                            <div id="parentFields" style="display:none;">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="child_reg_number">
                                        <i class="fas fa-id-card text-primary me-1"></i> Child's Registration Number
                                    </label>
                                    <input type="text" class="form-control form-control-lg text-uppercase" id="child_reg_number"
                                           placeholder="Example: REG-2026-001" autocomplete="off">
                                    <small class="text-muted">Use the exact registration number shown on the child's account.</small>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="relationship">Relationship</label>
                                    <select class="form-select form-select-lg" id="relationship">
                                        <option value="Guardian">Guardian</option>
                                        <option value="Mother">Mother</option>
                                        <option value="Father">Father</option>
                                        <option value="Relative">Relative</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="terms" required>
                                <label class="form-check-label small" for="terms">
                                    I agree to the 
                                    <a href="terms.php" target="_blank" class="text-decoration-none fw-semibold">Terms of Service</a> 
                                    and 
                                    <a href="privacy.php" target="_blank" class="text-decoration-none fw-semibold">Privacy Policy</a>
                                </label>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-lg w-100 py-2" id="registerBtn">
                                <span id="registerText"><i class="fas fa-user-plus me-2"></i> Create Account</span>
                                <span id="registerSpinner" class="spinner-border spinner-border-sm d-none" role="status"></span>
                            </button>
                        </form>
                        
                        <div class="text-center mt-4">
                            <p class="mb-0 text-muted">
                                Already have an account? 
                                <a href="login.php" class="fw-semibold text-decoration-none">Sign in here</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'fas fa-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'fas fa-eye';
    }
}

document.getElementById('password').addEventListener('input', function() {
    const password = this.value;
    const bar = document.getElementById('strengthBar');
    const text = document.getElementById('strengthText');
    let strength = 0;
    
    if (password.length >= 8) strength += 20;
    if (password.length >= 12) strength += 20;
    if (/[a-z]/.test(password)) strength += 20;
    if (/[A-Z]/.test(password)) strength += 20;
    if (/\d/.test(password)) strength += 10;
    if (/[$@#&!]/.test(password)) strength += 10;
    
    bar.style.width = strength + '%';
    bar.className = 'progress-bar ' + 
        (strength < 30 ? 'bg-danger' : 
         strength < 60 ? 'bg-warning' : 
         strength < 80 ? 'bg-info' : 'bg-success');
    
    text.textContent = strength < 30 ? 'Weak' : 
                      strength < 60 ? 'Fair' : 
                      strength < 80 ? 'Good' : 'Strong';
    text.className = strength < 30 ? 'text-danger' : 
                    strength < 60 ? 'text-warning' : 
                    strength < 80 ? 'text-info' : 'text-success';
});

document.getElementById('role').addEventListener('change', function() {
    const parentFields = document.getElementById('parentFields');
    parentFields.style.display = this.value === 'parent' ? 'block' : 'none';
    document.getElementById('child_reg_number').required = this.value === 'parent';
});

function handleRegister(event) {
    event.preventDefault();
    
    const fullName = document.getElementById('full_name').value;
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    const role = document.getElementById('role').value;
    const childRegNumber = document.getElementById('child_reg_number').value.trim();
    const relationship = document.getElementById('relationship').value;
    const messageDiv = document.getElementById('registerMessage');
    const registerBtn = document.getElementById('registerBtn');
    const spinner = document.getElementById('registerSpinner');
    const text = document.getElementById('registerText');
    
    if (role === 'parent' && !childRegNumber) {
        messageDiv.className = 'alert alert-danger';
        messageDiv.innerHTML = '<i class="fas fa-exclamation-circle me-2"></i> Enter the child registration number';
        messageDiv.classList.remove('d-none');
        return;
    }

    if (password !== confirmPassword) {
        messageDiv.className = 'alert alert-danger';
        messageDiv.innerHTML = '<i class="fas fa-exclamation-circle me-2"></i> Passwords do not match';
        messageDiv.classList.remove('d-none');
        return;
    }
    
    if (!/^(?=.{8,16}$)(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d])\S+$/.test(password)) {
        messageDiv.className = 'alert alert-danger';
        messageDiv.innerHTML = '<i class="fas fa-exclamation-circle me-2"></i> Password must be 8-16 characters and include uppercase, lowercase, a number, and a special character, with no spaces';
        messageDiv.classList.remove('d-none');
        return;
    }
    
    spinner.classList.remove('d-none');
    text.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Creating account...';
    registerBtn.disabled = true;
    messageDiv.classList.add('d-none');
    
    fetch('../api/apis.php?action=register', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            full_name: fullName,
            email,
            password,
            role,
            child_reg_number: childRegNumber,
            relationship
        })
    })
    .then(response => response.json())
    .then(data => {
        spinner.classList.add('d-none');
        text.innerHTML = '<i class="fas fa-user-plus me-2"></i> Create Account';
        registerBtn.disabled = false;
        
        if (data.success) {
            messageDiv.className = 'alert alert-success';
            messageDiv.innerHTML = '<i class="fas fa-check-circle me-2"></i> ' + (data.message || 'Account created successfully! Redirecting to login...');
            messageDiv.classList.remove('d-none');
            setTimeout(() => { window.location.href = 'login.php'; }, 2000);
        } else {
            messageDiv.className = 'alert alert-danger';
            messageDiv.innerHTML = '<i class="fas fa-exclamation-circle me-2"></i> ' + (data.message || 'Registration failed. Please try again.');
            messageDiv.classList.remove('d-none');
        }
    })
    .catch(error => {
        spinner.classList.add('d-none');
        text.innerHTML = '<i class="fas fa-user-plus me-2"></i> Create Account';
        registerBtn.disabled = false;
        messageDiv.className = 'alert alert-danger';
        messageDiv.innerHTML = '<i class="fas fa-exclamation-circle me-2"></i> Network error. Please try again.';
        messageDiv.classList.remove('d-none');
    });
}
</script>

<style>
/* Auth section with subtle background image */
.auth-section {
    min-height: calc(100vh - 200px);
    display: flex;
    align-items: center;
    position: relative;
    overflow: hidden;
}

/* Background image layer behind everything */
.auth-section::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: url('https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=1920&q=80');
    background-size: cover;
    background-position: center;
    opacity: 0.12;
    z-index: 0;
    pointer-events: none;
}

[data-theme="dark"] .auth-section::before {
    opacity: 0.08;
}

.auth-section .container {
    position: relative;
    z-index: 1;
}

/* KEEP ALL ORIGINAL STYLES */
.auth-header {
    background: var(--primary-gradient);
    position: relative;
    overflow: hidden;
}

.auth-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -30%;
    width: 200px;
    height: 200px;
    background: rgba(255,255,255,0.05);
    border-radius: 50%;
}

.auth-header::after {
    content: '';
    position: absolute;
    bottom: -40%;
    left: -20%;
    width: 150px;
    height: 150px;
    background: rgba(255,255,255,0.03);
    border-radius: 50%;
}

.auth-icon-wrapper {
    position: relative;
    z-index: 1;
}

.auth-icon {
    width: 70px;
    height: 70px;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 0.5rem;
    backdrop-filter: blur(10px);
    border: 2px solid rgba(255,255,255,0.3);
}
</style>

<?php include 'includes/footer.php'; ?>