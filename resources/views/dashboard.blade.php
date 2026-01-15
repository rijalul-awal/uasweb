<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sleepy Panda</title>
    
    <!-- Google Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #2c3142;
            font-family: 'Outfit', sans-serif;
            color: #e5e7eb;
            min-height: 100vh;
        }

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

        .user-profile {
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

        .profile-section {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        /* Charts Grid */
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .chart-card {
            background: #363b4e;
            border-radius: 12px;
            padding: 1.5rem;
            min-height: 320px;
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .chart-title {
            font-size: 1rem;
            font-weight: 500;
            color: white;
        }

        .legend {
            display: flex;
            gap: 1rem;
            font-size: 0.85rem;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .legend-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        .legend-female {
            background: #e74c8c;
        }

        .legend-male {
            background: #4c7cf5;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: #363b4e;
            border-radius: 12px;
            padding: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-content p {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 0.5rem;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: white;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            background: rgba(255, 255, 255, 0.1);
        }

        /* Line Chart Card */
        .line-chart-card {
            background: #363b4e;
            border-radius: 12px;
            padding: 1.5rem;
        }

        .line-chart-header {
            margin-bottom: 1.5rem;
        }

        .line-chart-title {
            font-size: 1rem;
            font-weight: 500;
            color: white;
            margin-bottom: 0.5rem;
        }

        canvas {
            max-height: 250px !important;
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .container {
                padding: 1.5rem;
            }
            
            .charts-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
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
            
            .charts-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .logo img {
                width: 45px;
                height: 45px;
            }
            
            .logo-text {
                font-size: 1.3rem;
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
            
            .stat-card {
                padding: 1.2rem;
            }
            
            .stat-value {
                font-size: 1.5rem;
            }
            
            .stat-label {
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body>
    @include('layouts.sidebar')
    
    <div class="container">
        <!-- Header -->
        <header class="top-header">
            <div class="logo-section">
                <span class="hamburger">☰</span>
                <div class="logo">
                    <img src="{{ asset('images/icon_transparent.png') }}" alt="Sleepy Panda">
                    <span class="logo-text">Sleepy Panda</span>
                </div>
            </div>
            <div class="search-bar">
                <input type="text" class="search-input" placeholder="Search">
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

        <!-- OAuth2 Token Card (jika ada) -->
        @if(session('api_token'))
        <div style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%); border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem; border: 1px solid rgba(255,255,255,0.1); box-shadow: 0 4px 6px rgba(0,0,0,0.3);">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                <div style="flex: 1;">
                    <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                        <span style="font-size: 1.5rem;">🔐</span>
                        <h3 style="color: #10b981; font-size: 1.1rem; font-weight: 600; margin: 0;">OAuth2 JWT Token Active</h3>
                    </div>
                    <p style="color: rgba(255,255,255,0.7); font-size: 0.9rem; margin: 0;">
                        Authentication token generated with SHA-256 encryption
                    </p>
                </div>
                <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                    <div style="text-align: center; background: rgba(16, 185, 129, 0.1); padding: 0.75rem 1rem; border-radius: 8px; border: 1px solid rgba(16, 185, 129, 0.2);">
                        <div style="color: rgba(255,255,255,0.6); font-size: 0.75rem; margin-bottom: 0.25rem;">Algorithm</div>
                        <div style="color: #10b981; font-weight: 600; font-size: 1rem;">SHA-256</div>
                    </div>
                    <div style="text-align: center; background: rgba(59, 130, 246, 0.1); padding: 0.75rem 1rem; border-radius: 8px; border: 1px solid rgba(59, 130, 246, 0.2);">
                        <div style="color: rgba(255,255,255,0.6); font-size: 0.75rem; margin-bottom: 0.25rem;">Expires In</div>
                        <div style="color: #3b82f6; font-weight: 600; font-size: 1rem;">30 min</div>
                    </div>
                    <div style="text-align: center; background: rgba(16, 185, 129, 0.1); padding: 0.75rem 1rem; border-radius: 8px; border: 1px solid rgba(16, 185, 129, 0.2);">
                        <div style="color: rgba(255,255,255,0.6); font-size: 0.75rem; margin-bottom: 0.25rem;">Status</div>
                        <div style="color: #10b981; font-weight: 600; font-size: 1rem;">✓ Valid</div>
                    </div>
                </div>
            </div>
            <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid rgba(255,255,255,0.1);">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem;">
                    <div style="font-size: 0.85rem; color: rgba(255,255,255,0.6); font-family: monospace;">
                        <strong style="color: rgba(255,255,255,0.8);">Token ID:</strong> <span>{{ substr(session('api_token'), 0, 60) }}...</span>
                    </div>
                    <button onclick="copyToken()" style="background: rgba(16, 185, 129, 0.15); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.3); padding: 0.5rem 1rem; border-radius: 6px; cursor: pointer; font-size: 0.85rem; transition: all 0.3s; font-weight: 500;">
                        📋 Copy Full Token
                    </button>
                </div>
            </div>
        </div>
        @endif

        <!-- Bar Charts (3 cards) -->
        <div class="charts-grid">
            <!-- Daily Report -->
            <div class="chart-card">
                <div class="chart-header">
                    <h3 class="chart-title">Daily Report</h3>
                    <div class="legend">
                        <div class="legend-item">
                            <span class="legend-dot legend-female"></span>
                            <span>Female</span>
                        </div>
                        <div class="legend-item">
                            <span class="legend-dot legend-male"></span>
                            <span>Male</span>
                        </div>
                    </div>
                </div>
                <canvas id="dailyChart"></canvas>
            </div>

            <!-- Weekly Report -->
            <div class="chart-card">
                <div class="chart-header">
                    <h3 class="chart-title">Weekly Report</h3>
                    <div class="legend">
                        <div class="legend-item">
                            <span class="legend-dot legend-female"></span>
                            <span>Female</span>
                        </div>
                        <div class="legend-item">
                            <span class="legend-dot legend-male"></span>
                            <span>Male</span>
                        </div>
                    </div>
                </div>
                <canvas id="weeklyChart"></canvas>
            </div>

            <!-- Monthly Report -->
            <div class="chart-card">
                <div class="chart-header">
                    <h3 class="chart-title">Monthly Report</h3>
                    <div class="legend">
                        <div class="legend-item">
                            <span class="legend-dot legend-female"></span>
                            <span>Female</span>
                        </div>
                        <div class="legend-item">
                            <span class="legend-dot legend-male"></span>
                            <span>Male</span>
                        </div>
                    </div>
                </div>
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-content">
                    <p>Total Users</p>
                    <div class="stat-value">{{ number_format($totalUsers) }}</div>
                </div>
                <div class="stat-icon">👥</div>
            </div>
            <div class="stat-card">
                <div class="stat-content">
                    <p>Female Users</p>
                    <div class="stat-value">{{ number_format($totalFemaleUsers) }}</div>
                </div>
                <div class="stat-icon">👩</div>
            </div>
            <div class="stat-card">
                <div class="stat-content">
                    <p>Male Users</p>
                    <div class="stat-value">{{ number_format($totalMaleUsers) }}</div>
                </div>
                <div class="stat-icon">👨</div>
            </div>
            <div class="stat-card">
                <div class="stat-content">
                    <p>Average Time</p>
                    <div class="stat-value">{{ $avgTime }}</div>
                </div>
                <div class="stat-icon">⏰</div>
            </div>
        </div>

        <!-- Line Chart -->
        <div class="line-chart-card">
            <div class="line-chart-header">
                <h3 class="line-chart-title">Average Users Sleep Time</h3>
                <div class="legend">
                    <div class="legend-item">
                        <span class="legend-dot legend-female"></span>
                        <span>Female</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot legend-male"></span>
                        <span>Male</span>
                    </div>
                </div>
            </div>
            <canvas id="lineChart"></canvas>
        </div>
    </div>

    <script>
        // Chart.js default config
        Chart.defaults.color = 'rgba(255, 255, 255, 0.7)';
        Chart.defaults.borderColor = 'rgba(255, 255, 255, 0.1)';

        // Daily Chart
        new Chart(document.getElementById('dailyChart'), {
            type: 'bar',
            data: {
                labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                datasets: [{
                    label: 'Female',
                    data: [2100, 2000, 1800, 2200, 2000, 300, 500],
                    backgroundColor: '#e74c8c',
                    barThickness: 6
                }, {
                    label: 'Male',
                    data: [2000, 2200, 2100, 1200, 2200, 1200, 500],
                    backgroundColor: '#4c7cf5',
                    barThickness: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 2500,
                        ticks: {
                            stepSize: 500,
                            color: 'rgba(255, 255, 255, 0.5)',
                            font: { size: 11 }
                        },
                        grid: { color: 'rgba(255, 255, 255, 0.05)' }
                    },
                    x: {
                        ticks: { color: 'rgba(255, 255, 255, 0.5)', font: { size: 11 } },
                        grid: { display: false }
                    }
                }
            }
        });

        // Weekly Chart
        new Chart(document.getElementById('weeklyChart'), {
            type: 'bar',
            data: {
                labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                datasets: [{
                    label: 'Female',
                    data: [2100, 2000, 2000, 2200],
                    backgroundColor: '#e74c8c',
                    barThickness: 10
                }, {
                    label: 'Male',
                    data: [2000, 2100, 1900, 2000],
                    backgroundColor: '#4c7cf5',
                    barThickness: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 2500,
                        ticks: {
                            stepSize: 500,
                            color: 'rgba(255, 255, 255, 0.5)',
                            font: { size: 11 }
                        },
                        grid: { color: 'rgba(255, 255, 255, 0.05)' }
                    },
                    x: {
                        ticks: { color: 'rgba(255, 255, 255, 0.5)', font: { size: 11 } },
                        grid: { display: false }
                    }
                }
            }
        });

        // Monthly Chart
        new Chart(document.getElementById('monthlyChart'), {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt'],
                datasets: [{
                    label: 'Female',
                    data: [2100, 2000, 2000, 1800, 1900, 1850, 1700, 1950, 1900, 2000],
                    backgroundColor: '#e74c8c',
                    barThickness: 8
                }, {
                    label: 'Male',
                    data: [2000, 2100, 2000, 1850, 1900, 1900, 1800, 1800, 1900, 2000],
                    backgroundColor: '#4c7cf5',
                    barThickness: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 2500,
                        ticks: {
                            stepSize: 500,
                            color: 'rgba(255, 255, 255, 0.5)',
                            font: { size: 11 }
                        },
                        grid: { color: 'rgba(255, 255, 255, 0.05)' }
                    },
                    x: {
                        ticks: { color: 'rgba(255, 255, 255, 0.5)', font: { size: 10 } },
                        grid: { display: false }
                    }
                }
            }
        });

        // Line Chart
        new Chart(document.getElementById('lineChart'), {
            type: 'line',
            data: {
                labels: ['Jan 01', 'Jan 02', 'Jan 03', 'Jan 04', 'Jan 05', 'Jan 06'],
                datasets: [{
                    label: 'Female',
                    data: [6, 4, 5, 4, 5, 7],
                    borderColor: '#e74c8c',
                    backgroundColor: 'transparent',
                    borderWidth: 2,
                    tension: 0.4,
                    pointRadius: 0,
                    pointHoverRadius: 5
                }, {
                    label: 'Male',
                    data: [7, 5, 4, 6, 5, 6],
                    borderColor: '#4c7cf5',
                    backgroundColor: 'transparent',
                    borderWidth: 2,
                    tension: 0.4,
                    pointRadius: 0,
                    pointHoverRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                aspectRatio: 4,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 10,
                        ticks: {
                            stepSize: 2,
                            callback: value => value + 'j',
                            color: 'rgba(255, 255, 255, 0.5)',
                            font: { size: 11 }
                        },
                        grid: { color: 'rgba(255, 255, 255, 0.05)' },
                        title: {
                            display: true,
                            text: 'Time (h)',
                            color: 'rgba(255, 255, 255, 0.5)',
                            font: { size: 11 }
                        }
                    },
                    x: {
                        ticks: { color: 'rgba(255, 255, 255, 0.5)', font: { size: 11 } },
                        grid: { color: 'rgba(255, 255, 255, 0.05)' }
                    }
                }
            }
        });

        // Token copy function
        function copyToken() {
            const token = sessionStorage.getItem('api_token');
            if (token) {
                navigator.clipboard.writeText(token).then(() => {
                    const btn = event.target;
                    const originalText = btn.innerHTML;
                    btn.innerHTML = '✓ Copied!';
                    btn.style.background = 'rgba(16, 185, 129, 0.3)';
                    btn.style.borderColor = 'rgba(16, 185, 129, 0.5)';
                    setTimeout(() => {
                        btn.innerHTML = originalText;
                        btn.style.background = 'rgba(16, 185, 129, 0.15)';
                        btn.style.borderColor = 'rgba(16, 185, 129, 0.3)';
                    }, 2000);
                });
            }
        }

        // Store OAuth2 token in sessionStorage
        @if(session('api_token'))
        sessionStorage.setItem('api_token', '{{ session('api_token') }}');
        console.log('%c🔐 OAuth2 JWT Token Generated!', 'color: #10b981; font-size: 14px; font-weight: bold;');
        console.log('%cToken Details:', 'color: #667eea; font-weight: bold;');
        console.log('├─ Algorithm: SHA-256');
        console.log('├─ Expiration: 30 minutes');
        console.log('├─ Length: {{ strlen(session('api_token')) }} characters');
        console.log('└─ Full Token:', '{{ session('api_token') }}');
        @endif
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    @include('layouts.oauth-token-script')
</body>
</html>
