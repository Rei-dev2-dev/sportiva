<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Court;
use App\Services\BookingService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct(protected BookingService $bookingService)
    {
    }

    public function index(Request $request)
    {
        $this->bookingService->autoExpirePendingBookings();

        $status = $request->get('status');
        $courtId = $request->get('court_id');
        $date = $request->get('date');
        $search = $request->get('search');

        $query = Booking::with(['court.courtType', 'user', 'payments', 'discount']);

        if ($status) {
            $query->where('status', $status);
        }
        if ($courtId) {
            $query->where('court_id', $courtId);
        }
        if ($date) {
            $query->whereDate('booking_date', $date);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $bookings = $query->latest('booking_date')->latest('start_time')->paginate(15);
        $courts = Court::all();

        return view('admin.bookings.index', compact('bookings', 'courts', 'status', 'courtId', 'date', 'search'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['court.courtType', 'user', 'payments.verifier', 'discount']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:pending,dp_paid,paid,completed,cancelled,expired',
        ]);

        $booking->update(['status' => $request->status]);

        return back()->with('success', "Status reservasi berhasil diubah menjadi {$request->status}.");
    }
}
