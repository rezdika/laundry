<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Laundry App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4361ee;
            --primary-light: #e0e7ff;
            --secondary-color: #3f37c9;
            --accent-color: #4895ef;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --light-color: #f8f9fa;
            --dark-color: #1e293b;
            --sidebar-width: 280px;
            --sidebar-collapsed-width: 90px;
            --text-dark: #334155;
            --text-light: #64748b;
            --gradient-primary: linear-gradient(135deg, #4361ee 0%, #3f37c9 100%);
            --gradient-accent: linear-gradient(135deg, #4895ef 0%, #4cc9f0 100%);
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            color: var(--text-dark);
            transition: all 0.4s ease;
            background-color: #f5f7fb;
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        body.dark-mode {
            background-color: #0f172a !important;
            color: #e2e8f0 !important;
        }
        
        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: white;
            box-shadow: 5px 0 15px rgba(0, 0, 0, 0.05);
            z-index: 1000;
            transition: all 0.4s ease;
            overflow: hidden;
        }
        
        .dark-mode .sidebar {
            background: #1e293b;
            box-shadow: 5px 0 15px rgba(0, 0, 0, 0.2);
        }
        
        .sidebar-collapsed {
            width: var(--sidebar-collapsed-width);
        }
        
        .sidebar-brand {
            padding: 1.5rem 1.5rem 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .dark-mode .sidebar-brand {
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .brand-logo {
            display: flex;
            align-items: center;
            color: var(--primary-color);
            font-weight: 700;
            font-size: 1.25rem;
            text-decoration: none;
        }
        
        .brand-logo i {
            font-size: 28px;
            margin-right: 10px;
            color: var(--primary-color);
            animation: pulse 2s infinite;
        }
        
        .sidebar-collapsed .brand-text {
            display: none;
        }
        
        .toggle-btn {
            background: transparent;
            border: none;
            color: var(--text-dark);
            font-size: 1.25rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .dark-mode .toggle-btn {
            color: #e2e8f0;
        }
        
        .toggle-btn:hover {
            color: var(--primary-color);
            transform: rotate(180deg);
        }
        
        .sidebar-collapsed .toggle-btn {
            transform: rotate(180deg);
        }
        
        .sidebar-menu {
            padding: 1rem 0;
            height: calc(100vh - 80px);
            overflow-y: auto;
        }
        
        .sidebar-menu::-webkit-scrollbar {
            width: 5px;
        }
        
        .sidebar-menu::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }
        
        .dark-mode .sidebar-menu::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
        }
        
        .nav-title {
            padding: 0.75rem 1.5rem;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-light);
            font-weight: 600;
            margin-top: 1rem;
        }
        
        .sidebar-collapsed .nav-title {
            display: none;
        }
        
        .nav-item {
            position: relative;
            margin: 0.25rem 1rem;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            color: var(--text-dark);
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .dark-mode .nav-link {
            color: #e2e8f0;
        }
        
        .nav-link i {
            font-size: 1.1rem;
            margin-right: 12px;
            width: 24px;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .sidebar-collapsed .nav-link i {
            margin-right: 0;
            font-size: 1.25rem;
        }
        
        .sidebar-collapsed .nav-link span {
            display: none;
        }
        
        .nav-link:hover {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary-color);
        }
        
        .dark-mode .nav-link:hover {
            background: rgba(67, 97, 238, 0.2);
        }
        
        .nav-link.active {
            background: var(--gradient-primary);
            color: white !important;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
        }
        
        .nav-link.active::after {
            content: '';
            position: absolute;
            right: -10px;
            top: 50%;
            transform: translateY(-50%);
            width: 20px;
            height: 20px;
            background: white;
            border-radius: 50%;
            box-shadow: -4px 0 8px rgba(0, 0, 0, 0.1);
        }
        
        .dark-mode .nav-link.active::after {
            background: #1e293b;
        }
        
        .sidebar-collapsed .nav-link.active::after {
            display: none;
        }
        
        .nav-dropdown {
            position: relative;
        }
        
        .nav-dropdown-toggle::after {
            content: '\f078';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            margin-left: auto;
            transition: transform 0.3s ease;
        }
        
        .nav-dropdown.show .nav-dropdown-toggle::after {
            transform: rotate(180deg);
        }
        
        .nav-dropdown-menu {
            padding-left: 2.5rem;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }
        
        .nav-dropdown.show .nav-dropdown-menu {
            max-height: 500px;
        }
        
        .sidebar-footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 1rem;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .dark-mode .sidebar-footer {
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .user-badge {
            display: flex;
            align-items: center;
            padding: 0.5rem;
            border-radius: 12px;
            transition: all 0.3s ease;
            color: var(--text-dark);
            text-decoration: none;
        }
        
        .dark-mode .user-badge {
            color: #e2e8f0;
        }
        
        .user-badge:hover {
            background: rgba(67, 97, 238, 0.1);
        }
        
        .dark-mode .user-badge:hover {
            background: rgba(67, 97, 238, 0.2);
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            margin-right: 10px;
            flex-shrink: 0;
        }
        
        .user-info {
            line-height: 1.3;
        }
        
        .user-name {
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .user-role {
            font-size: 0.75rem;
            color: var(--text-light);
        }
        
        .dark-mode .user-role {
            color: #94a3b8;
        }
        
        .sidebar-collapsed .user-info {
            display: none;
        }
        
        .sidebar-collapsed .user-badge {
            justify-content: center;
            padding: 0.75rem;
        }
        
        /* Main Content Styles */
        .main-content {
            margin-left: var(--sidebar-width);
            transition: all 0.4s ease;
            min-height: 100vh;
            padding-top: 1rem;
            padding-bottom: 2rem;
        }
        
        .sidebar-collapsed + .main-content {
            margin-left: var(--sidebar-collapsed-width);
        }
        
        /* Topbar Styles */
        .topbar {
            background: white;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .dark-mode .topbar {
            background: #1e293b;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }
        
        .page-title h1 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 0;
            color: var(--text-dark);
        }
        
        .dark-mode .page-title h1 {
            color: #e2e8f0;
        }
        
        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        /* Card Styles */
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            margin-bottom: 1.5rem;
            background: white;
        }
        
        .dark-mode .card {
            background: #1e293b;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        }
        
        .dark-mode .card:hover {
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
        }
        
        .card-header {
            background: transparent;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            padding: 1.25rem 1.5rem;
            border-radius: 16px 16px 0 0 !important;
        }
        
        .dark-mode .card-header {
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .card-title {
            font-weight: 600;
            margin-bottom: 0;
            color: var(--text-dark);
        }
        
        .dark-mode .card-title {
            color: #e2e8f0;
        }
        
        /* Button Styles */
        .btn-holographic {
            background: var(--gradient-primary);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
            transition: all 0.3s ease;
        }
        
        .btn-holographic:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(67, 97, 238, 0.4);
            color: white;
        }
        
        .btn-holographic::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                to bottom right,
                rgba(255, 255, 255, 0) 0%,
                rgba(255, 255, 255, 0.1) 50%,
                rgba(255, 255, 255, 0) 100%
            );
            transform: rotate(30deg);
            transition: all 0.3s ease;
        }
        
        .btn-holographic:hover::before {
            animation: shine 1.5s infinite;
        }
        
        /* Table Styles */
        .table {
            margin-bottom: 0;
            border-radius: 12px;
            overflow: hidden;
        }
        
        .table th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            color: var(--text-light);
            background-color: var(--primary-light);
            padding: 1rem;
        }
        
        .dark-mode .table th {
            color: #94a3b8;
            background-color: rgba(30, 41, 59, 0.8);
        }
        
        .table td {
            padding: 1rem;
            vertical-align: middle;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .dark-mode .table td {
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0, 0, 0, 0.02);
        }
        
        .dark-mode .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(255, 255, 255, 0.02);
        }
        
        /* Form Styles */
        .form-control, .form-select {
            border-radius: 12px;
            padding: 0.75rem 1rem;
            border: 1px solid rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(67, 97, 238, 0.25);
        }
        
        .dark-mode .form-control, .dark-mode .form-select {
            background-color: #1e293b;
            border-color: rgba(255, 255, 255, 0.1);
            color: #e2e8f0;
        }
        
        /* Dark Mode Toggle */
        .dark-mode-toggle {
            width: 50px;
            height: 26px;
            background: #e0e7ff;
            border-radius: 50px;
            position: relative;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
        }
        
        .dark-mode-toggle::after {
            content: '';
            position: absolute;
            top: 3px;
            left: 3px;
            width: 20px;
            height: 20px;
            background: var(--primary-color);
            border-radius: 50%;
            transition: all 0.3s ease;
        }
        
        .dark-mode .dark-mode-toggle {
            background: #334155;
        }
        
        .dark-mode .dark-mode-toggle::after {
            left: calc(100% - 23px);
            background: white;
        }
        
        /* Animations */
        @keyframes pulse {
            0% { opacity: 0.8; }
            50% { opacity: 1; text-shadow: 0 0 16px rgba(67, 97, 238, 0.8); }
            100% { opacity: 0.8; }
        }
        
        @keyframes shine {
            0% { left: -50%; }
            100% { left: 150%; }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Responsive Adjustments */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                z-index: 1050;
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .sidebar-collapsed {
                width: var(--sidebar-width);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .sidebar-collapsed + .main-content {
                margin-left: 0;
            }
            
            .mobile-menu-btn {
                display: block !important;
            }
        }
        
        /* Utility Classes */
        .fade-in {
            animation: fadeIn 0.5s ease forwards;
        }
        
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }
        .delay-4 { animation-delay: 0.4s; }
        .delay-5 { animation-delay: 0.5s; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <a href="#" class="brand-logo">
                <i class="fas fa-tshirt"></i>
                <span class="brand-text">LaundryExpress</span>
            </a>
            <button class="toggle-btn">
                <i class="fas fa-angle-left"></i>
            </button>
        </div>
        
        <div class="sidebar-menu">
            @auth
                <div class="nav-title">Main Menu</div>
                <div class="nav-item">
                    <a class="nav-link {{ request()->is('dashboard*') ? 'active' : '' }}" href="{{ url('/dashboard/' . auth()->user()->role) }}">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </div>
                
                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'kasir')
                    <div class="nav-item">
                        <a class="nav-link {{ request()->is('members*') ? 'active' : '' }}" href="{{ route('members.index') }}">
                            <i class="fas fa-users"></i>
                            <span>Member</span>
                        </a>
                    </div>
                @endif
                
                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'owner')
                    <div class="nav-item">
                        <a class="nav-link {{ request()->is('outlets*') ? 'active' : '' }}" href="{{ route('outlets.index') }}">
                            <i class="fas fa-store"></i>
                            <span>Outlet</span>
                        </a>
                    </div>
                    <div class="nav-item">
                        <a class="nav-link {{ request()->is('pakets*') ? 'active' : '' }}" href="{{ route('pakets.index') }}">
                            <i class="fas fa-box-open"></i>
                            <span>Paket</span>
                        </a>
                    </div>
                @endif
                
             
                
                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'kasir' || auth()->user()->role === 'owner')
                    <div class="nav-item">
                        <a class="nav-link {{ request()->is('transaksis*') ? 'active' : '' }}" href="{{ route('transaksis.index') }}">
                            <i class="fas fa-exchange-alt"></i>
                            <span>Transaksi</span>
                        </a>
                    </div>
                @endif
                
                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'owner' || auth()->user()->role === 'kasir')
                    <div class="nav-item">
                        <a class="nav-link {{ request()->is('laporan*') ? 'active' : '' }}" href="{{ route('laporan.index') }}">
                            <i class="fas fa-chart-bar"></i>
                            <span>Laporan</span>
                        </a>
                    </div>
                @endif
                
                <div class="nav-title">Account</div>
                <div class="nav-item">
                    <a href="{{ route('logout') }}" class="nav-link">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                </div>
            @endauth
        </div>
        
        <div class="sidebar-footer">
            <a href="#" class="user-badge">
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
                </div>
                <div class="user-info">
                    <div class="user-name">{{ auth()->user()->nama }}</div>
                    <div class="user-role">{{ ucfirst(auth()->user()->role) }}</div>
                </div>
            </a>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="container-fluid">
            <!-- Topbar -->
            <div class="topbar fade-in">
                <div class="d-flex align-items-center">
                    <button class="btn btn-sm me-3 d-lg-none mobile-menu-btn" style="display: none;">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="page-title">
                        <h1>@yield('title', 'Dashboard')</h1>
                    </div>
                </div>
                
                <div class="topbar-actions">
                    <button class="dark-mode-toggle me-2"></button>
                    <div class="dropdown">
                        <button class="btn btn-holographic btn-sm dropdown-toggle" type="button" id="quickActions" data-bs-toggle="dropdown">
                            <i class="fas fa-bolt me-1"></i> Quick Actions
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'kasir')
                                <li><a class="dropdown-item" href="{{ route('members.create') }}"><i class="fas fa-user-plus me-2"></i> Add Member</a></li>
                            @endif
                            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'kasir' || auth()->user()->role === 'owner')
                                <li><a class="dropdown-item" href="{{ route('transaksis.create') }}"><i class="fas fa-plus-circle me-2"></i> New Transaction</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Settings</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Page Content -->
            <div class="container-fluid">
                @include('layouts.alert')
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Sidebar Toggle
            const toggleBtn = document.querySelector('.toggle-btn');
            const sidebar = document.querySelector('.sidebar');
            const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
            
            toggleBtn.addEventListener('click', function() {
                sidebar.classList.toggle('sidebar-collapsed');
            });
            
            mobileMenuBtn.addEventListener('click', function() {
                sidebar.classList.toggle('show');
            });
            
            // Dark Mode Toggle
            const darkModeToggle = document.querySelector('.dark-mode-toggle');
            
            // Check for saved dark mode preference
            if (localStorage.getItem('darkMode') === 'enabled') {
                document.body.classList.add('dark-mode');
            }
            
            darkModeToggle.addEventListener('click', function() {
                document.body.classList.toggle('dark-mode');
                
                if (document.body.classList.contains('dark-mode')) {
                    localStorage.setItem('darkMode', 'enabled');
                } else {
                    localStorage.setItem('darkMode', 'disabled');
                }
            });
            
            // Add animation to cards on scroll
            const animateOnScroll = () => {
                const cards = document.querySelectorAll('.card');
                cards.forEach(card => {
                    const cardPosition = card.getBoundingClientRect().top;
                    const screenPosition = window.innerHeight / 1.3;
                    
                    if (cardPosition < screenPosition) {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }
                });
            };
            
            // Set initial state for animation
            document.querySelectorAll('.card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'all 0.6s ease';
            });
            
            window.addEventListener('scroll', animateOnScroll);
            animateOnScroll(); // Run once on load
            
            // Add hover effect to all buttons with btn class
            document.querySelectorAll('.btn').forEach(btn => {
                btn.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                });
                
                btn.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>

    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            timer: 2000,
            timerProgressBar: true,
            showConfirmButton: false,
            position: 'top-end',
            toast: true,
            background: 'var(--light-color)',
            color: 'var(--dark-color)',
            customClass: {
                popup: 'card'
            }
        });
    </script>
    @endif

    @if($errors->any()))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            html: `{!! implode('<br>', $errors->all()) !!}`,
            confirmButtonColor: 'var(--primary-color)',
            background: 'var(--light-color)',
            color: 'var(--dark-color)',
            customClass: {
                popup: 'card'
            }
        });
    </script>
    @endif

    @if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '{{ session('error') }}',
            confirmButtonColor: 'var(--primary-color)',
            background: 'var(--light-color)',
            color: 'var(--dark-color)',
            customClass: {
                popup: 'card'
            }
        });
    </script>
    @endif
</body>
</html>