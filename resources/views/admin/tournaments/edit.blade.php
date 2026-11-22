@extends('layouts.dashboard')

@section('title', 'Edit Turnamen: ' . $tournament->title)
@section('page_title', 'Edit Data Turnamen')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="sp-card border-0 p-4 p-md-5">
            <h5 class="fw-bold mb-3 border-bottom pb-2">Edit Data Turnamen</h5>

            <form action="{{ route('admin.tournaments.update', $tournament->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold text-muted">Judul Turnamen</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $tournament->title) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Cabang Olahraga</label>
                        <select name="court_type_id" class="form-select" required>
                            @foreach ($courtTypes as $type)
                                <option value="{{ $type->id }}" {{ $tournament->court_type_id === $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Kategori</label>
                        <select name="category" class="form-select" required>
                            <option value="futsal" {{ $tournament->category === 'futsal' ? 'selected' : '' }}>Futsal Umum</option>
                            <option value="badminton_ganda" {{ $tournament->category === 'badminton_ganda' ? 'selected' : '' }}>Badminton Ganda</option>
                            <option value="badminton_tunggal" {{ $tournament->category === 'badminton_tunggal' ? 'selected' : '' }}>Badminton Tunggal</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Biaya Pendaftaran (Rp)</label>
                        <input type="number" name="registration_fee" class="form-control" value="{{ old('registration_fee', $tournament->registration_fee) }}" required min="0">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Maksimal Kuota (Tim)</label>
                        <input type="number" name="max_participants" class="form-control" value="{{ old('max_participants', $tournament->max_participants) }}" required min="2" max="128">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Tanggal Mulai</label>
                        <input type="date" name="start_date" class="form-control" value="{{ $tournament->start_date->format('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Tanggal Selesai</label>
                        <input type="date" name="end_date" class="form-control" value="{{ $tournament->end_date->format('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Batas Pendaftaran</label>
                        <input type="date" name="registration_deadline" class="form-control" value="{{ $tournament->registration_deadline->format('Y-m-d') }}" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Lokasi Pertandingan</label>
                        <input type="text" name="location" class="form-control" value="{{ old('location', $tournament->location) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Total Hadiah</label>
                        <input type="text" name="prize_pool" class="form-control" value="{{ old('prize_pool', $tournament->prize_pool) }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3" required>{{ old('description', $tournament->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Peraturan & Ketentuan</label>
                    <textarea name="rules" class="form-control" rows="4">{{ old('rules', $tournament->rules) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted d-block">Banner Turnamen Saat Ini</label>
                    <div class="mb-2">
                        <img src="{{ $tournament->banner_url }}" alt="{{ $tournament->title }}" class="rounded-3 shadow-sm" style="width: 240px; height: 120px; object-fit: cover;">
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Ganti Banner</label>
                        <input type="file" name="banner_image" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="open" {{ $tournament->status === 'open' ? 'selected' : '' }}>Pendaftaran Buka (Open)</option>
                            <option value="ongoing" {{ $tournament->status === 'ongoing' ? 'selected' : '' }}>Sedang Berlangsung (Ongoing)</option>
                            <option value="completed" {{ $tournament->status === 'completed' ? 'selected' : '' }}>Selesai (Completed)</option>
                            <option value="cancelled" {{ $tournament->status === 'cancelled' ? 'selected' : '' }}>Dibatalkan (Cancelled)</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-sportiva w-100 py-2">
                    <i class="bi bi-save me-1"></i>Simpan Perubahan Turnamen
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
