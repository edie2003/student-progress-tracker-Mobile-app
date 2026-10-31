<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';
require_once __DIR__ . '/../config/email.php';
require_once __DIR__ . '/../config/functions.php';

$message = '';
$messageType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $message = 'If an account exists for that email, a password reset link has been sent.';

    if (!isValidEmail($email)) {
        $message = 'Please enter a valid email address.';
        $messageType = 'danger';
    } else {
        $stmt = $pdo->prepare('SELECT user_id, full_name, email FROM users WHERE email = ? AND is_active = 1 LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            $rawToken = bin2hex(random_bytes(32));
            $tokenHash = hash('sha256', $rawToken);
            $resetCode = generateResetCode();
            $resetCodeHash = hash('sha256', $resetCode);

            $pdo->prepare('DELETE FROM password_reset_tokens WHERE user_id = ? OR expires_at < NOW()')->execute([$user['user_id']]);
            $stmt = $pdo->prepare('INSERT INTO password_reset_tokens (user_id, token_hash, reset_code_hash, reset_code_attempts, expires_at, ip_address, user_agent) VALUES (?, ?, ?, 0, DATE_ADD(NOW(), INTERVAL 1 HOUR), ?, ?)');
            $stmt->execute([
                $user['user_id'],
                $tokenHash,
                $resetCodeHash,
                $_SERVER['REMOTE_ADDR'] ?? null,
                substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255)
            ]);

            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $resetLink = $scheme . '://' . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/reset-password.php?token=' . urlencode($rawToken);
            $safeName = htmlspecialchars($user['full_name'], ENT_QUOTES, 'UTF-8');
            $safeLink = htmlspecialchars($resetLink, ENT_QUOTES, 'UTF-8');
            $emailHtml = "<!doctype html><html><body style='font-family:Inter,sans-serif;background:#f5f5f5;padding:20px'><div style='max-width:600px;margin:auto;background:#fff;padding:30px;border-radius:12px;box-shadow:0 4px 16px rgba(0,0,0,0.08)'><div style='text-align:center;margin-bottom:20px'><span style='background:linear-gradient(135deg,#6C63FF,#7C3AED);color:#fff;padding:10px 20px;border-radius:8px;font-weight:700'>Student Progress Tracker</span></div><h2 style='color:#2D2B4A'>Dear {$safeName},</h2><p>We received a request to reset your password. Choose either option below:</p><p style='text-align:center;margin:30px 0'><a href='{$safeLink}' style='background:linear-gradient(135deg,#6C63FF,#7C3AED);color:#fff;padding:12px 30px;text-decoration:none;border-radius:6px;font-weight:600'>Reset Password</a></p><hr><p style='text-align:center'>Or enter this six-digit code on the reset page:</p><p style='text-align:center;background:#f5f5fa;border:2px dashed #6C63FF;border-radius:8px;padding:18px;font-size:32px;letter-spacing:8px;font-weight:800;color:#6C63FF;font-family:Courier New,monospace'>{$resetCode}</p><p>This link and code expire in <strong>1 hour</strong> and can only be used once. If you did not request this, you can safely ignore this email.</p><hr><p style='color:#6c757d;font-size:12px'>This is an automated message from Student Progress Tracker.</p></div></body></html>";

            if (!sendSystemEmail($user['email'], 'Password Reset Request - Student Progress Tracker', $emailHtml)) {
                error_log('Password reset email could not be sent for user_id ' . $user['user_id']);
            }
        }

        header('Location: reset-password.php?email=' . urlencode($email) . '&requested=1');
        exit();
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
                                <i class="fas fa-key fa-2x"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-0">Forgot Password?</h4>
                        <p class="text-white-50 small mb-0">We will send a secure reset link to your email.</p>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <?php if ($message): ?>
                            <div class="alert alert-<?php echo $messageType; ?>"><?php echo htmlspecialchars($message); ?></div>
                        <?php endif; ?>
                        <form method="post" action="forgot-password.php">
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">
                                    <i class="fas fa-envelope text-primary me-1"></i>Email Address
                                </label>
                                <input type="email" class="form-control form-control-lg" id="email" name="email" required autocomplete="email" placeholder="Enter your email">
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="fas fa-paper-plane me-2"></i>Send Reset Link
                            </button>
                        </form>
                        <p class="text-center mt-4 mb-0">
                            <a href="login.php" class="text-decoration-none"><i class="fas fa-arrow-left me-1"></i> Back to Login</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>