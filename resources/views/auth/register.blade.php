@extends('layouts.app')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center position-relative overflow-hidden">
    <!-- Animated Background -->
    <div class="position-absolute top-0 start-0 w-100 h-100" style="z-index: -2;">
        <div class="animated-bg"></div>
        <div class="floating-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
            <div class="shape shape-4"></div>
            <div class="shape shape-5"></div>
        </div>
    </div>
    
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-7 col-md-9">
                <div class="login-container">
                    <!-- Logo & Brand -->
                    <div class="text-center mb-4">
                        <div class="brand-logo mb-3">
                            <div class="logo-icon">
                                <i class="bi bi-boxes"></i>
                            </div>
                        </div>
                        <h2 class="brand-title mb-2">REGISTRASI</h2>
                        <p class="brand-subtitle mb-0">Sistem Kelola Barang</p>
                    </div>
                    
                    <!-- Register Card -->
                    <div class="login-card">
                        <div class="card-header-modern">
                            <h4 class="mb-1">Daftar Akun Baru</h4>
                            <p class="text-muted mb-0">Masukkan data Anda untuk mendaftar</p>
                        </div>

                        <div class="card-body p-4">
                            <form method="POST" action="{{ route('register') }}" class="login-form">
                                @csrf

                                <!-- Name Field -->
                                <div class="form-floating mb-3">
                                    <input id="name" 
                                           type="text" 
                                           class="form-control modern-input @error('name') is-invalid @enderror" 
                                           name="name" 
                                           value="{{ old('name') }}" 
                                           required 
                                           autocomplete="name" 
                                           autofocus
                                           placeholder="Masukkan nama lengkap">
                                    <label for="name">
                                        <i class="bi bi-person me-2"></i>Nama Lengkap
                                    </label>
                                    @error('name')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Email Field -->
                                <div class="form-floating mb-3">
                                    <input id="email" 
                                           type="email" 
                                           class="form-control modern-input @error('email') is-invalid @enderror" 
                                           name="email" 
                                           value="{{ old('email') }}" 
                                           required 
                                           autocomplete="email"
                                           placeholder="nama@contoh.com">
                                    <label for="email">
                                        <i class="bi bi-envelope me-2"></i>Alamat Email
                                    </label>
                                    @error('email')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <!-- Password Field -->
                                <div class="form-floating mb-3 position-relative">
                                    <input id="password" 
                                           type="password" 
                                           class="form-control modern-input @error('password') is-invalid @enderror" 
                                           name="password" 
                                           required 
                                           autocomplete="new-password"
                                           placeholder="Minimal 8 karakter">
                                    <label for="password">
                                        <i class="bi bi-lock me-2"></i>Kata Sandi
                                    </label>
                                    <button type="button" 
                                            class="btn btn-link position-absolute end-0 top-50 translate-middle-y me-3 p-0 password-toggle"
                                            style="z-index: 10;">
                                        <i class="bi bi-eye text-muted"></i>
                                    </button>
                                    @error('password')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                        </div>
                                    @enderror
                                    <div id="password-strength"></div>
                                </div>

                                <!-- Password Confirmation Field -->
                                <div class="form-floating mb-4 position-relative">
                                    <input id="password-confirm" 
                                           type="password" 
                                           class="form-control modern-input" 
                                           name="password_confirmation" 
                                           required 
                                           autocomplete="new-password"
                                           placeholder="Ulangi kata sandi">
                                    <label for="password-confirm">
                                        <i class="bi bi-lock-fill me-2"></i>Konfirmasi Password
                                    </label>
                                    <button type="button" 
                                            class="btn btn-link position-absolute end-0 top-50 translate-middle-y me-3 p-0 password-toggle-confirm"
                                            style="z-index: 10;">
                                        <i class="bi bi-eye text-muted"></i>
                                    </button>
                                    <div id="password-match-indicator"></div>
                                </div>

                                <!-- Register Button -->
                                <div class="d-grid mb-4">
                                    <button type="submit" class="btn btn-login">
                                        <span class="btn-text">
                                            <i class="bi bi-person-plus me-2"></i>
                                            Daftar Sekarang
                                        </span>
                                        <span class="btn-loading d-none">
                                            <div class="loading-spinner me-2"></div>
                                            Mendaftarkan...
                                        </span>
                                    </button>
                                </div>

                                <!-- Login Link -->
                                <div class="text-center">
                                    <p class="mb-0 text-muted">
                                        Sudah memiliki akun? 
                                        <a href="{{ route('login') }}" class="forgot-link">
                                            Masuk di sini
                                        </a>
                                    </p>
                                </div>
                            </form>
                        </div>
                        
                        <!-- Footer -->
                        <div class="login-footer">
                            <p class="mb-0 text-center text-muted">
                                <i class="bi bi-shield-check me-1"></i>
                                Data Anda aman dan terenkripsi
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Animated Background */
.animated-bg {
    background: linear-gradient(-45deg, #da0f88, #0c070a, #da0f88, #0c070a);
    background-size: 400% 400%;
    animation: gradientShift 15s ease infinite;
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0.1;
}

@keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Floating Shapes */
.floating-shapes {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
    pointer-events: none;
}

.shape {
    position: absolute;
    opacity: 0.1;
    animation: float 6s ease-in-out infinite;
}

.shape-1 {
    top: 10%;
    left: 10%;
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    border-radius: 50%;
    animation-delay: 0s;
}

.shape-2 {
    top: 20%;
    right: 10%;
    width: 120px;
    height: 120px;
    background: linear-gradient(135deg, #10b981, #3b82f6);
    border-radius: 20px;
    animation-delay: -2s;
}

.shape-3 {
    bottom: 20%;
    left: 20%;
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #f59e0b, #ef4444);
    border-radius: 50%;
    animation-delay: -4s;
}

.shape-4 {
    bottom: 30%;
    right: 20%;
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, #8b5cf6, #ec4899);
    border-radius: 30px;
    animation-delay: -1s;
}

.shape-5 {
    top: 50%;
    left: 5%;
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #06b6d4, #3b82f6);
    border-radius: 50%;
    animation-delay: -3s;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(180deg); }
}

/* Login Container */
.login-container {
    animation: slideUp 0.8s ease-out;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(50px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Brand Logo */
.brand-logo {
    position: relative;
}

.logo-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 10px 30px rgba(59, 130, 246, 0.3);
    animation: logoFloat 3s ease-in-out infinite;
    position: relative;
    overflow: hidden;
}

.logo-icon::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
    animation: logoShine 2s linear infinite;
}

.logo-icon i {
    font-size: 2.5rem;
    color: rgb(17, 7, 7);
    z-index: 1;
}

@keyframes logoFloat {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

@keyframes logoShine {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.brand-title {
    font-family: 'Poppins', sans-serif;
    font-weight: 800;
    color: #1e293b;
    letter-spacing: 2px;
}

.brand-subtitle {
    color: #64748b;
    font-weight: 500;
}

/* Login Card */
.login-card {
    background: rgba(248, 246, 246, 0.966);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 24px;
    box-shadow: 0 20px 40px rgba(250, 249, 249, 0.932);
    overflow: hidden;
    position: relative;
}

.login-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #3b82f6, #8b5cf6, #ec4899, #f59e0b);
    background-size: 300% 100%;
    animation: borderFlow 3s ease infinite;
}

@keyframes borderFlow {
    0%, 100% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
}

.card-header-modern {
    text-align: center;
    padding: 2rem 2rem 1rem;
    background: transparent;
    border: none;
}

.card-header-modern h4 {
    color: #1e293b;
    font-weight: 700;
}

/* Form Styling */
.login-form {
    position: relative;
}

.modern-input {
    border: 2px solid #e2e8f0;
    border-radius: 16px;
    padding: 1rem;
    font-size: 1rem;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
}

.modern-input:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.15);
    background: white;
    transform: translateY(-2px);
}

