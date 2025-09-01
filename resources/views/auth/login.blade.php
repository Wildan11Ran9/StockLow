@extends('layouts.app')

@section('content')
<div class="login-wrapper">
    <!-- Animated Background with Particles -->
    <div class="background-container">
        <div class="gradient-overlay"></div>
        <div class="particles-container">
            <div class="particle particle-1"></div>
            <div class="particle particle-2"></div>
            <div class="particle particle-3"></div>
            <div class="particle particle-4"></div>
            <div class="particle particle-5"></div>
            <div class="particle particle-6"></div>
            <div class="particle particle-7"></div>
            <div class="particle particle-8"></div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row min-vh-100">
            <!-- Left Side - Branding & Info -->
            <div class="col-lg-7 col-xl-8 d-none d-lg-flex align-items-center justify-content-center left-section">
                <div class="brand-section text-center">
                    <div class="brand-logo-large mb-4">
                        <div class="logo-container">
                            <div class="logo-inner">
                                <i class="bi bi-boxes"></i>
                            </div>
                            <div class="logo-glow"></div>
                        </div>
                    </div>
                    
                    <h1 class="brand-title-large mb-3">StockFlow</h1>
                    <h2 class="brand-subtitle-large mb-4">Sistem Kelola Barang</h2>
                    
                    <div class="features-list">
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <div class="feature-text">
                                <h6>Akses Terbatas</h6>
                                <p>Keamanan tingkat enterprise</p>
                            </div>
                        </div>
                        
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="bi bi-graph-up"></i>
                            </div>
                            <div class="feature-text">
                                <h6>Real-time Analytics</h6>
                                <p>Monitor stok secara langsung</p>
                            </div>
                        </div>
                        
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="bi bi-cloud-check"></i>
                            </div>
                            <div class="feature-text">
                                <h6>Cloud Storage</h6>
                                <p>Data tersimpan aman di cloud</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Login Form -->
           
                <div class="login-form-container">
                    <!-- Mobile Logo -->
                    <div class="mobile-brand d-lg-none text-center mb-4">
                        <div class="mobile-logo mb-3">
                            <i class="bi bi-boxes"></i>
                        </div>
                        <h3 class="mobile-title">StockFlow</h3>
                        <p class="mobile-subtitle">Sistem Kelola Barang</p>
                    </div>

                    <!-- Login Card -->
                    <div class="login-card">
                        <div class="card-header">
                            <h4 class="login-title">Selamat Datang</h4>
                            <p class="login-subtitle">Silakan masuk ke akun Anda</p>
                        </div>

                        <form method="POST" action="{{ route('login') }}" class="login-form" novalidate>
                            @csrf

                            <!-- Email Field -->
                            <div class="form-group">
                                <div class="input-wrapper">
                                    <div class="input-icon">
                                        <i class="bi bi-envelope"></i>
                                    </div>
                                    <input type="email" 
                                           id="email" 
                                           name="email" 
                                           class="form-input @error('email') is-invalid @enderror" 
                                           placeholder=" " 
                                           value="{{ old('email') }}" 
                                           required 
                                           autocomplete="email" 
                                           autofocus>
                                    <label for="email" class="form-label">Alamat Email</label>
                                    <div class="input-border"></div>
                                </div>
                                @error('email')
                                    <div class="error-message">
                                        <i class="bi bi-exclamation-circle"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Password Field -->
                            <div class="form-group">
                                <div class="input-wrapper">
                                    <div class="input-icon">
                                        <i class="bi bi-lock"></i>
                                    </div>
                                    <input type="password" 
                                           id="password" 
                                           name="password" 
                                           class="form-input @error('password') is-invalid @enderror" 
                                           placeholder=" " 
                                           required 
                                           autocomplete="current-password">
                                    <label for="password" class="form-label">Kata Sandi</label>
                                    <button type="button" class="password-toggle">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <div class="input-border"></div>
                                </div>
                                @error('password')
                                    <div class="error-message">
                                        <i class="bi bi-exclamation-circle"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Remember & Forgot -->
                            <div class="form-options">
                                <label class="checkbox-container">
                                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <span class="checkmark"></span>
                                    <span class="checkbox-text">Ingat Saya</span>
                                </label>
                                
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="forgot-link">
                                        Lupa Password?
                                    </a>
                                @endif
                            </div>

                            <!-- Login Button -->
                            <button type="submit" class="login-btn">
                                <span class="btn-content">
                                    <i class="bi bi-box-arrow-in-right"></i>
                                    <span class="btn-text">Masuk ke Sistem</span>
                                </span>
                                <div class="btn-loader">
                                    <div class="spinner"></div>
                                    <span>Memverifikasi...</span>
                                </div>
                                <div class="btn-ripple"></div>
                            </button>

                            <!-- Divider -->
                            <div class="divider">
                                <span>atau</span>
                            </div>

                            <!-- Register Link -->
                            <div class="register-section">
                                <p>Belum memiliki akun?</p>
                                <a href="{{ route('register') }}" class="register-link">
                                    <i class="bi bi-person-plus"></i>
                                    Daftar Sekarang
                                </a>
                            </div>
                        </form>
                    </div>

                    <!-- Security Info -->
                    <div class="security-info">
                        <i class="bi bi-shield-check"></i>
                        <span>Koneksi aman dengan enkripsi SSL</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Variables */
