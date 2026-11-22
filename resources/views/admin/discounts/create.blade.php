@extends('layouts.dashboard')

@section('title', 'Buat Diskon & Promo Baru')
@section('page_title', 'Buat Diskon / Promo Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="sp-card border-0 p-4 p-md-5">
            <h5 class="fw-bold mb-3 border-bottom pb-2">Pengaturan Promo & Diskon</h5>

            <form action="{{ route('admin.discounts.store') }}" method="POST">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold text-muted">Nama Promo</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Diskon Pelajar 10%, Promo Gajian" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Kode Voucher (Opsional)</label>
                        <input type="text" name="code" class="form-control text-uppercase font-monospace" placeholder="PROMOHEMAT">
                        <span class="text-muted" style="font-size: 0.7rem;">Kosongkan jika otomatis berlaku.</span>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Tipe Potongan</label>
                        <select name="type" class="form-select" required>
                            <option value="percentage">Persentase (%)</option>
                            <option value="fixed">Nominal Rupiah (Rp)</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Nilai Potongan</label>
                        <input type="number" step="0.01" name="value" class="form-control" placeholder="Contoh: 15 (untuk 15%) atau 25000" required min="0">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Minimal Transaksi (Rp)</label>
                        <input type="number" name="min_order_amount" class="form-control" value="0" min="0">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Target Penerapan Diskon</label>
                        <select name="applies_to" id="appliesToSelect" class="form-select" required onchange="toggleTargetFields()">
                            <option value="all">Semua Pengguna</option>
                            <option value="member_tetap">Khusus Member Tetap VIP</option>
                            <option value="off_peak">Jam Sepi (Off-Peak)</option>
                            <option value="promo_code">Hanya dengan Input Kode Voucher</option>
                        </select>
                    </div>
                    <div class="col-md-6" id="maxUsesBox">
                        <label class="form-label small fw-semibold text-muted">Batas Maksimal Penggunaan Kupon</label>
                        <input type="number" name="max_uses" class="form-control" placeholder="Contoh: 100 (kosongkan jika tanpa batas)">
                    </div>
                </div>

                <div class="row g-3 mb-3" id="offPeakBox" style="display: none;">
                    <div class="col-6">
                        <label class="form-label small fw-semibold text-muted">Jam Mulai Off-Peak</label>
                        <input type="time" name="off_peak_start" class="form-control" value="07:00">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold text-muted">Jam Berakhir Off-Peak</label>
                        <input type="time" name="off_peak_end" class="form-control" value="15:00">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Tanggal Mulai Berlaku (Opsional)</label>
                        <input type="date" name="start_date" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Tanggal Berakhir (Opsional)</label>
                        <input type="date" name="end_date" class="form-control">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Deskripsi & Syarat Ketentuan</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Jelaskan ketentuan promo ini"></textarea>
                </div>

                <div class="mb-4 form-check">
                    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive" checked>
                    <label class="form-check-label small fw-semibold" for="isActive">Promo Langsung Aktif</label>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-sportiva flex-grow-1 py-2">
                        <i class="bi bi-save me-1"></i>Simpan Promo Baru
                    </button>
                    <a href="{{ route('admin.discounts.index') }}" class="btn btn-outline-secondary py-2">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleTargetFields() {
        const target = document.getElementById('appliesToSelect').value;
        document.getElementById('offPeakBox').style.display = (target === 'off_peak') ? 'flex' : 'none';
    }
</script>
@endpush