.form-floating > label {
    color: #64748b;
    font-weight: 500;
    padding-left: 1rem;
}

.form-floating > .modern-input:focus ~ label,
.form-floating > .modern-input:not(:placeholder-shown) ~ label {
    color: #3b82f6;
    font-weight: 600;
}

/* Password Toggle */
.password-toggle,
.password-toggle-confirm {
    border: none !important;
    background: transparent !important;
    transition: all 0.3s ease;
}

.password-toggle:hover i,
.password-toggle-confirm:hover i {
    color: #3b82f6 !important;
}

/* Password Strength Indicator */
.password-strength {
    margin-top: 8px;
}

.strength-bar {
    height: 4px;
    background: #e5e7eb;
    border-radius: 2px;
    overflow: hidden;
    margin-bottom: 4px;
}

.strength-fill {
    height: 100%;
    transition: all 0.3s ease;
    border-radius: 2px;
}

.strength-weak .strength-fill {
    width: 33%;
    background: #ef4444;
}

.strength-medium .strength-fill {
    width: 66%;
    background: #f59e0b;
}

.strength-strong .strength-fill {
    width: 100%;
    background: #10b981;
}

.strength-text {
    font-size: 0.75rem;
    font-weight: 500;
}

.strength-weak .strength-text { color: #ef4444; }
.strength-medium .strength-text { color: #f59e0b; }
.strength-strong .strength-text { color: #10b981; }

/* Password Match Indicator */
.match-indicator {
    font-size: 0.75rem;
    font-weight: 500;
    margin-top: 4px;
}

.match-success { color: #10b981; }
.match-error { color: #ef4444; }

/* Forgot Link */
.forgot-link {
    color: #3b82f6;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    position: relative;
}

.forgot-link::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 0;
    height: 2px;
    background: linear-gradient(90deg, #3b82f6, #8b5cf6);
    transition: width 0.3s ease;
}

.forgot-link:hover::after {
    width: 100%;
}

.forgot-link:hover {
    color: #1d4ed8;
}

/* Login Button */
.btn-login {
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    border: none;
    border-radius: 16px;
    padding: 1rem 2rem;
    font-weight: 600;
    font-size: 1.1rem;
    color: white;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.btn-login::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.6s;
}

.btn-login:hover::before {
    left: 100%;
}

.btn-login:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(59, 130, 246, 0.4);
    background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
}

.btn-login:active {
    transform: translateY(-1px);
}

/* Loading Animation */
.loading-spinner {
    display: inline-block;
    width: 18px;
    height: 18px;
    border: 2px solid rgba(255,255,255,.3);
    border-radius: 50%;
    border-top-color: #fff;
    animation: spin 1s ease-in-out infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

/* Login Footer */
.login-footer {
    padding: 1.5rem 2rem;
    background: rgba(248, 250, 252, 0.5);
    border-top: 1px solid rgba(226, 232, 240, 0.5);
}

/* Responsive Design */
@media (max-width: 768px) {
    .login-container {
        margin: 1rem;
    }
    
    .logo-icon {
        width: 60px;
        height: 60px;
    }
    
    .logo-icon i {
        font-size: 2rem;
    }
    
    .brand-title {
        font-size: 1.75rem;
    }
    
    .login-card {
        border-radius: 20px;
    }
    
    .card-header-modern {
        padding: 1.5rem 1.5rem 1rem;
    }
    
    .card-body {
        padding: 1.5rem !important;
    }
    
    .login-footer {
        padding: 1rem 1.5rem;
    }
    
    .shape {
        display: none;
    }
}

/* Dark mode support */
@media (prefers-color-scheme: dark) {
    .login-card {
        background: rgba(30, 41, 59, 0.95);
        border: 1px solid rgba(71, 85, 105, 0.3);
    }
    
    .brand-title {
        color: #000407;
    }
    
    .card-header-modern h4 {
        color: #f1f5f9;
    }
    
    .modern-input {
        background: rgba(51, 65, 85, 0.8);
        border-color: #475569;
        color: #f1f5f9;
    }
    
    .modern-input:focus {
        background: rgba(51, 65, 85, 1);
    }
    
    .form-floating > label {
        color: #94a3b8;
    }
    
    .login-footer {
        background: rgba(15, 23, 42, 0.5);
        border-top-color: rgba(71, 85, 105, 0.5);
    }
}

/* Enhanced focus states for accessibility */
.modern-input:focus,
.btn-login:focus,
.forgot-link:focus {
    outline: 2px solid #3b82f6;
    outline-offset: 2px;
}

/* Smooth transitions for all interactive elements */
* {
    transition: color 0.3s ease, background-color 0.3s ease, border-color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
}

/* Ripple effect */
.btn-login {
    position: relative;
    overflow: hidden;
}

.ripple {
    position: absolute;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.6);
    transform: scale(0);
    animation: rippleEffect 0.6s linear;
}

@keyframes rippleEffect {
    to {
        transform: scale(4);
        opacity: 0;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Password toggle functionality
    const passwordToggle = document.querySelector('.password-toggle');
    const passwordInput = document.querySelector('#password');
    
    if (passwordToggle && passwordInput) {
        passwordToggle.addEventListener('click', function() {
            const icon = this.querySelector('i');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.className = 'bi bi-eye-slash text-muted';
            } else {
                passwordInput.type = 'password';
                icon.className = 'bi bi-eye text-muted';
            }
        });
    }
    
    // Password confirmation toggle
    const passwordToggleConfirm = document.querySelector('.password-toggle-confirm');
    const passwordConfirmInput = document.querySelector('#password-confirm');
    
    if (passwordToggleConfirm && passwordConfirmInput) {
        passwordToggleConfirm.addEventListener('click', function() {
            const icon = this.querySelector('i');
            if (passwordConfirmInput.type === 'password') {
                passwordConfirmInput.type = 'text';
                icon.className = 'bi bi-eye-slash text-muted';
            } else {
                passwordConfirmInput.type = 'password';
                icon.className = 'bi bi-eye text-muted';
            }
        });
    }
    
    // Password strength indicator
    const passwordField = document.getElementById('password');
    const strengthContainer = document.getElementById('password-strength');
    
    if (passwordField && strengthContainer) {
        passwordField.addEventListener('input', function() {
            const password = this.value;
            const strength = checkPasswordStrength(password);
            
            if (password.length > 0) {
                strengthContainer.innerHTML = `
                    <div class="password-strength strength-${strength.level}">
                        <div class="strength-bar">
                            <div class="strength-fill"></div>
                        </div>
                        <small class="strength-text">
                            <i class="bi bi-shield-${strength.icon} me-1"></i>
                            ${strength.text}
                        </small>
                    </div>
                `;
            } else {
                strengthContainer.innerHTML = '';
            }
        });
    }
    
    // Password match indicator
    const confirmField = document.getElementById('password-confirm');
    const matchContainer = document.getElementById('password-match-indicator');
    
    if (confirmField && matchContainer && passwordField) {
        confirmField.addEventListener('input', function() {
            const password = passwordField.value;
            const confirmPassword = this.value;
            
            if (confirmPassword.length > 0) {
                if (password === confirmPassword) {
                    matchContainer.innerHTML = `
                        <small class="match-indicator match-success">
                            <i class="bi bi-check-circle-fill me-1"></i>
                            Password cocok
                        </small>
                    `;
                } else {
                    matchContainer.innerHTML = `
                        <small class="match-indicator match-error">
                            <i class="bi bi-x-circle-fill me-1"></i>
                            Password tidak cocok
                        </small>
                    `;
                }
            } else {
                matchContainer.innerHTML = '';
            }
        });
    }
    
    // Form submission with loading state
    const registerForm = document.querySelector('.login-form');
    const registerBtn = document.querySelector('.btn-login');
    const btnText = registerBtn.querySelector('.btn-text');
    const btnLoading = registerBtn.querySelector('.btn-loading');
    
    if (registerForm && registerBtn) {
        registerForm.addEventListener('submit', function() {
            btnText.classList.add('d-none');
            btnLoading.classList.remove('d-none');
            registerBtn.disabled = true;
            
            // Re-enable after 10 seconds as fallback
            setTimeout(() => {
                btnText.classList.remove('d-none');
                btnLoading.classList.add('d-none');
                registerBtn.disabled = false;
            }, 10000);
        });
    }
    
    // Add input animation effects
    const inputs = document.querySelectorAll('.modern-input');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('focused');
        });
    });
    
    // Enhanced keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && e.target.tagName === 'INPUT') {
            const inputs = Array.from(document.querySelectorAll('.modern-input'));
            const currentIndex = inputs.indexOf(e.target);
            
            if (currentIndex < inputs.length - 1) {
                e.preventDefault();
                inputs[currentIndex + 1].focus();
            }
        }
    });
    
    // Add ripple effect to button
    registerBtn.addEventListener('click', function(e) {
        const ripple = document.createElement('span');
        const rect = this.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;
        
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        ripple.classList.add('ripple');
        
        this.appendChild(ripple);
        
        setTimeout(() => {
            ripple.remove();
        }, 600);
    });
    
    function checkPasswordStrength(password) {
        let score = 0;
        
        if (password.length >= 8) score++;
        if (/[a-z]/.test(password)) score++;
        if (/[A-Z]/.test(password)) score++;
        if (/[0-9]/.test(password)) score++;
        if (/[^a-zA-Z0-9]/.test(password)) score++;
        
        if (score < 2) {
            return { level: 'weak', text: 'Password lemah', icon: 'exclamation' };
        } else if (score < 4) {
            return { level: 'medium', text: 'Password sedang', icon: 'dash' };
        } else {
            return { level: 'strong', text: 'Password kuat', icon: 'check' };
        }
    }
});
</script>
@endsection