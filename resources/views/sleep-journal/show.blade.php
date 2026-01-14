@extends('layouts.admin')

@section('title', 'Detail Jurnal Tidur')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Detail Jurnal Tidur</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('sleep-journal.edit', $sleepJournal) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="{{ route('sleep-journal.index') }}" class="btn btn-outline-light">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 mb-4">
            <div class="card shadow-sm" style="background-color: #3d4557; border: none;">
                <div class="card-body p-4">
                    <h5 class="text-light mb-3">Informasi Jurnal Tidur</h5>
                    <table class="table table-borderless text-light">
                        <tr>
                            <td style="width: 200px;">User</td>
                            <td>: {{ $sleepJournal->user->name }}</td>
                        </tr>
                        <tr>
                            <td>Email User</td>
                            <td>: {{ $sleepJournal->user->email }}</td>
                        </tr>
                        <tr>
                            <td>Tanggal Tidur</td>
                            <td>: {{ $sleepJournal->sleep_date->format('d F Y') }}</td>
                        </tr>
                        <tr>
                            <td>Jam Tidur</td>
                            <td>: {{ \Carbon\Carbon::parse($sleepJournal->sleep_time)->format('H:i') }}</td>
                        </tr>
                        <tr>
                            <td>Jam Bangun</td>
                            <td>: {{ \Carbon\Carbon::parse($sleepJournal->wake_time)->format('H:i') }}</td>
                        </tr>
                        <tr>
                            <td>Durasi Tidur</td>
                            <td>: {{ $sleepJournal->formatted_duration }}</td>
                        </tr>
                        <tr>
                            <td>Kualitas Tidur</td>
                            <td>: 
                                <span class="badge bg-{{ $sleepJournal->quality == 'Excellent' ? 'success' : ($sleepJournal->quality == 'Good' ? 'primary' : ($sleepJournal->quality == 'Fair' ? 'warning' : 'danger')) }}">
                                    {{ $sleepJournal->quality }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td>Catatan</td>
                            <td>: {{ $sleepJournal->notes ?? 'Tidak ada catatan' }}</td>
                        </tr>
                        <tr>
                            <td>Dibuat Pada</td>
                            <td>: {{ $sleepJournal->created_at->format('d F Y, H:i') }}</td>
                        </tr>
                        <tr>
                            <td>Terakhir Update</td>
                            <td>: {{ $sleepJournal->updated_at->format('d F Y, H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm mb-3" style="background-color: #3d4557; border: none;">
                <div class="card-body p-4 text-center">
                    <div class="mb-3">
                        <i class="bi bi-moon-stars text-primary" style="font-size: 64px;"></i>
                    </div>
                    <h3 class="text-light mb-2">{{ $sleepJournal->formatted_duration }}</h3>
                    <p class="text-muted mb-0">Total Durasi Tidur</p>
                </div>
            </div>

            <div class="card shadow-sm" style="background-color: #3d4557; border: none;">
                <div class="card-body p-4 text-center">
                    <div class="mb-3">
                        @if($sleepJournal->quality == 'Excellent')
                            <i class="bi bi-emoji-smile text-success" style="font-size: 64px;"></i>
                        @elseif($sleepJournal->quality == 'Good')
                            <i class="bi bi-emoji-smile text-primary" style="font-size: 64px;"></i>
                        @elseif($sleepJournal->quality == 'Fair')
                            <i class="bi bi-emoji-neutral text-warning" style="font-size: 64px;"></i>
                        @else
                            <i class="bi bi-emoji-frown text-danger" style="font-size: 64px;"></i>
                        @endif
                    </div>
                    <h4 class="text-light mb-2">{{ $sleepJournal->quality }}</h4>
                    <p class="text-muted mb-0">Kualitas Tidur</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
