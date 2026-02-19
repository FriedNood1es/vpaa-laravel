// Login System JavaScript

document.addEventListener('DOMContentLoaded', function() {
    setupLoginForm();
});

// Toggle Password Visibility
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleBtn = document.getElementById('togglePasswordBtn');
    const icon = toggleBtn.querySelector('i');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Setup Login Form
function setupLoginForm() {
    const loginForm = document.getElementById('loginForm');
    const loginBtn = document.getElementById('loginBtn');
    const toggleBtn = document.getElementById('togglePasswordBtn');
    
    if (loginForm) loginForm.addEventListener('submit', handleLogin);
    if (loginBtn) loginBtn.addEventListener('click', handleLogin);
    if (toggleBtn) toggleBtn.addEventListener('click', togglePassword);
}

// Handle Login Process
function handleLogin(e) {
    e.preventDefault();
    
    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;
    const role = document.getElementById('role').value;
    
    // Validation
    if (!username || !password || !role) {
        showError('Please fill in all fields');
        return;
    }
    
    // Show loading
    showLoading();
    
    // Simulate authentication process
    setTimeout(() => {
        processAuthentication(username, password, role);
    }, 2000);
}

// Process Authentication
function processAuthentication(username, password, role) {
    // Mock user database
    const users = {
        admin: { username: 'admin', password: 'admin123', name: 'System Administrator' },
        vpaa: { username: 'vpaa', password: 'vpaa123', name: 'VPAA Officer' },
        staff: { username: 'staff', password: 'staff123', name: 'VPAA Staff' }
    };
    
    const validUser = users[role];
    
    if (validUser && username === validUser.username && password === validUser.password) {
        // Success - Store session and redirect
        const sessionData = {
            username: username,
            role: role,
            name: validUser.name,
            loginTime: new Date().toISOString()
        };
        
        localStorage.setItem('vpaSession', JSON.stringify(sessionData));
        
        // Redirect to dashboard with role-based access
        window.location.href = `index.html?role=${role}&user=${encodeURIComponent(validUser.name)}`;
    } else {
        // Failed
        hideLoading();
        showError('Invalid credentials. Please try again or use demo buttons.');
    }
}

// Demo Login Functions
function loginAsDemo(role) {
    const users = {
        admin: { email: 'admin@vpaa.edu', password: 'admin123', name: 'System Administrator' },
        vpaa: { email: 'vpaa@vpaa.edu', password: 'vpaa123', name: 'VPAA Officer' },
        staff: { email: 'staff@vpaa.edu', password: 'staff123', name: 'VPAA Staff' }
    };
    
    const user = users[role];
    
    // Fill form with demo credentials
    document.getElementById('email').value = user.email;
    document.getElementById('password').value = user.password;
    
    // Auto submit form
    showLoading();
    setTimeout(() => {
        document.querySelector('.login-form').submit();
    }, 1000);
}

// Loading Functions
function showLoading() {
    const overlay = document.getElementById('loadingOverlay');
    overlay.style.display = 'flex';
}

function hideLoading() {
    const overlay = document.getElementById('loadingOverlay');
    overlay.style.display = 'none';
}

// Error Handling
function showError(message) {
    // Remove existing error
    const existingError = document.querySelector('.error-message');
    if (existingError) {
        existingError.remove();
    }
    
    // Create error element
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.innerHTML = `
        <i class="fas fa-exclamation-triangle"></i>
        <span>${message}</span>
    `;
    
    // Insert after form
    const loginForm = document.getElementById('loginForm');
    loginForm.parentNode.insertBefore(errorDiv, loginForm.nextSibling);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        errorDiv.remove();
    }, 5000);
}
