@extends('layouts.dashboard')

@section('title', 'Buat Turnamen Baru')
@section('page_title', 'Buat Kompetisi Turnamen Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="sp-card border-0 p-4 p-md-5">
            <h5 class="fw-bold mb-3 border-bottom pb-2">Informasi Turnamen Baru</h5>

            <form action="{{ route('admin.tournaments.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold text-muted">Judul Turnamen</label>
                        <input type="text" name="title" class="form-control" placeholder="Contoh: SPORTIVA Futsal Cup 2026" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Cabang Olahraga</label>
                        <select name="court_type_id" class="form-select" required>
                            @foreach ($courtTypes as $type)
                                <option value="{{ $type->id }}">{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Kategori Kompetisi</label>
                        <select name="category" class="form-select" required>
                            <option value="futsal">Futsal Umum</option>
                            <option value="badminton_ganda">Badminton Ganda</option>
                            <option value="badminton_tunggal">Badminton Tunggal</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Biaya Pendaftaran (Rp)</label>
                        <input type="number" name="registration_fee" class="form-control" placeholder="350000" required min="0">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Maksimal Kuota Peserta (Tim)</label>
                        <input type="number" name="max_participants" class="form-control" placeholder="16" required min="2" max="128">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Tanggal Mulai Tanding</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Tanggal Selesai</label>
                        <input type="date" name="end_date" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Batas Akhir Pendaftaran</label>
                        <input type="date" name="registration_deadline" class="form-control" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Lokasi Pertandingan</label>
                        <input type="text" name="location" class="form-control" value="SPORTIVA Arena (Lapangan Miniso)" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Total Hadiah (Prize Pool)</label>
                        <input type="text" name="prize_pool" class="form-control" placeholder="Contoh: Rp 8.000.000 + Trophy & Piagam">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Deskripsi Turnamen</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Jelaskan mengenai turnamen ini" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Peraturan & Ketentuan Turnamen</label>
                    <textarea name="rules" class="form-control" rows="4" placeholder="Tuliskan format pertandingan, persyaratan tim, durasi, dll."></textarea>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Banner Turnamen (Opsional)</label>
                        <input type="file" name="banner_image" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Status Turnamen</label>
                        <select name="status" class="form-select" required>
                            <option value="open">Pendaftaran Buka (Open)</option>
                            <option value="ongoing">Sedang Berlangsung (Ongoing)</option>
                            <option value="completed">Selesai (Completed)</option>
                            <option value="cancelled">Dibatalkan (Cancelled)</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-sportiva flex-grow-1 py-2">
                        <i class="bi bi-trophy me-1"></i>Publikasikan Turnamen
                    </button>
                    <a href="{{ route('admin.tournaments.index') }}" class="btn btn-outline-secondary py-2">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