:root {
    --primary-color: #4f46e5;
    --primary-dark: #3730a3;
    --secondary-color: #06b6d4;
    --accent-color: #8b5cf6;
    --success-color: #10b981;
    --warning-color: #f59e0b;
    --danger-color: #ef4444;
    --dark-color: #1e293b;
    --light-color: #f8fafc;
    --border-color: #e2e8f0;
    --text-primary: #1e293b;
    --text-secondary: #64748b;
    --text-light: #94a3b8;
}

/* Reset and Base */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    line-height: 1.6;
    color: var(--text-primary);
}

/* Login Wrapper */
.login-wrapper {
    position: relative;
    min-height: 100vh;
    overflow: hidden;
}

/* Animated Background */
.background-container {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: -1;
}

.gradient-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, 
        rgba(79, 70, 229, 0.1) 0%, 
        rgba(139, 92, 246, 0.1) 25%,
        rgba(6, 182, 212, 0.1) 50%,
        rgba(16, 185, 129, 0.1) 75%,
        rgba(245, 158, 11, 0.1) 100%
    );
    animation: gradientShift 15s ease infinite;
}

@keyframes gradientShift {
    0%, 100% { filter: hue-rotate(0deg); }
    25% { filter: hue-rotate(90deg); }
    50% { filter: hue-rotate(180deg); }
    75% { filter: hue-rotate(270deg); }
}

/* Particles */
.particles-container {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
}

.particle {
    position: absolute;
    border-radius: 50%;
    opacity: 0.6;
    animation: float 8s ease-in-out infinite;
}

.particle-1 {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
    top: 10%;
    left: 10%;
    animation-delay: 0s;
}

.particle-2 {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, var(--secondary-color), var(--success-color));
    top: 20%;
    right: 15%;
    animation-delay: -2s;
}

.particle-3 {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, var(--warning-color), var(--danger-color));
    bottom: 30%;
    left: 20%;
    animation-delay: -4s;
}

.particle-4 {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, var(--accent-color), var(--primary-color));
    bottom: 20%;
    right: 10%;
    animation-delay: -1s;
}

.particle-5 {
    width: 30px;
    height: 30px;
    background: linear-gradient(135deg, var(--success-color), var(--secondary-color));
    top: 50%;
    left: 5%;
    animation-delay: -3s;
}

.particle-6 {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    top: 70%;
    right: 30%;
    animation-delay: -5s;
}

.particle-7 {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, var(--warning-color), var(--accent-color));
    top: 30%;
    left: 50%;
    animation-delay: -6s;
}

.particle-8 {
    width: 90px;
    height: 90px;
    background: linear-gradient(135deg, var(--secondary-color), var(--success-color));
    bottom: 40%;
    left: 70%;
    animation-delay: -7s;
}

