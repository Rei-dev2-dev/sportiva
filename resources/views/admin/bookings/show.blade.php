@extends('layouts.dashboard')

@section('title', 'Detail Reservasi ' . $booking->booking_code)
@section('page_title', 'Detail Reservasi & Kontrol Status')

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="sp-card border-0 p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="badge bg-danger fs-6 font-monospace">{{ $booking->booking_code }}</span>
                {!! $booking->status_badge !!}
            </div>

            <h4 class="fw-bold mb-1">{{ $booking->court->name }}</h4>
            <p class="small text-muted mb-4">{{ $booking->court->courtType->name }} &bull; {{ $booking->court->floor_type }}</p>

            <div class="p-3 bg-light rounded-3 mb-4 small">
                <div class="row g-2">
                    <div class="col-6">
                        <span class="text-muted d-block">Penyewa:</span>
                        <strong>{{ $booking->user->name }}</strong>
                    </div>
                    <div class="col-6">
                        <span class="text-muted d-block">Kontak HP / WA:</span>
                        <strong>{{ $booking->user->phone }}</strong>
                    </div>
                    <div class="col-6">
                        <span class="text-muted d-block">Tanggal:</span>
                        <strong>{{ $booking->booking_date->translatedFormat('l, d F Y') }}</strong>
                    </div>
                    <div class="col-6">
                        <span class="text-muted d-block">Jam Main:</span>
                        <strong class="text-danger">{{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} WIB ({{ $booking->duration_hours }} Jam)</strong>
                    </div>
                </div>
            </div>

            <h6 class="fw-bold small text-uppercase text-muted mb-2">Rincian Finansial</h6>
            <div class="p-3 bg-white rounded-3 border mb-3 small">
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Subtotal ({{ $booking->duration_hours }} Jam):</span>
                    <span class="fw-semibold">Rp {{ number_format($booking->subtotal, 0, ',', '.') }}</span>
                </div>
                @if ($booking->discount_amount > 0)
                    <div class="d-flex justify-content-between mb-1 text-danger">
                        <span>Diskon:</span>
                        <span class="fw-bold">- Rp {{ number_format($booking->discount_amount, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="d-flex justify-content-between border-top pt-2">
                    <span class="fw-bold text-dark">Total Biaya:</span>
                    <span class="fw-bold text-danger fs-6">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</span>
                </div>
                @if ($booking->payment_type === 'dp')
                    <div class="d-flex justify-content-between mt-1 text-info-emphasis">
                        <span>DP Terbayar:</span>
                        <strong>Rp {{ number_format($booking->dp_amount, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mt-1 text-danger">
                        <span>Sisa Tagihan:</span>
                        <strong>Rp {{ number_format($booking->remaining_amount, 0, ',', '.') }}</strong>
                    </div>
                @endif
            </div>

            @if ($booking->notes)
                <div class="p-2 bg-light rounded border small mb-3">
                    <strong>Catatan Pemesan:</strong> {{ $booking->notes }}
                </div>
            @endif
        </div>
    </div>

    <!-- UPDATE STATUS & RIWAYAT BAYAR -->
    <div class="col-lg-5">
        <div class="sp-card border-0 p-4 mb-4">
            <h5 class="fw-bold mb-3">Ubah Status Reservasi</h5>
            <form action="{{ route('admin.bookings.update-status', $booking->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label small text-muted">Pilih Status Baru</label>
                    <select name="status" class="form-select">
                        <option value="pending" {{ $booking->status === 'pending' ? 'selected' : '' }}>Pending (Menunggu Bayar)</option>
                        <option value="dp_paid" {{ $booking->status === 'dp_paid' ? 'selected' : '' }}>DP Terbayar</option>
                        <option value="paid" {{ $booking->status === 'paid' ? 'selected' : '' }}>Paid (Lunas)</option>
                        <option value="completed" {{ $booking->status === 'completed' ? 'selected' : '' }}>Completed (Selesai Main)</option>
                        <option value="cancelled" {{ $booking->status === 'cancelled' ? 'selected' : '' }}>Cancelled (Dibatalkan)</option>
                        <option value="expired" {{ $booking->status === 'expired' ? 'selected' : '' }}>Expired (Kedaluwarsa)</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-sportiva w-100 py-2">
                    <i class="bi bi-arrow-repeat me-1"></i>Update Status
                </button>
            </form>
        </div>

        <div class="sp-card border-0 p-4">
            <h6 class="fw-bold small text-uppercase text-muted mb-3">Bukti Pembayaran & Transaksi</h6>
            @forelse ($booking->payments as $p)
                <div class="p-3 bg-light rounded-3 border mb-2 small">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <strong class="font-monospace text-dark">{{ $p->payment_code }}</strong>
                        {!! $p->status_badge !!}
                    </div>
                    <div class="d-flex justify-content-between text-muted">
                        <span>Nominal: <strong>Rp {{ number_format($p->amount, 0, ',', '.') }}</strong></span>
                        <span>{{ $p->method_label }}</span>
                    </div>
                    @if ($p->proof_image)
                        <div class="mt-2 p-2 bg-white rounded border">
                            <span class="small text-muted d-block mb-1">Bukti Transfer:</span>
                            <a href="{{ $p->proof_url }}" target="_blank" class="d-inline-block">
                                <img src="{{ $p->proof_url }}" alt="Bukti Transfer" class="img-fluid rounded border shadow-sm" style="max-height: 180px; object-fit: contain;">
                            </a>
                            <div class="mt-1">
                                <a href="{{ $p->proof_url }}" target="_blank" class="small text-danger fw-semibold text-decoration-none">
                                    <i class="bi bi-arrows-fullscreen me-1"></i>Buka Gambar Ukuran Penuh
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            @empty
                <p class="small text-muted mb-0">Belum ada transaksi pembayaran tercatat.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
