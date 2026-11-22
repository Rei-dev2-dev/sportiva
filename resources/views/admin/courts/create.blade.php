@extends('layouts.dashboard')

@section('title', 'Tambah Lapangan Baru')
@section('page_title', 'Tambah Lapangan Olahraga Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="sp-card border-0 p-4 p-md-5">
            <h5 class="fw-bold mb-3 border-bottom pb-2">Informasi Lapangan</h5>

            <form action="{{ route('admin.courts.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Kategori Olahraga</label>
                        <select name="court_type_id" class="form-select" required>
                            @foreach ($courtTypes as $type)
                                <option value="{{ $type->id }}">{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Kode Lapangan (Unik)</label>
                        <input type="text" name="code" class="form-control text-uppercase font-monospace" placeholder="Contoh: FTS-03, BDM-04" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label small fw-semibold text-muted">Nama Lapangan</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Futsal Arena 3 - Taraflex Pro" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label small fw-semibold text-muted">Tipe Permukaan / Lantai</label>
                        <input type="text" name="floor_type" class="form-control" placeholder="Contoh: Vinyl Taraflex 8mm, Rumput Sintetis, Karpet BWF" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Tarif Normal per Jam (Senin - Jumat)</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="price_per_hour" class="form-control" placeholder="150000" required min="0">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Tarif Weekend per Jam (Sabtu & Minggu)</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="weekend_price_per_hour" class="form-control" placeholder="175000" min="0">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Deskripsi & Fasilitas Lapangan</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Jelaskan spesifikasi, papan skor, pencahayaan, dll."></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold text-muted">Foto Lapangan (Opsional)</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>

                <div class="mb-4 form-check">
                    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive" checked>
                    <label class="form-check-label small fw-semibold" for="isActive">Aktifkan Lapangan untuk Reservasi</label>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-sportiva flex-grow-1 py-2">
                        <i class="bi bi-save me-1"></i>Simpan Lapangan Baru
                    </button>
                    <a href="{{ route('admin.courts.index') }}" class="btn btn-outline-secondary py-2">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
