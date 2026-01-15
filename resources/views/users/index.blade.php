@extends('layouts.admin')

@section('title', 'Database User')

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
    }
    
    /* Stats Cards */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .stat-box {
        background: #1e2433;
        border-radius: 14px;
        padding: 1.8rem 1.5rem;
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }
    
    .stat-box-label {
        font-size: 0.8rem;
        color: #9ca3af;
        font-weight: 500;
        min-height: 32px;
    }
    
    .stat-box-bottom {
        display: flex;
        align-items: center;
        gap: 1.2rem;
    }
    
    .stat-box-icon {
        font-size: 3.5rem;
        color: #e5e7eb;
        position: relative;
    }
    
    .stat-box-value {
        font-size: 2.5rem;
        color: #fff;
        font-weight: 700;
    }
    
    /* Search Section */
    .search-section {
        background: transparent;
        margin-bottom: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
    }
    
    .search-wrapper {
        flex: 1;
        max-width: 500px;
        position: relative;
    }
    
    .search-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #6b7280;
        font-size: 20px;
    }
    
    .search-input {
        width: 100%;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        padding: 0.7rem 1rem 0.7rem 3rem;
        color: #6b7280;
        font-size: 0.9rem;
    }
    
    .search-input::placeholder {
        color: #6b7280;
    }
    
    .search-input:focus {
        outline: none;
        background: rgba(255, 255, 255, 0.08);
        border-color: rgba(255, 255, 255, 0.2);
        color: #fff;
    }
    
    .action-buttons {
        display: flex;
        gap: 1rem;
    }
    
    .btn-filter, .btn-refresh {
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #e5e7eb;
        padding: 0.6rem 1.2rem;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .btn-filter:hover, .btn-refresh:hover {
        background: rgba(255, 255, 255, 0.05);
        border-color: rgba(255, 255, 255, 0.3);
    }
    
    /* Table */
    .users-table {
        background: transparent;
        border-radius: 14px;
        overflow: hidden;
    }
    
    .users-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    
    .user-card {
        background: #2c3548;
        border-radius: 12px;
        padding: 1.5rem;
        display: grid;
        grid-template-columns: 200px 300px 200px 150px 180px 80px;
        gap: 2rem;
        align-items: center;
        transition: all 0.2s;
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }
    
    .user-card:hover {
        background: #363f54;
        transform: translateY(-2px);
        border-color: rgba(255, 255, 255, 0.15);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
    }
    
    .card-header {
        background: #1e2433;
        border-radius: 12px;
        padding: 1rem 1.5rem;
        display: grid;
        grid-template-columns: 200px 300px 200px 150px 180px 80px;
        gap: 2rem;
        margin-bottom: 1rem;
    }
    
    .card-header-title {
        font-size: 0.85rem;
        color: #9ca3af;
        font-weight: 600;
        text-transform: uppercase;
    }
    
    .user-cell {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .user-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1) !important;
        border: 2px solid rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: #e5e7eb !important;
    }
    
    .user-name {
        font-size: 0.95rem;
        color: #fff !important;
        font-weight: 500;
        margin-bottom: 0.2rem;
    }
    
    .user-id {
        font-size: 0.8rem;
        color: #9ca3af !important;
    }
    
    .contact-cell {
        display: flex;
        align-items: start;
        gap: 0.5rem;
    }
    
    .contact-icon {
        font-size: 18px;
        color: #9ca3af;
        margin-top: 0.2rem;
    }
    
    .contact-info {
        font-size: 0.85rem;
        color: #e5e7eb !important;
        line-height: 1.5;
    }
    
    .sleep-info {
        font-size: 0.85rem;
        line-height: 1.6;
    }
    
    .sleep-label {
        color: #9ca3af;
    }
    
    .sleep-value {
        color: #fff !important;
        font-weight: 500;
    }
    
    .badge-active {
        background: #3b82f6;
        color: #fff;
        padding: 0.4rem 1.2rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
        display: inline-block;
    }
    
    .badge-inactive {
        background: #ef4444;
        color: #fff;
        padding: 0.4rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
        display: inline-block;
    }
    
    .date-cell {
        font-size: 0.85rem;
        color: #9ca3af !important;
        line-height: 1.5;
    }
    
    .history-icon {
        font-size: 24px;
        color: #9ca3af;
        cursor: pointer;
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .stats-row {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .stats-row {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        .user-table {
            min-width: 600px;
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
        
        .stat-label {
            font-size: 0.85rem;
        }
        
        .user-avatar {
            width: 35px;
            height: 35px;
            font-size: 0.9rem;
        }
    }
</style>
@endpush

@section('content')
<div class="content-area">
    <!-- Stats Row -->
    <div class="stats-row">
        <div class="stat-box">
            <div class="stat-box-label">Total Users</div>
            <div class="stat-box-bottom">
                <span class="material-icons-outlined stat-box-icon">person_outline</span>
                <div class="stat-box-value">{{ $totalUsers }}</div>
            </div>
        </div>
        
        <div class="stat-box">
            <div class="stat-box-label">Active Users</div>
            <div class="stat-box-bottom">
                <span class="material-icons-outlined stat-box-icon">person_outline</span>
                <div class="stat-box-value">{{ $activeUsers }}</div>
            </div>
        </div>
        
        <div class="stat-box">
            <div class="stat-box-label">New<br>Users</div>
            <div class="stat-box-bottom">
                <div style="position: relative;">
                    <span class="material-icons-outlined stat-box-icon">person_outline</span>
                    <span style="position: absolute; top: -8px; right: -15px; font-size: 2rem; font-weight: bold; color: #e5e7eb;">+</span>
                </div>
                <div class="stat-box-value">500</div>
            </div>
        </div>
        
        <div class="stat-box">
            <div class="stat-box-label">Inactive Users</div>
            <div class="stat-box-bottom">
                <div style="position: relative;">
                    <span class="material-icons-outlined stat-box-icon">person_outline</span>
                    <div style="position: absolute; top: 50%; left: -8px; right: -8px; height: 3px; background: #e5e7eb; transform: translateY(-50%) rotate(-45deg);"></div>
                </div>
                <div class="stat-box-value">{{ $totalUsers - $activeUsers }}</div>
            </div>
        </div>
    </div>
    
    <!-- Search Section -->
    <div class="search-section">
        <div class="search-wrapper">
            <span class="material-icons-outlined search-icon">search</span>
            <input type="text" class="search-input" placeholder="Search by name, email, or ID">
        </div>
        <div class="action-buttons">
            <button class="btn-filter">
                <span class="material-icons-outlined" style="font-size: 20px;">filter_list</span>
                Sort by
            </button>
            <button class="btn-refresh">
                <span class="material-icons-outlined" style="font-size: 20px;">refresh</span>
                Refresh
            </button>
        </div>
    </div>
    
    <!-- Users Table -->
    <div class="users-table">
        <div class="card-header">
            <div class="card-header-title">User</div>
            <div class="card-header-title">Contact</div>
            <div class="card-header-title">Sleep Status</div>
            <div class="card-header-title">Status</div>
            <div class="card-header-title">Last Active</div>
            <div class="card-header-title">History</div>
        </div>
        
        <div class="users-list">
            @forelse($users as $user)
            <div class="user-card">
                <div class="user-cell">
                    <div class="user-avatar">
                        <span class="material-icons-outlined">person</span>
                    </div>
                    <div>
                        <div class="user-name">{{ $user->name }}</div>
                        <div class="user-id">ID #{{ str_pad($user->id, 6, '0', STR_PAD_LEFT) }}</div>
                    </div>
                </div>
                
                <div class="contact-cell">
                    <span class="material-icons-outlined contact-icon">email</span>
                    <div class="contact-info">
                        {{ $user->email }}<br>
                        +62123456789
                    </div>
                </div>
                
                <div class="sleep-info">
                    <div><span class="sleep-label">Avg. Sleep:</span> <span class="sleep-value">7.2h</span></div>
                    <div><span class="sleep-label">Quality:</span> <span class="sleep-value">85%</span></div>
                </div>
                
                <div>
                    @if($user->id % 2 == 0)
                        <span class="badge-active">Active</span>
                    @else
                        <span class="badge-inactive">Not Active</span>
                    @endif
                </div>
                
                <div class="date-cell">
                    {{ $user->created_at->format('Y-m-d') }}<br>
                    {{ $user->created_at->format('H:i') }}
                </div>
                
                <div style="text-align: center;">
                    <span class="material-icons-outlined history-icon">description</span>
                </div>
            </div>
            @empty
            <div style="text-align: center; padding: 3rem; color: #6b7280;">
                No users found
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
