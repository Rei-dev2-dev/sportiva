@extends('layouts.dashboard')

@section('title', 'Pesan Lapangan Baru')
@section('page_title', 'Form Pemesanan Lapangan')

@section('content')
<div class="row g-4">
    <div class="col-lg-12">
        <div class="sp-card border-0 p-4">
            <h5 class="fw-bold mb-3">Pilih Lapangan & Tanggal Main</h5>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold text-muted">Pilih Lapangan Olahraga</label>
                    <select id="courtSelector" class="form-select bg-light" onchange="onCourtOrDateChange()">
                        @foreach ($courts as $c)
                            <option value="{{ $c->id }}" 
                                    data-image="{{ $c->image_url }}"
                                    data-type="{{ $c->courtType->name }}"
                                    data-code="{{ $c->code }}"
                                    data-name="{{ $c->name }}"
                                    data-floor="{{ $c->floor_type }}"
                                    data-price="{{ $c->price_per_hour }}"
                                    data-weekend="{{ $c->weekend_price_per_hour ?? 0 }}"
                                    {{ $selectedCourt && $selectedCourt->id === $c->id ? 'selected' : '' }}>
                                [{{ $c->courtType->name }}] {{ $c->name }} ({{ $c->code }}) - Rp {{ number_format($c->price_per_hour, 0, ',', '.') }}/jam
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold text-muted">Pilih Tanggal</label>
                    <input type="date" id="datePicker" class="form-control bg-light" value="{{ $selectedDate }}" min="{{ date('Y-m-d') }}" onchange="onCourtOrDateChange()">
                </div>
            </div>

            @if ($selectedCourt)
                <div id="courtPreviewCard" class="p-3 bg-light rounded-3 border mb-4 d-flex flex-wrap align-items-center gap-3">
                    <img id="courtPreviewImg" src="{{ $selectedCourt->image_url }}" alt="{{ $selectedCourt->name }}" class="rounded-3 shadow-sm" style="width: 84px; height: 56px; object-fit: cover;">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                            <span id="courtPreviewType" class="badge bg-danger">{{ $selectedCourt->courtType->name }}</span>
                            <span id="courtPreviewCode" class="badge bg-dark font-monospace">{{ $selectedCourt->code }}</span>
                            <span id="courtPreviewName" class="fw-bold text-dark">{{ $selectedCourt->name }}</span>
                        </div>
                        <div class="small text-muted">
                            <i class="bi bi-layers me-1 text-danger"></i>Lantai: <span id="courtPreviewFloor">{{ $selectedCourt->floor_type }}</span> &bull;
                            <span id="courtPreviewPrice" class="text-danger fw-semibold">Rp {{ number_format($selectedCourt->price_per_hour, 0, ',', '.') }}/jam</span> (Weekday)
                            <span id="courtPreviewWeekendWrap" style="{{ $selectedCourt->weekend_price_per_hour ? '' : 'display:none;' }}">
                                &bull; <span id="courtPreviewWeekendPrice" class="text-dark fw-semibold">Rp {{ number_format($selectedCourt->weekend_price_per_hour, 0, ',', '.') }}/jam</span> (Weekend)
                            </span>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Legenda Slot -->
            <div class="d-flex flex-wrap gap-3 p-3 bg-light rounded-3 mb-4 small">
                <div><span class="slot-legend-box slot-legend-available"></span><span class="fw-semibold">Tersedia</span></div>
                <div><span class="slot-legend-box slot-legend-pending"></span><span class="fw-semibold">Menunggu Pembayaran</span></div>
                <div><span class="slot-legend-box slot-legend-booked"></span><span class="fw-semibold">Dipesan</span></div>
                <div><span class="slot-legend-box slot-legend-closed"></span><span class="fw-semibold">Tutup / Lewat Jam</span></div>
            </div>

            <!-- Grid Slot Waktu -->
            <h6 class="fw-bold small text-uppercase text-muted mb-2">Pilih Slot Jam Mulai:</h6>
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
                                Pending
                            @elseif ($slot['status'] === 'booked')
                                Dipesan
                            @else
                                Tutup
                            @endif
                        </span>
                    </div>
                @endforeach
            </div>

            <!-- Formulir Pemesanan -->
            <form action="{{ route('member.bookings.store') }}" method="POST" id="bookingForm" class="p-4 bg-light rounded-3 border">
                @csrf
                <input type="hidden" name="court_id" id="formCourtId" value="{{ $selectedCourt?->id }}">
                <input type="hidden" name="booking_date" id="formBookingDate" value="{{ $selectedDate }}">
                <input type="hidden" name="start_time" id="formStartTime" value="">

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Jam Mulai Dipilih</label>
                        <input type="text" id="selectedTimeDisplay" class="form-control bg-white fw-bold text-danger" placeholder="Klik slot hijau di atas" readonly>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Durasi Sewa</label>
                        <select name="duration_hours" id="durationSelect" class="form-select bg-white" onchange="calculatePrice()">
                            <option value="1">1 Jam</option>
                            <option value="2" selected>2 Jam</option>
                            <option value="3">3 Jam</option>
                            <option value="4">4 Jam</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Kode Voucher Promo</label>
                        <div class="input-group">
                            <input type="text" name="promo_code" id="promoCodeInput" class="form-control bg-white text-uppercase" placeholder="Contoh: MINISOSPORT">
                            <button class="btn btn-dark" type="button" onclick="calculatePrice()">Terapkan</button>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Metode Pembayaran</label>
                        <select name="payment_method" class="form-select bg-white">
                            <option value="qris">QRIS (BCA, Mandiri, GoPay, OVO, ShopeePay)</option>
                            <option value="transfer_bca">Transfer Bank BCA (Virtual / Rekening)</option>
                            <option value="transfer_mandiri">Transfer Bank Mandiri</option>
                            <option value="cash">Bayar Tunai di Kasir Lapangan</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Pilihan Skema Pembayaran</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="form-check p-2 bg-white rounded border">
                                    <input class="form-check-input" type="radio" name="payment_type" id="payFull" value="full" checked onchange="togglePaymentType()">
                                    <label class="form-check-label fw-bold small text-dark d-block" for="payFull">
                                        Lunas (100%)
                                    </label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-check p-2 bg-white rounded border">
                                    <input class="form-check-input" type="radio" name="payment_type" id="payDp" value="dp" onchange="togglePaymentType()">
                                    <label class="form-check-label fw-bold small text-dark d-block" for="payDp">
                                        DP (50%)
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold text-muted">Catatan Tambahan (Opsional)</label>
                        <textarea name="notes" class="form-control bg-white" rows="2" placeholder="Nama tim, nomor kontak cadangan, dll."></textarea>
                    </div>
                </div>

                <!-- Rincian Biaya -->
                <div class="p-3 bg-white rounded-3 border mt-4">
                    <h6 class="fw-bold small text-uppercase text-muted mb-3">Ringkasan Pembayaran</h6>
                    <div class="d-flex justify-content-between small text-muted mb-2">
                        <span>Tarif Lapangan:</span>
                        <span class="fw-semibold text-dark" id="displayHourlyRate">Rp {{ number_format($selectedCourt?->getEffectivePriceForDate($selectedDate) ?? 0, 0, ',', '.') }} / jam</span>
                    </div>
                    <div class="d-flex justify-content-between small text-muted mb-2">
                        <span>Subtotal Sewa:</span>
                        <span class="fw-semibold text-dark" id="displaySubtotal">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between small text-danger mb-2" id="discountRow" style="display: none !important;">
                        <span id="displayDiscountLabel">Diskon:</span>
                        <span class="fw-bold" id="displayDiscountAmount">- Rp 0</span>
                    </div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between align-items-baseline mb-2">
                        <span class="fw-bold text-dark fs-6">Total Biaya:</span>
                        <span class="fs-5 fw-bold text-danger" id="displayTotalAmount">Rp 0</span>
                    </div>
                    <div id="dpNoticeBox" style="display: none;" class="p-2 bg-warning-subtle text-warning-emphasis rounded small mb-2">
                        <strong>Wajib Dibayar Sekarang (DP 50%): </strong><span class="fw-bold" id="displayDpAmount">Rp 0</span><br>
                        <span class="text-muted">Sisa tagihan: <span id="displayRemainingAmount">Rp 0</span> dilunasi di kasir saat main.</span>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-sportiva btn-lg w-100 py-3" id="submitBookingBtn" disabled>
                        <i class="bi bi-shield-lock-fill me-2"></i>Konfirmasi Reservasi & Dapatkan Kode Booking
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let selectedSlotElement = null;

    function onCourtOrDateChange() {
        const courtSelect = document.getElementById('courtSelector');
        const courtId = courtSelect.value;
        const date = document.getElementById('datePicker').value;
        document.getElementById('formCourtId').value = courtId;
        document.getElementById('formBookingDate').value = date;

        // Update preview card secara instan dari dataset option terpilih
        const selectedOpt = courtSelect.selectedOptions[0];
        if (selectedOpt && selectedOpt.dataset) {
            const img = document.getElementById('courtPreviewImg');
            if (img && selectedOpt.dataset.image) {
                img.src = selectedOpt.dataset.image;
            }
            if (img && selectedOpt.dataset.name) {
                img.alt = selectedOpt.dataset.name;
            }
            const nameEl = document.getElementById('courtPreviewName');
            if (nameEl && selectedOpt.dataset.name) {
                nameEl.textContent = selectedOpt.dataset.name;
            }
            const codeEl = document.getElementById('courtPreviewCode');
            if (codeEl && selectedOpt.dataset.code) {
                codeEl.textContent = selectedOpt.dataset.code;
            }
            const typeEl = document.getElementById('courtPreviewType');
            if (typeEl && selectedOpt.dataset.type) {
                typeEl.textContent = selectedOpt.dataset.type;
            }
            const floorEl = document.getElementById('courtPreviewFloor');
            if (floorEl && selectedOpt.dataset.floor) {
                floorEl.textContent = selectedOpt.dataset.floor;
            }
            const priceEl = document.getElementById('courtPreviewPrice');
            if (priceEl && selectedOpt.dataset.price) {
                priceEl.textContent = 'Rp ' + Number(selectedOpt.dataset.price).toLocaleString('id-ID') + '/jam';
            }
            const weekendWrap = document.getElementById('courtPreviewWeekendWrap');
            const weekendPriceEl = document.getElementById('courtPreviewWeekendPrice');
            const weekendVal = Number(selectedOpt.dataset.weekend || 0);
            if (weekendWrap && weekendPriceEl) {
                if (weekendVal > 0) {
                    weekendWrap.style.display = 'inline';
                    weekendPriceEl.textContent = 'Rp ' + weekendVal.toLocaleString('id-ID') + '/jam';
                } else {
                    weekendWrap.style.display = 'none';
                }
            }
        }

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
                document.getElementById('displayHourlyRate').textContent = 'Rp ' + Number(data.court.price_per_hour).toLocaleString('id-ID') + ' / jam';
                
                // Pastikan gambar & info terupdate sinkron dari server
                if (data.court) {
                    const c = data.court;
                    const img = document.getElementById('courtPreviewImg');
                    if (img && c.image_url) img.src = c.image_url;
                    if (img && c.name) img.alt = c.name;
                    const nameEl = document.getElementById('courtPreviewName');
                    if (nameEl && c.name) nameEl.textContent = c.name;
                    const codeEl = document.getElementById('courtPreviewCode');
                    if (codeEl && c.code) codeEl.textContent = c.code;
                    const typeEl = document.getElementById('courtPreviewType');
                    if (typeEl && c.type_name) typeEl.textContent = c.type_name;
                    const floorEl = document.getElementById('courtPreviewFloor');
                    if (floorEl && c.floor_type) floorEl.textContent = c.floor_type;
                }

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
            if (slot.status === 'pending') statusLabel = 'Pending';
            else if (slot.status === 'booked') statusLabel = 'Dipesan';
            else if (slot.status === 'closed') statusLabel = 'Tutup';

            card.innerHTML = `<span class="time-text">${slot.label}</span><span class="status-text">${statusLabel}</span>`;
            container.appendChild(card);
        });
    }

    function selectSlot(element) {
        if (element.dataset.status !== 'available') return;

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
        const courtId = document.getElementById('formCourtId').value;
        const date = document.getElementById('formBookingDate').value;
        const startTime = document.getElementById('formStartTime').value;
        const duration = document.getElementById('durationSelect').value;
        const promoCode = document.getElementById('promoCodeInput').value;

        if (!startTime) return;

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
                document.getElementById('displayHourlyRate').textContent = 'Rp ' + Number(p.hourly_rate).toLocaleString('id-ID') + ' / jam';
                document.getElementById('displaySubtotal').textContent = 'Rp ' + Number(p.subtotal).toLocaleString('id-ID');
                document.getElementById('displayTotalAmount').textContent = 'Rp ' + Number(p.total_amount).toLocaleString('id-ID');
                document.getElementById('displayDpAmount').textContent = 'Rp ' + Number(p.dp_amount).toLocaleString('id-ID');
                document.getElementById('displayRemainingAmount').textContent = 'Rp ' + Number(p.remaining_amount).toLocaleString('id-ID');

                const discRow = document.getElementById('discountRow');
                if (p.discount_amount > 0) {
                    discRow.style.display = 'flex';
                    document.getElementById('displayDiscountLabel').textContent = p.discount_reason || 'Diskon:';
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
