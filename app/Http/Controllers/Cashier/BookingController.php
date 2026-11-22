<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Notification;
use App\Models\Payment;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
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
        $date = $request->get('date');
        $search = $request->get('search');

        $query = Booking::with(['court.courtType', 'user', 'payments']);

        if ($status) {
            $query->where('status', $status);
        }
        if ($date) {
            $query->whereDate('booking_date', $date);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }

        $bookings = $query->latest('booking_date')->latest('start_time')->paginate(12);

        return view('cashier.bookings.index', compact('bookings', 'status', 'date', 'search'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['court.courtType', 'user', 'payments.verifier', 'discount']);

        return view('cashier.bookings.show', compact('booking'));
    }

    public function verifyPayment(Request $request, Payment $payment)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'rejection_reason' => 'nullable|required_if:action,reject|string|max:500',
        ]);

        $booking = $payment->booking;

        if ($request->action === 'approve') {
            $payment->update([
                'status' => 'approved',
                'verified_by' => auth()->id(),
                'verified_at' => Carbon::now(),
            ]);

            // Update status booking berdasarkan phase pembayaran
            if ($payment->payment_phase === 'dp') {
                $booking->update(['status' => 'dp_paid']);
                $msg = "Pembayaran DP untuk reservasi {$booking->booking_code} telah disetujui.";
            } else {
                $booking->update(['status' => 'paid', 'remaining_amount' => 0]);
                $msg = "Pembayaran lunas untuk reservasi {$booking->booking_code} telah disetujui.";
            }

            Notification::create([
                'user_id' => $booking->user_id,
                'title' => 'Pembayaran Disetujui',
                'message' => $msg,
                'type' => 'success',
                'link' => route('member.bookings.show', $booking->id),
            ]);

            return back()->with('success', 'Pembayaran berhasil disetujui.');
        } else {
            $payment->update([
                'status' => 'rejected',
                'verified_by' => auth()->id(),
                'verified_at' => Carbon::now(),
                'rejection_reason' => $request->rejection_reason,
            ]);

            Notification::create([
                'user_id' => $booking->user_id,
                'title' => 'Pembayaran Ditolak',
                'message' => "Pembayaran Anda untuk reservasi {$booking->booking_code} ditolak. Alasan: {$request->rejection_reason}",
                'type' => 'danger',
                'link' => route('member.bookings.show', $booking->id),
            ]);

            return back()->with('error', 'Pembayaran telah ditolak.');
        }
    }

    public function payRemaining(Request $request, Booking $booking)
    {
        $request->validate([
            'payment_method' => 'required|in:cash,qris,transfer_bca,transfer_mandiri',
            'amount' => 'required|numeric|min:1',
            'notes' => 'nullable|string|max:500',
        ]);

        $payment = Payment::create([
            'payment_code' => 'PAY-' . Carbon::now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
            'booking_id' => $booking->id,
            'user_id' => $booking->user_id,
            'amount' => $request->amount,
            'payment_phase' => 'pelunasan',
            'payment_method' => $request->payment_method,
            'status' => 'approved',
            'verified_by' => auth()->id(),
            'verified_at' => Carbon::now(),
            'notes' => $request->notes ?? 'Pelunasan langsung di kasir SPORTIVA',
        ]);

        $booking->update([
            'status' => 'paid',
            'remaining_amount' => 0,
        ]);

        Notification::create([
            'user_id' => $booking->user_id,
            'title' => 'Reservasi Telah Lunas!',
            'message' => "Pelunasan untuk reservasi {$booking->booking_code} berhasil diterima oleh kasir.",
            'type' => 'success',
            'link' => route('member.bookings.show', $booking->id),
        ]);

        return redirect()->route('cashier.bookings.show', $booking->id)
            ->with('success', 'Pelunasan berhasil dicatat. Status reservasi kini LUNAS.');
    }

    public function printReceipt(Booking $booking)
    {
        $booking->load(['court.courtType', 'user', 'payments.verifier', 'discount']);

        return view('cashier.bookings.receipt', compact('booking'));
    }
}
