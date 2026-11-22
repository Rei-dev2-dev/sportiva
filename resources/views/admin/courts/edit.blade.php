@extends('layouts.dashboard')

@section('title', 'Edit Lapangan: ' . $court->name)
@section('page_title', 'Edit Data & Jadwal Operasional Lapangan')

@section('content')
<div class="row g-4">
    <!-- FORM EDIT INFORMASI LAPANGAN -->
    <div class="col-lg-7">
        <div class="sp-card border-0 p-4 mb-4">
            <h5 class="fw-bold mb-3 border-bottom pb-2">Informasi Lapangan</h5>

            <form action="{{ route('admin.courts.update', $court->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Kategori Olahraga</label>
                        <select name="court_type_id" class="form-select" required>
                            @foreach ($courtTypes as $type)
                                <option value="{{ $type->id }}" {{ $court->court_type_id === $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Kode Lapangan</label>
                        <input type="text" name="code" class="form-control text-uppercase font-monospace" value="{{ old('code', $court->code) }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold text-muted">Nama Lapangan</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $court->name) }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold text-muted">Tipe Lantai / Permukaan</label>
                        <input type="text" name="floor_type" class="form-control" value="{{ old('floor_type', $court->floor_type) }}" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Tarif Normal per Jam (Rp)</label>
                        <input type="number" name="price_per_hour" class="form-control" value="{{ old('price_per_hour', $court->price_per_hour) }}" required min="0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Tarif Weekend per Jam (Rp)</label>
                        <input type="number" name="weekend_price_per_hour" class="form-control" value="{{ old('weekend_price_per_hour', $court->weekend_price_per_hour) }}" min="0">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $court->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted d-block">Foto Lapangan Saat Ini</label>
                    <div class="mb-2">
                        <img src="{{ $court->image_url }}" alt="{{ $court->name }}" class="rounded-3 shadow-sm" style="width: 220px; height: 130px; object-fit: cover;">
                    </div>
                    <label class="form-label small fw-semibold text-muted">Ganti Foto Lapangan</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>

                <div class="mb-4 form-check">
                    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive" {{ $court->is_active ? 'checked' : '' }}>
                    <label class="form-check-label small fw-semibold" for="isActive">Status Lapangan Aktif</label>
                </div>

                <button type="submit" class="btn btn-sportiva w-100 py-2">
                    <i class="bi bi-save me-1"></i>Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

    <!-- PENGATURAN JAM OPERASIONAL 7 HARI -->
    <div class="col-lg-5">
        <div class="sp-card border-0 p-4 mb-4">
            <h5 class="fw-bold mb-3 border-bottom pb-2">Jadwal Operasional Harian</h5>
            <p class="small text-muted mb-3">Atur jam buka, jam tutup, atau libur per hari untuk lapangan ini.</p>

            <form action="{{ route('admin.courts.operating-hours', $court->id) }}" method="POST">
                @csrf

                @php
                    $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                @endphp

                @foreach ($days as $idx => $dayName)
                    @php
                        $op = $operatingHours->firstWhere('day_of_week', $idx);
                    @endphp
                    <div class="p-2 mb-2 bg-light rounded border small">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong>{{ $dayName }}</strong>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" name="hours[{{ $idx }}][is_closed]" value="1" id="closed_{{ $idx }}" {{ $op && $op->is_closed ? 'checked' : '' }}>
                                <label class="form-check-label text-muted" for="closed_{{ $idx }}" style="font-size: 0.72rem;">Libur/Tutup</label>
                            </div>
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label mb-0 text-muted" style="font-size: 0.7rem;">Buka:</label>
                                <input type="time" name="hours[{{ $idx }}][open_time]" class="form-control form-control-sm" value="{{ $op ? substr($op->open_time, 0, 5) : '07:00' }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label mb-0 text-muted" style="font-size: 0.7rem;">Tutup:</label>
                                <input type="time" name="hours[{{ $idx }}][close_time]" class="form-control form-control-sm" value="{{ $op ? substr($op->close_time, 0, 5) : '23:00' }}">
                            </div>
                        </div>
                    </div>
                @endforeach

                <button type="submit" class="btn btn-dark w-100 py-2 mt-3">
                    <i class="bi bi-clock-history me-1"></i>Perbarui Jam Operasional
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
