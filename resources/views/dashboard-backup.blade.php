<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sleepy Panda</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
    <style>
    :root {
        --primary: #3b82f6;
        --secondary: #ec4899;
        --bg-dark: #2c3548;
        --card-dark: #3d4557;
    }
    
    * { margin: 0; padding: 0; box-sizing: border-box; }
    
    body {
        background: var(--bg-dark);
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        color: #e5e7eb;
    }
    
    .container { max-width: 1600px; margin: 0 auto; padding: 1.5rem 2rem; }
    
    /* Header */
    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }
    
    .logo-section {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .hamburger {
        color: white;
        font-size: 1.5rem;
        cursor: pointer;
    }
    
    .logo {
        width: 36px;
        height: 36px;
    }
    
    .logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }
    
    .brand-name {
        color: white;
        font-size: 1.3rem;
        font-weight: 600;
    }
    
    .search-box {
        position: relative;
        width: 300px;
    }
    
    .search-box input {
        width: 100%;
        padding: 0.55rem 1rem 0.55rem 2.5rem;
        border-radius: 20px;
        border: none;
        background: rgba(255, 255, 255, 0.08);
        color: white;
        font-size: 0.85rem;
    }
    
    .search-box input::placeholder { color: rgba(255, 255, 255, 0.4); }
    
    .search-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: rgba(255, 255, 255, 0.4);
    }
    
    .user-profile {
        display: flex;
        align-items: center;
        gap: 0.8rem;
    }
    
    .user-greeting {
        color: white;
        font-size: 0.9rem;
    }
    
    .user-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.85);
    }
    
    /* Grid */
    .grid-3 {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .grid-4 {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    /* Card */
    .card {
        background: var(--card-dark);
        border-radius: 12px;
        padding: 1.5rem;
    }
    
    /* Report Card */
    .report-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.2rem;
    }
    
    .report-title {
        color: #f3f4f6;
        font-size: 1rem;
        font-weight: 600;
    }
    
    .legend {
        display: flex;
        gap: 0.8rem;
        font-size: 0.7rem;
    }
    
    .legend-item {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        color: #9ca3af;
    }
    
    .legend-dot {
        width: 10px;
        height: 10px;
        border-radius: 2px;
    }
    
    .legend-female { background: var(--secondary); }
    .legend-male { background: var(--primary); }
    
    /* Bar Chart */
    .chart-wrapper {
        height: 240px;
        display: flex;
        align-items: flex-end;
    }
    
    .y-labels {
        display: flex;
        flex-direction: column-reverse;
        justify-content: space-between;
        height: calc(100% - 25px);
        width: 38px;
        font-size: 0.7rem;
        color: #6b7280;
        text-align: right;
        padding-right: 8px;
    }
    
    .bar-chart {
        flex: 1;
        display: flex;
        align-items: flex-end;
        height: calc(100% - 25px);
        gap: 0.4rem;
        padding: 0 0.5rem;
        border-left: 1px solid rgba(255, 255, 255, 0.05);
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }
    
    .bar-group {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        height: 100%;
    }
    
    .bars {
        display: flex;
        gap: 4px;
        align-items: flex-end;
        flex: 1;
        width: 100%;
        justify-content: center;
    }
    
    .bar {
        width: 12px;
        border-radius: 3px 3px 0 0;
        animation: growUp 0.8s ease-out forwards;
        transform-origin: bottom;
        transform: scaleY(0);
    }
    
    @keyframes growUp {
        to { transform: scaleY(1); }
    }
    
    .bar-female { background: var(--secondary); }
    .bar-male { background: var(--primary); }
    
    .bar-label {
        color: #6b7280;
        font-size: 0.7rem;
        margin-top: 0.4rem;
    }
    
    /* Stat Card */
    .stat-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    
    .stat-content p {
        color: #9ca3af;
        font-size: 0.75rem;
        text-transform: none;
        margin-bottom: 0.5rem;
        letter-spacing: 0;
    }
    
    .stat-value {
        color: white;
        font-size: 2.2rem;
        font-weight: 700;
    }
    
    .stat-icon {
        width: 54px;
        height: 54px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
    }
    
    .icon-primary {
        background: rgba(59, 130, 246, 0.1);
        color: var(--primary);
    }
    
    .icon-secondary {
        background: rgba(236, 72, 153, 0.1);
        color: var(--secondary);
    }
    
    .icon-success {
        background: rgba(34, 197, 94, 0.1);
        color: #22c55e;
    }
    
    /* Line Chart */
    .chart-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }
    
    .chart-title h5 {
        color: #f3f4f6;
        font-size: 1rem;
        font-weight: 600;
    }
    
    canvas {
        max-height: 300px !important;
    }
</style>
</head>
<body>
@include('layouts.sidebar')

