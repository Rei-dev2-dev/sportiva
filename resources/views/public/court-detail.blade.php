@extends('layouts.app')

@section('title', $court->name . ' - Jadwal & Reservasi SPORTIVA')

@section('content')
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('courts.index') }}">Lapangan</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $court->name }}</li>
        </ol>
    </nav>

    @include('partials.flash')

    <div class="row g-4">
        <!-- DETAIL LAPANGAN (Kiri) -->
        <div class="col-lg-4">
            <div class="sp-card border-0 overflow-hidden mb-4 shadow-sm">
                <div class="court-card-img-wrapper" style="height: 220px;">
                    <img src="{{ $court->image_url }}" alt="{{ $court->name }}" class="court-card-img" loading="lazy">
                    <span class="badge bg-danger position-absolute top-0 start-0 m-3 shadow-sm">{{ $court->courtType->name }}</span>
                    <span class="badge bg-dark bg-opacity-75 position-absolute bottom-0 end-0 m-3 font-monospace">{{ $court->code }}</span>
                </div>
                <div class="p-4">
                    <h3 class="fw-bold mb-2">{{ $court->name }}</h3>
                    <p class="small text-muted mb-3"><i class="bi bi-layers-fill text-danger me-2"></i>Permukaan: {{ $court->floor_type }}</p>
                    <p class="small text-secondary mb-4">{{ $court->description }}</p>

                    <div class="p-3 bg-light rounded-3 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small text-muted">Tarif Normal (Senin - Jumat)</span>
                            <span class="fw-bold text-danger">Rp {{ number_format($court->price_per_hour, 0, ',', '.') }} / jam</span>
                        </div>
                        @if ($court->weekend_price_per_hour)
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="small text-muted">Tarif Weekend (Sabtu & Minggu)</span>
                                <span class="fw-bold text-dark">Rp {{ number_format($court->weekend_price_per_hour, 0, ',', '.') }} / jam</span>
                            </div>
                        @endif
                    </div>

                    <h6 class="fw-bold small text-uppercase text-muted mb-2">Fasilitas Termasuk:</h6>
                    <ul class="list-unstyled small text-secondary mb-4">
                        <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i>Pencahayaan LED Glare-Free 500 Lux</li>
                        <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i>Papan Skor Digital</li>
                        <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i>Akses Kamar Mandi & Shower Air Hangat</li>
                        <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i>Free WiFi & Water Station</li>
                    </ul>

                    @if ($availablePromos->count() > 0)
                        <div class="border-top pt-3">
                            <h6 class="fw-bold small text-uppercase text-danger mb-2"><i class="bi bi-tag-fill me-1"></i>Promo Tersedia:</h6>
                            @foreach ($availablePromos as $promo)
                                <div class="small text-muted mb-1 d-flex justify-content-between">
                                    <span>• {{ $promo->name }}</span>
                                    <span class="fw-semibold text-danger">{{ $promo->type === 'percentage' ? number_format($promo->value,0).'%' : 'Rp '.number_format($promo->value,0,',','.') }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- KALENDER KETERSEDIAAN INTERAKTIF & FORM RESERVASI (Kanan) -->
        <div class="col-lg-8">
            <div class="sp-card border-0 p-4 mb-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-3 border-bottom">
                    <div>
                        <h4 class="fw-bold mb-1">Jadwal Ketersediaan Slot</h4>
                        <p class="small text-muted mb-0">Pilih tanggal dan klik slot jam yang masih tersedia (warna hijau).</p>
                    </div>

                    <!-- Date Picker Filter -->
                    <div class="d-flex align-items-center gap-2">
                        <label for="datePicker" class="small fw-semibold text-muted text-nowrap">Tanggal:</label>
                        <input type="date" id="datePicker" class="form-control form-control-sm bg-light" value="{{ $selectedDate }}" min="{{ date('Y-m-d') }}">
                    </div>
                </div>

                <!-- Legenda Status Slot -->
                <div class="d-flex flex-wrap gap-3 p-3 bg-light rounded-3 mb-4 small">
                    <div><span class="slot-legend-box slot-legend-available"></span><span class="fw-semibold">Tersedia</span></div>
                    <div><span class="slot-legend-box slot-legend-pending"></span><span class="fw-semibold">Menunggu Pembayaran</span></div>
                    <div><span class="slot-legend-box slot-legend-booked"></span><span class="fw-semibold">Dipesan</span></div>
                    <div><span class="slot-legend-box slot-legend-closed"></span><span class="fw-semibold">Tidak Beroperasi</span></div>
                </div>

                <!-- Grid Slot Jam (07:00 - 23:00) -->
                <div id="slotsContainer" class="slots-grid mb-4">
                    @foreach ($slots as $slot)
                        <div class="time-slot-card time-slot-{{ $slot['status'] }}" 
                             data-hour="{{ $slot['hour'] }}" 
                             data-time="{{ $slot['start_time'] }}"
                             data-status="{{ $slot['status'] }}"
                             onclick="selectSlot(this)">
                            <span class="time-text">{{ $slot['label'] }}</span>
                            <span class="status-text">
                                @if ($slot['status'] === 'available')
                                    Tersedia
                                @elseif ($slot['status'] === 'pending')
                                    Pending Bayar
                                @elseif ($slot['status'] === 'booked')
                                    Dipesan
                                @else
                                    Tutup / Lewat
                                @endif
                            </span>
                        </div>
                    @endforeach
                </div>

                <!-- PANEL INTERAKTIF BOOKING & KALKULASI HARGA -->
                <div class="card bg-light border-0 p-4 rounded-3 mt-4" id="bookingPanel">
                    <h5 class="fw-bold mb-3"><i class="bi bi-bag-check-fill text-danger me-2"></i>Formulir Reservasi Lapangan</h5>

                    <form action="{{ route('member.bookings.store') }}" method="POST" id="bookingForm">
                        @csrf
                        <input type="hidden" name="court_id" value="{{ $court->id }}">
                        <input type="hidden" name="booking_date" id="formBookingDate" value="{{ $selectedDate }}">
                        <input type="hidden" name="start_time" id="formStartTime" value="">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted">Jam Mulai Dipilih</label>
                                <input type="text" id="selectedTimeDisplay" class="form-control bg-white fw-bold text-danger" placeholder="Klik slot hijau di atas" readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted">Durasi Sewa</label>
                                <select name="duration_hours" id="durationSelect" class="form-select bg-white" onchange="calculatePrice()">
                                    <option value="1">1 Jam</option>
                                    <option value="2" selected>2 Jam</option>
                                    <option value="3">3 Jam</option>
                                    <option value="4">4 Jam</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted">Kode Voucher Promo (Opsional)</label>
                                <div class="input-group">
                                    <input type="text" name="promo_code" id="promoCodeInput" class="form-control bg-white text-uppercase" placeholder="Contoh: MINISOSPORT">
                                    <button class="btn btn-dark" type="button" onclick="calculatePrice()">Terapkan</button>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted">Metode Pembayaran</label>
                                <select name="payment_method" class="form-select bg-white">
                                    <option value="qris">QRIS (BCA, Mandiri, GoPay, OVO, Dana)</option>
                                    <option value="transfer_bca">Transfer Bank BCA</option>
                                    <option value="transfer_mandiri">Transfer Bank Mandiri</option>
                                    <option value="cash">Bayar Tunai di Kasir</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-semibold text-muted">Pilihan Skema Pembayaran</label>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <div class="form-check p-3 bg-white rounded border">
                                            <input class="form-check-input" type="radio" name="payment_type" id="payFull" value="full" checked onchange="togglePaymentType()">
                                            <label class="form-check-label fw-bold small text-dark d-block" for="payFull">
                                                Bayar Lunas (100%)
                                                <span class="d-block text-muted fw-normal" style="font-size: 0.72rem;">Selesaikan seluruh tagihan sekarang</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-check p-3 bg-white rounded border">
                                            <input class="form-check-input" type="radio" name="payment_type" id="payDp" value="dp" onchange="togglePaymentType()">
                                            <label class="form-check-label fw-bold small text-dark d-block" for="payDp">
                                                Uang Muka (DP 50%)
                                                <span class="d-block text-muted fw-normal" style="font-size: 0.72rem;">Sisa 50% dilunasi saat check-in</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-semibold text-muted">Catatan Pemesanan (Opsional)</label>
                                <textarea name="notes" class="form-control bg-white" rows="2" placeholder="Contoh: Nama tim, butuh rompi, dsb."></textarea>
                            </div>
                        </div>

                        <!-- RINGKASAN BIAYA & DISKON -->
                        <div class="p-3 bg-white rounded-3 border mt-4">
                            <h6 class="fw-bold small text-uppercase text-muted mb-3">Ringkasan Biaya</h6>
                            <div class="d-flex justify-content-between small text-muted mb-2">
                                <span>Tarif per Jam:</span>
                                <span class="fw-semibold text-dark" id="displayHourlyRate">Rp {{ number_format($court->getEffectivePriceForDate($selectedDate), 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between small text-muted mb-2">
                                <span>Subtotal:</span>
                                <span class="fw-semibold text-dark" id="displaySubtotal">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between small text-danger mb-2" id="discountRow" style="display: none !important;">
                                <span id="displayDiscountLabel">Potongan Diskon:</span>
                                <span class="fw-bold" id="displayDiscountAmount">- Rp 0</span>
                            </div>
                            <hr class="my-2">
                            <div class="d-flex justify-content-between align-items-baseline mb-2">
                                <span class="fw-bold text-dark">Total Biaya:</span>
                                <span class="fs-5 fw-bold text-danger" id="displayTotalAmount">Rp 0</span>
                            </div>
                            <div id="dpNoticeBox" style="display: none;" class="p-2 bg-warning-subtle text-warning-emphasis rounded small mb-2">
                                <strong>Wajib Dibayar Sekarang (DP 50%): </strong><span class="fw-bold" id="displayDpAmount">Rp 0</span><br>
                                <span class="text-muted">Sisa tagihan: <span id="displayRemainingAmount">Rp 0</span> (dibayar di kasir).</span>
                            </div>
                        </div>

                        <div class="mt-4">
                            @auth
                                <button type="submit" class="btn btn-sportiva btn-lg w-100 py-3" id="submitBookingBtn" disabled>
                                    <i class="bi bi-lock-fill me-2"></i>Konfirmasi & Lanjutkan Reservasi
                                </button>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-sportiva btn-lg w-100 py-3">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Masuk Akun untuk Memesan
                                </a>
                            @endauth
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let selectedSlotElement = null;
    let courtId = {{ $court->id }};

    document.getElementById('datePicker').addEventListener('change', function () {
        const newDate = this.value;
        document.getElementById('formBookingDate').value = newDate;
        loadSlotsForDate(newDate);
    });

    function loadSlotsForDate(date) {
        fetch('{{ route('courts.check-availability') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ court_id: courtId, date: date })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                renderSlots(data.slots);
                document.getElementById('displayHourlyRate').textContent = 'Rp ' + Number(data.court.price_per_hour).toLocaleString('id-ID');
                // Reset form
                selectedSlotElement = null;
                document.getElementById('formStartTime').value = '';
                document.getElementById('selectedTimeDisplay').value = '';
                document.getElementById('submitBookingBtn').disabled = true;
                calculatePrice();
            }
        });
    }

    function renderSlots(slots) {
        const container = document.getElementById('slotsContainer');
        container.innerHTML = '';
        slots.forEach(slot => {
            const card = document.createElement('div');
            card.className = `time-slot-card time-slot-${slot.status}`;
            card.dataset.hour = slot.hour;
            card.dataset.time = slot.start_time;
            card.dataset.status = slot.status;
            card.onclick = function() { selectSlot(this); };

            let statusLabel = 'Tersedia';
            if (slot.status === 'pending') statusLabel = 'Pending Bayar';
            else if (slot.status === 'booked') statusLabel = 'Dipesan';
            else if (slot.status === 'closed') statusLabel = 'Tutup / Lewat';

            card.innerHTML = `<span class="time-text">${slot.label}</span><span class="status-text">${statusLabel}</span>`;
            container.appendChild(card);
        });
    }

    function selectSlot(element) {
        const status = element.dataset.status;
        if (status !== 'available') {
            return;
        }

        if (selectedSlotElement) {
            selectedSlotElement.classList.remove('selected');
        }

        element.classList.add('selected');
        selectedSlotElement = element;

        const time = element.dataset.time;
        document.getElementById('formStartTime').value = time;
        document.getElementById('selectedTimeDisplay').value = time.substring(0, 5) + ' WIB';
        document.getElementById('submitBookingBtn').disabled = false;

        calculatePrice();
    }

    function calculatePrice() {
        const date = document.getElementById('formBookingDate').value;
        const startTime = document.getElementById('formStartTime').value;
        const duration = document.getElementById('durationSelect').value;
        const promoCode = document.getElementById('promoCodeInput').value;

        if (!startTime) {
            return;
        }

        fetch('{{ route('courts.check-availability') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                court_id: courtId,
                date: date,
                start_time: startTime,
                duration: duration,
                promo_code: promoCode
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.pricing) {
                const p = data.pricing;
                document.getElementById('displayHourlyRate').textContent = 'Rp ' + Number(p.hourly_rate).toLocaleString('id-ID');
                document.getElementById('displaySubtotal').textContent = 'Rp ' + Number(p.subtotal).toLocaleString('id-ID');
                document.getElementById('displayTotalAmount').textContent = 'Rp ' + Number(p.total_amount).toLocaleString('id-ID');
                document.getElementById('displayDpAmount').textContent = 'Rp ' + Number(p.dp_amount).toLocaleString('id-ID');
                document.getElementById('displayRemainingAmount').textContent = 'Rp ' + Number(p.remaining_amount).toLocaleString('id-ID');

                const discRow = document.getElementById('discountRow');
                if (p.discount_amount > 0) {
                    discRow.style.display = 'flex';
                    document.getElementById('displayDiscountLabel').textContent = p.discount_reason || 'Potongan Diskon:';
                    document.getElementById('displayDiscountAmount').textContent = '- Rp ' + Number(p.discount_amount).toLocaleString('id-ID');
                } else {
                    discRow.style.display = 'none';
                }
            }
        });
    }

    function togglePaymentType() {
        const isDp = document.getElementById('payDp').checked;
        document.getElementById('dpNoticeBox').style.display = isDp ? 'block' : 'none';
    }
</script>
@endpush
