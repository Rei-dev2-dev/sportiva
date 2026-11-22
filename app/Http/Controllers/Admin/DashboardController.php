<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Court;
use App\Models\Payment;
use App\Models\Tournament;
use App\Models\User;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct(protected BookingService $bookingService)
    {
    }

    public function index()
    {
        $this->bookingService->autoExpirePendingBookings();

        // 1. KPI Metrik
        $totalRevenue = Payment::where('status', 'approved')->sum('amount');
        $totalBookings = Booking::count();
        $totalMembers = User::where('role', 'member')->count();
        $activeCourts = Court::where('is_active', true)->count();

        // 2. Data Chart Pendapatan 7 Hari Terakhir
        $revenueDates = [];
        $revenueValues = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);
            $dayStr = $day->toDateString();
            $dayName = $day->translatedFormat('d M');

            $rev = Payment::where('status', 'approved')
                ->whereDate('verified_at', $dayStr)
                ->sum('amount');

            $revenueDates[] = $dayName;
            $revenueValues[] = (float) $rev;
        }

        // 3. Okupansi per Lapangan
        $courts = Court::withCount(['bookings' => function ($q) {
            $q->whereIn('status', ['paid', 'dp_paid', 'completed']);
        }])->get();

        $courtNames = $courts->pluck('name')->toArray();
        $courtBookingsCount = $courts->pluck('bookings_count')->toArray();

        // 4. Reservasi Terbaru
        $recentBookings = Booking::with(['court.courtType', 'user', 'payments'])
            ->latest()
            ->take(6)
            ->get();

        // 5. Turnamen Aktif
        $activeTournaments = Tournament::whereIn('status', ['open', 'ongoing'])
            ->with('courtType')
            ->take(3)
            ->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalBookings',
            'totalMembers',
            'activeCourts',
            'revenueDates',
            'revenueValues',
            'courtNames',
            'courtBookingsCount',
            'recentBookings',
            'activeTournaments'
        ));
    }
}