@keyframes float {
    0%, 100% { 
        transform: translateY(0px) translateX(0px) rotate(0deg); 
        opacity: 0.6;
    }
    25% { 
        transform: translateY(-20px) translateX(10px) rotate(90deg); 
        opacity: 0.8;
    }
    50% { 
        transform: translateY(-40px) translateX(-10px) rotate(180deg); 
        opacity: 0.4;
    }
    75% { 
        transform: translateY(-20px) translateX(15px) rotate(270deg); 
        opacity: 0.7;
    }
}

/* Left Section */
.left-section {
    background: rgba(255, 255, 255, 0.02);
    backdrop-filter: blur(20px);
    border-right: 1px solid rgba(255, 255, 255, 0.1);
}

.brand-section {
    max-width: 500px;
    animation: slideInLeft 1s ease-out;
}

@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* Large Logo */
.brand-logo-large {
    position: relative;
}

.logo-container {
    position: relative;
    width: 120px;
    height: 120px;
    margin: 0 auto;
}

.logo-inner {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
    border-radius: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    z-index: 2;
    animation: logoFloat 3s ease-in-out infinite;
}

.logo-inner i {
    font-size: 4rem;
    color: white;
    filter: drop-shadow(0 4px 8px rgba(0,0,0,0.3));
}

.logo-glow {
    position: absolute;
    top: -10px;
    left: -10px;
    right: -10px;
    bottom: -10px;
    background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
    border-radius: 40px;
    filter: blur(20px);
    opacity: 0.3;
    z-index: 1;
    animation: pulse 2s ease-in-out infinite;
}

@keyframes logoFloat {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

@keyframes pulse {
    0%, 100% { opacity: 0.3; transform: scale(1); }
    50% { opacity: 0.6; transform: scale(1.05); }
}

/* Brand Text */
.brand-title-large {
    font-size: 3.5rem;
    font-weight: 900;
    color: var(--text-primary);
    letter-spacing: 3px;
    margin-bottom: 1rem;
    background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.brand-subtitle-large {
    font-size: 1.5rem;
    color: #000000;
    font-weight: 500;
    margin-bottom: 3rem;
}

/* Features */
.features-list {
    text-align: left;
}

.feature-item {
    display: flex;
    align-items: center;
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 16px;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    transition: all 0.3s ease;
}

.feature-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    background: rgba(255, 255, 255, 0.08);
}

.feature-icon {
    width: 60px;
    height: 60px;
    border-radius: 16px;
    background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1.5rem;
    flex-shrink: 0;
}

.feature-icon i {
    font-size: 1.5rem;
    color: rgba(7, 0, 0, 0.973);
}

.feature-text h6 {
    font-size: 1.1rem;
    font-weight: 600;
    color: #000000;
    margin-bottom: 0.5rem;
}

.feature-text p {
    color: #000000;
    margin: 0;
    font-size: 0.95rem;
}

/* Right Section */
.right-section {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
}

.login-form-container {
    width: 100%;
    max-width: 420px;
    animation: slideInRight 1s ease-out;
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* Mobile Brand */
.mobile-brand {
    margin-bottom: 2rem;
}

.mobile-logo {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
}

.mobile-logo i {
    font-size: 2.5rem;
    color: white;
}

.mobile-title {
    font-size: 2rem;
    font-weight: 800;
    color: var(--text-primary);
    margin-bottom: 0.5rem;
}

.mobile-subtitle {
    color: var(--text-secondary);
    font-size: 1rem;
}

/* Login Card */
.login-card {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(20px);
    border-radius: 24px;
    padding: 2.5rem;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    position: relative;
    overflow: hidden;
}

.login-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary-color), var(--accent-color), var(--secondary-color));
    background-size: 200% 100%;
    animation: shimmer 2s linear infinite;
}

@keyframes shimmer {
    0% { background-position: -200% 0; }
    100% { background-position: 200% 0; }
}

.card-header {
    text-align: center;
    margin-bottom: 2rem;
}

.login-title {
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 0.5rem;
}

