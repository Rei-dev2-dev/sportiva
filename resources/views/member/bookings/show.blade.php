@extends('layouts.dashboard')

@section('title', 'Detail Reservasi ' . $booking->booking_code)
@section('page_title', 'Detail Reservasi & Pembayaran')

@section('content')
<div class="row g-4">
    <!-- E-TIKET & INFORMASI RESERVASI (Kiri) -->
    <div class="col-lg-7">
        <div class="sp-card border-0 p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="badge bg-danger fs-6 px-3 py-1 font-monospace">{{ $booking->booking_code }}</span>
                {!! $booking->status_badge !!}
            </div>

            <h4 class="fw-bold mb-1">{{ $booking->court->name }}</h4>
            <p class="small text-muted mb-4"><i class="bi bi-tag me-1"></i>{{ $booking->court->courtType->name }} &bull; {{ $booking->court->floor_type }}</p>

            <div class="p-3 bg-light rounded-3 mb-4">
                <div class="row g-3 small">
                    <div class="col-6">
                        <span class="text-muted d-block">Tanggal Bermain:</span>
                        <strong class="text-dark fs-6">{{ $booking->booking_date->translatedFormat('l, d F Y') }}</strong>
                    </div>
                    <div class="col-6">
                        <span class="text-muted d-block">Jam Main:</span>
                        <strong class="text-danger fs-6">{{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} WIB</strong>
                    </div>
                    <div class="col-6">
                        <span class="text-muted d-block">Durasi Sewa:</span>
                        <strong class="text-dark">{{ $booking->duration_hours }} Jam</strong>
                    </div>
                    <div class="col-6">
                        <span class="text-muted d-block">Skema Pembayaran:</span>
                        <strong class="text-dark text-uppercase">{{ $booking->payment_type === 'dp' ? 'Down Payment (DP 50%)' : 'Lunas (100%)' }}</strong>
                    </div>
                </div>
            </div>

            <!-- Rincian Biaya -->
            <h6 class="fw-bold small text-uppercase text-muted mb-2">Rincian Keuangan</h6>
            <div class="table-responsive mb-4">
                <table class="table table-sm table-borderless small mb-0">
                    <tbody>
                        <tr>
                            <td class="text-muted">Tarif Sewa:</td>
                            <td class="text-end">Rp {{ number_format($booking->price_per_hour, 0, ',', '.') }} x {{ $booking->duration_hours }} jam</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Subtotal:</td>
                            <td class="text-end fw-semibold">Rp {{ number_format($booking->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @if ($booking->discount_amount > 0)
                            <tr class="text-danger">
                                <td>Potongan Diskon:</td>
                                <td class="text-end fw-bold">- Rp {{ number_format($booking->discount_amount, 0, ',', '.') }}</td>
                            </tr>
                        @endif
                        <tr class="border-top">
                            <td class="fw-bold text-dark pt-2">Total Biaya:</td>
                            <td class="text-end fw-bold text-danger fs-5 pt-2">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                        </tr>
                        @if ($booking->payment_type === 'dp')
                            <tr class="table-warning">
                                <td class="fw-semibold">Uang Muka (DP 50%):</td>
                                <td class="text-end fw-bold">Rp {{ number_format($booking->dp_amount, 0, ',', '.') }}</td>
                            </tr>
                            <tr class="table-light">
                                <td class="text-muted">Sisa Pelunasan di Kasir:</td>
                                <td class="text-end fw-semibold">Rp {{ number_format($booking->remaining_amount, 0, ',', '.') }}</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            @if ($booking->isPending())
                <div class="p-3 bg-warning-subtle text-warning-emphasis rounded-3 d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <i class="bi bi-clock-history me-1"></i>
                        <strong>Batas Waktu Pembayaran:</strong>
                        <span class="d-block small">{{ $booking->payment_deadline->translatedFormat('d M Y, H:i') }} WIB</span>
                    </div>
                    <form action="{{ route('member.bookings.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan reservasi ini?')">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger">Batalkan</button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    <!-- PANEL PEMBAYARAN & UPLOAD BUKTI (Kanan) -->
    <div class="col-lg-5">
        <div class="sp-card border-0 p-4 mb-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-credit-card-2-front-fill text-danger me-2"></i>Instruksi Pembayaran</h5>

            @if ($booking->isPaid() || $booking->isCompleted())
                <div class="text-center py-4 bg-success-subtle text-success rounded-3 mb-3">
                    <i class="bi bi-check-circle-fill display-3"></i>
                    <h5 class="fw-bold mt-2 mb-0">Pembayaran Lunas</h5>
                    <p class="small mb-0">Reservasi Anda telah terverifikasi resmi oleh kasir SPORTIVA.</p>
                </div>
            @elseif ($booking->isDpPaid())
                <div class="p-3 bg-info-subtle text-info-emphasis rounded-3 mb-3">
                    <h6 class="fw-bold mb-1"><i class="bi bi-check2-all me-1"></i>DP Telah Diverifikasi</h6>
                    <p class="small mb-2">Uang muka DP sebesar Rp {{ number_format($booking->dp_amount, 0, ',', '.') }} telah disetujui kasir.</p>
                    <p class="small mb-0 text-dark"><strong>Sisa Pelunasan:</strong> Rp {{ number_format($booking->remaining_amount, 0, ',', '.') }} dapat dibayar tunai atau QRIS saat tiba di lokasi sebelum bermain.</p>
                </div>
            @elseif ($booking->isExpired() || $booking->isCancelled())
                <div class="text-center py-4 bg-secondary-subtle text-secondary rounded-3 mb-3">
                    <i class="bi bi-x-circle-fill display-4"></i>
                    <h5 class="fw-bold mt-2 mb-0">Reservasi Tidak Aktif</h5>
                    <p class="small mb-0">Status: {{ strtoupper($booking->status) }}</p>
                </div>
            @else
                <!-- Pilihan Rekening Transfer & QRIS -->
                <div class="p-3 bg-light rounded-3 mb-3 small">
                    <span class="text-muted d-block mb-2">Silakan transfer sesuai nominal tagihan ke salah satu rekening:</span>
                    <div class="p-2 bg-white rounded border mb-2">
                        <strong>BCA: 8820-1234-5678</strong><br>
                        <span class="text-muted">a.n. SPORTIVA ARENA MINISO</span>
                    </div>
                    <div class="p-2 bg-white rounded border mb-2">
                        <strong>Mandiri: 137-00-9876543-2</strong><br>
                        <span class="text-muted">a.n. SPORTIVA ARENA MINISO</span>
                    </div>
                    <div class="p-2 bg-white rounded border">
                        <i class="bi bi-qr-code text-danger me-1"></i><strong>QRIS: SPORTIVA MINISO (All E-Wallet)</strong>
                    </div>
                </div>

                <!-- Form Upload Bukti Transfer -->
                <h6 class="fw-bold small text-uppercase text-muted mb-2">Unggah Bukti Transfer</h6>
                <form action="{{ route('member.bookings.upload-proof', $booking->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small text-muted">File Bukti Transfer (JPG, PNG, WEBP maks 10MB)</label>
                        <input type="file" name="proof_image" class="form-control" required accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted">Metode Pembayaran Yang Digunakan</label>
                        <select name="payment_method" class="form-select form-select-sm">
                            <option value="qris">QRIS</option>
                            <option value="transfer_bca">Transfer BCA</option>
                            <option value="transfer_mandiri">Transfer Mandiri</option>
                            <option value="cash">Tunai / Bayar Kasir</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted">Catatan Pengirim (Nama Pemilik Rekening)</label>
                        <input type="text" name="notes" class="form-control form-control-sm" placeholder="Contoh: Transfer atas nama Budi">
                    </div>
                    <button type="submit" class="btn btn-sportiva w-100 py-2">
                        <i class="bi bi-cloud-arrow-up-fill me-2"></i>Kirim Bukti Pembayaran
                    </button>
                </form>
            @endif

            <!-- Riwayat Transaksi untuk Reservasi ini -->
            <hr class="my-4">
            <h6 class="fw-bold small text-uppercase text-muted mb-3">Riwayat Transaksi</h6>
            @forelse ($booking->payments as $p)
                <div class="p-3 bg-light rounded-3 border mb-2 small">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <strong class="font-monospace text-dark">{{ $p->payment_code }}</strong>
                        {!! $p->status_badge !!}
                    </div>
                    <div class="d-flex justify-content-between text-muted">
                        <span>Nominal: <strong>Rp {{ number_format($p->amount, 0, ',', '.') }}</strong> ({{ strtoupper($p->payment_phase) }})</span>
                        <span>{{ $p->method_label }}</span>
                    </div>
                    @if ($p->proof_image)
                        <div class="mt-2 p-2 bg-white rounded border">
                            <span class="small text-muted d-block mb-1">Bukti Transfer:</span>
                            <a href="{{ $p->proof_url }}" target="_blank">
                                <img src="{{ $p->proof_url }}" alt="Bukti Transfer" class="img-fluid rounded border shadow-sm" style="max-height: 140px; object-fit: contain;">
                            </a>
                            <div class="mt-1">
                                <a href="{{ $p->proof_url }}" target="_blank" class="small text-danger fw-semibold text-decoration-none">
                                    <i class="bi bi-arrows-fullscreen me-1"></i>Buka Ukuran Penuh
                                </a>
                            </div>
                        </div>
                    @endif
                    @if ($p->rejection_reason)
                        <div class="mt-1 text-danger small">
                            <strong>Alasan Penolakan:</strong> {{ $p->rejection_reason }}
                        </div>
                    @endif
                </div>
            @empty
                <p class="small text-muted mb-0">Belum ada catatan pembayaran.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
