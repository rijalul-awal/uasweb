@extends('layouts.admin')

@section('title', 'Jurnal Tidur')

@section('content')
<div class="container-fluid">
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Jurnal Tidur Report</h2>
        <div class="d-flex gap-2">
            <form action="{{ route('sleep-journal.index') }}" method="GET" class="d-inline">
                <select class="form-select" name="period" onchange="this.form.submit()" style="width: auto;">
                    <option value="daily" {{ $period == 'daily' ? 'selected' : '' }}>Daily</option>
                    <option value="weekly" {{ $period == 'weekly' ? 'selected' : '' }}>Weekly</option>
                    <option value="monthly" {{ $period == 'monthly' ? 'selected' : '' }}>Monthly</option>
                </select>
            </form>
            <a href="{{ route('sleep-journal.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Add Entry
            </a>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Total Entries</h6>
                    <h3 class="mb-0">{{ $totalEntries }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Average Sleep Duration</h6>
                    <h3 class="mb-0">{{ $avgDurationFormatted }}</h3>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Journal Entries Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Recent Sleep Entries</h5>
            <form action="{{ route('sleep-journal.index') }}" method="GET" class="d-flex gap-2">
                <input type="hidden" name="period" value="{{ $period }}">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by user..." value="{{ $search ?? '' }}" style="width: 250px;">
                <button type="submit" class="btn btn-sm btn-primary">Search</button>
            </form>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-uppercase small">Date</th>
                        <th class="text-uppercase small">User</th>
                        <th class="text-uppercase small">Sleep Time</th>
                        <th class="text-uppercase small">Wake Time</th>
                        <th class="text-uppercase small">Duration</th>
                        <th class="text-uppercase small">Quality</th>
                        <th class="text-uppercase small">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($journals as $journal)
                    <tr>
                        <td class="small">{{ $journal->sleep_date->format('Y-m-d') }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-center text-white fw-semibold small" style="width: 32px; height: 32px; background: linear-gradient(135deg, #a855f7 0%, #ec4899 100%);">
                                    {{ strtoupper(substr($journal->user->name, 0, 2)) }}
                                </div>
                                <span class="small">{{ $journal->user->name }}</span>
                            </div>
                        </td>
                        <td class="small">{{ \Carbon\Carbon::parse($journal->sleep_time)->format('H:i') }}</td>
                        <td class="small">{{ \Carbon\Carbon::parse($journal->wake_time)->format('H:i') }}</td>
                        <td class="small fw-medium">{{ $journal->formatted_duration }}</td>
                        <td>
                            <span class="badge bg-{{ $journal->quality == 'Excellent' ? 'success' : ($journal->quality == 'Good' ? 'primary' : ($journal->quality == 'Fair' ? 'warning' : 'danger')) }} bg-opacity-10 text-{{ $journal->quality == 'Excellent' ? 'success' : ($journal->quality == 'Good' ? 'primary' : ($journal->quality == 'Fair' ? 'warning' : 'danger')) }}">
                                {{ $journal->quality }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('sleep-journal.show', $journal) }}" class="btn btn-sm btn-info" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('sleep-journal.edit', $journal) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('sleep-journal.destroy', $journal) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this entry?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <span class="text-muted">No sleep journal entries found</span>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($journals->hasPages())
        <div class="card-footer bg-white">
            {{ $journals->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