.login-subtitle {
    color: var(--text-secondary);
    font-size: 1rem;
}

/* Form Styling */
.form-group {
    margin-bottom: 1.5rem;
}

.input-wrapper {
    position: relative;
}

.form-input {
    width: 100%;
    height: 60px;
    border: 2px solid var(--border-color);
    border-radius: 16px;
    padding: 20px 50px 10px 50px;
    font-size: 1rem;
    background: rgba(255, 255, 255, 0.8);
    transition: all 0.3s ease;
    outline: none;
}

.form-input:focus {
    border-color: var(--primary-color);
    background: white;
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(79, 70, 229, 0.15);
}

.form-input:not(:placeholder-shown) {
    padding-top: 25px;
    padding-bottom: 5px;
}

.form-label {
    position: absolute;
    left: 50px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-light);
    font-size: 1rem;
    transition: all 0.3s ease;
    pointer-events: none;
    background: white;
    padding: 0 8px;
}

.form-input:focus + .form-label,
.form-input:not(:placeholder-shown) + .form-label {
    top: 0;
    font-size: 0.85rem;
    color: var(--primary-color);
    font-weight: 600;
}

.input-icon {
    position: absolute;
    left: 18px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-light);
    font-size: 1.2rem;
    transition: all 0.3s ease;
    z-index: 2;
}

.form-input:focus ~ .input-icon {
    color: var(--primary-color);
}

.input-border {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 0;
    height: 2px;
    background: var(--primary-color);
    transition: width 0.3s ease;
}

.form-input:focus ~ .input-border {
    width: 100%;
}

.password-toggle {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: var(--text-light);
    font-size: 1.2rem;
    cursor: pointer;
    transition: all 0.3s ease;
    z-index: 2;
}

.password-toggle:hover {
    color: var(--primary-color);
}

/* Error Messages */
.error-message {
    display: flex;
    align-items: center;
    color: var(--danger-color);
    font-size: 0.875rem;
    margin-top: 0.5rem;
    padding-left: 10px;
}

.error-message i {
    margin-right: 0.5rem;
}

/* Form Options */
.form-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
}

/* Custom Checkbox */
.checkbox-container {
    display: flex;
    align-items: center;
    cursor: pointer;
    font-size: 0.9rem;
    color: var(--text-secondary);
}

.checkbox-container input {
    opacity: 0;
    position: absolute;
}

.checkmark {
    width: 20px;
    height: 20px;
    border: 2px solid var(--border-color);
    border-radius: 6px;
    margin-right: 10px;
    position: relative;
    transition: all 0.3s ease;
}

.checkbox-container:hover .checkmark {
    border-color: var(--primary-color);
}

.checkbox-container input:checked ~ .checkmark {
    background: var(--primary-color);
    border-color: var(--primary-color);
}

.checkbox-container input:checked ~ .checkmark::after {
    content: '✓';
    position: absolute;
    color: white;
    font-size: 12px;
    font-weight: bold;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}

.forgot-link {
    color: var(--primary-color);
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.forgot-link:hover {
    color: var(--primary-dark);
}

/* Login Button */
.login-btn {
    width: 100%;
    height: 60px;
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    border: none;
    border-radius: 16px;
    color: white;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
    margin-bottom: 2rem;
}

.login-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(79, 70, 229, 0.4);
}

.login-btn:active {
    transform: translateY(-1px);
}

.btn-content {
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.btn-content i {
    margin-right: 0.5rem;
    font-size: 1.2rem;
}

.btn-loader {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    display: none;
    align-items: center;
    color: white;
}

.spinner {
    width: 20px;
    height: 20px;
    border: 2px solid rgba(255,255,255,0.3);
    border-top: 2px solid white;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin-right: 0.5rem;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.btn-ripple {
    position: absolute;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.3);
    transform: scale(0);
    animation: ripple 0.6s linear;
    pointer-events: none;
}

@keyframes ripple {
    to {
        transform: scale(4);
        opacity: 0;
    }
}

/* Divider */
.divider {
    position: relative;
    text-align: center;
    margin: 2rem 0;
}

.divider::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 1px;
    background: var(--border-color);
}

