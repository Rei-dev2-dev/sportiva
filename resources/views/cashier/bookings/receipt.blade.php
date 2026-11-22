<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - {{ $booking->booking_code }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Courier New', Courier, monospace;
            color: #000;
        }
        .receipt-card {
            max-width: 440px;
            margin: 30px auto;
            background: #fff;
            padding: 24px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            border: 1px dashed #cbd5e1;
        }
        .dashed-line {
            border-top: 1px dashed #94a3b8;
            margin: 12px 0;
        }
        @media print {
            body {
                background: #fff;
            }
            .receipt-card {
                box-shadow: none;
                border: none;
                margin: 0;
                padding: 10px;
                max-width: 100%;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

<div class="container text-center no-print my-3">
    <button onclick="window.print()" class="btn btn-danger btn-sm px-4 fw-bold">
        <i class="bi bi-printer me-2"></i>Cetak Struk Pembayaran
    </button>
    <button onclick="window.close()" class="btn btn-outline-secondary btn-sm ms-2">
        Tutup
    </button>
</div>

<div class="receipt-card" id="printable-receipt">
    <div class="text-center mb-2">
        <h4 class="fw-bold mb-0">SPORTIVA</h4>
        <span class="small d-block fw-bold">ARENA LAPANGAN MINISO</span>
        <span class="small text-muted d-block" style="font-size: 0.75rem;">Jl. Miniso Sport Center No. 88 &bull; Telp: 0812-3456-7890</span>
    </div>

    <div class="dashed-line"></div>

    <div class="small">
        <div class="d-flex justify-content-between">
            <span>No. Booking:</span>
            <strong>{{ $booking->booking_code }}</strong>
        </div>
        <div class="d-flex justify-content-between">
            <span>Tanggal Cetak:</span>
            <span>{{ date('d/m/Y H:i') }} WIB</span>
        </div>
        <div class="d-flex justify-content-between">
            <span>Penyewa:</span>
            <span>{{ $booking->user->name }}</span>
        </div>
        <div class="d-flex justify-content-between">
            <span>Kasir:</span>
            <span>{{ auth()->user()->name }}</span>
        </div>
    </div>

    <div class="dashed-line"></div>

    <div class="small mb-2">
        <div class="fw-bold">{{ $booking->court->name }} ({{ $booking->court->code }})</div>
        <div class="text-muted" style="font-size: 0.75rem;">{{ $booking->court->courtType->name }} - {{ $booking->court->floor_type }}</div>
        <div class="d-flex justify-content-between mt-1">
            <span>Jadwal:</span>
            <span>{{ $booking->booking_date->format('d/m/Y') }}</span>
        </div>
        <div class="d-flex justify-content-between">
            <span>Waktu:</span>
            <span>{{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} WIB ({{ $booking->duration_hours }} Jam)</span>
        </div>
    </div>

    <div class="dashed-line"></div>

    <div class="small">
        <div class="d-flex justify-content-between">
            <span>Tarif @ Jam:</span>
            <span>Rp {{ number_format($booking->price_per_hour, 0, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-between">
            <span>Subtotal:</span>
            <span>Rp {{ number_format($booking->subtotal, 0, ',', '.') }}</span>
        </div>
        @if ($booking->discount_amount > 0)
            <div class="d-flex justify-content-between text-danger">
                <span>Diskon:</span>
                <span>- Rp {{ number_format($booking->discount_amount, 0, ',', '.') }}</span>
            </div>
        @endif
        <div class="dashed-line"></div>
        <div class="d-flex justify-content-between fw-bold fs-6">
            <span>TOTAL:</span>
            <span>Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-between">
            <span>Skema:</span>
            <span>{{ strtoupper($booking->payment_type) }}</span>
        </div>
        @if ($booking->payment_type === 'dp')
            <div class="d-flex justify-content-between">
                <span>DP Terbayar:</span>
                <span>Rp {{ number_format($booking->dp_amount, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between">
                <span>Sisa Tagihan:</span>
                <span>Rp {{ number_format($booking->remaining_amount, 0, ',', '.') }}</span>
            </div>
        @endif
        <div class="d-flex justify-content-between mt-1">
            <span>Status Pembayaran:</span>
            <span class="fw-bold text-uppercase">{{ $booking->status }}</span>
        </div>
    </div>

    <div class="dashed-line"></div>

    <div class="text-center small mt-3" style="font-size: 0.72rem;">
        <p class="mb-1">Terima kasih telah berolahraga di SPORTIVA!</p>
        <p class="mb-0 text-muted">Harap datang 15 menit sebelum waktu main dimulai.</p>
        <p class="mb-0 text-muted">Struk ini adalah bukti reservasi yang sah.</p>
    </div>
</div>

</body>
</html>
