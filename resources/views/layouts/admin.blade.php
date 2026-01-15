<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Sleepy Panda Admin</title>
    
    <!-- Google Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    @stack('styles')
    
    <style>
        :root {
            --primary-color: #3b82f6;
            --secondary-color: #ec4899;
            --sidebar-width: 200px;
            --bg-dark: #2c3548;
            --card-dark: #3d4a63;
            --text-light: #e5e7eb;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background-color: var(--bg-dark);
            color: var(--text-light);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            overflow-x: hidden;
        }
        
        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background-color: rgba(20, 25, 40, 0.8);
            backdrop-filter: blur(10px);
            padding: 1.5rem;
            z-index: 1050;
            transition: transform 0.3s ease;
            transform: translateX(-100%);
        }
        
        .sidebar.show {
            transform: translateX(0);
        }
        
        .admin-label {
            padding: 0 0 1.5rem;
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
            font-weight: 500;
            text-transform: none;
            letter-spacing: 0.5px;
        }
        
        .sidebar-nav {
            padding: 0;
        }
        
        .nav-item-custom {
            margin-bottom: 0.75rem;
        }
        
        .nav-link-custom {
            display: block;
            padding: 0.85rem 1rem;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 8px;
            transition: all 0.2s;
            font-size: 0.9rem;
            text-align: center;
            background-color: rgba(255, 255, 255, 0.03);
        }
        
        .nav-link-custom:hover {
            background-color: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.25);
            color: #ffffff;
        }
        
        .nav-link-custom.active {
            background-color: rgba(59, 130, 246, 0.2);
            border-color: rgba(59, 130, 246, 0.4);
            color: #60a5fa;
        }
        
        /* Container */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        /* Header */
        .top-header {
            background-color: transparent;
            padding: 2rem 1.5rem 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .logo-section {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .hamburger {
            font-size: 1.5rem;
            color: white;
            cursor: pointer;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .logo img {
            width: 60px;
            height: 60px;
        }
        
        .logo-text {
            font-size: 1.8rem;
            font-weight: 600;
            color: white;
        }
        
        .search-bar {
            flex: 1;
            max-width: 400px;
            margin: 0 2rem;
            position: relative;
        }
        
        .search-input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.5rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            color: white;
            font-size: 0.95rem;
        }
        
        .search-input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }
        
        .search-input:focus {
            outline: none;
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.2);
        }
        
        .search-bar::before {
            content: '🔍';
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
        }
        
        .profile-section {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .profile-info {
            text-align: right;
        }
        
        .profile-greeting {
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.5);
        }
        
        .profile-name {
            font-size: 0.95rem;
            font-weight: 600;
            color: #ffffff;
        }
        
        .profile-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, #60a5fa 0%, #ec4899 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.1rem;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, #60a5fa 0%, #ec4899 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.1rem;
            cursor: pointer;
        }
        
        /* Content Area */
        .content-area {
            margin-top: 2rem;
        }
        
        /* Burger Menu */
        .mobile-toggle {
            display: block;
            background: none;
            border: none;
            color: #ffffff;
            font-size: 24px;
            cursor: pointer;
            padding: 0.5rem;
            margin-right: 0.5rem;
        }
        
        .mobile-toggle:hover {
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
        }
        
        /* Sidebar Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }
        
        .sidebar-overlay.show {
            display: block;
        }
        
        /* Responsive Design */
        @media (max-width: 1200px) {
            .container {
                padding: 1.5rem;
            }
        }

        @media (max-width: 991px) {
            .sidebar {
                width: 250px;
            }
        }
        
        @media (max-width: 768px) {
            .top-header {
                flex-wrap: wrap;
                gap: 1rem;
            }
            
            .logo-section {
                flex: 1;
            }
            
            .search-bar {
                order: 3;
                flex: 100%;
                max-width: 100%;
                margin: 0;
            }
            
            .profile-section {
                gap: 0.5rem;
            }
            
            .profile-info {
                display: none;
            }
            
            .logo img {
                width: 45px;
                height: 45px;
            }
            
            .logo-text {
                font-size: 1.3rem;
            }
            
            .content-area {
                padding: 1rem;
            }
        }
        
        @media (max-width: 576px) {
            .container {
                padding: 1rem;
            }
            
            .hamburger {
                font-size: 1.3rem;
            }
            
            .logo img {
                width: 40px;
                height: 40px;
            }
            
            .logo-text {
                font-size: 1.1rem;
            }
            
            .profile-avatar {
                width: 35px;
                height: 35px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    @include('layouts.sidebar')
    
    <!-- Container -->
    <div class="container">
        <!-- Top Header -->
        <header class="top-header">
            <div class="logo-section">
                <span class="hamburger">☰</span>
                <div class="logo">
                    <img src="{{ asset('images/icon_transparent.png') }}" alt="Sleepy Panda">
                    <span class="logo-text">Sleepy Panda</span>
                </div>
            </div>
            <div class="search-bar">
                <form method="GET" action="{{ url()->current() }}" style="margin: 0; width: 100%;" id="searchForm">
                    <input type="text" 
                           name="search" 
                           class="search-input" 
                           placeholder="Search..." 
                           value="{{ request('search') }}"
                           id="searchInput">
                </form>
            </div>
            <div class="profile-section">
                <div class="profile-info">
                    <div class="profile-greeting">Hello,</div>
                    <div class="profile-name">{{ Auth::user()->name }}</div>
                </div>
                <div class="dropdown">
                    <div class="profile-avatar" data-bs-toggle="dropdown" style="cursor: pointer;">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <span class="material-icons-outlined small me-2">logout</span>
                                    Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>
        
        <!-- Page Content -->
        <div class="content-area">
            @yield('content')
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Search functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const searchForm = document.getElementById('searchForm');
            
            if (searchInput && searchForm) {
                // Submit on Enter key
                searchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        searchForm.submit();
                    }
                });
                
                // Submit on blur (when clicking outside) if value changed
                let lastValue = searchInput.value;
                searchInput.addEventListener('blur', function() {
                    if (searchInput.value !== lastValue) {
                        searchForm.submit();
                    }
                });
            }
        });
    
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const body = document.body;
            
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
            body.classList.toggle('sidebar-open');
        }
    </script>
    
    @stack('scripts')
</body>
</html>
