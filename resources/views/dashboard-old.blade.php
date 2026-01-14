@extends('layouts.admin')

@section('title', 'Dashboard')

@push('styles')
<style>
    :root {
        --primary-color: #3b82f6;
        --secondary-color: #ec4899;
        --bg-dark: #2c3548;
        --card-dark: #3d4557;
    }
    
    .chart-container {
        height: 320px;
    }
    
    .bar-chart {
        display: flex;
        align-items: flex-end;
        height: 100%;
        gap: 8px;
        padding: 1rem 0;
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
        gap: 2px;
        align-items: flex-end;
        flex: 1;
        width: 100%;
        justify-content: center;
    }
    
    .bar {
        width: 8px;
        border-radius: 2px 2px 0 0;
        animation: growUp 1s ease-out forwards;
        transform-origin: bottom;
        transform: scaleY(0);
    }
    
    @keyframes growUp {
        to { transform: scaleY(1); }
    }
    
    .bar-female {
        background-color: var(--secondary-color);
    }
    
    .bar-male {
        background-color: var(--primary-color);
    }
    
    .stat-card {
        transition: all 0.3s ease;
        background-color: var(--card-dark) !important;
        border: none !important;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.3) !important;
    }
    
    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .card {
        background-color: var(--card-dark) !important;
        border: none !important;
        color: #e5e7eb !important;
    }
    
    .text-muted {
        color: #9ca3af !important;
    }
    
    .card-title {
        color: #f3f4f6 !important;
    }
    
    h2 {
        color: #fff !important;
    }
</style>
@endpush

