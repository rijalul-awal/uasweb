<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sleepy Panda</title>
    <style>
    body {
        background: #2c3548;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        margin: 0;
        padding: 0;
    }
    
    .dashboard-wrapper {
        background: #2c3548;
        min-height: 100vh;
        padding: 1.2rem 2.5rem;
    }
    
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.8rem;
        padding: 0.3rem 0;
    }
    
    .logo-section {
        display: flex;
        align-items: center;
        gap: 0.9rem;
    }
    
    .hamburger {
        color: white;
        font-size: 1.6rem;
        cursor: pointer;
        line-height: 1;
        font-weight: 300;
    }
    
    .logo {
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
    }
    
    .logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }
    
    .brand-name {
        color: white;
        font-size: 1.4rem;
        font-weight: 600;
        letter-spacing: -0.3px;
    }
    
    .search-box {
        position: relative;
        width: 300px;
    }
    
    .search-box input {
        width: 100%;
        padding: 0.6rem 1rem 0.6rem 2.5rem;
        border-radius: 20px;
        border: none;
        background: rgba(255, 255, 255, 0.08);
        color: white;
        font-size: 0.85rem;
    }
    
    .search-box input::placeholder {
        color: rgba(255, 255, 255, 0.4);
    }
    
    .search-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: rgba(255, 255, 255, 0.4);
        font-size: 0.95rem;
    }
    
    .user-profile {
        display: flex;
        align-items: center;
        gap: 0.8rem;
    }
    
    .user-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.85);
    }
    
    .user-greeting {
        color: white;
        font-size: 0.9rem;
        font-weight: 400;
    }
    
    .reports-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .report-card {
        background: #3d4557;
        border-radius: 12px;
        padding: 1.3rem 1.5rem;
    }
    
    .report-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }
    
    .report-title {
        color: white;
        font-size: 1.1rem;
        font-weight: 600;
    }
    
    .legend {
        display: flex;
        gap: 1rem;
        font-size: 0.85rem;
    }
    
    .legend-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: white;
    }
    
    .legend-color {
        width: 12px;
        height: 12px;
        border-radius: 3px;
    }
    
    .legend-female { background: #ec4899; }
    .legend-male { background: #3b82f6; }
    
    .chart-container {
        height: 180px;
        margin-bottom: 0;
        position: relative;
        padding-left: 45px;
    }
    
    .y-axis-labels {
        position: absolute;
        left: 0;
        top: 0;
        bottom: 25px;
        width: 40px;
        display: flex;
        flex-direction: column-reverse;
        justify-content: space-between;
        font-size: 0.7rem;
        color: rgba(255, 255, 255, 0.4);
        padding-right: 5px;
        text-align: right;
    }
    
    .bar-chart {
        display: flex;
        align-items: flex-end;
        height: calc(100% - 25px);
        gap: 0.8rem;
        padding: 0 0.5rem;
        border-left: 1px solid rgba(255, 255, 255, 0.1);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .bar-group {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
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
        transition: opacity 0.3s;
    }
    
    .bar:hover {
        opacity: 0.8;
    }
    
    .bar-female { background: #ec4899; }
    .bar-male { background: #3b82f6; }
    
    .bar-label {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.75rem;
        margin-top: 0.5rem;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .stat-card {
        background: #3d4557;
        border-radius: 12px;
        padding: 1.3rem 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        background: rgba(255, 255, 255, 0.1);
    }
    
    .stat-content {
        flex: 1;
    }
    
    .stat-label {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
    }
    
    .stat-value {
        color: white;
        font-size: 2rem;
        font-weight: 700;
    }
    
    .chart-card {
        background: #3d4557;
        border-radius: 12px;
        padding: 1.5rem 2rem;
    }
    
    .chart-title {
        color: white;
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .line-chart-container {
        height: 280px;
        position: relative;
        padding-left: 50px;
    }
    
    .line-chart-y-labels {
        position: absolute;
        left: 0;
        top: 0;
        bottom: 30px;
        width: 45px;
        display: flex;
        flex-direction: column-reverse;
        justify-content: space-between;
        color: rgba(255, 255, 255, 0.3);
        font-size: 0.75rem;
        text-align: right;
        padding-right: 10px;
    }
    
    canvas {
        width: 100% !important;
        height: 100% !important;
    }
</style>
</head>
<body>
<div class="dashboard-wrapper">
    <!-- Header -->
    <div class="dashboard-header">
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
    
    <!-- Report Cards -->
    <div class="reports-grid">
        <!-- Daily Report -->
        <div class="report-card">
            <div class="report-header">
                <span class="report-title">Daily Report</span>
                <div class="legend">
                    <div class="legend-item">
                        <span class="legend-color legend-female"></span>
                        <span>Female</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-color legend-male"></span>
                        <span>Male</span>
                    </div>
                </div>
            </div>
            <div class="chart-container">
                <div class="y-axis-labels">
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
                                <div class="bar bar-female" style="height: {{ (($dailyFemaleMap[$i] ?? 0) / $maxDaily * 100) }}%;"></div>
                                <div class="bar bar-male" style="height: {{ (($dailyMaleMap[$i] ?? 0) / $maxDaily * 100) }}%;"></div>
                            </div>
                            <span class="bar-label">{{ $days[$i] }}</span>
                        </div>
                    @endfor
                </div>
            </div>
        </div>

        <!-- Weekly Report -->
        <div class="report-card">
            <div class="report-header">
                <span class="report-title">Weekly Report</span>
                <div class="legend">
                    <div class="legend-item">
                        <span class="legend-color legend-female"></span>
                        <span>Female</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-color legend-male"></span>
                        <span>Male</span>
                    </div>
                </div>
            </div>
            <div class="chart-container">
                <div class="y-axis-labels">
                    <div>2500</div>
                    <div>2000</div>
                    <div>1000</div>
                    <div>100</div>
                    <div>10</div>
                    <div>0</div>
                </div>
                <div class="bar-chart">
                    @php
                        $maxWeekly = 2500;
                        $weekCount = max($weeklyDataFemale->count(), $weeklyDataMale->count(), 4);
                    @endphp
                    @for ($i = 0; $i < 4; $i++)
                        <div class="bar-group">
                            <div class="bars">
                                <div class="bar bar-female" style="height: {{ (($weeklyDataFemale[$i]->avg_minutes ?? 0) / $maxWeekly * 100) }}%;"></div>
                                <div class="bar bar-male" style="height: {{ (($weeklyDataMale[$i]->avg_minutes ?? 0) / $maxWeekly * 100) }}%;"></div>
                            </div>
                            <span class="bar-label">Week {{ $i + 1 }}</span>
                        </div>
                    @endfor
                </div>
            </div>
        </div>

        <!-- Monthly Report -->
        <div class="report-card">
            <div class="report-header">
                <span class="report-title">Monthly Report</span>
                <div class="legend">
                    <div class="legend-item">
                        <span class="legend-color legend-female"></span>
                        <span>Female</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-color legend-male"></span>
                        <span>Male</span>
                    </div>
                </div>
            </div>
            <div class="chart-container">
                <div class="y-axis-labels">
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
                                <div class="bar bar-female" style="height: {{ (($monthlyDataFemale[$i]->avg_minutes ?? 0) / $maxMonthly * 100) }}%;"></div>
                                <div class="bar bar-male" style="height: {{ (($monthlyDataMale[$i]->avg_minutes ?? 0) / $maxMonthly * 100) }}%;"></div>
                            </div>
                            <span class="bar-label">{{ $months[$i] }}</span>
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <div class="stat-content">
                <div class="stat-label">Total Users</div>
                <div class="stat-value">{{ number_format($totalUsers) }}</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">👩</div>
            <div class="stat-content">
                <div class="stat-label">Female Users</div>
                <div class="stat-value">{{ number_format($totalFemaleUsers) }}</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">👨</div>
            <div class="stat-content">
                <div class="stat-label">Male Users</div>
                <div class="stat-value">{{ number_format($totalMaleUsers) }}</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">🕐</div>
            <div class="stat-content">
                <div class="stat-label">Average Time</div>
                <div class="stat-value">{{ $avgTime }}</div>
            </div>
        </div>
    </div>
    
    <!-- Line Chart -->
    <div class="chart-card">
        <div class="chart-title">
            <span>Average Users Sleep Time</span>
            <div class="legend">
                <div class="legend-item">
                    <span class="legend-color legend-female"></span>
                    <span>Female</span>
                </div>
                <div class="legend-item">
                    <span class="legend-color legend-male"></span>
                    <span>Male</span>
                </div>
            </div>
        </div>
        <div class="line-chart-container">
            <div class="line-chart-y-labels">
                <div>10</div>
                <div>8</div>
                <div>6</div>
                <div>4</div>
                <div>2</div>
                <div>0</div>
            </div>
            <canvas id="sleepTimeChart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('sleepTimeChart').getContext('2d');
    
    const labels = [
        @foreach($avgSleepFemale as $data)
            'Jan {{ str_pad(date("d", strtotime($data->date)), 2, "0", STR_PAD_LEFT) }}'{{ !$loop->last ? ',' : '' }}
        @endforeach
    ];
    
    const femaleData = [
        @foreach($avgSleepFemale as $data)
            {{ $data->avg_hours ?? 0 }}{{ !$loop->last ? ',' : '' }}
        @endforeach
    ];
    
    const maleData = [
        @foreach($avgSleepMale as $data)
            {{ $data->avg_hours ?? 0 }}{{ !$loop->last ? ',' : '' }}
        @endforeach
    ];
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Female',
                    data: femaleData,
                    borderColor: '#ec4899',
                    backgroundColor: 'transparent',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: false,
                    pointRadius: 0,
                    pointHoverRadius: 6,
                    pointHoverBorderWidth: 2,
                    pointBackgroundColor: '#ec4899',
                    pointBorderColor: '#ec4899'
                },
                {
                    label: 'Male',
                    data: maleData,
                    borderColor: '#3b82f6',
                    backgroundColor: 'transparent',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: false,
                    pointRadius: 0,
                    pointHoverRadius: 6,
                    pointHoverBorderWidth: 2,
                    pointBackgroundColor: '#3b82f6',
                    pointBorderColor: '#3b82f6'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    backgroundColor: 'rgba(61, 69, 87, 0.95)',
                    padding: 10,
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    borderColor: 'rgba(255, 255, 255, 0.1)',
                    borderWidth: 1,
                    displayColors: true,
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + context.parsed.y.toFixed(1) + 'h';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 10,
                    grid: {
                        color: 'rgba(255, 255, 255, 0.03)',
                        drawBorder: false
                    },
                    ticks: {
                        display: false,
                        stepSize: 2
                    },
                    border: {
                        display: false
                    }
                },
                x: {
                    grid: {
                        color: 'rgba(255, 255, 255, 0.03)',
                        drawBorder: false
                    },
                    ticks: {
                        color: 'rgba(255, 255, 255, 0.4)',
                        font: {
                            size: 10
                        }
                    },
                    border: {
                        display: false
                    }
                }
            },
            interaction: {
                mode: 'index',
                intersect: false
            }
        }
    });
</script>
</body>
</html>
