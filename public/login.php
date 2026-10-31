<?php
session_start();

if (isset($_SESSION['user_id'])) {
    $redirectPage = ($_SESSION['role'] ?? 'student') === 'admin' ? 'admin.php' : 'dashboard.php';
    header('Location: ' . $redirectPage);
    exit();
}

$logoutMessage = isset($_GET['logout']) ? 'You have been logged out successfully.' : '';
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="auth-section py-5 fade-in">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card shadow-lg border-0 overflow-hidden">
                    <!-- Decorative Header -->
                    <div class="auth-header bg-gradient-primary text-white text-center py-4">
                        <div class="auth-icon-wrapper">
                            <div class="auth-icon">
                                <i class="fas fa-sign-in-alt fa-2x"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-0">Welcome Back</h4>
                        <p class="text-white-50 small mb-0">Sign in to continue to your dashboard</p>
                    </div>
                    
                    <div class="card-body p-4 p-md-5">
                        <?php if ($logoutMessage): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i> <?php echo htmlspecialchars($logoutMessage); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                        
                        <div id="loginMessage" class="alert d-none"></div>
                        
                        <form id="loginForm" onsubmit="handleLogin(event)" class="needs-validation" novalidate>
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">
                                    <i class="fas fa-envelope text-primary me-1"></i> Email Address
                                </label>
                                <input type="email" class="form-control form-control-lg" id="email" 
                                       placeholder="Enter your email" required autocomplete="email">
                                <div class="invalid-feedback">Please enter a valid email address.</div>
                            </div>
                            
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <label for="password" class="form-label fw-semibold">
                                        <i class="fas fa-lock text-primary me-1"></i> Password
                                    </label>
                                    <a href="forgot-password.php" class="text-decoration-none small">Forgot Password?</a>
                                </div>
                                <div class="input-group input-group-lg">
                                    <input type="password" class="form-control" id="password" 
                                           placeholder="Enter your password" required autocomplete="current-password">
                                    <button type="button" class="btn btn-outline-secondary" 
                                            onclick="togglePassword('password', this)" aria-label="Show password">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div class="invalid-feedback">Please enter your password.</div>
                            </div>
                            
                            <div class="mb-3 d-flex justify-content-between align-items-center">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="remember">
                                    <label class="form-check-label small" for="remember">Remember me</label>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-lg w-100 py-2" id="loginBtn">
                                <span id="loginText"><i class="fas fa-sign-in-alt me-2"></i> Login</span>
                                <span id="loginSpinner" class="spinner-border spinner-border-sm d-none" role="status"></span>
                            </button>
                        </form>
                        
                        <div class="text-center mt-4">
                            <p class="mb-0 text-muted">
                                Don't have an account? 
                                <a href="register.php" class="fw-semibold text-decoration-none">Create one now</a>
                            </p>
                        </div>
                        
                        <div class="divider my-4">
                            <span class="text-muted small px-3 bg-white">or continue with</span>
                        </div>
                        
                        <div class="d-flex gap-3">
                            <button class="btn btn-social google flex-grow-1" onclick="alert('Google login coming soon')">
                                <i class="fab fa-google"></i> Google
                            </button>
                            <button class="btn btn-social apple flex-grow-1" onclick="alert('Apple login coming soon')">
                                <i class="fab fa-apple"></i> Apple
                            </button>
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

function handleLogin(event) {
    event.preventDefault();
    
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const messageDiv = document.getElementById('loginMessage');
    const loginBtn = document.getElementById('loginBtn');
    const spinner = document.getElementById('loginSpinner');
    const text = document.getElementById('loginText');
    
    if (!email || !password) {
        messageDiv.className = 'alert alert-danger';
        messageDiv.innerHTML = '<i class="fas fa-exclamation-circle me-2"></i> Please enter both email and password.';
        messageDiv.classList.remove('d-none');
        return;
    }
    
    spinner.classList.remove('d-none');
    text.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Logging in...';
    loginBtn.disabled = true;
    messageDiv.classList.add('d-none');
    
    fetch('../api/apis.php?action=login', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        credentials: 'same-origin',
        body: JSON.stringify({ email, password })
    })
    .then(async response => {
        const data = await response.json();
        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Invalid email or password. Please try again.');
        }
        return data;
    })
    .then(data => {
        messageDiv.className = 'alert alert-success';
        messageDiv.innerHTML = '<i class="fas fa-check-circle me-2"></i> Login successful! Redirecting...';
        messageDiv.classList.remove('d-none');

        localStorage.setItem('token', data.data.token);
        localStorage.setItem('user', JSON.stringify(data.data.user));

        const destination = data.data.user.role === 'admin' ? 'admin.php' : 'dashboard.php';
        setTimeout(() => {
            window.location.href = destination;
        }, 1000);
    })
    .catch(error => {
        messageDiv.className = 'alert alert-danger';
        messageDiv.innerHTML = '<i class="fas fa-exclamation-circle me-2"></i> ' + error.message;
        messageDiv.classList.remove('d-none');
        spinner.classList.add('d-none');
        text.innerHTML = '<i class="fas fa-sign-in-alt me-2"></i> Login';
        loginBtn.disabled = false;
    });
}

(function() {
    'use strict';
    const forms = document.querySelectorAll('.needs-validation');
    Array.prototype.slice.call(forms).forEach(function(form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
})();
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
    background-image: url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=1920&q=80');
    background-size: cover;
    background-position: center;
    opacity: 0.12;
    z-index: 0;
    pointer-events: none;
}

/* Dark mode overlay tint */
[data-theme="dark"] .auth-section::before {
    opacity: 0.08;
}

/* Ensure the form card is above the background */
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

.divider {
    display: flex;
    align-items: center;
    text-align: center;
}

.divider::before,
.divider::after {
    content: '';
    flex: 1;
    border-bottom: 1px solid var(--gray-200);
}

.divider span {
    padding: 0 1rem;
}

[data-theme="dark"] .divider span {
    background: var(--gray-800);
}

[data-theme="dark"] .divider::before,
[data-theme="dark"] .divider::after {
    border-color: var(--gray-700);
}

.btn-social {
    padding: 0.6rem 1rem;
    border-radius: var(--radius-md);
    border: 1px solid var(--border-color);
    background: var(--bg-card);
    color: var(--gray-700);
    font-weight: 500;
    transition: var(--transition);
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.btn-social:hover {
    border-color: var(--primary);
    color: var(--primary);
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.btn-social.google i { color: #DB4437; }
.btn-social.apple i { color: #555; }
</style>

<?php include 'includes/footer.php'; ?>