.divider span {
    background: white;
    padding: 0 1rem;
    color: var(--text-light);
    font-size: 0.9rem;
}

/* Register Section */
.register-section {
    text-align: center;
}

.register-section p {
    color: var(--text-secondary);
    margin-bottom: 1rem;
    font-size: 0.95rem;
}

.register-link {
    display: inline-flex;
    align-items: center;
    color: var(--primary-color);
    text-decoration: none;
    font-weight: 600;
    padding: 12px 24px;
    border: 2px solid var(--primary-color);
    border-radius: 12px;
    transition: all 0.3s ease;
}

.register-link i {
    margin-right: 0.5rem;
    font-size: 1.1rem;
}

.register-link:hover {
    background: var(--primary-color);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(79, 70, 229, 0.3);
}

/* Security Info */
.security-info {
    display: flex;
    align-items: center;
    justify-content: center;
    margin-top: 2rem;
    color: var(--text-light);
    font-size: 0.85rem;
}

.security-info i {
    margin-right: 0.5rem;
    color: var(--success-color);
}

/* Responsive */
@media (max-width: 991.98px) {
    .login-card {
        margin: 1rem;
        padding: 2rem;
    }
    
    .particle {
        display: none;
    }
}

@media (max-width: 576px) {
    .login-card {
        padding: 1.5rem;
        margin: 0.5rem;
        border-radius: 20px;
    }
    
    .mobile-title {
        font-size: 1.75rem;
    }
    
    .form-input {
        height: 55px;
        padding: 15px 45px 8px 45px;
    }
    
    .form-label {
        left: 45px;
        font-size: 0.9rem;
    }
    
    .input-icon {
        left: 15px;
        font-size: 1.1rem;
    }
    
    .password-toggle {
        right: 12px;
        font-size: 1.1rem;
    }
    
    .login-btn {
        height: 55px;
        font-size: 1rem;
    }
    
    .brand-title-large {
        font-size: 2.5rem;
    }
    
    .brand-subtitle-large {
        font-size: 1.2rem;
    }
}

/* Loading State */
.login-form.loading .btn-content {
    opacity: 0;
}

.login-form.loading .btn-loader {
    display: flex;
}

/* Success Animation */
@keyframes successPulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

.login-btn.success {
    background: var(--success-color);
    animation: successPulse 0.6s ease;
}

/* Focus States for Accessibility */
.form-input:focus,
.login-btn:focus,
.register-link:focus,
.forgot-link:focus {
    outline: 2px solid var(--primary-color);
    outline-offset: 2px;
}

/* High Contrast Mode */
@media (prefers-contrast: high) {
    .login-card {
        border: 2px solid var(--text-primary);
    }
    
    .form-input {
        border-width: 3px;
    }
    
    .login-btn {
        border: 2px solid var(--text-primary);
    }
}

/* Reduced Motion */
@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
    }
    
    .particle {
        animation: none;
    }
    
    .gradient-overlay {
        animation: none;
    }
}

