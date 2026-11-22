<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookingCreateRequest;
use App\Http\Requests\PaymentProofUploadRequest;
use App\Models\Booking;
use App\Models\Court;
use App\Models\Discount;
use App\Models\Payment;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function __construct(protected BookingService $bookingService)
    {
    }

    public function index(Request $request)
    {
        $this->bookingService->autoExpirePendingBookings();

        $status = $request->get('status');
        $query = Booking::where('user_id', auth()->id())
            ->with(['court.courtType', 'payments']);

        if ($status) {
            $query->where('status', $status);
        }

        $bookings = $query->latest()->paginate(10);

        return view('member.bookings.index', compact('bookings', 'status'));
    }

    public function create(Request $request)
    {
        $courts = Court::where('is_active', true)->with('courtType')->get();
        $selectedCourtId = $request->get('court_id', $courts->first()?->id);
        $selectedDate = $request->get('date', Carbon::today()->toDateString());

        $selectedCourt = $courts->firstWhere('id', $selectedCourtId) ?? $courts->first();
        $slots = $selectedCourt ? $this->bookingService->getAvailabilitySlots($selectedCourt, $selectedDate) : [];

        $promos = Discount::where('is_active', true)->get();

        return view('member.bookings.create', compact('courts', 'selectedCourt', 'selectedDate', 'slots', 'promos'));
    }

    public function store(BookingCreateRequest $request)
    {
        try {
            $booking = $this->bookingService->createBooking(auth()->user(), $request->validated());

            return redirect()->route('member.bookings.show', $booking->id)
                ->with('success', 'Reservasi berhasil dibuat! Silakan lakukan pembayaran sebelum batas waktu berakhir.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(Booking $booking)
    {
        $this->bookingService->autoExpirePendingBookings();

        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        $booking->load(['court.courtType', 'payments.verifier', 'discount']);

        return view('member.bookings.show', compact('booking'));
    }

    public function uploadPaymentProof(PaymentProofUploadRequest $request, Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        if ($booking->isExpired() || $booking->isCancelled()) {
            return back()->with('error', 'Reservasi ini telah dibatalkan atau kedaluwarsa.');
        }

        $file = $request->file('proof_image');
        $fileName = 'proof_' . $booking->id . '_' . time() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('payments/proofs', $fileName, 'public');

        // Cari atau buat payment entry
        $payment = Payment::where('booking_id', $booking->id)
            ->where('status', 'pending')
            ->first();

        if ($payment) {
            $payment->update([
                'proof_image' => $path,
                'payment_method' => $request->payment_method ?? $payment->payment_method,
                'notes' => $request->notes ?? $payment->notes,
                'status' => 'pending',
            ]);
        } else {
            $phase = ($booking->status === 'dp_paid') ? 'pelunasan' : $booking->payment_type;
            $amount = ($phase === 'pelunasan') ? $booking->remaining_amount : (($booking->payment_type === 'dp') ? $booking->dp_amount : $booking->total_amount);

            $payment = Payment::create([
                'payment_code' => 'PAY-' . Carbon::now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                'booking_id' => $booking->id,
                'user_id' => auth()->id(),
                'amount' => $amount,
                'payment_phase' => $phase,
                'payment_method' => $request->payment_method ?? 'qris',
                'proof_image' => $path,
                'status' => 'pending',
                'notes' => $request->notes ?? "Pembayaran {$phase}",
            ]);
        }

        return redirect()->route('member.bookings.show', $booking->id)
            ->with('success', 'Bukti pembayaran berhasil diunggah! Kasir akan segera memverifikasi pembayaran Anda.');
    }

    public function cancel(Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Hanya reservasi yang belum dibayar / pending yang dapat dibatalkan.');
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()->route('member.bookings.index')
            ->with('success', "Reservasi {$booking->booking_code} telah dibatalkan.");
    }
}
