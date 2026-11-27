@extends('layouts.dashboard')

@section('title', 'Detail Reservasi & Verifikasi Kasir')
@section('page_title', 'Detail Reservasi & Verifikasi Pembayaran')

@section('content')
<div class="row g-4">
    <!-- INFO RESERVASI (Kiri) -->
    <div class="col-lg-6">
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
                        <span class="text-muted d-block">Nama Penyewa:</span>
                        <strong class="text-dark">{{ $booking->user->name }}</strong>
                    </div>
                    <div class="col-6">
                        <span class="text-muted d-block">WhatsApp / HP:</span>
                        <strong class="text-dark">{{ $booking->user->phone }}</strong>
                    </div>
                    <div class="col-6">
                        <span class="text-muted d-block">Tanggal Main:</span>
                        <strong>{{ $booking->booking_date->translatedFormat('l, d F Y') }}</strong>
                    </div>
                    <div class="col-6">
                        <span class="text-muted d-block">Jam Main:</span>
                        <strong class="text-danger">{{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} WIB ({{ $booking->duration_hours }} Jam)</strong>
                    </div>
                </div>
            </div>

            <!-- Rincian Biaya -->
            <h6 class="fw-bold small text-uppercase text-muted mb-2">Rincian Finansial</h6>
            <div class="p-3 bg-white rounded-3 border mb-3 small">
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Subtotal ({{ $booking->duration_hours }} jam):</span>
                    <span class="fw-semibold">Rp {{ number_format($booking->subtotal, 0, ',', '.') }}</span>
                </div>
                @if ($booking->discount_amount > 0)
                    <div class="d-flex justify-content-between mb-1 text-danger">
                        <span>Potongan Diskon:</span>
                        <span class="fw-bold">- Rp {{ number_format($booking->discount_amount, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="d-flex justify-content-between border-top pt-2 mt-1">
                    <span class="fw-bold text-dark">Total Biaya:</span>
                    <span class="fw-bold text-danger fs-6">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between mt-1">
                    <span class="text-muted">Skema:</span>
                    <span class="badge bg-secondary text-uppercase">{{ $booking->payment_type }}</span>
                </div>
                @if ($booking->payment_type === 'dp')
                    <div class="d-flex justify-content-between mt-1 text-info-emphasis">
                        <span>Uang Muka (DP):</span>
                        <span class="fw-bold">Rp {{ number_format($booking->dp_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mt-1 text-danger">
                        <span>Sisa Pelunasan:</span>
                        <span class="fw-bold">Rp {{ number_format($booking->remaining_amount, 0, ',', '.') }}</span>
                    </div>
                @endif
            </div>

            <!-- Tombol Cetak Nota -->
            @if ($booking->isPaid() || $booking->isDpPaid() || $booking->isCompleted())
                <a href="{{ route('cashier.bookings.receipt', $booking->id) }}" target="_blank" class="btn btn-outline-dark w-100">
                    <i class="bi bi-printer me-2"></i>Cetak Struk / Invoice Resmi
                </a>
            @endif
        </div>
    </div>

    <!-- PANEL VERIFIKASI PEMBAYARAN & INPUT PELUNASAN (Kanan) -->
    <div class="col-lg-6">
        <!-- Verifikasi Pembayaran Pending -->
        @php
            $pendingPayment = $booking->payments->firstWhere('status', 'pending');
        @endphp

        @if ($pendingPayment)
            <div class="sp-card border-0 p-4 mb-4 bg-warning-subtle border-warning">
                <h5 class="fw-bold text-warning-emphasis mb-3"><i class="bi bi-shield-check me-2"></i>Verifikasi Bukti Pembayaran Masuk</h5>

                <div class="p-3 bg-white rounded-3 border mb-3 small">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Kode Transaksi:</span>
                        <strong class="font-monospace">{{ $pendingPayment->payment_code }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Nominal Transfer:</span>
                        <strong class="text-danger fs-6">Rp {{ number_format($pendingPayment->amount, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Metode / Tahap:</span>
                        <span>{{ $pendingPayment->method_label }} ({{ strtoupper($pendingPayment->payment_phase) }})</span>
                    </div>
                    @if ($pendingPayment->notes)
                        <div class="mt-2 text-muted">
                            <strong>Catatan Pengirim:</strong> {{ $pendingPayment->notes }}
                        </div>
                    @endif
                </div>

                @if ($pendingPayment->proof_image)
                    <div class="mb-3 text-center bg-white p-2 rounded-3 border">
                        <span class="small text-muted d-block mb-2">Foto Bukti Transfer:</span>
                        <a href="{{ $pendingPayment->proof_url }}" target="_blank">
                            <img src="{{ $pendingPayment->proof_url }}" alt="Bukti Transfer" class="img-fluid rounded border shadow-sm" style="max-height: 250px; object-fit: contain;">
                        </a>
                        <span class="d-block text-muted small mt-1">(Klik foto untuk memperbesar ukuran penuh)</span>
                    </div>
                @else
                    <div class="alert alert-info small py-2 mb-3">Penyewa belum mengunggah file bukti transfer.</div>
                @endif

                <!-- Form Approve / Reject -->
                <div class="d-flex gap-2">
                    <form action="{{ route('cashier.payments.verify', $pendingPayment->id) }}" method="POST" class="flex-grow-1">
                        @csrf
                        <input type="hidden" name="action" value="approve">
                        <button type="submit" class="btn btn-success w-100 py-2 fw-semibold" onclick="return confirm('Setujui pembayaran ini?')">
                            <i class="bi bi-check-circle-fill me-1"></i>Setujui Pembayaran
                        </button>
                    </form>

                    <!-- Tombol Modal Tolak -->
                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">
                        <i class="bi bi-x-circle-fill me-1"></i>Tolak
                    </button>
                </div>
            </div>

            <!-- Modal Tolak Pembayaran -->
            <div class="modal fade" id="rejectModal" tabindex="-1">
                <div class="modal-dialog">
                    <form action="{{ route('cashier.payments.verify', $pendingPayment->id) }}" method="POST" class="modal-content">
                        @csrf
                        <input type="hidden" name="action" value="reject">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold text-danger">Tolak Pembayaran</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <label class="form-label small fw-semibold text-muted">Alasan Penolakan</label>
                            <textarea name="rejection_reason" class="form-control" rows="3" placeholder="Contoh: Bukti transfer tidak jelas / dana belum masuk rekening..." required></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger">Tolak Pembayaran</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <!-- Panel Pelunasan di Kasir (Jika booking berstatus dp_paid dan masih ada sisa) -->
        @if ($booking->isDpPaid() && $booking->remaining_amount > 0)
            <div class="sp-card border-0 p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-cash-coin text-success me-2"></i>Input Pelunasan di Kasir</h5>
                <p class="small text-muted mb-3">Penyewa ingin melunasi sisa tagihan langsung di kasir SPORTIVA.</p>

                <form action="{{ route('cashier.bookings.pay-remaining', $booking->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small text-muted">Nominal Pelunasan (Rp)</label>
                        <input type="number" name="amount" class="form-control fw-bold fs-5 text-success" value="{{ $booking->remaining_amount }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted">Metode Pembayaran Kasir</label>
                        <select name="payment_method" class="form-select">
                            <option value="cash">Tunai (Cash di Kasir)</option>
                            <option value="qris">QRIS Kasir</option>
                            <option value="transfer_bca">Transfer BCA</option>
                            <option value="transfer_mandiri">Transfer Mandiri</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted">Catatan Kasir</label>
                        <input type="text" name="notes" class="form-control" placeholder="Contoh: Uang pas diterima kasir">
                    </div>
                    <button type="submit" class="btn btn-success w-100 py-2 fw-semibold" onclick="return confirm('Konfirmasi pelunasan tagihan ini?')">
                        <i class="bi bi-check2-all me-1"></i>Catat Pelunasan & Cetak Nota
                    </button>
                </form>
            </div>
        @endif

        <!-- Riwayat Semua Transaksi -->
        <div class="sp-card border-0 p-4">
            <h6 class="fw-bold small text-uppercase text-muted mb-3">Riwayat Transaksi Pembayaran</h6>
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
                    @if ($p->verifier)
                        <div class="small text-muted mt-1" style="font-size: 0.72rem;">
                            Diverifikasi oleh: {{ $p->verifier->name }} ({{ $p->verified_at?->format('d/m/Y H:i') }})
                        </div>
                    @endif
                    @if ($p->proof_image)
                        <div class="mt-2 p-2 bg-white rounded border">
                            <span class="small text-muted d-block mb-1">Bukti Transfer:</span>
                            <a href="{{ $p->proof_url }}" target="_blank">
                                <img src="{{ $p->proof_url }}" alt="Bukti Transfer" class="img-fluid rounded border shadow-sm" style="max-height: 120px; object-fit: contain;">
                            </a>
                            <div class="mt-1">
                                <a href="{{ $p->proof_url }}" target="_blank" class="small text-danger fw-semibold text-decoration-none">
                                    <i class="bi bi-arrows-fullscreen me-1"></i>Buka Ukuran Penuh
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            @empty
                <p class="small text-muted mb-0">Belum ada riwayat transaksi.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
