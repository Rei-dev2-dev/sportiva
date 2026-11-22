<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Court;
use App\Models\Discount;
use App\Models\DiscountUsage;
use App\Models\Notification;
use App\Models\OperatingHour;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingService
{
    /**
     * Otomatis membatalkan / meng-expire booking yang belum dibayar melewati batas waktu.
     */
    public function autoExpirePendingBookings(): void
    {
        $expiredBookings = Booking::where('status', 'pending')
            ->where('payment_deadline', '<', Carbon::now())
            ->get();

        foreach ($expiredBookings as $booking) {
            $booking->update(['status' => 'expired']);

            // Update status payment pending jika ada
            Payment::where('booking_id', $booking->id)
                ->where('status', 'pending')
                ->update(['status' => 'rejected', 'rejection_reason' => 'Kedaluwarsa karena melebihi batas waktu pembayaran.']);

            Notification::create([
                'user_id' => $booking->user_id,
                'title' => 'Reservasi Kedaluwarsa',
                'message' => "Reservasi {$booking->booking_code} telah kedaluwarsa karena melewati batas waktu pembayaran.",
                'type' => 'warning',
                'link' => route('member.bookings.show', $booking->id),
            ]);
        }
    }

    /**
     * Mendapatkan grid ketersediaan slot jam 07:00 s/d 23:00 untuk tanggal tertentu.
     */
    public function getAvailabilitySlots(Court $court, string $date): array
    {
        $this->autoExpirePendingBookings();

        $carbonDate = Carbon::parse($date);
        $dayOfWeek = $carbonDate->dayOfWeek; // 0=Sunday, 6=Saturday

        $opHour = OperatingHour::where('court_id', $court->id)
            ->where('day_of_week', $dayOfWeek)
            ->first();

        $isClosedDay = $opHour ? $opHour->is_closed : false;
        $openHour = $opHour ? (int) substr($opHour->open_time, 0, 2) : 7;
        $closeHour = $opHour ? (int) substr($opHour->close_time, 0, 2) : 23;

        // Ambil semua booking aktif pada tanggal dan lapangan ini
        $activeBookings = Booking::where('court_id', $court->id)
            ->whereDate('booking_date', $date)
            ->whereIn('status', ['pending', 'dp_paid', 'paid', 'completed'])
            ->get();

        $slots = [];
        $now = Carbon::now();

        for ($h = $openHour; $h < $closeHour; $h++) {
            $slotStart = sprintf('%02d:00:00', $h);
            $slotEnd = sprintf('%02d:00:00', $h + 1);
            $slotLabel = sprintf('%02d:00 - %02d:00', $h, $h + 1);

            $slotDateTime = Carbon::parse("{$date} {$slotStart}");

            if ($isClosedDay || ($carbonDate->isToday() && $slotDateTime->lt($now))) {
                $status = 'closed'; // Abu-abu
                $bookingInfo = null;
            } else {
                // Cek apakah slot bertabrakan dengan booking aktif
                $overlapBooking = $activeBookings->first(function ($b) use ($slotStart, $slotEnd) {
                    return ($slotStart < $b->end_time && $slotEnd > $b->start_time);
                });

                if ($overlapBooking) {
                    if ($overlapBooking->status === 'pending') {
                        $status = 'pending'; // Kuning (Menunggu pembayaran)
                    } else {
                        $status = 'booked'; // Merah (Dipesan: dp_paid, paid, completed)
                    }
                    $bookingInfo = [
                        'booking_code' => $overlapBooking->booking_code,
                        'status' => $overlapBooking->status,
                    ];
                } else {
                    $status = 'available'; // Hijau (Tersedia)
                    $bookingInfo = null;
                }
            }

            $slots[] = [
                'hour' => $h,
                'start_time' => $slotStart,
                'end_time' => $slotEnd,
                'label' => $slotLabel,
                'status' => $status,
                'booking' => $bookingInfo,
            ];
        }

        return $slots;
    }

    /**
     * Hitung rincian harga, diskon, dan DP sebelum submit booking.
     */
    public function calculatePricing(Court $court, string $date, string $startTime, int $durationHours, ?User $user, ?string $promoCode = null): array
    {
        $this->autoExpirePendingBookings();

        $carbonDate = Carbon::parse($date);
        $hourlyRate = $court->getEffectivePriceForDate($date);
        $subtotal = $hourlyRate * $durationHours;

        $appliedDiscount = null;
        $discountAmount = 0.0;
        $discountReason = '';

        // 1. Cek kode promo voucher jika diinput
        if ($promoCode) {
            $promo = Discount::where('code', strtoupper(trim($promoCode)))
                ->where('is_active', true)
                ->first();

            if ($promo && $promo->isValidNow() && $subtotal >= (float) $promo->min_order_amount) {
                $appliedDiscount = $promo;
                $discountAmount = $promo->calculateDiscount($subtotal);
                $discountReason = "Voucher Promo: {$promo->name}";
            }
        }

        // 2. Jika tidak ada voucher promo yang berlaku, cek diskon Member Tetap
        if (!$appliedDiscount && $user && $user->is_member_tetap) {
            $memberDisc = Discount::where('applies_to', 'member_tetap')
                ->where('is_active', true)
                ->first();

            if ($memberDisc && $memberDisc->isValidNow() && $subtotal >= (float) $memberDisc->min_order_amount) {
                $appliedDiscount = $memberDisc;
                $discountAmount = $memberDisc->calculateDiscount($subtotal);
                $discountReason = "Diskon Khusus Member Tetap (15%)";
            }
        }

        // 3. Jika belum ada diskon, cek Diskon Off-Peak (Jam Sepi: Senin-Jumat 07:00-15:00)
        if (!$appliedDiscount && !$carbonDate->isWeekend()) {
            $startHour = (int) substr($startTime, 0, 2);
            $offPeakDisc = Discount::where('applies_to', 'off_peak')
                ->where('is_active', true)
                ->first();

            if ($offPeakDisc && $offPeakDisc->isValidNow()) {
                $opStart = (int) substr($offPeakDisc->off_peak_start ?? '07:00:00', 0, 2);
                $opEnd = (int) substr($offPeakDisc->off_peak_end ?? '15:00:00', 0, 2);

                if ($startHour >= $opStart && ($startHour + $durationHours) <= $opEnd) {
                    if ($subtotal >= (float) $offPeakDisc->min_order_amount) {
                        $appliedDiscount = $offPeakDisc;
                        $discountAmount = $offPeakDisc->calculateDiscount($subtotal);
                        $discountReason = "Diskon Jam Sepi Off-Peak ({$offPeakDisc->value}%)";
                    }
                }
            }
        }

        $totalAmount = max(0, $subtotal - $discountAmount);
        $dpPercentage = 50; // DP 50%
        $dpAmount = round(($totalAmount * $dpPercentage) / 100, 2);
        $remainingAmount = $totalAmount - $dpAmount;

        return [
            'hourly_rate' => $hourlyRate,
            'is_weekend' => $carbonDate->isWeekend(),
            'duration_hours' => $durationHours,
            'subtotal' => $subtotal,
            'discount' => $appliedDiscount,
            'discount_amount' => $discountAmount,
            'discount_reason' => $discountReason,
            'total_amount' => $totalAmount,
            'dp_amount' => $dpAmount,
            'remaining_amount' => $remainingAmount,
        ];
    }

    /**
     * Memproses pembuatan reservasi dengan validasi ketat, Database Transaction & Overlapping Lock.
     */
    public function createBooking(User $user, array $data): Booking
    {
        return DB::transaction(function () use ($user, $data) {
            $this->autoExpirePendingBookings();

            $court = Court::lockForUpdate()->findOrFail($data['court_id']);

            if (!$court->is_active) {
                throw new \Exception('Lapangan ini sedang tidak aktif untuk disewa.');
            }

            $date = $data['booking_date'];
            $startTime = $data['start_time'];
            $duration = (int) $data['duration_hours'];
            $startHour = (int) substr($startTime, 0, 2);
            $endHour = $startHour + $duration;
            $endTime = sprintf('%02d:00:00', $endHour);

            // Validasi jam operasional
            $carbonDate = Carbon::parse($date);
            if ($carbonDate->isPast() && !$carbonDate->isToday()) {
                throw new \Exception('Tanggal reservasi tidak boleh di masa lampau.');
            }

            if ($carbonDate->isToday()) {
                $nowHour = Carbon::now()->hour;
                if ($startHour <= $nowHour) {
                    throw new \Exception('Jam mulai reservasi untuk hari ini harus lebih besar dari jam saat ini.');
                }
            }

            if ($endHour > 23) {
                throw new \Exception('Jam reservasi melebihi batas jam operasional arena (pukul 23:00).');
            }

            // CRITICAL: MENCEGAH DOUBLE BOOKING
            // Cek apakah ada booking yang bertabrakan (overlapping) pada tanggal dan lapangan yang sama
            // Bentrok terjadi jika: existing.start_time < new.end_time AND existing.end_time > new.start_time
            $hasConflict = Booking::where('court_id', $court->id)
                ->whereDate('booking_date', $date)
                ->whereIn('status', ['pending', 'dp_paid', 'paid', 'completed'])
                ->where(function ($query) use ($startTime, $endTime) {
                    $query->where('start_time', '<', $endTime)
                          ->where('end_time', '>', $startTime);
                })
                ->lockForUpdate()
                ->exists();

            if ($hasConflict) {
                throw new \Exception('Mohon maaf, slot lapangan pada tanggal dan jam tersebut sudah dipesan atau sedang dalam proses pembayaran oleh penyewa lain. Silakan pilih slot jam lain.');
            }

            // Hitung harga dan diskon
            $promoCode = $data['promo_code'] ?? null;
            $pricing = $this->calculatePricing($court, $date, $startTime, $duration, $user, $promoCode);

            $paymentType = $data['payment_type'] ?? 'full'; // 'full' atau 'dp'
            $dpAmount = ($paymentType === 'dp') ? $pricing['dp_amount'] : 0;
            $remainingAmount = ($paymentType === 'dp') ? $pricing['remaining_amount'] : 0;

            // Generate Booking Code: SPT-YYYYMMDD-XXXX
            $todayPrefix = 'SPT-' . Carbon::now()->format('Ymd') . '-';
            $lastBookingToday = Booking::where('booking_code', 'like', "{$todayPrefix}%")->count();
            $bookingCode = $todayPrefix . str_pad($lastBookingToday + 1, 4, '0', STR_PAD_LEFT);

            // Batas waktu pembayaran: 60 menit dari saat booking dibuat
            $paymentDeadline = Carbon::now()->addMinutes(60);

            $booking = Booking::create([
                'booking_code' => $bookingCode,
                'user_id' => $user->id,
                'court_id' => $court->id,
                'booking_date' => $date,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'duration_hours' => $duration,
                'price_per_hour' => $pricing['hourly_rate'],
                'subtotal' => $pricing['subtotal'],
                'discount_id' => $pricing['discount']?->id,
                'discount_amount' => $pricing['discount_amount'],
                'total_amount' => $pricing['total_amount'],
                'payment_type' => $paymentType,
                'dp_amount' => $dpAmount,
                'remaining_amount' => $remainingAmount,
                'status' => 'pending',
                'payment_deadline' => $paymentDeadline,
                'notes' => $data['notes'] ?? null,
            ]);

            // Jika ada diskon yang terpakai, catat riwayatnya
            if ($pricing['discount']) {
                DiscountUsage::create([
                    'discount_id' => $pricing['discount']->id,
                    'user_id' => $user->id,
                    'booking_id' => $booking->id,
                    'discount_amount' => $pricing['discount_amount'],
                    'used_at' => Carbon::now(),
                ]);

                $pricing['discount']->increment('current_uses');
            }

            // Buat draft Payment record
            $payAmount = ($paymentType === 'dp') ? $dpAmount : $pricing['total_amount'];
            Payment::create([
                'payment_code' => 'PAY-' . Carbon::now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                'booking_id' => $booking->id,
                'user_id' => $user->id,
                'amount' => $payAmount,
                'payment_phase' => $paymentType,
                'payment_method' => $data['payment_method'] ?? 'qris',
                'status' => 'pending',
                'notes' => "Tagihan {$paymentType} untuk reservasi {$booking->booking_code}",
            ]);

            // Buat Notifikasi
            Notification::create([
                'user_id' => $user->id,
                'title' => 'Reservasi Dibuat: ' . $booking->booking_code,
                'message' => "Reservasi lapangan {$court->name} berhasil dibuat. Silakan selesaikan pembayaran sebelum " . $paymentDeadline->format('H:i') . ' WIB.',
                'type' => 'info',
                'link' => route('member.bookings.show', $booking->id),
            ]);

            return $booking;
        });
    }
}
