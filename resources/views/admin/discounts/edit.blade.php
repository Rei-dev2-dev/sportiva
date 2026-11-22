@extends('layouts.dashboard')

@section('title', 'Edit Promo: ' . $discount->name)
@section('page_title', 'Edit Diskon & Promo')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="sp-card border-0 p-4 p-md-5">
            <h5 class="fw-bold mb-3 border-bottom pb-2">Edit Pengaturan Promo</h5>

            <form action="{{ route('admin.discounts.update', $discount->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold text-muted">Nama Promo</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $discount->name) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Kode Voucher</label>
                        <input type="text" name="code" class="form-control text-uppercase font-monospace" value="{{ old('code', $discount->code) }}">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Tipe Potongan</label>
                        <select name="type" class="form-select" required>
                            <option value="percentage" {{ $discount->type === 'percentage' ? 'selected' : '' }}>Persentase (%)</option>
                            <option value="fixed" {{ $discount->type === 'fixed' ? 'selected' : '' }}>Nominal Rupiah (Rp)</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Nilai Potongan</label>
                        <input type="number" step="0.01" name="value" class="form-control" value="{{ old('value', $discount->value) }}" required min="0">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Minimal Transaksi (Rp)</label>
                        <input type="number" name="min_order_amount" class="form-control" value="{{ old('min_order_amount', $discount->min_order_amount) }}" min="0">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Target Penerapan Diskon</label>
                        <select name="applies_to" id="appliesToSelect" class="form-select" required onchange="toggleTargetFields()">
                            <option value="all" {{ $discount->applies_to === 'all' ? 'selected' : '' }}>Semua Pengguna</option>
                            <option value="member_tetap" {{ $discount->applies_to === 'member_tetap' ? 'selected' : '' }}>Khusus Member Tetap VIP</option>
                            <option value="off_peak" {{ $discount->applies_to === 'off_peak' ? 'selected' : '' }}>Jam Sepi (Off-Peak)</option>
                            <option value="promo_code" {{ $discount->applies_to === 'promo_code' ? 'selected' : '' }}>Hanya dengan Kode Voucher</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Batas Maksimal Penggunaan Kupon</label>
                        <input type="number" name="max_uses" class="form-control" value="{{ old('max_uses', $discount->max_uses) }}">
                    </div>
                </div>

                <div class="row g-3 mb-3" id="offPeakBox" style="{{ $discount->applies_to === 'off_peak' ? 'display: flex;' : 'display: none;' }}">
                    <div class="col-6">
                        <label class="form-label small fw-semibold text-muted">Jam Mulai Off-Peak</label>
                        <input type="time" name="off_peak_start" class="form-control" value="{{ substr($discount->off_peak_start ?? '07:00', 0, 5) }}">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold text-muted">Jam Berakhir Off-Peak</label>
                        <input type="time" name="off_peak_end" class="form-control" value="{{ substr($discount->off_peak_end ?? '15:00', 0, 5) }}">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Tanggal Mulai Berlaku</label>
                        <input type="date" name="start_date" class="form-control" value="{{ $discount->start_date?->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Tanggal Berakhir</label>
                        <input type="date" name="end_date" class="form-control" value="{{ $discount->end_date?->format('Y-m-d') }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="2">{{ old('description', $discount->description) }}</textarea>
                </div>

                <div class="mb-4 form-check">
                    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive" {{ $discount->is_active ? 'checked' : '' }}>
                    <label class="form-check-label small fw-semibold" for="isActive">Promo Aktif</label>
                </div>

                <button type="submit" class="btn btn-sportiva w-100 py-2">
                    <i class="bi bi-save me-1"></i>Simpan Perubahan Promo
                </button>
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
