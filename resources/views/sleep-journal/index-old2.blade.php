@extends('layouts.admin')

@section('title', 'Jurnal Tidur Report')

@push('styles')
<style>
    body {
        background: #1a1d2e !important;
        color: #fff;
    }
    
    .main-content {
        background: #1a1d2e !important;
        min-height: 100vh;
    }
    
    .journal-container {
        padding: 2rem;
        max-width: 100%;
    }
    
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }
    
    .page-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #fff;
    }
    
    .period-selector {
        background: #2a2d44;
        border: 1px solid #3a3d54;
        color: #fff;
        padding: 0.5rem 1.5rem;
        border-radius: 8px;
        font-size: 0.95rem;
        cursor: pointer;
    }
    
    .content-wrapper {
        display: grid;
        grid-template-columns: 350px 1fr;
        gap: 2rem;
    }
    
    /* Left Side - Journal Cards */
    .journal-cards {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        max-height: 600px;
        overflow-y: auto;
    }
    
    .journal-card {
        background: linear-gradient(135deg, #2a2d44 0%, #1f2235 100%);
        border-radius: 16px;
        padding: 1.25rem;
        display: flex;
        gap: 1rem;
        transition: transform 0.2s;
    }
    
    .journal-card:hover {
        transform: translateY(-2px);
    }
    
    .journal-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        flex-shrink: 0;
    }
    
    .icon-sun {
        background: linear-gradient(135deg, #ffd93d 0%, #ff9a3d 100%);
    }
    
    .icon-cloud {
        background: linear-gradient(135deg, #7dd3fc 0%, #3b82f6 100%);
    }
    
    .icon-moon {
        background: linear-gradient(135deg, #a78bfa 0%, #7c3aed 100%);
    }
    
    .journal-info {
        flex: 1;
    }
    
    .journal-date {
        font-size: 0.75rem;
        color: #9ca3af;
        margin-bottom: 0.25rem;
    }
    
    .journal-title {
        font-size: 0.9rem;
        font-weight: 600;
        color: #fff;
        margin-bottom: 0.5rem;
    }
    
    .journal-details {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }
    
    .detail-row {
        display: flex;
        justify-content: space-between;
        font-size: 0.8rem;
    }
    
    .detail-label {
        color: #9ca3af;
    }
    
    .detail-value {
        color: #fff;
        font-weight: 500;
    }
    
    .weather-info {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .weather-icon {
        font-size: 1rem;
    }
    
    /* Right Side - Chart */
    .chart-section {
        background: linear-gradient(135deg, #2a2d44 0%, #1f2235 100%);
        border-radius: 16px;
        padding: 1.5rem;
        min-height: 500px;
    }
    
    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }
    
    .date-selector {
        background: #1a1d2e;
        border: 1px solid #3a3d54;
        color: #9ca3af;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-size: 0.85rem;
        cursor: pointer;
    }
    
    .stats-row {
        display: flex;
        gap: 2rem;
    }
    
    .stat-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .stat-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }
    
    .dot-users {
        background: #fbbf24;
    }
    
    .dot-journal {
        background: #f97316;
    }
    
    .stat-text {
        font-size: 0.85rem;
        color: #9ca3af;
    }
    
    .legend-row {
        display: flex;
        justify-content: center;
        gap: 3rem;
        margin-bottom: 1.5rem;
    }
    
    .legend-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .legend-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }
    
    .legend-text {
        font-size: 0.8rem;
        color: #9ca3af;
    }
    
    /* Chart Canvas */
    .chart-canvas {
        position: relative;
        height: 350px;
        width: 100%;
    }
    
    canvas {
        width: 100% !important;
        height: 100% !important;
    }
    
    /* Responsive */
    @media (max-width: 1200px) {
        .content-wrapper {
            grid-template-columns: 1fr;
        }
        
        .journal-cards {
            max-height: 400px;
        }
    }
</style>
@endpush

@section('content')
<div class="journal-container">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="page-header">
        <h1 class="page-title">Jurnal Tidur Report</h1>
        <form action="{{ route('sleep-journal.index') }}" method="GET" id="periodForm">
            <select name="period" class="period-selector" onchange="this.form.submit()">
                <option value="daily" {{ $period == 'daily' ? 'selected' : '' }}>Daily</option>
                <option value="weekly" {{ $period == 'weekly' ? 'selected' : '' }}>Weekly</option>
                <option value="monthly" {{ $period == 'monthly' ? 'selected' : '' }}>Monthly</option>
            </select>
        </form>
    </div>
    
    <div class="content-wrapper">
        <!-- Left Side - Journal Cards -->
        <div class="journal-cards">
            @php
                $icons = ['☀️', '☁️', '🌙'];
                $iconClasses = ['icon-sun', 'icon-cloud', 'icon-moon'];
                $titles = ['Morning Glory', 'Afternoon Delight', 'Evening Serenity'];
            @endphp
            
            @forelse($journals->take(6) as $index => $journal)
            <div class="journal-card">
                <div class="journal-icon {{ $iconClasses[$index % 3] }}">
                    {{ $icons[$index % 3] }}
                </div>
                <div class="journal-info">
                    <div class="journal-date">{{ $journal->sleep_date->format('d F Y') }}</div>
                    <div class="journal-title">{{ $journal->user->name }}</div>
                    <div class="journal-details">
                        <div class="detail-row">
                            <span class="detail-label">Sleep Time:</span>
                            <span class="detail-value">{{ \Carbon\Carbon::parse($journal->sleep_time)->format('H:i') }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Duration:</span>
                            <span class="detail-value">{{ $journal->formatted_duration }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Quality:</span>
                            <span class="detail-value">{{ $journal->quality }}</span>
                        </div>
                        <div class="detail-row weather-info">
                            <span class="detail-label">Weather:</span>
                            <span class="detail-value weather-icon">⛅</span>
                            <span class="detail-value">{{ rand(20, 30) }}°C</span>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="journal-card">
                <div class="journal-info">
                    <p style="color: #9ca3af; text-align: center;">No journal entries found</p>
                </div>
            </div>
            @endforelse
        </div>
        
        <!-- Right Side - Chart -->
        <div class="chart-section">
            <div class="chart-header">
                <div class="stats-row">
                    <div class="stat-item">
                        <div class="stat-dot dot-users"></div>
                        <span class="stat-text">Total Users: <strong style="color: #fbbf24;">{{ \App\Models\User::count() }}</strong></span>
                    </div>
                    <div class="stat-item">
                        <div class="stat-dot dot-journal"></div>
                        <span class="stat-text">Total Jurnal: <strong style="color: #f97316;">{{ $totalEntries }}</strong></span>
                    </div>
                </div>
                <select class="date-selector">
                    <option>{{ now()->format('d F Y') }}</option>
                </select>
            </div>
            
            <div class="legend-row">
                <div class="legend-item">
                    <div class="legend-dot" style="background: #fbbf24;"></div>
                    <span class="legend-text">Total Users</span>
                </div>
                <div class="legend-item">
                    <div class="legend-dot" style="background: #f97316;"></div>
                    <span class="legend-text">Total Jurnal</span>
                </div>
            </div>
            
            <div class="chart-canvas">
                <canvas id="sleepChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('sleepChart').getContext('2d');
    const period = '{{ $period }}';
    
    let chartConfig = {};
    
    if (period === 'daily') {
        chartConfig = {
            type: 'line',
            data: {
                labels: ['S', 'M', 'T', 'W', 'T', 'F', 'S'],
                datasets: [{
                    label: 'Total Users',
                    data: [10, 300, 100, 250, 50, 180, 450],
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
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 2500,
                        grid: {
                            color: 'rgba(255, 255, 255, 0.05)',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#9ca3af',
                            stepSize: 500
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: '#9ca3af' }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#2a2d44',
                        titleColor: '#fff',
                        bodyColor: '#9ca3af',
                        borderColor: '#3a3d54',
                        borderWidth: 1,
                        padding: 12
                    }
                }
            }
        };
    } else if (period === 'weekly') {
        chartConfig = {
            type: 'bar',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    label: 'Total Jurnal',
                    data: [5, 7, 4, 9, 8, 8, 4],
                    backgroundColor: '#f97316',
                    borderRadius: 8,
                    barThickness: 40
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 10,
                        grid: {
                            color: 'rgba(255, 255, 255, 0.05)',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#9ca3af',
                            stepSize: 2
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: '#9ca3af' }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#2a2d44',
                        titleColor: '#fff',
                        bodyColor: '#9ca3af',
                        borderColor: '#3a3d54',
                        borderWidth: 1,
                        padding: 12
                    }
                }
            }
        };
    } else {
        chartConfig = {
            type: 'bar',
            data: {
                labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                datasets: [{
                    label: 'Total Jurnal',
                    data: [5, 4, 6, 6],
                    backgroundColor: '#f97316',
                    borderRadius: 8,
                    barThickness: 60
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 10,
                        grid: {
                            color: 'rgba(255, 255, 255, 0.05)',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#9ca3af',
                            stepSize: 2
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: '#9ca3af' }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#2a2d44',
                        titleColor: '#fff',
                        bodyColor: '#9ca3af',
                        borderColor: '#3a3d54',
                        borderWidth: 1,
                        padding: 12
                    }
                }
            }
        };
    }
    
    new Chart(ctx, chartConfig);
});
</script>
@endsection