@section('content')
<div class="container-fluid" style="max-width: 1400px;">
    <!-- Report Charts -->
    <div class="row g-4 mb-4">
        <!-- Daily Report -->
        <div class="col-12 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h5 class="card-title mb-0">Daily Report</h5>
                        <div class="small text-muted">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="d-inline-block rounded-circle bg-secondary" style="width: 8px; height: 8px;"></span>
                                <span style="font-size: 10px;">Female</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="d-inline-block rounded-circle bg-primary" style="width: 8px; height: 8px;"></span>
                                <span style="font-size: 10px;">Male</span>
                            </div>
                        </div>
                    </div>
                    <div class="chart-container">
                        <div class="d-flex align-items-end h-100">
                            <div class="d-flex flex-column justify-content-between h-100 me-2" style="font-size: 10px; color: #9ca3af;">
                                <span>2500</span>
                                <span>2000</span>
                                <span>1000</span>
                                <span>100</span>
                                <span>10</span>
                                <span>0</span>
                            </div>
                            <div class="bar-chart flex-grow-1">
                                @php $days = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min']; @endphp
                                @php $femaleHeights = [60, 50, 45, 70, 62, 30, 35]; @endphp
                                @php $maleHeights = [40, 65, 55, 75, 25, 50, 38]; @endphp
                                @foreach($days as $index => $day)
                                <div class="bar-group">
                                    <div class="bars">
                                        <div class="bar bar-female" style="height: {{ $femaleHeights[$index] }}%; animation-delay: {{ $index * 0.05 }}s"></div>
                                        <div class="bar bar-male" style="height: {{ $maleHeights[$index] }}%; animation-delay: {{ ($index * 0.05) + 0.025 }}s"></div>
                                    </div>
                                    <span class="text-muted" style="font-size: 10px;">{{ $day }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Weekly Report -->
        <div class="col-12 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h5 class="card-title mb-0">Weekly Report</h5>
                        <div class="small text-muted">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="d-inline-block rounded-circle bg-secondary" style="width: 8px; height: 8px;"></span>
                                <span style="font-size: 10px;">Female</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="d-inline-block rounded-circle bg-primary" style="width: 8px; height: 8px;"></span>
                                <span style="font-size: 10px;">Male</span>
                            </div>
                        </div>
                    </div>
                    <div class="chart-container">
                        <div class="d-flex align-items-end h-100">
                            <div class="d-flex flex-column justify-content-between h-100 me-2" style="font-size: 10px; color: #9ca3af;">
                                <span>2500</span>
                                <span>2000</span>
                                <span>1000</span>
                                <span>100</span>
                                <span>10</span>
                                <span>0</span>
                            </div>
                            <div class="bar-chart flex-grow-1">
                                @php $weeklyFemale = [60, 55, 50, 75]; @endphp
                                @php $weeklyMale = [45, 58, 62, 80]; @endphp
                                @for($i = 1; $i <= 4; $i++)
                                <div class="bar-group">
                                    <div class="bars">
                                        <div class="bar bar-female" style="height: {{ $weeklyFemale[$i-1] }}%; width: 10px; animation-delay: {{ ($i-1) * 0.1 }}s"></div>
                                        <div class="bar bar-male" style="height: {{ $weeklyMale[$i-1] }}%; width: 10px; animation-delay: {{ (($i-1) * 0.1) + 0.05 }}s"></div>
                                    </div>
                                    <span class="text-muted {{ $i == 4 ? 'fw-bold' : '' }}" style="font-size: 10px;">Week {{ $i }}</span>
                                </div>
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Monthly Report -->
        <div class="col-12 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h5 class="card-title mb-0">Monthly Report</h5>
                        <div class="small text-muted">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="d-inline-block rounded-circle bg-secondary" style="width: 8px; height: 8px;"></span>
                                <span style="font-size: 10px;">Female</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="d-inline-block rounded-circle bg-primary" style="width: 8px; height: 8px;"></span>
                                <span style="font-size: 10px;">Male</span>
                            </div>
                        </div>
                    </div>
                    <div class="chart-container">
                        <div class="d-flex align-items-end h-100">
                            <div class="d-flex flex-column justify-content-between h-100 me-1" style="font-size: 9px; color: #9ca3af;">
                                <span>2.5k</span>
                                <span>2k</span>
                                <span>1k</span>
                                <span>100</span>
                                <span>10</span>
                                <span>0</span>
                            </div>
                            <div class="bar-chart flex-grow-1">
                                @php $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mai', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt']; @endphp
                                @php $monthlyFemale = [60, 55, 45, 70, 50, 65, 40, 55, 50, 55]; @endphp
                                @php $monthlyMale = [40, 65, 55, 75, 30, 20, 50, 54, 35, 52]; @endphp
                                @foreach($months as $index => $month)
                                <div class="bar-group">
                                    <div class="bars">
                                        <div class="bar bar-female" style="height: {{ $monthlyFemale[$index] }}%; width: 4px; animation-delay: {{ $index * 0.05 }}s"></div>
                                        <div class="bar bar-male" style="height: {{ $monthlyMale[$index] }}%; width: 4px; animation-delay: {{ ($index * 0.05) + 0.025 }}s"></div>
                                    </div>
                                    <span class="text-muted" style="font-size: 9px;">{{ $month }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card shadow-sm stat-card border-0">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted text-uppercase small mb-1" style="font-size: 12px;">Total Users</p>
                        <h2 class="mb-0 fw-bold">4500</h2>
                    </div>
                    <div class="stat-icon bg-primary bg-opacity-10">
                        <span class="material-icons-outlined text-primary" style="font-size: 28px;">perm_identity</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card shadow-sm stat-card border-0">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted text-uppercase small mb-1" style="font-size: 12px;">Female Users</p>
                        <h2 class="mb-0 fw-bold">2000</h2>
                    </div>
                    <div class="stat-icon" style="background-color: rgba(236, 72, 153, 0.1);">
                        <span class="material-icons-outlined text-secondary" style="font-size: 28px;">female</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card shadow-sm stat-card border-0">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted text-uppercase small mb-1" style="font-size: 12px;">Male Users</p>
                        <h2 class="mb-0 fw-bold">2500</h2>
                    </div>
                    <div class="stat-icon bg-primary bg-opacity-10">
                        <span class="material-icons-outlined text-primary" style="font-size: 28px;">male</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card shadow-sm stat-card border-0">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted text-uppercase small mb-1" style="font-size: 12px;">Average Time</p>
                        <h2 class="mb-0 fw-bold">154.25</h2>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10">
                        <span class="material-icons-outlined text-success" style="font-size: 28px;">schedule</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Average Sleep Time Chart -->
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-4">
                <h5 class="card-title mb-0">Average Users Sleep Time</h5>
                <div class="d-flex gap-3 small text-muted">
                    <div class="d-flex align-items-center gap-2">
                        <span class="d-inline-block rounded-circle bg-secondary" style="width: 12px; height: 12px;"></span>
                        <span>Female</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="d-inline-block rounded-circle bg-primary" style="width: 12px; height: 12px;"></span>
                        <span>Male</span>
                    </div>
                </div>
            </div>
            <div class="position-relative" style="height: 300px;">
                <!-- Y-axis labels -->
                <div class="position-absolute start-0 top-0 d-flex flex-column justify-content-between h-100" style="font-size: 10px; color: #9ca3af; padding-bottom: 2rem;">
                    <span>10j</span>
                    <span>8j</span>
                    <span>6j</span>
                    <span>4j</span>
                    <span>2j</span>
                </div>
                <!-- Grid lines -->
                <div class="position-absolute d-flex flex-column justify-content-between h-100" style="left: 40px; right: 0; padding-bottom: 2rem;">
                    <div style="border-bottom: 1px solid rgba(255,255,255,0.1);"></div>
                    <div style="border-bottom: 1px solid rgba(255,255,255,0.1);"></div>
                    <div style="border-bottom: 1px solid rgba(255,255,255,0.1);"></div>
                    <div style="border-bottom: 1px solid rgba(255,255,255,0.1);"></div>
                    <div style="border-bottom: 1px solid rgba(255,255,255,0.1);"></div>
                </div>
                <!-- X-axis labels -->
                <div class="position-absolute bottom-0 d-flex justify-content-between" style="left: 40px; right: 0; font-size: 10px; color: #9ca3af; padding: 0 1rem;">
                    <span>Jan 01</span>
                    <span>Jan 02</span>
                    <span>Jan 03</span>
                    <span>Jan 04</span>
                    <span>Jan 05</span>
                    <span>Jan 06</span>
                </div>
                <!-- Line Chart SVG -->
                <svg class="position-absolute" style="left: 40px; right: 0; top: 0; height: calc(100% - 2rem);" preserveAspectRatio="none" viewBox="0 0 1000 300">
                    <polyline fill="none" points="0,260 150,250 200,240 250,140 350,160 500,190 600,140 700,200 800,100 900,150 1000,100" stroke="#ec4899" stroke-width="2" style="filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));"></polyline>
                    <polyline fill="none" points="0,190 180,210 250,220 350,190 450,220 550,140 650,200 750,130 850,180 950,150 1000,140" stroke="#3b82f6" stroke-width="2" style="filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));"></polyline>
                </svg>
                <div class="position-absolute" style="bottom: -1.5rem; left: 40px; font-size: 9px; color: #9ca3af;">Time (h)</div>
            </div>
        </div>
    </div>
</div>
@endsection
