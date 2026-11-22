@extends('layouts.dashboard')

@section('title', 'Laporan Okupansi & Pendapatan')
@section('page_title', 'Laporan Okupansi Lapangan & Finansial')

@section('content')
<div class="sp-card border-0 p-4 mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-3 border-bottom">
        <div>
            <h5 class="fw-bold mb-1">Laporan Okupansi & Pendapatan SPORTIVA</h5>
            <p class="small text-muted mb-0">Analisis tingkat okupansi mingguan/bulanan, tren pendapatan, dan utilisasi lapangan.</p>
        </div>
        <button onclick="window.print()" class="btn btn-outline-dark btn-sm">
            <i class="bi bi-printer me-1"></i>Cetak Laporan
        </button>
    </div>

    <!-- FILTER PERIODE & CABANG OLAHRAGA -->
    <form action="{{ route('admin.reports.index') }}" method="GET" class="row g-2 mb-4 p-3 bg-light rounded-3">
        <div class="col-md-3">
            <label class="form-label small fw-semibold text-muted mb-1">Mulai Tanggal</label>
            <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate }}">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold text-muted mb-1">Sampai Tanggal</label>
            <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate }}">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold text-muted mb-1">Kategori Olahraga</label>
            <select name="court_type_id" class="form-select form-select-sm">
                <option value="">Semua Cabang</option>
                @foreach ($courtTypes as $t)
                    <option value="{{ $t->id }}" {{ $courtTypeId == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold text-muted mb-1">Spesifik Lapangan</label>
            <select name="court_id" class="form-select form-select-sm">
                <option value="">Semua Lapangan</option>
                @foreach ($courts as $c)
                    <option value="{{ $c->id }}" {{ $courtId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-sportiva btn-sm w-100"><i class="bi bi-funnel me-1"></i>Terapkan Filter</button>
        </div>
    </form>

    <!-- METRIK KPI LAPORAN -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="p-3 bg-light rounded-3 border">
                <span class="text-muted small fw-semibold">TOTAL PENDAPATAN</span>
                <h4 class="fw-bold text-success mb-0 mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="p-3 bg-light rounded-3 border">
                <span class="text-muted small fw-semibold">TOTAL RESERVASI</span>
                <h4 class="fw-bold text-dark mb-0 mt-1">{{ $totalReservations }} Booking</h4>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="p-3 bg-light rounded-3 border">
                <span class="text-muted small fw-semibold">TOTAL DURASI SEWA</span>
                <h4 class="fw-bold text-danger mb-0 mt-1">{{ $totalHoursBooked }} Jam Main</h4>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="p-3 bg-light rounded-3 border">
                <span class="text-muted small fw-semibold">LAPANGAN TERPOPULER</span>
                <h6 class="fw-bold text-dark mb-0 mt-1">{{ $mostPopularCourt ? $mostPopularCourt->name : '-' }}</h6>
            </div>
        </div>
    </div>

    <!-- GRAFIK TREN RESERVASI & PENDAPATAN -->
    <div class="row g-4 mb-4">
        <div class="col-lg-12">
            <div class="p-3 bg-white rounded-3 border">
                <h6 class="fw-bold mb-3">Tren Okupansi & Pendapatan Harian</h6>
                <div style="height: 320px;">
                    <canvas id="reportChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- TABEL TINGKAT OKUPANSI PER LAPANGAN -->
    <h6 class="fw-bold mb-3">Tingkat Okupansi per Lapangan (Periode: {{ Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ Carbon\Carbon::parse($endDate)->format('d/m/Y') }})</h6>
    <div class="table-responsive mb-4">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama Lapangan</th>
                    <th>Kategori</th>
                    <th>Jam Terpakai</th>
                    <th>Persentase Okupansi</th>
                    <th>Visualisasi Bar Okupansi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($courtOccupancy as $co)
                    <tr>
                        <td class="font-monospace fw-bold">{{ $co['code'] }}</td>
                        <td><strong>{{ $co['name'] }}</strong></td>
                        <td><span class="badge bg-danger-subtle text-danger">{{ $co['type'] }}</span></td>
                        <td>{{ $co['booked_hours'] }} Jam</td>
                        <td class="fw-bold text-danger">{{ $co['percentage'] }}%</td>
                        <td style="width: 35%;">
                            <div class="progress" style="height: 12px;">
                                <div class="progress-bar bg-danger" role="progressbar" style="width: {{ $co['percentage'] }}%"></div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- RINCIAN TRANSAKSI DALAM PERIODE INI -->
    <h6 class="fw-bold mb-3 border-top pt-3">Daftar Transaksi Sah pada Periode Ini ({{ $filteredBookings->count() }} Data)</h6>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Kode Booking</th>
                    <th>Tanggal</th>
                    <th>Penyewa</th>
                    <th>Lapangan</th>
                    <th>Jam</th>
                    <th>Durasi</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($filteredBookings as $fb)
                    <tr>
                        <td class="font-monospace fw-bold">{{ $fb->booking_code }}</td>
                        <td>{{ $fb->booking_date->format('d/m/Y') }}</td>
                        <td>{{ $fb->user->name }}</td>
                        <td>{{ $fb->court->name }}</td>
                        <td>{{ substr($fb->start_time, 0, 5) }} - {{ substr($fb->end_time, 0, 5) }}</td>
                        <td>{{ $fb->duration_hours }} Jam</td>
                        <td class="fw-bold text-danger">Rp {{ number_format($fb->total_amount, 0, ',', '.') }}</td>
                        <td>{!! $fb->status_badge !!}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-3 text-muted">Tidak ada transaksi pada filter tanggal ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const ctxReport = document.getElementById('reportChart').getContext('2d');
    new Chart(ctxReport, {
        type: 'bar',
        data: {
            labels: {!! json_encode($labels) !!},
            datasets: [
                {
                    label: 'Jumlah Booking (Unit)',
                    data: {!! json_encode($bookingsPerDay) !!},
                    backgroundColor: 'rgba(225, 29, 72, 0.75)',
                    borderColor: '#E11D48',
                    borderWidth: 1,
                    yAxisID: 'y'
                },
                {
                    label: 'Pendapatan (Rp)',
                    data: {!! json_encode($revenuePerDay) !!},
                    type: 'line',
                    borderColor: '#0F172A',
                    backgroundColor: 'rgba(15, 23, 42, 0.05)',
                    borderWidth: 2,
                    tension: 0.3,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: { display: true, text: 'Jumlah Booking' },
                    beginAtZero: true,
                    ticks: { precision: 0 }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: { display: true, text: 'Pendapatan (Rp)' },
                    grid: { drawOnChartArea: false },
                    ticks: {
                        callback: function(val) {
                            return 'Rp ' + Number(val).toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
</script>
@endpush
