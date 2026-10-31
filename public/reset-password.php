<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';

$token = trim($_GET['token'] ?? $_POST['token'] ?? '');
$resetCode = trim($_GET['reset_code'] ?? $_POST['reset_code'] ?? '');
$email = strtolower(trim($_GET['email'] ?? $_POST['email'] ?? ''));
$message = '';
$messageType = 'danger';
$reset = null;

if (isset($_GET['requested']) && isValidEmail($email)) {
    $message = 'A six-digit reset code was sent to your email. Enter it below to continue.';
    $messageType = 'success';
}

// Validate token format (64 hex characters = SHA-256 hash)
if (preg_match('/^[a-f0-9]{64}$/', $token)) {
    $stmt = $pdo->prepare('SELECT token_id, user_id FROM password_reset_tokens WHERE token_hash = ? AND used_at IS NULL AND expires_at > NOW() LIMIT 1');
    $stmt->execute([hash('sha256', $token)]);
    $reset = $stmt->fetch();
} elseif (preg_match('/^\d{6}$/', $resetCode) && isValidEmail($email)) {
    $stmt = $pdo->prepare('SELECT t.token_id, t.user_id, t.reset_code_hash, t.reset_code_attempts FROM password_reset_tokens t JOIN users u ON u.user_id = t.user_id WHERE u.email = ? AND u.is_active = 1 AND t.used_at IS NULL AND t.expires_at > NOW() ORDER BY t.created_at DESC LIMIT 1');
    $stmt->execute([$email]);
    $candidate = $stmt->fetch();
    if ($candidate && (int) $candidate['reset_code_attempts'] >= 5) {
        $message = 'Too many failed code attempts. Please request a new code.';
    } elseif ($candidate && hash_equals(hash('sha256', $resetCode), $candidate['reset_code_hash'] ?? '')) {
        $reset = $candidate;
    } elseif ($candidate) {
        $pdo->prepare('UPDATE password_reset_tokens SET reset_code_attempts = reset_code_attempts + 1 WHERE token_id = ?')->execute([$candidate['token_id']]);
        $message = 'Invalid or expired reset code.';
    }
}

