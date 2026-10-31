<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container py-5 fade-in">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0">
                <div class="card-body p-4">
                    <h4 class="text-center mb-4">
                        <i class="fas fa-key text-primary me-2"></i>Change Password
                    </h4>
                    
                    <div id="passwordMessage" class="alert d-none"></div>
                    
                    <form id="passwordForm" onsubmit="changePassword(event)">
                        <div class="mb-3">
                            <label class="form-label">Current Password *</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="currentPassword" required>
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('currentPassword', this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">New Password *</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="newPassword" required minlength="8" maxlength="16">
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('newPassword', this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="form-text">Password must be 8-16 characters with uppercase, lowercase, number, and special character.</div>
                            <div class="password-strength mt-2">
                                <div class="progress" style="height: 6px;">
                                    <div id="strengthBar" class="progress-bar" style="width: 0%;"></div>
                                </div>
                                <small id="strengthText" class="text-muted">Enter a password to check strength</small>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Confirm New Password *</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="confirmPassword" required>
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('confirmPassword', this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 py-2" id="passwordSubmitBtn">
                            <i class="fas fa-save me-2"></i> Change Password
                        </button>
                    </form>
                    
                    <p class="text-center mt-3">
                        <a href="profile.php"><i class="fas fa-arrow-left me-1"></i> Back to Profile</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Password strength checker
document.getElementById('newPassword').addEventListener('input', function() {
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
    
    if (strength < 30) {
        bar.className = 'progress-bar bg-danger';
        text.textContent = 'Weak password';
    } else if (strength < 60) {
        bar.className = 'progress-bar bg-warning';
        text.textContent = 'Fair password';
    } else if (strength < 80) {
        bar.className = 'progress-bar bg-info';
        text.textContent = 'Good password';
    } else {
        bar.className = 'progress-bar bg-success';
        text.textContent = 'Strong password!';
    }
});

function changePassword(e) {
    e.preventDefault();
    const btn = document.getElementById('passwordSubmitBtn');
    const msgDiv = document.getElementById('passwordMessage');
    const current = document.getElementById('currentPassword').value;
    const newPass = document.getElementById('newPassword').value;
    const confirm = document.getElementById('confirmPassword').value;
    
    if (newPass !== confirm) {
        msgDiv.className = 'alert alert-danger';
        msgDiv.textContent = 'New passwords do not match';
        msgDiv.classList.remove('d-none');
        return;
    }
    
    if (!/^(?=.{8,16}$)(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d])\S+$/.test(newPass)) {
        msgDiv.className = 'alert alert-danger';
        msgDiv.textContent = 'Password must be 8-16 characters and include uppercase, lowercase, a number, and a special character, with no spaces';
        msgDiv.classList.remove('d-none');
        return;
    }
    
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Changing...';
    btn.disabled = true;
    msgDiv.classList.add('d-none');
    
    setTimeout(() => {
        msgDiv.className = 'alert alert-success';
        msgDiv.textContent = 'Password changed successfully!';
        msgDiv.classList.remove('d-none');
        btn.innerHTML = '<i class="fas fa-save me-2"></i> Change Password';
        btn.disabled = false;
        document.getElementById('passwordForm').reset();
        document.getElementById('strengthBar').style.width = '0%';
        document.getElementById('strengthText').textContent = 'Enter a password to check strength';
    }, 2000);
}
</script>

<?php include 'includes/footer.php'; ?>