<!-- Main Content -->
<div class="main-content">
<div class="container">
    <!-- Header -->
    <div class="header">
        <div class="logo-section">
            <span class="hamburger">☰</span>
            <div class="logo">
                <img src="{{ asset('images/icon_transparent.png') }}" alt="Sleepy Panda">
            </div>
            <span class="brand-name">Sleepy Panda</span>
        </div>
        
        <div class="search-box">
            <span class="search-icon">🔍</span>
            <input type="text" placeholder="Search">
        </div>
        
        <div class="user-profile">
            <span class="user-greeting">Halo, {{ Auth::user()->name }}</span>
            <div class="user-avatar"></div>
        </div>
    </div>
    
    <!-- OAuth2 Token Status Card -->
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
                    <div style="color: #3b82f6; font-weight: 600; font-size: 1rem;" id="token-expires">30 min</div>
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
                    <strong style="color: rgba(255,255,255,0.8);">Token ID:</strong> <span id="token-preview">{{ substr(session('api_token'), 0, 60) }}...</span>
                </div>
                <button onclick="copyToken()" style="background: rgba(16, 185, 129, 0.15); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.3); padding: 0.5rem 1rem; border-radius: 6px; cursor: pointer; font-size: 0.85rem; transition: all 0.3s; font-weight: 500;">
                    📋 Copy Full Token
                </button>
            </div>
        </div>
    </div>
    @endif
    
    <!-- Report Cards -->
    <div class="grid-3">
        <!-- Daily Report -->
        <div class="card">
            <div class="report-header">
                <span class="report-title">Daily Report</span>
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
            <div class="chart-wrapper">
                <div class="y-labels">
                    <div>2500</div>
                    <div>2000</div>
                    <div>1000</div>
                    <div>100</div>
                    <div>10</div>
                    <div>0</div>
                </div>
                <div class="bar-chart">
                    @php
                        $days = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
                        $dailyFemaleMap = [];
                        $dailyMaleMap = [];
                        
                        foreach ($dailyDataFemale as $data) {
                            $dayOfWeek = date('w', strtotime($data->date));
                            $dailyFemaleMap[$dayOfWeek] = $data->avg_minutes;
                        }
                        
                        foreach ($dailyDataMale as $data) {
                            $dayOfWeek = date('w', strtotime($data->date));
                            $dailyMaleMap[$dayOfWeek] = $data->avg_minutes;
                        }
                        
                        $maxDaily = 2500;
                    @endphp
                    @for ($i = 0; $i < 7; $i++)
                        <div class="bar-group">
                            <div class="bars">
                                <div class="bar bar-female" style="height: {{ (($dailyFemaleMap[$i] ?? 0) / $maxDaily * 100) }}%; animation-delay: {{ $i * 0.05 }}s"></div>
                                <div class="bar bar-male" style="height: {{ (($dailyMaleMap[$i] ?? 0) / $maxDaily * 100) }}%; animation-delay: {{ ($i * 0.05) + 0.025 }}s"></div>
                            </div>
                            <span class="bar-label">{{ $days[$i] }}</span>
                        </div>
                    @endfor
                </div>
            </div>
        </div>

        <!-- Weekly Report -->
        <div class="card">
            <div class="report-header">
                <span class="report-title">Weekly Report</span>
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
            <div class="chart-wrapper">
                <div class="y-labels">
                    <div>2500</div>
                    <div>2000</div>
                    <div>1000</div>
                    <div>100</div>
                    <div>10</div>
                    <div>0</div>
                </div>
                <div class="bar-chart">
                    @php $maxWeekly = 2500; @endphp
                    @for ($i = 0; $i < 4; $i++)
                        <div class="bar-group">
                            <div class="bars">
                                <div class="bar bar-female" style="height: {{ (($weeklyDataFemale[$i]->avg_minutes ?? 0) / $maxWeekly * 100) }}%; animation-delay: {{ $i * 0.1 }}s"></div>
                                <div class="bar bar-male" style="height: {{ (($weeklyDataMale[$i]->avg_minutes ?? 0) / $maxWeekly * 100) }}%; animation-delay: {{ ($i * 0.1) + 0.05 }}s"></div>
                            </div>
                            <span class="bar-label">Week {{ $i + 1 }}</span>
                        </div>
                    @endfor
                </div>
            </div>
        </div>

        <!-- Monthly Report -->
        <div class="card">
            <div class="report-header">
                <span class="report-title">Monthly Report</span>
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
            <div class="chart-wrapper">
                <div class="y-labels">
                    <div>2500</div>
                    <div>2000</div>
                    <div>1000</div>
                    <div>100</div>
                    <div>10</div>
                    <div>0</div>
                </div>
                <div class="bar-chart">
                    @php
                        $maxMonthly = 2500;
                        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt'];
                    @endphp
                    @for ($i = 0; $i < 10; $i++)
                        <div class="bar-group">
                            <div class="bars">
                                <div class="bar bar-female" style="height: {{ (($monthlyDataFemale[$i]->avg_minutes ?? 0) / $maxMonthly * 100) }}%; width: 8px; animation-delay: {{ $i * 0.05 }}s"></div>
                                <div class="bar bar-male" style="height: {{ (($monthlyDataMale[$i]->avg_minutes ?? 0) / $maxMonthly * 100) }}%; width: 8px; animation-delay: {{ ($i * 0.05) + 0.025 }}s"></div>
                            </div>
                            <span class="bar-label">{{ $months[$i] }}</span>
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="grid-4">
        <div class="card stat-card">
            <div class="stat-content">
                <p>Total Users</p>
                <div class="stat-value">{{ number_format($totalUsers) }}</div>
            </div>
            <div class="stat-icon icon-primary">
                <span class="material-icons-outlined">group</span>
            </div>
        </div>
        
        <div class="card stat-card">
            <div class="stat-content">
                <p>Female Users</p>
                <div class="stat-value">{{ number_format($totalFemaleUsers) }}</div>
            </div>
            <div class="stat-icon icon-secondary">
                <span class="material-icons-outlined">female</span>
            </div>
        </div>
        
        <div class="card stat-card">
            <div class="stat-content">
                <p>Male Users</p>
                <div class="stat-value">{{ number_format($totalMaleUsers) }}</div>
            </div>
            <div class="stat-icon icon-primary">
                <span class="material-icons-outlined">male</span>
            </div>
        </div>
        
        <div class="card stat-card">
            <div class="stat-content">
                <p>Average Time</p>
                <div class="stat-value">{{ $avgTime }}</div>
            </div>
            <div class="stat-icon icon-success">
                <span class="material-icons-outlined">schedule</span>
            </div>
        </div>
    </div>
    
    <!-- Line Chart -->
    <div class="card">
        <div class="chart-title">
            <h5>Average Users Sleep Time</h5>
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
        <canvas id="sleepChart"></canvas>
    </div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    new Chart(document.getElementById('sleepChart'), {
        type: 'line',
        data: {
            labels: [@foreach($avgSleepFemale as $data)'Jan {{ str_pad(date("d", strtotime($data->date)), 2, "0", STR_PAD_LEFT) }}'{{ !$loop->last ? ',' : '' }}@endforeach],
            datasets: [{
                label: 'Female',
                data: [@foreach($avgSleepFemale as $data){{ $data->avg_hours ?? 0 }}{{ !$loop->last ? ',' : '' }}@endforeach],
                borderColor: '#ec4899',
                backgroundColor: 'transparent',
                borderWidth: 3,
                tension: 0.45,
                pointRadius: 0,
                pointHoverRadius: 6,
                pointBackgroundColor: '#ec4899'
            }, {
                label: 'Male',
                data: [@foreach($avgSleepMale as $data){{ $data->avg_hours ?? 0 }}{{ !$loop->last ? ',' : '' }}@endforeach],
                borderColor: '#3b82f6',
                backgroundColor: 'transparent',
                borderWidth: 3,
                tension: 0.45,
                pointRadius: 0,
                pointHoverRadius: 6,
                pointBackgroundColor: '#3b82f6'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            aspectRatio: 3,
            plugins: {
                legend: { display: false },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    backgroundColor: 'rgba(61, 69, 87, 0.95)',
                    padding: 12
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 10,
                    grid: { color: 'rgba(255, 255, 255, 0.05)', drawBorder: false },
                    ticks: { 
                        color: '#6b7280', 
                        font: { size: 11 }, 
                        stepSize: 2,
                        callback: function(value) {
                            return value + 'j';
                        }
                    },
                    border: { display: false }
                },
                x: {
                    grid: { color: 'rgba(255, 255, 255, 0.05)', drawBorder: false },
                    ticks: { color: '#6b7280', font: { size: 10 } },
                    border: { display: false }
                }
            }
        }
    });
    
    // OAuth2 Token Management Functions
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
        } else {
            alert('Token not found in sessionStorage');
        }
    }
    
    // Show full token in console
    @if(session('api_token'))
    console.log('%c🔐 OAuth2 JWT Token Generated!', 'color: #10b981; font-size: 14px; font-weight: bold;');
    console.log('%cToken Details:', 'color: #667eea; font-weight: bold;');
    console.log('├─ Algorithm: SHA-256');
    console.log('├─ Expiration: 30 minutes');
    console.log('├─ Length: {{ strlen(session('api_token')) }} characters');
    console.log('└─ Full Token:', '{{ session('api_token') }}');
    console.log('%cToken stored in sessionStorage as "api_token"', 'color: #f59e0b; font-style: italic;');
    @endif
</script>

@include('layouts.oauth-token-script')

</body>
</html>
