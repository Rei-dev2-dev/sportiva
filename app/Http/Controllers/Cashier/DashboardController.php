<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\BookingService;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct(protected BookingService $bookingService)
    {
    }

    public function index()
    {
        $this->bookingService->autoExpirePendingBookings();

        $today = Carbon::today()->toDateString();

        $todayBookingsCount = Booking::whereDate('booking_date', $today)->count();
        $pendingVerificationsCount = Payment::where('status', 'pending')->whereNotNull('proof_image')->count();
        $dpPaidCount = Booking::where('status', 'dp_paid')->count();
        $todayIncome = Payment::where('status', 'approved')
            ->whereDate('verified_at', $today)
            ->sum('amount');

        $pendingPayments = Payment::where('status', 'pending')
            ->whereNotNull('proof_image')
            ->with(['booking.court', 'booking.user'])
            ->latest()
            ->take(5)
            ->get();

        $todaySchedules = Booking::whereDate('booking_date', $today)
            ->whereIn('status', ['paid', 'dp_paid', 'pending'])
            ->with(['court.courtType', 'user'])
            ->orderBy('start_time', 'asc')
            ->get();

        return view('cashier.dashboard', compact(
            'todayBookingsCount',
            'pendingVerificationsCount',
            'dpPaidCount',
            'todayIncome',
            'pendingPayments',
            'todaySchedules'
        ));
    }
}
