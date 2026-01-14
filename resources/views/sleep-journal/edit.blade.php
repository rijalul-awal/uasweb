@extends('layouts.admin')

@section('title', 'Edit Jurnal Tidur')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Edit Jurnal Tidur</h2>
        <a href="{{ route('sleep-journal.index') }}" class="btn btn-outline-light">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm" style="background-color: #3d4557; border: none;">
        <div class="card-body p-4">
            <form action="{{ route('sleep-journal.update', $sleepJournal) }}" method="POST" id="journalForm">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="user_id" class="form-label text-light">Pilih User</label>
                        <select class="form-select @error('user_id') is-invalid @enderror" 
                                id="user_id" 
                                name="user_id" 
                                required
                                style="background-color: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.2); color: #fff;">
                            <option value="">-- Pilih User --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id', $sleepJournal->user_id) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="sleep_date" class="form-label text-light">Tanggal Tidur</label>
                        <input type="date" 
                               class="form-control @error('sleep_date') is-invalid @enderror" 
                               id="sleep_date" 
                               name="sleep_date" 
                               value="{{ old('sleep_date', $sleepJournal->sleep_date->format('Y-m-d')) }}" 
                               required
                               style="background-color: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.2); color: #fff;">
                        @error('sleep_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="sleep_time" class="form-label text-light">Jam Tidur</label>
                        <input type="time" 
                               class="form-control @error('sleep_time') is-invalid @enderror" 
                               id="sleep_time" 
                               name="sleep_time" 
                               value="{{ old('sleep_time', \Carbon\Carbon::parse($sleepJournal->sleep_time)->format('H:i')) }}" 
                               required
                               style="background-color: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.2); color: #fff;">
                        @error('sleep_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="wake_time" class="form-label text-light">Jam Bangun</label>
                        <input type="time" 
                               class="form-control @error('wake_time') is-invalid @enderror" 
                               id="wake_time" 
                               name="wake_time" 
                               value="{{ old('wake_time', \Carbon\Carbon::parse($sleepJournal->wake_time)->format('H:i')) }}" 
                               required
                               style="background-color: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.2); color: #fff;">
                        @error('wake_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="quality" class="form-label text-light">Kualitas Tidur</label>
                    <select class="form-select @error('quality') is-invalid @enderror" 
                            id="quality" 
                            name="quality" 
                            required
                            style="background-color: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.2); color: #fff;">
                        <option value="">-- Pilih Kualitas --</option>
                        <option value="Poor" {{ old('quality', $sleepJournal->quality) == 'Poor' ? 'selected' : '' }}>Poor (Buruk)</option>
                        <option value="Fair" {{ old('quality', $sleepJournal->quality) == 'Fair' ? 'selected' : '' }}>Fair (Cukup)</option>
                        <option value="Good" {{ old('quality', $sleepJournal->quality) == 'Good' ? 'selected' : '' }}>Good (Baik)</option>
                        <option value="Excellent" {{ old('quality', $sleepJournal->quality) == 'Excellent' ? 'selected' : '' }}>Excellent (Sangat Baik)</option>
                    </select>
                    @error('quality')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="notes" class="form-label text-light">Catatan (Opsional)</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                              id="notes" 
                              name="notes" 
                              rows="3"
                              placeholder="Tulis catatan tentang tidur Anda..."
                              style="background-color: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.2); color: #fff;">{{ old('notes', $sleepJournal->notes) }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Update
                    </button>
                    <a href="{{ route('sleep-journal.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