/* Dark Mode */
@media (prefers-color-scheme: dark) {
    :root {
        --text-primary: #f1f5f9;
        --text-secondary: #cbd5e1;
        --text-light: #94a3b8;
        --border-color: #475569;
        --light-color: #1e293b;
    }
    
    .right-section {
        background: rgba(30, 41, 59, 0.95);
    }
    
    .login-card {
        background: rgba(51, 65, 85, 0.9);
        border-color: rgba(71, 85, 105, 0.3);
    }
    
    .form-input {
        background: rgba(30, 41, 59, 0.8);
        color: var(--text-primary);
        border-color: var(--border-color);
    }
    
    .form-input:focus {
        background: rgba(30, 41, 59, 1);
    }
    
    .form-label {
        background: rgba(51, 65, 85, 0.9);
    }
    
    .divider span {
        background: rgba(51, 65, 85, 0.9);
    }
    
    .register-section p {
        color: var(--text-secondary);
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.querySelector('.login-form');
    const loginBtn = document.querySelector('.login-btn');
    const passwordInput = document.querySelector('#password');
    const passwordToggle = document.querySelector('.password-toggle');
    const inputs = document.querySelectorAll('.form-input');
    
    // Password toggle functionality
    if (passwordToggle && passwordInput) {
        passwordToggle.addEventListener('click', function() {
            const icon = this.querySelector('i');
            const isPassword = passwordInput.type === 'password';
            
            passwordInput.type = isPassword ? 'text' : 'password';
            icon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    }
    
    // Form submission with loading state
    if (loginForm && loginBtn) {
        loginForm.addEventListener('submit', function(e) {
            loginForm.classList.add('loading');
            loginBtn.disabled = true;
            
            // Simulate validation delay
            setTimeout(() => {
                if (!this.checkValidity()) {
                    loginForm.classList.remove('loading');
                    loginBtn.disabled = false;
                    return false;
                }
            }, 100);
            
            // Reset after timeout as fallback
            setTimeout(() => {
                loginForm.classList.remove('loading');
                loginBtn.disabled = false;
            }, 10000);
        });
    }
    
    // Enhanced input interactions
    inputs.forEach(input => {
        // Auto-focus next input on Enter
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const inputsArray = Array.from(inputs);
                const currentIndex = inputsArray.indexOf(this);
                
                if (currentIndex < inputsArray.length - 1) {
                    inputsArray[currentIndex + 1].focus();
                } else {
                    loginBtn.click();
                }
            }
        });
        
        // Input animation effects
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('focused');
        });
        
        // Real-time validation
        input.addEventListener('input', function() {
            if (this.checkValidity()) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            } else {
                this.classList.remove('is-valid');
            }
        });
    });
    
    // Button ripple effect
    loginBtn.addEventListener('click', function(e) {
        if (this.disabled) return;
        
        const ripple = document.createElement('span');
        const rect = this.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;
        
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        ripple.classList.add('btn-ripple');
        
        this.appendChild(ripple);
        
        setTimeout(() => {
            ripple.remove();
        }, 600);
    });
    
    // Enhanced accessibility
    document.addEventListener('keydown', function(e) {
        // Skip to main content with Tab
        if (e.key === 'Tab' && !e.shiftKey) {
            const focusableElements = document.querySelectorAll(
                'input:not([disabled]), button:not([disabled]), a[href], [tabindex]:not([tabindex="-1"])'
            );
            
            if (e.target === focusableElements[focusableElements.length - 1]) {
                e.preventDefault();
                focusableElements[0].focus();
            }
        }
        
        // Escape key to clear focus
        if (e.key === 'Escape') {
            if (document.activeElement) {
                document.activeElement.blur();
            }
        }
    });
    
    // Intersection Observer for animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observe elements for scroll animations
    document.querySelectorAll('.feature-item, .login-card').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
    
    // Performance optimization for particles
    const particles = document.querySelectorAll('.particle');
    const mediaQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    
    if (mediaQuery.matches) {
        particles.forEach(particle => {
            particle.style.animation = 'none';
        });
    }
    
    // Error handling for form validation
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('invalid', function(e) {
            e.preventDefault();
            const firstInvalid = form.querySelector(':invalid');
            if (firstInvalid) {
                firstInvalid.focus();
                firstInvalid.scrollIntoView({ 
                    behavior: 'smooth', 
                    block: 'center' 
                });
            }
        }, true);
    }
});

// Utility function for smooth scrolling
function smoothScrollTo(element) {
    element.scrollIntoView({
        behavior: 'smooth',
        block: 'center'
    });
}

// Theme detection and application
function applyTheme() {
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const prefersHighContrast = window.matchMedia('(prefers-contrast: high)').matches;
    
    document.documentElement.setAttribute('data-theme', prefersDark ? 'dark' : 'light');
    
    if (prefersHighContrast) {
        document.documentElement.setAttribute('data-contrast', 'high');
    }
}

// Apply theme on load and when system preference changes
applyTheme();
window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', applyTheme);
window.matchMedia('(prefers-contrast: high)').addEventListener('change', applyTheme);
</script>
@endsection