if (!$reset) {
    $message = $message ?: 'This password reset link or code is invalid or has expired.';
    $messageType = 'danger';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && ($token !== '' || isset($_POST['password']))) {
    $password = $_POST['password'] ?? '';
    $confirmation = $_POST['confirm_password'] ?? '';

    // Validate password
    if (!isValidPassword($password)) {
        $message = 'Password must be 8-16 characters and include uppercase, lowercase, a number, and a special character, with no spaces.';
        $messageType = 'danger';
    } elseif ($password !== $confirmation) {
        $message = 'Passwords do not match.';
        $messageType = 'danger';
    } else {
        $pdo->beginTransaction();
        try {
            // Update user's password
            $stmt = $pdo->prepare('UPDATE users SET password_hash = ?, updated_at = NOW() WHERE user_id = ? AND is_active = 1');
            $stmt->execute([hashPassword($password), $reset['user_id']]);
            
            // Mark token as used
            $stmt = $pdo->prepare('UPDATE password_reset_tokens SET used_at = NOW() WHERE token_id = ?');
            $stmt->execute([$reset['token_id']]);
            
            // Delete any other unused tokens for this user
            $pdo->prepare('DELETE FROM password_reset_tokens WHERE user_id = ? AND token_id <> ?')->execute([$reset['user_id'], $reset['token_id']]);
            
            $pdo->commit();
            $message = 'Your password has been reset successfully. You can now log in.';
            $messageType = 'success';
            $reset = null;
        } catch (Throwable $exception) {
            $pdo->rollBack();
            error_log('Password reset update failed: ' . $exception->getMessage());
            $message = 'Unable to reset your password right now. Please try again.';
            $messageType = 'danger';
        }
    }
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
                                <i class="fas fa-shield-alt fa-2x"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-0">Reset Password</h4>
                        <p class="text-white-50 small mb-0">Create a strong new password for your account.</p>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <?php if ($message): ?>
                            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                                <i class="fas <?php echo $messageType === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?> me-2"></i>
                                <?php echo htmlspecialchars($message); ?>
                                <?php if ($messageType !== 'success'): ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!$reset && $_SERVER['REQUEST_METHOD'] !== 'POST'): ?>
                            <form method="post" action="reset-password.php" class="needs-validation" novalidate>
                                <div class="mb-3">
                                    <label for="email" class="form-label fw-semibold">Email Address</label>
                                    <input type="email" class="form-control form-control-lg" id="email" name="email" required autocomplete="email" value="<?php echo htmlspecialchars($email); ?>" placeholder="Enter your email">
                                </div>
                                <div class="mb-3">
                                    <label for="reset_code" class="form-label fw-semibold">Six-Digit Code</label>
                                    <input type="text" class="form-control form-control-lg text-center" id="reset_code" name="reset_code" required inputmode="numeric" pattern="[0-9]{6}" maxlength="6" placeholder="000000">
                                </div>
                                <button type="submit" class="btn btn-primary btn-lg w-100 py-2">Verify Code</button>
                            </form>
                        <?php elseif ($reset): ?>
                            <form method="post" action="reset-password.php" class="needs-validation" novalidate>
                                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                                <input type="hidden" name="reset_code" value="<?php echo htmlspecialchars($resetCode); ?>">
                                <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">
                                
                                <div class="mb-3">
                                    <label for="password" class="form-label fw-semibold">
                                        <i class="fas fa-lock text-primary me-1"></i> New Password
                                    </label>
                                    <div class="input-group input-group-lg">
                                        <input type="password" class="form-control" id="password" name="password" 
                                               required minlength="8" maxlength="16" autocomplete="new-password"
                                               placeholder="Enter new password">
                                        <button type="button" class="btn btn-outline-secondary" 
                                                onclick="togglePassword('password', this)" aria-label="Show password">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    <div class="form-text text-muted small">
                                        8-16 characters with uppercase, lowercase, number, and special character.
                                    </div>
                                    <div class="password-strength mt-2">
                                        <div class="progress" style="height: 4px;">
                                            <div id="strengthBar" class="progress-bar" style="width: 0%;"></div>
                                        </div>
                                        <small id="strengthText" class="text-muted">Enter a password to check strength</small>
                                    </div>
                                    <div class="invalid-feedback">Please enter a valid password.</div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="confirm_password" class="form-label fw-semibold">
                                        <i class="fas fa-check-circle text-primary me-1"></i> Confirm Password
                                    </label>
                                    <div class="input-group input-group-lg">
                                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                                               required maxlength="16" autocomplete="new-password"
                                               placeholder="Confirm your password">
                                        <button type="button" class="btn btn-outline-secondary" 
                                                onclick="togglePassword('confirm_password', this)" aria-label="Show password">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    <div class="invalid-feedback">Please confirm your password.</div>
                                </div>
                                
                                <button type="submit" class="btn btn-primary btn-lg w-100 py-2" id="resetBtn">
                                    <i class="fas fa-check me-2"></i> Reset Password
                                </button>
                            </form>
                        <?php elseif ($messageType === 'success'): ?>
                            <div class="text-center py-3">
                                <div class="mb-3">
                                    <i class="fas fa-check-circle text-success fa-4x"></i>
                                </div>
                                <p class="text-muted">Your password has been reset successfully.</p>
                                <a href="login.php" class="btn btn-primary btn-lg w-100">
                                    <i class="fas fa-sign-in-alt me-2"></i> Go to Login
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!$reset && $messageType !== 'success'): ?>
                            <div class="text-center mt-3">
                                <a href="forgot-password.php" class="text-decoration-none">
                                    <i class="fas fa-arrow-left me-1"></i> Request a new reset link
                                </a>
                            </div>
                            <div class="text-center mt-2">
                                <a href="login.php" class="text-decoration-none">
                                    <i class="fas fa-sign-in-alt me-1"></i> Back to Login
                                </a>
                            </div>
                        <?php endif; ?>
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

// Password strength checker
const passwordInput = document.getElementById('password');
if (passwordInput) passwordInput.addEventListener('input', function() {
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

// Bootstrap validation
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

// Password match validation on form submit
document.querySelector('form')?.addEventListener('submit', function(e) {
    const password = document.getElementById('password');
    const confirm = document.getElementById('confirm_password');
    if (password && confirm && password.value !== confirm.value) {
        e.preventDefault();
        confirm.setCustomValidity('Passwords do not match');
        confirm.reportValidity();
    } else if (confirm) {
        confirm.setCustomValidity('');
    }
});
</script>

<style>
.auth-section {
    min-height: calc(100vh - 200px);
    display: flex;
    align-items: center;
}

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

.password-strength .progress {
    height: 4px;
    border-radius: var(--radius-full);
    background: var(--gray-200);
}

.password-strength .progress-bar {
    transition: var(--transition);
    border-radius: var(--radius-full);
}
</style>

<?php include 'includes/footer.php'; ?>