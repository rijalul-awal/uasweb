@extends('layouts.admin')

@section('title', 'Sleep Report')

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
    
    /* Stats Cards */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
        margin-bottom: 2rem;
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
    }
    
    .stat-box {
        background: #3d4557;
        border-radius: 14px;
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        min-width: 0;
        box-sizing: border-box;
    }
    
    .stat-box-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        background: rgba(255, 255, 255, 0.1);
    }
    
    .stat-box-content {
        flex: 1;
    }
    
    .stat-box-label {
        font-size: 0.75rem;
        color: #9ca3af;
        margin-bottom: 0.3rem;
    }
    
    .stat-box-value {
        font-size: 1.5rem;
        color: #fff;
        font-weight: 700;
    }
    
    /* Main Content */
    .report-content {
        display: grid;
        grid-template-columns: 1fr 350px;
        gap: 2rem;
    }
    
    .chart-section {
        background: #3d4557;
        border-radius: 14px;
        padding: 2rem;
    }
    
    .chart-controls {
        display: flex;
        justify-content: space-between;
        margin-bottom: 1.5rem;
    }
    
    .chart-dropdown {
        background: #2c3548;
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #fff;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-size: 0.9rem;
        cursor: pointer;
    }
    
    .chart-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #fff;
        margin-bottom: 1.5rem;
    }
    
    .chart-container {
        height: 400px;
    }
    
    /* Alert Section */
    .alert-section {
        background: #3d4557;
        border-radius: 14px;
        padding: 1.5rem;
    }
    
    .alert-header {
        font-size: 1rem;
        font-weight: 600;
        color: #fff;
        margin-bottom: 1.5rem;
    }
    
    .alert-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        max-height: 500px;
        overflow-y: auto;
    }
    
    .alert-item {
        background: #2c3548;
        border-radius: 10px;
        padding: 1rem;
    }
    
    .alert-date {
        font-size: 0.75rem;
        color: #9ca3af;
        margin-bottom: 0.8rem;
    }
    
    .alert-content {
        display: flex;
        gap: 0.8rem;
    }
    
    .alert-icon {
        font-size: 1.2rem;
        margin-top: 0.2rem;
    }
    
    .alert-details {
        flex: 1;
    }
    
    .alert-user {
        font-size: 0.85rem;
        color: #fff;
        margin-bottom: 0.3rem;
    }
    
    .alert-info {
        font-size: 0.75rem;
        color: #9ca3af;
    }
    
    .alert-time {
        font-size: 0.75rem;
        color: #6b7280;
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .stats-row {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .stat-box {
            min-width: 0;
            width: 100%;
        }
        
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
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
        
        .stats-row {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        
        .stat-box {
            min-width: 0;
            width: 100%;
            max-width: 100%;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        
        .table-responsive {
            overflow-x: auto;
        }
        
        .report-card {
            padding: 1rem;
        }
    }

    @media (max-width: 576px) {
        .stat-box {
            padding: 1.2rem;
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
        
        .stat-box-icon {
            width: 40px;
            height: 40px;
            font-size: 20px;
        }
    }
</style>
@endpush

@section('content')
<div class="content-area">
    <!-- Stats Row -->
    <div class="stats-row">
        <div class="stat-box">
            <div class="stat-box-icon">👥</div>
            <div class="stat-box-content">
                <div class="stat-box-label">Total Users</div>
                <div class="stat-box-value">5500</div>
            </div>
        </div>
        <div class="stat-box">
            <div class="stat-box-icon">😴</div>
            <div class="stat-box-content">
                <div class="stat-box-label">Insomnia Cases</div>
                <div class="stat-box-value">700</div>
            </div>
        </div>
        <div class="stat-box">
            <div class="stat-box-icon">⏰</div>
            <div class="stat-box-content">
                <div class="stat-box-label">Time to Sleep</div>
                <div class="stat-box-value">110 min</div>
            </div>
        </div>
        <div class="stat-box">
            <div class="stat-box-icon">💤</div>
            <div class="stat-box-content">
                <div class="stat-box-label">Average Sleep Time</div>
                <div class="stat-box-value">5.5 h</div>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="report-content">
        <!-- Chart Section -->
        <div class="chart-section">
            <div class="chart-controls">
                <select class="chart-dropdown" id="periodSelector">
                    <option value="daily">Daily</option>
                    <option value="weekly">Weekly</option>
                    <option value="monthly">Monthly</option>
                </select>
            </div>
            <h3 class="chart-title">Users</h3>
            <div class="chart-container">
                <canvas id="usersChart"></canvas>
            </div>
        </div>
        
        <!-- Alert Section -->
        <div class="alert-section">
            <h3 class="alert-header">Alert Insomnia Terbaru</h3>
            <div class="alert-list">
                <div class="alert-item">
                    <div class="alert-date">12 Agustus 2025</div>
                    <div class="alert-content">
                        <div class="alert-icon">🔔</div>
                        <div class="alert-details">
                            <div class="alert-user">User ID #19124</div>
                            <div class="alert-info">Avarage Durasi tidur</div>
                            <div class="alert-time">1 am 25 Menit</div>
                            <div class="alert-time">Tidak Tidur selama 37 jam terakhir</div>
                        </div>
                    </div>
                </div>
                
                <div class="alert-item">
                    <div class="alert-date">12 Agustus 2025</div>
                    <div class="alert-content">
                        <div class="alert-icon">🔔</div>
                        <div class="alert-details">
                            <div class="alert-user">User ID #17024</div>
                            <div class="alert-info">Avarage Durasi tidur</div>
                            <div class="alert-time">1 am 30 Menit</div>
                            <div class="alert-time">Tidak Tidur selama 21 jam terakhir</div>
                        </div>
                    </div>
                </div>
                
                <div class="alert-item">
                    <div class="alert-date">12 Agustus 2025</div>
                    <div class="alert-content">
                        <div class="alert-icon">🔔</div>
                        <div class="alert-details">
                            <div class="alert-user">User ID #49162</div>
                            <div class="alert-info">Avarage Durasi tidur</div>
                            <div class="alert-time">3 am 30 Menit</div>
                            <div class="alert-time">Tidak Tidur selama 37 jam terakhir</div>
                        </div>
                    </div>
                </div>
                
                <div class="alert-item">
                    <div class="alert-date">11 Agustus 2025</div>
                    <div class="alert-content">
                        <div class="alert-icon">🔔</div>
                        <div class="alert-details">
                            <div class="alert-user">User ID #18273</div>
                            <div class="alert-info">Avarage Durasi tidur</div>
                            <div class="alert-time">5 am 35 Menit</div>
                            <div class="alert-time">Tidak Tidur selama 20 jam terakhir</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let chartInstance = null;
    
    function createChart(type) {
        const ctx = document.getElementById('usersChart').getContext('2d');
        
        if (chartInstance) {
            chartInstance.destroy();
        }
        
        let config;
        
        if (type === 'daily') {
            config = {
                type: 'bar',
                data: {
                    labels: ['22:00', '23:00', '00:00', '01:00', '02:00', '03:00', '04:00'],
                    datasets: [{
                        data: [600, 800, 1800, 2200, 1700, 1200, 800],
                        backgroundColor: '#ef4444',
                        borderRadius: 6,
                        barThickness: 45
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { 
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 2500,
                            ticks: { 
                                color: '#6b7280',
                                stepSize: 500
                            },
                            grid: { color: 'rgba(255, 255, 255, 0.05)' }
                        },
                        x: {
                            ticks: { color: '#6b7280' },
                            grid: { display: false }
                        }
                    }
                }
            };
        } else if (type === 'weekly') {
            config = {
                type: 'bar',
                data: {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    datasets: [{
                        data: [100, 800, 1300, 2100, 1500, 400, 300],
                        backgroundColor: '#ef4444',
                        borderRadius: 6,
                        barThickness: 50
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { 
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 2500,
                            ticks: { 
                                color: '#6b7280',
                                stepSize: 500
                            },
                            grid: { color: 'rgba(255, 255, 255, 0.05)' }
                        },
                        x: {
                            ticks: { color: '#6b7280' },
                            grid: { display: false }
                        }
                    }
                }
            };
        } else {
            config = {
                type: 'bar',
                data: {
                    labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                    datasets: [{
                        data: [400, 1200, 1900, 1600],
                        backgroundColor: '#ef4444',
                        borderRadius: 6,
                        barThickness: 60
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { 
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 2500,
                            ticks: { 
                                color: '#6b7280',
                                stepSize: 500
                            },
                            grid: { color: 'rgba(255, 255, 255, 0.05)' }
                        },
                        x: {
                            ticks: { color: '#6b7280' },
                            grid: { display: false }
                        }
                    }
                }
            };
        }
        
        chartInstance = new Chart(ctx, config);
    }
    
    document.getElementById('periodSelector').addEventListener('change', function() {
        createChart(this.value);
    });
    
    // Initialize chart
    createChart('daily');
</script>
@endsection
