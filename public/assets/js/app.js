
// STUDENT PROGRESS TRACKER - Main JavaScript



// NAVBAR TOGGLE

document.addEventListener('DOMContentLoaded', function() {
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');

    if (navToggle && navMenu) {
        navToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
        });
    }

    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth <= 768) {
                navMenu.classList.remove('active');
            }
        });
    });
});


// FORM VALIDATION

function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return true;

    const inputs = form.querySelectorAll('input[required], select[required]');
    let isValid = true;

    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.style.borderColor = '#ef4444';
            isValid = false;
        } else {
            input.style.borderColor = '#22c55e';
        }
    });

    return isValid;
}


// PASSWORD STRENGTH INDICATOR

function checkPasswordStrength(password) {
    let strength = 0;
    if (password.length >= 8) strength += 20;
    if (password.length >= 12) strength += 20;
    if (/[a-z]/.test(password)) strength += 20;
    if (/[A-Z]/.test(password)) strength += 20;
    if (/\d/.test(password)) strength += 10;
    if (/[$@#&!]/.test(password)) strength += 10;
    return strength;
}


// API HELPER

function apiRequest(action, method = 'GET', data = null, token = null) {
    const url = `/student-progress-tracker/api/apis.php?action=${action}`;
    const options = {
        method: method,
        headers: {
            'Content-Type': 'application/json'
        }
    };

    if (token) {
        options.headers['Authorization'] = `Bearer ${token}`;
    }

    if (data) {
        options.body = JSON.stringify(data);
    }

    return fetch(url, options)
        .then(response => response.json())
        .catch(error => {
            console.error('API Error:', error);
            return { success: false, message: 'Network error' };
        });
}


// TOAST NOTIFICATION

function showNotification(message, type = 'info') {
    const colors = {
        success: '#22c55e',
        error: '#ef4444',
        info: '#6C63FF',
        warning: '#f59e0b'
    };

    const container = document.getElementById('toastContainer');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = 'toast-custom ' + type;
    
    const icons = {
        success: 'fa-check-circle',
        error: 'fa-exclamation-circle',
        info: 'fa-info-circle',
        warning: 'fa-exclamation-triangle'
    };

    toast.innerHTML = `
        <div class="toast-icon" style="color: ${colors[type]}">
            <i class="fas ${icons[type]}"></i>
        </div>
        <div class="toast-message">${message}</div>
        <div class="toast-close" onclick="this.parentElement.remove()">
            <i class="fas fa-times"></i>
        </div>
    `;

    container.appendChild(toast);

    setTimeout(() => {
        if (toast.parentElement) {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(100%)';
            setTimeout(() => {
                if (toast.parentElement) {
                    toast.remove();
                }
            }, 300);
        }
    }, 4000);
}


// CONFIRM DIALOG

function confirmAction(message, callback) {
    const overlay = document.createElement('div');
    overlay.className = 'confirm-overlay';
    overlay.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 10000;
        animation: fadeIn 0.2s ease;
    `;

    const dialog = document.createElement('div');
    dialog.style.cssText = `
        background: var(--bg-card);
        border-radius: var(--radius-lg);
        padding: 30px;
        max-width: 400px;
        width: 90%;
        text-align: center;
        box-shadow: var(--shadow-2xl);
        animation: scaleIn 0.2s ease;
        border: 1px solid var(--border-color);
    `;
    dialog.innerHTML = `
        <h4 style="margin-top: 0; color: var(--gray-900);">${message}</h4>
        <div style="display: flex; gap: 12px; justify-content: center; margin-top: 20px;">
            <button onclick="this.closest('.confirm-overlay').remove()" 
                    style="padding: 10px 30px; border: 1px solid var(--border-color); background: transparent; border-radius: var(--radius-md); cursor: pointer; font-weight: 500; color: var(--gray-700);">
                Cancel
            </button>
            <button onclick="this.closest('.confirm-overlay').remove(); window._confirmCallback && window._confirmCallback();" 
                    style="padding: 10px 30px; border: none; background: var(--danger); color: white; border-radius: var(--radius-md); cursor: pointer; font-weight: 500;">
                Confirm
            </button>
        </div>
    `;

    overlay.appendChild(dialog);
    document.body.appendChild(overlay);

    window._confirmCallback = callback;

    overlay.addEventListener('click', function(e) {
        if (e.target === this) {
            this.remove();
        }
    });
}


// ADD ANIMATION STYLES

const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes scaleIn {
        from { transform: scale(0.9); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
`;
document.head.appendChild(style);


// TOGGLE PASSWORD VISIBILITY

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


// EXPOSE TO GLOBAL SCOPE

window.validateForm = validateForm;
window.checkPasswordStrength = checkPasswordStrength;
window.apiRequest = apiRequest;
window.showNotification = showNotification;
window.confirmAction = confirmAction;
window.togglePassword = togglePassword;