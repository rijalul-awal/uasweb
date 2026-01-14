<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <h2 class="sidebar-title">Admin Site</h2>
    <ul class="sidebar-menu">
        <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a></li>
        <li><a href="{{ route('sleep-journal.index') }}" class="{{ request()->routeIs('sleep-journal.*') ? 'active' : '' }}">Jurnal</a></li>
        <li><a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">Report</a></li>
        <li><a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">Database User</a></li>
        <li><a href="#" class="{{ request()->routeIs('profile.edit') ? 'active' : '' }}">Update Data</a></li>
        <li><a href="{{ route('forgot.password.form') }}" class="{{ request()->routeIs('forgot.password.form') ? 'active' : '' }}">Reset Password</a></li>
    </ul>
</div>

<!-- Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<style>
    /* Sidebar */
    .sidebar {
        position: fixed;
        left: 0;
        top: 0;
        width: 280px;
        height: 100vh;
        background: #1e2433;
        padding: 2.5rem 1.5rem;
        z-index: 100;
        transform: translateX(-100%);
        transition: transform 0.3s ease;
        overflow-y: auto;
    }
    
    .sidebar.active {
        transform: translateX(0);
    }
    
    .sidebar-title {
        color: white;
        font-size: 1.6rem;
        font-weight: 600;
        margin-bottom: 2.5rem;
        text-align: center;
    }
    
    .sidebar-menu {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .sidebar-menu li {
        margin-bottom: 0.8rem;
    }
    
    .sidebar-menu a {
        display: block;
        padding: 1rem 1.5rem;
        color: #9ca3af;
        text-decoration: none;
        border-radius: 10px;
        transition: all 0.2s;
        font-size: 1rem;
        text-align: center;
        border: 1px solid rgba(255, 255, 255, 0.1);
        background: transparent;
    }
    
    .sidebar-menu a:hover {
        background: rgba(255, 255, 255, 0.05);
        color: white;
        border-color: rgba(255, 255, 255, 0.2);
    }
    
    .sidebar-menu a.active {
        background: rgba(59, 130, 246, 0.2);
        color: white;
        border-color: rgba(59, 130, 246, 0.4);
    }
    
    .sidebar-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.6);
        z-index: 99;
        display: none;
    }
    
    .sidebar-overlay.active {
        display: block;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const hamburger = document.querySelector('.hamburger');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        
        if (hamburger && sidebar && overlay) {
            hamburger.addEventListener('click', function(e) {
                e.preventDefault();
                sidebar.classList.toggle('active');
                overlay.classList.toggle('active');
            });
            
            overlay.addEventListener('click', function() {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            });
        }
    });
</script>
