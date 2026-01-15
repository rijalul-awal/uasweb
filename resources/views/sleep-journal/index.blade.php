@extends('layouts.admin')

@section('title', 'Jurnal Tidur Report')

@push('styles')
<style>
    body {
        background: #2c3548 !important;
    }
    
    .main-wrapper {
        background: #2c3548 !important;
    }
    
    .content-area {
        padding: 2rem;
        overflow-x: hidden;
    }
    
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }
    
    .page-title {
        font-size: 1.3rem;
        font-weight: 600;
        color: #fff;
    }
    
    .period-selector {
        background: #3d4557;
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #fff;
        padding: 0.6rem 1.5rem;
        border-radius: 8px;
        font-size: 0.95rem;
        cursor: pointer;
        min-width: 140px;
    }
    
    .content-wrapper {
        display: grid;
        grid-template-columns: 380px 1fr;
        gap: 2rem;
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }
    
    /* Left Panel */
    .left-panel {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }
    
    .journal-list {
        display: flex;
        flex-direction: column;
        gap: 1.2rem;
        max-height: 600px;
        overflow-y: auto;
    }
    
    .journal-item {
        background: #3d4557;
        border-radius: 16px;
        padding: 1.8rem 1.5rem;
    }
    
    .journal-date-header {
        text-align: center;
        font-size: 0.95rem;
        color: #fff;
        margin-bottom: 1.8rem;
        font-weight: 500;
    }
    
    .journal-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
    }
    
    .stat-item {
        text-align: center;
    }
    
    .stat-item-icon {
        font-size: 2.5rem;
        margin-bottom: 0.8rem;
    }
    
    .stat-item-label {
        font-size: 0.8rem;
        color: #9ca3af;
        margin-bottom: 0.5rem;
        line-height: 1.3;
    }
    
    .stat-item-value {
        font-size: 1rem;
        color: #fff;
        font-weight: 600;
    }
    
    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }
    
    .stat-card {
        background: #3d4557;
        border-radius: 14px;
        padding: 1.2rem;
        text-align: center;
    }
    
    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 0.8rem;
        font-size: 22px;
    }
    
    .stat-label {
        font-size: 0.75rem;
        color: #9ca3af;
        margin-bottom: 0.5rem;
    }
    
    .stat-value {
        font-size: 1.1rem;
        color: #fff;
        font-weight: 600;
    }
    
    /* Chart Panel */
    .chart-panel {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }
    
    .chart-card {
        background: #3d4557;
        border-radius: 14px;
        padding: 2rem;
    }
    
    .chart-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 1.5rem;
    }
    
    .chart-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #fff;
    }
    
    .chart-date-range {
        font-size: 0.85rem;
        color: #9ca3af;
    }
    
    .chart-container {
        height: 280px;
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .stats-row {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .content-wrapper {
            grid-template-columns: 1fr;
        }
        
        .left-panel, .right-panel {
            min-width: 0;
            width: 100%;
            max-width: 100%;
        }
        
        .journal-list {
            max-height: 400px;
        }
    }

    @media (max-width: 768px) {
        .content-area {
            padding: 1rem;
        }
        
        .page-header {
            flex-direction: column;
            gap: 1rem;
            align-items: flex-start;
        }
        
        .period-selector {
            width: 100%;
        }
        
        .content-wrapper {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        
        .left-panel, .right-panel {
            min-width: 0;
            width: 100%;
            max-width: 100%;
        }
        
        .stats-row {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        
        .journal-stats {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        
        .table-responsive {
            overflow-x: auto;
        }
        
        .btn-group {
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .btn {
            width: 100%;
        }
    }

    @media (max-width: 576px) {
        .stat-box {
            padding: 1.2rem;
        }
        
        .stat-value {
            font-size: 1.5rem;
        }
        
        .chart-container {
            height: 220px;
        }
        
        .journal-item {
            padding: 1.2rem;
        }
        
        .stat-item-icon {
            font-size: 2rem;
        }
    }
</style>
@endpush

@section('content')
<div class="content-area">
    <div class="page-header">
        <h1 class="page-title">Jurnal Tidur Report</h1>
        <select class="period-selector" id="periodSelector">
            <option value="daily">Daily</option>
            <option value="weekly">Weekly</option>
            <option value="monthly">Monthly</option>
        </select>
    </div>
    
    <div class="content-wrapper">
        <!-- Left Panel -->
        <div class="left-panel">
            <div id="dailyView">
                <div class="journal-list">
                    @forelse($journals ?? [] as $journal)
                    <div class="journal-item">
                        <div class="journal-date-header">
                            {{ \Carbon\Carbon::parse($journal->sleep_date)->format('d F Y') }}
                        </div>
                        <div class="journal-stats">
                            <div class="stat-item">
                                <div class="stat-item-icon">😊</div>
                                <div class="stat-item-label">User</div>
                                <div class="stat-item-value">1000</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-item-icon">⏰</div>
                                <div class="stat-item-label">Avarage Durasi<br>tidur</div>
                                <div class="stat-item-value">{{ floor($journal->duration_minutes / 60) }} jam {{ $journal->duration_minutes % 60 }} menit</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-item-icon">⭐</div>
                                <div class="stat-item-label">Avarage Waktu<br>tidur</div>
                                <div class="stat-item-value">{{ $journal->sleep_time }} - {{ $journal->wake_time }}</div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <p style="text-align: center; color: #6b7280;">Belum ada data</p>
                    @endforelse
                </div>
            </div>
            
            <div id="weeklyView" style="display: none;">
                <div class="journal-list">
                    @for($i = 0; $i < 4; $i++)
                    <div class="journal-item">
                        <div class="journal-date-header">
                            {{ \Carbon\Carbon::now()->subWeeks($i)->format('d F Y') }}
                        </div>
                        <div class="journal-stats">
                            <div class="stat-item">
                                <div class="stat-item-icon">😊</div>
                                <div class="stat-item-label">User</div>
                                <div class="stat-item-value">1000</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-item-icon">⏰</div>
                                <div class="stat-item-label">Avarage Durasi<br>tidur</div>
                                <div class="stat-item-value">7 jam 2 menit</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-item-icon">⭐</div>
                                <div class="stat-item-label">Avarage Waktu<br>tidur</div>
                                <div class="stat-item-value">21:30 - 06:10</div>
                            </div>
                        </div>
                    </div>
                    @endfor
                </div>
            </div>
            
            <div id="monthlyView" style="display: none;">
                <div class="journal-list">
                    @for($i = 0; $i < 4; $i++)
                    <div class="journal-item">
                        <div class="journal-date-header">
                            {{ \Carbon\Carbon::now()->subMonths($i)->format('d F Y') }}
                        </div>
                        <div class="journal-stats">
                            <div class="stat-item">
                                <div class="stat-item-icon">😊</div>
                                <div class="stat-item-label">User</div>
                                <div class="stat-item-value">1000</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-item-icon">⏰</div>
                                <div class="stat-item-label">Avarage Durasi<br>tidur</div>
                                <div class="stat-item-value">7 jam 2 menit</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-item-icon">⭐</div>
                                <div class="stat-item-label">Avarage Waktu<br>tidur</div>
                                <div class="stat-item-value">21:30 - 06:10</div>
                            </div>
                        </div>
                    </div>
                    @endfor
                </div>
            </div>
        </div>
        
        <!-- Right Panel -->
        <div class="chart-panel">
            <!-- Line Chart -->
            <div class="chart-card">
                <div class="chart-header">
                    <h3 class="chart-title">Sleep Duration Trend</h3>
                    <span class="chart-date-range" id="lineChartRange">Last 7 days</span>
                </div>
                <div class="chart-container">
                    <canvas id="lineChart"></canvas>
                </div>
            </div>
            
            <!-- Bar Chart -->
            <div class="chart-card">
                <div class="chart-header">
                    <h3 class="chart-title">Sleep Quality</h3>
                    <span class="chart-date-range" id="barChartRange">Last 7 days</span>
                </div>
                <div class="chart-container">
                    <canvas id="barChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let lineChartInstance = null;
    let barChartInstance = null;
    
    function createLineChart() {
        const ctx = document.getElementById('lineChart').getContext('2d');
        
        if (lineChartInstance) {
            lineChartInstance.destroy();
        }
        
        lineChartInstance = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    data: [6.5, 7.2, 6.8, 7.5, 8.0, 7.8, 8.2],
                    borderColor: '#fbbf24',
                    backgroundColor: 'transparent',
                    borderWidth: 3,
                    tension: 0.4,
                    pointRadius: 5,
                    pointBackgroundColor: '#fbbf24',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y + ' hours';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 10,
                        ticks: { 
                            color: '#6b7280',
                            stepSize: 2,
                            callback: function(value) {
                                return value + 'h';
                            }
                        },
                        grid: { color: 'rgba(255, 255, 255, 0.05)' }
                    },
                    x: {
                        ticks: { color: '#6b7280' },
                        grid: { color: 'rgba(255, 255, 255, 0.05)' }
                    }
                }
            }
        });
    }
    
    function createBarChart() {
        const ctx = document.getElementById('barChart').getContext('2d');
        
        if (barChartInstance) {
            barChartInstance.destroy();
        }
        
        barChartInstance = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    data: [75, 85, 70, 90, 95, 88, 92],
                    backgroundColor: '#ef4444',
                    borderRadius: 8,
                    barThickness: 40
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Quality: ' + context.parsed.y + '%';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: { 
                            color: '#6b7280',
                            stepSize: 25,
                            callback: function(value) {
                                return value + '%';
                            }
                        },
                        grid: { color: 'rgba(255, 255, 255, 0.05)' }
                    },
                    x: {
                        ticks: { color: '#6b7280' },
                        grid: { display: false }
                    }
                }
            }
        });
    }
    
    document.getElementById('periodSelector').addEventListener('change', function() {
        const period = this.value;
        
        document.querySelectorAll('#dailyView, #weeklyView, #monthlyView').forEach(v => v.style.display = 'none');
        document.getElementById(period + 'View').style.display = 'block';
        
        // Update chart ranges based on period
        if (period === 'daily') {
            document.getElementById('lineChartRange').textContent = 'Last 7 days';
            document.getElementById('barChartRange').textContent = 'Last 7 days';
        } else if (period === 'weekly') {
            document.getElementById('lineChartRange').textContent = 'Last 4 weeks';
            document.getElementById('barChartRange').textContent = 'Last 4 weeks';
        } else {
            document.getElementById('lineChartRange').textContent = 'Last 4 months';
            document.getElementById('barChartRange').textContent = 'Last 4 months';
        }
    });
    
    // Initialize both charts
    createLineChart();
    createBarChart();
</script>
@endsection
