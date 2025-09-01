{{-- resources/views/layouts/app.blade.php --}}
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ config('app.name', 'Inventaris Barang') }}</title>
    
    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Inter:300,400,500,600,700,800&family=Poppins:300,400,500,600,700,800" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.8.0/dist/sweetalert2.min.css">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #1e40af;
            --secondary-color: #f8fafc;
            --success-color: #16a34a;
            --danger-color: #dc2626;
            --warning-color: #ea580c;
            --info-color: #0891b2;
            --dark-color: #1f2937;
            --purple-color: #7c3aed;
            --indigo-color: #4338ca;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            min-height: 100vh;
        }
        
        .sidebar {
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            min-height: 100vh;
            color: white;
            transition: all 0.3s ease;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
            position: relative;
        }
        
        .sidebar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(124, 58, 237, 0.1) 100%);
            pointer-events: none;
        }
        
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 14px 20px;
            margin: 3px 8px;
            border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 500;
            position: relative;
            overflow: hidden;
        }
        
        .sidebar .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.6s;
        }
        
        .sidebar .nav-link:hover::before {
            left: 100%;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--purple-color) 100%);
            transform: translateX(8px);
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
        }
        
        .sidebar .nav-link.active {
            background: linear-gradient(135deg, var(--indigo-color) 0%, var(--purple-color) 100%);
        }
        
        .main-content {
            background: transparent;
            min-height: 100vh;
        }
        
        .card {
            border: none;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            border-radius: 16px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
        }
        
        .stat-card {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
            border-radius: 20px;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100px;
            height: 100px;
            background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .stat-card.success {
            background: linear-gradient(135deg, var(--success-color) 0%, #15803d 100%);
        }
        
        .stat-card.warning {
            background: linear-gradient(135deg, var(--warning-color) 0%, #c2410c 100%);
        }
        
        .stat-card.danger {
            background: linear-gradient(135deg, var(--danger-color) 0%, #b91c1c 100%);
        }
        
        .stat-card.info {
            background: linear-gradient(135deg, var(--info-color) 0%, #0e7490 100%);
        }
        
        .stat-card.purple {
            background: linear-gradient(135deg, var(--purple-color) 0%, #6d28d9 100%);
        }
        
        .btn {
            border-radius: 12px;
            font-weight: 600;
            padding: 10px 24px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            position: relative;
            overflow: hidden;
        }
        
        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s;
        }
        
        .btn:hover::before {
            left: 100%;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--indigo-color) 100%);
        }
        
        .table {
            border-radius: 16px;
            overflow: hidden;
            background: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }
        
        .table thead th {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            border: none;
            font-weight: 600;
            color: var(--dark-color);
            padding: 16px;
        }
        
        .badge {
            font-size: 0.75rem;
            padding: 0.6em 1em;
            border-radius: 8px;
            font-weight: 600;
        }
        
        .form-control, .form-select {
            border-radius: 12px;
            border: 2px solid #e5e7eb;
            transition: all 0.3s ease;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(30, 64, 175, 0.15);
            background: white;
        }
        
        .page-header {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
            border-radius: 0 0 30px 30px;
            position: relative;
            overflow: hidden;
        }
        
        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.2) 0%, rgba(124, 58, 237, 0.2) 100%);
        }
        
        .navbar-brand {
            font-weight: 800;
            font-size: 1.75rem;
            font-family: 'Poppins', sans-serif;
        }
        
        .alert {
            border: none;
            border-radius: 16px;
            padding: 16px 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }
        
        /* Enhanced animations */
        .stat-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .stat-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }
        
        .stat-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.6s;
        }
        
        .stat-card:hover::after {
            left: 100%;
        }
        
        .card-hover-effect {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .card-hover-effect:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        
        .btn-modern {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .btn-modern:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        }
        
        .fade-in {
            animation: fadeIn 0.8s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .slide-in-left {
            animation: slideInLeft 0.6s ease-out;
        }
        
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-40px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        .pulse-icon {
            animation: pulse 2.5s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.8; transform: scale(1.05); }
        }
        
        /* Glass morphism effect enhanced */
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        /* Enhanced page header with floating elements */
        .page-header {
            position: relative;
            overflow: hidden;
        }
        
        .page-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.1) 0%, transparent 70%);
            animation: rotate 30s linear infinite;
        }
        
        .page-header::after {
            content: '';
            position: absolute;
            top: -30%;
            right: -30%;
            width: 150%;
            height: 150%;
            background: radial-gradient(circle, rgba(124, 58, 237, 0.1) 0%, transparent 70%);
            animation: rotate-reverse 25s linear infinite;
        }
        
        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        @keyframes rotate-reverse {
            0% { transform: rotate(360deg); }
            100% { transform: rotate(0deg); }
        }
        
        /* User info card */
        .user-info {
            background: rgba(255, 255, 255, 0.15) !important;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }
        
        .user-info:hover {
            background: rgba(255, 255, 255, 0.2) !important;
            transform: translateY(-2px);
        }
        
        /* Enhanced mobile styles */
        @media (max-width: 768px) {
            .sidebar {
                margin-left: -280px;
                width: 280px;
                position: fixed;
                z-index: 1040;
                height: 100vh;
            }
            
            .sidebar.show {
                margin-left: 0;
            }
            
            .stat-card:hover {
                transform: translateY(-3px);
                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .card:hover {
                transform: translateY(-2px);
            }
        }
        
        /* Loading animation */
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--primary-color), var(--purple-color));
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, var(--indigo-color), var(--primary-color));
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <div class="container-fluid p-0">
        <div class="row g-0">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2">
                <div class="sidebar p-3" id="sidebar">
                    <div class="text-center mb-4">
                        <h4 class="navbar-brand mb-0">
                            <i class="bi bi-boxes pulse-icon"></i>
                            StockFlow
                        </h4>
                        <small class="text-white-50">Sistem Kelola Barang</small>
                    </div>
                    @auth
                    <div class="user-info mb-4 p-3 rounded">
                        <div class="d-flex align-items-center">
                            <div class="bg-gradient rounded-circle d-flex align-items-center justify-content-center" 
                                 style="width: 45px; height: 45px; background: linear-gradient(135deg, #3b82f6, #8b5cf6) !important;">
                                <i class="bi bi-person-fill text-white"></i>
                            </div>
                            <div class="ms-3">
                                <h6 class="mb-0">{{ Auth::user()->name ?? 'User' }}</h6>
                                <small class="text-white-50">
                                    <span class="badge" style="background: linear-gradient(135deg, #f59e0b, #f97316); color: white;">
                                        {{ ucfirst(Auth::user()->role ?? 'user') }}
                                    </span>
                                </small>
                            </div>
                        </div>
                    </div>
                    
                    <nav class="nav flex-column">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" 
                           href="{{ route('dashboard') }}">
                            <i class="bi bi-grid-1x2 me-2"></i>
                            Dashboard
                        </a>
                        
                        @if(Auth::user() && method_exists(Auth::user(), 'isAdmin') && Auth::user()->isAdmin())
                        <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" 
                           href="{{ route('categories.index') }}">
                            <i class="bi bi-bookmark-star me-2"></i>
                            Kategori Barang
                        </a>
                        @endif
                        
                        <a class="nav-link {{ request()->routeIs('items.*') ? 'active' : '' }}" 
                           href="{{ route('items.index') }}">
                            <i class="bi bi-archive me-2"></i>
                            Daftar Barang
                        </a>
                        
                        <a class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}" 
                           href="{{ route('transactions.index') }}">
                            <i class="bi bi-arrow-down-up me-2"></i>
                            Transaksi Masuk/Keluar
                        </a>
                        
                        <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" 
                           href="{{ route('reports.index') }}">
                            <i class="bi bi-graph-up-arrow me-2"></i>
                            Laporan Stok
                        </a>
                        
                     
                        
                        <hr class="my-3" style="border-color: rgba(255,255,255,0.3);">
                        
                        <a class="nav-link" href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="bi bi-power me-2"></i>
                            Keluar Sistem
                        </a>
                    </nav>
                    
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                    @else
                    <div class="text-center p-4">
                        <div class="mb-3">
                            <i class="bi bi-shield-lock display-4 text-white-50"></i>
                        </div>
                        <p class="text-white-50 mb-3">Akses Terbatas</p>
                        <a href="{{ route('login') }}" class="btn btn-light btn-modern">
                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            Masuk Sistem
                        </a>
                    </div>
                    @endauth
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="main-content p-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show fade-in" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            <strong>Berhasil!</strong> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show fade-in" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <strong>Error!</strong> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show fade-in" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <strong>Terjadi kesalahan:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @yield('content')
                </div>
            </div>
        </div>
    </div>
    
    <!-- Mobile Toggle -->
    <button class="btn btn-primary d-md-none position-fixed btn-modern" 
            style="top: 20px; left: 20px; z-index: 1050; border-radius: 50%; width: 50px; height: 50px;"
            onclick="toggleSidebar()">
        <i class="bi bi-list"></i>
    </button>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.8.0/dist/sweetalert2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        // Mobile sidebar toggle with smooth animation
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const isShown = sidebar.classList.contains('show');
            
            if (isShown) {
                sidebar.classList.remove('show');
            } else {
                sidebar.classList.add('show');
            }
        }
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.querySelector('[onclick="toggleSidebar()"]');
            
            if (window.innerWidth < 768) {
                if (!sidebar.contains(event.target) && !toggleBtn.contains(event.target)) {
                    sidebar.classList.remove('show');
                }
            }
        });
        
        // Auto hide alerts with fade effect
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 6000);
        
        // Initialize DataTables with enhanced styling
        $(document).ready(function() {
            $('.data-table').DataTable({
                responsive: true,
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
                },
                pageLength: 25,
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
                dom: '<"row"<"col-md-6"l><"col-md-6"f>>t<"row"<"col-md-6"i><"col-md-6"p>>',
                columnDefs: [
                    {
                        targets: '_all',
                        className: 'text-center'
                    }
                ]
            });
            
            // Add fade-in animation to elements
            $('.card, .stat-card').addClass('fade-in');
        });
        
        // Enhanced confirm delete with inventory theme
        function confirmDelete(id, name = '') {
            Swal.fire({
                title: 'Konfirmasi Penghapusan',
                text: `Apakah Anda yakin ingin menghapus "${name}" dari inventaris?`,
                icon: 'warning',
                iconColor: '#dc2626',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: '<i class="bi bi-trash3"></i> Ya, Hapus!',
                cancelButtonText: '<i class="bi bi-x-circle"></i> Batal',
                customClass: {
                    popup: 'rounded-4',
                    confirmButton: 'btn-modern',
                    cancelButton: 'btn-modern'
                },
                background: 'rgba(255, 255, 255, 0.95)',
                backdrop: 'rgba(0, 0, 0, 0.4)'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Menghapus...',
                        html: '<div class="loading-spinner mx-auto"></div>',
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        customClass: {
                            popup: 'rounded-4'
                        }
                    });
                    
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
        
        // Format currency for Indonesian Rupiah
        function formatCurrency(amount) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }).format(amount);
        }
        
        // Format number with Indonesian locale
        function formatNumber(number, decimals = 0) {
            return new Intl.NumberFormat('id-ID', {
                minimumFractionDigits: decimals,
                maximumFractionDigits: decimals
            }).format(number);
        }
        
        // Add inventory-specific utilities
        function formatStockStatus(stock, minStock = 10) {
            if (stock <= 0) {
                return '<span class="badge bg-danger"><i class="bi bi-exclamation-triangle me-1"></i>Habis</span>';
            } else if (stock <= minStock) {
                return '<span class="badge bg-warning"><i class="bi bi-exclamation-circle me-1"></i>Stok Rendah</span>';
            } else {
                return '<span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Tersedia</span>';
            }
        }
        
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // Add loading state to buttons on form submission
        $('form').on('submit', function() {
            const submitBtn = $(this).find('button[type="submit"]');
            if (submitBtn.length) {
                const originalText = submitBtn.html();
                submitBtn.html('<div class="loading-spinner me-2"></div>' + 'Memproses...');
                submitBtn.prop('disabled', true);
                
                // Re-enable after 5 seconds as fallback
                setTimeout(() => {
                    submitBtn.html(originalText);
                    submitBtn.prop('disabled', false);
                }, 5000);
            }
        });
        
        // Add hover effects for interactive elements
        $('.stat-card, .card-hover-effect').hover(
            function() {
                $(this).addClass('shadow-lg');
            },
            function() {
                $(this).removeClass('shadow-lg');
            }
        );
        
        // Initialize tooltips for inventory items
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
        
        // Real-time search functionality for inventory
        function initializeInventorySearch() {
            const searchInput = $('#inventory-search');
            if (searchInput.length) {
                searchInput.on('input', debounce(function() {
                    const searchTerm = $(this).val().toLowerCase();
                    filterInventoryItems(searchTerm);
                }, 300));
            }
        }
        
        // Debounce function for search optimization
        function debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }
        
        // Filter inventory items based on search
        function filterInventoryItems(searchTerm) {
            $('.inventory-item').each(function() {
                const itemText = $(this).text().toLowerCase();
                if (itemText.includes(searchTerm)) {
                    $(this).fadeIn(200);
                } else {
                    $(this).fadeOut(200);
                }
            });
        }
        
        // Initialize inventory search when document is ready
        $(document).ready(function() {
            initializeInventorySearch();
        });
        
        // Add success animation for form submissions
        function showSuccessAnimation(message = 'Data berhasil disimpan!') {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: message,
                showConfirmButton: false,
                timer: 2000,
                customClass: {
                    popup: 'rounded-4'
                },
                background: 'rgba(255, 255, 255, 0.95)',
                backdrop: 'rgba(0, 0, 0, 0.4)'
            });
        }
        
        // Enhanced number formatting for inventory quantities
        function formatInventoryQuantity(quantity, unit = 'pcs') {
            const formattedNumber = new Intl.NumberFormat('id-ID').format(quantity);
            return `${formattedNumber} ${unit}`;
        }
        
        // Stock alert system
        function checkStockLevels() {
            $('.stock-level').each(function() {
                const stock = parseInt($(this).data('stock'));
                const minStock = parseInt($(this).data('min-stock')) || 10;
                
                if (stock <= 0) {
                    $(this).removeClass('text-success text-warning').addClass('text-danger');
                } else if (stock <= minStock) {
                    $(this).removeClass('text-success text-danger').addClass('text-warning');
                } else {
                    $(this).removeClass('text-danger text-warning').addClass('text-success');
                }
            });
        }
        
        // Initialize stock level checking
        $(document).ready(function() {
            checkStockLevels();
        });
        
        // Print functionality for reports
        function printReport(elementId) {
            const printContent = document.getElementById(elementId);
            if (printContent) {
                const printWindow = window.open('', '_blank');
                printWindow.document.write(`
                    <html>
                        <head>
                            <title>Laporan Inventaris</title>
                            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                            <style>
                                body { font-family: 'Inter', Arial, sans-serif; }
                                .print-header { 
                                    text-align: center; 
                                    border-bottom: 2px solid #1e40af; 
                                    padding-bottom: 20px; 
                                    margin-bottom: 30px; 
                                }
                                .print-date { 
                                    text-align: right; 
                                    margin-top: 20px; 
                                    font-size: 0.9em; 
                                    color: #666; 
                                }
                                @media print {
                                    .btn, .no-print { display: none !important; }
                                    body { -webkit-print-color-adjust: exact; }
                                }
                            </style>
                        </head>
                        <body>
                            <div class="container-fluid">
                                <div class="print-header">
                                    <h2>📦 SISTEM INVENTARIS BARANG</h2>
                                    <p class="mb-0 text-muted">Laporan Data Inventaris</p>
                                </div>
                                ${printContent.innerHTML}
                                <div class="print-date">
                                    Dicetak pada: ${new Date().toLocaleDateString('id-ID', {
                                        weekday: 'long',
                                        year: 'numeric',
                                        month: 'long',
                                        day: 'numeric',
                                        hour: '2-digit',
                                        minute: '2-digit'
                                    })}
                                </div>
                            </div>
                        </body>
                    </html>
                `);
                printWindow.document.close();
                printWindow.focus();
                setTimeout(() => {
                    printWindow.print();
                    printWindow.close();
                }, 250);
            }
        }
        
        // Export functionality for inventory data
        function exportToCSV(tableId, filename = 'inventaris_data') {
            const table = document.getElementById(tableId);
            if (!table) return;
            
            let csv = [];
            const rows = table.querySelectorAll('tr');
            
            rows.forEach(row => {
                const cols = row.querySelectorAll('td, th');
                const rowData = [];
                cols.forEach(col => {
                    rowData.push('"' + col.textContent.replace(/"/g, '""') + '"');
                });
                csv.push(rowData.join(','));
            });
            
            const csvContent = csv.join('\n');
            const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            
            if (link.download !== undefined) {
                const url = URL.createObjectURL(blob);
                link.setAttribute('href', url);
                link.setAttribute('download', filename + '_' + new Date().getTime() + '.csv');
                link.style.visibility = 'hidden';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        }
        
        // Keyboard shortcuts for inventory management
        document.addEventListener('keydown', function(e) {
            // Ctrl + N for new item (if on items page)
            if (e.ctrlKey && e.key === 'n' && window.location.pathname.includes('items')) {
                e.preventDefault();
                const addButton = document.querySelector('[href*="items/create"]');
                if (addButton) addButton.click();
            }
            
            // Ctrl + F for search focus
            if (e.ctrlKey && e.key === 'f') {
                e.preventDefault();
                const searchInput = document.querySelector('#inventory-search, .dataTables_filter input');
                if (searchInput) {
                    searchInput.focus();
                    searchInput.select();
                }
            }
            
            // Escape to close modals
            if (e.key === 'Escape') {
                const activeModal = document.querySelector('.modal.show');
                if (activeModal) {
                    bootstrap.Modal.getInstance(activeModal).hide();
                }
            }
        });
        
        // Initialize all inventory features
        $(document).ready(function() {
            // Add inventory-specific classes for styling
            $('table').addClass('inventory-table');
            $('.card').addClass('inventory-card');
            
            // Initialize custom select styling
            $('.form-select').each(function() {
                $(this).wrap('<div class="select-wrapper"></div>');
            });
            
            // Add loading overlay for AJAX requests
            $(document).ajaxStart(function() {
                $('body').append('<div class="loading-overlay"><div class="loading-spinner"></div></div>');
            }).ajaxStop(function() {
                $('.loading-overlay').remove();
            });
        });
        
        // Utility functions for inventory calculations
        function calculateTotalValue(quantity, price) {
            return quantity * price;
        }
        
        function calculateStockTurnover(soldQuantity, averageStock) {
            return averageStock > 0 ? (soldQuantity / averageStock) : 0;
        }
        
        function getStockStatusClass(stock, minStock) {
            if (stock <= 0) return 'danger';
            if (stock <= minStock) return 'warning';
            return 'success';
        }
        
        // Theme color utilities
        function getRandomInventoryColor() {
            const colors = [
                'linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%)',
                'linear-gradient(135deg, #16a34a 0%, #15803d 100%)',
                'linear-gradient(135deg, #ea580c 0%, #c2410c 100%)',
                'linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%)',
                'linear-gradient(135deg, #0891b2 0%, #0e7490 100%)'
            ];
            return colors[Math.floor(Math.random() * colors.length)];
        }
    </script>
    
    @stack('scripts')
</body>
</html>