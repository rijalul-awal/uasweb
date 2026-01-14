@extends('layouts.admin')

@section('title', 'Detail User')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Detail User</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="{{ route('users.index') }}" class="btn btn-outline-light">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm" style="background-color: #3d4557; border: none;">
                <div class="card-body text-center p-4">
                    <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center text-white fw-bold" 
                         style="width: 120px; height: 120px; font-size: 48px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <h4 class="text-light mt-3 mb-1">{{ $user->name }}</h4>
                    <p class="text-muted mb-3">{{ $user->email }}</p>
                    <p class="text-muted small">
                        <i class="bi bi-calendar"></i> Bergabung {{ $user->created_at->format('d M Y') }}
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="card shadow-sm mb-3" style="background-color: #3d4557; border: none;">
                <div class="card-body p-4">
                    <h5 class="text-light mb-3">Informasi User</h5>
                    <table class="table table-borderless text-light">
                        <tr>
                            <td style="width: 200px;">ID User</td>
                            <td>: {{ $user->id }}</td>
                        </tr>
                        <tr>
                            <td>Nama Lengkap</td>
                            <td>: {{ $user->name }}</td>
                        </tr>
                        <tr>
                            <td>Email</td>
                            <td>: {{ $user->email }}</td>
                        </tr>
                        <tr>
                            <td>Total Jurnal Tidur</td>
                            <td>: {{ $user->sleepJournals->count() }} entri</td>
                        </tr>
                        <tr>
                            <td>Terdaftar Sejak</td>
                            <td>: {{ $user->created_at->format('d F Y, H:i') }}</td>
                        </tr>
                        <tr>
                            <td>Terakhir Update</td>
                            <td>: {{ $user->updated_at->format('d F Y, H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card shadow-sm" style="background-color: #3d4557; border: none;">
                <div class="card-body p-4">
                    <h5 class="text-light mb-3">Jurnal Tidur Terbaru</h5>
                    @if($user->sleepJournals->isEmpty())
                        <p class="text-muted text-center py-4">Belum ada jurnal tidur</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-dark table-hover">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Jam Tidur</th>
                                        <th>Jam Bangun</th>
                                        <th>Durasi</th>
                                        <th>Kualitas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($user->sleepJournals as $journal)
                                    <tr>
                                        <td>{{ $journal->sleep_date->format('d M Y') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($journal->sleep_time)->format('H:i') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($journal->wake_time)->format('H:i') }}</td>
                                        <td>{{ $journal->formatted_duration }}</td>
                                        <td>
                                            <span class="badge bg-{{ $journal->quality == 'Excellent' ? 'success' : ($journal->quality == 'Good' ? 'primary' : ($journal->quality == 'Fair' ? 'warning' : 'danger')) }}">
                                                {{ $journal->quality }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
