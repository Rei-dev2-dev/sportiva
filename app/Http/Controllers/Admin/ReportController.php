<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Court;
use App\Models\CourtType;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::today()->subDays(30)->toDateString());
        $endDate = $request->get('end_date', Carbon::today()->toDateString());
        $courtTypeId = $request->get('court_type_id');
        $courtId = $request->get('court_id');

        // Query Dasar Booking yang sah
        $bookingsQuery = Booking::whereBetween('booking_date', [$startDate, $endDate])
            ->whereIn('status', ['paid', 'dp_paid', 'completed']);

        if ($courtTypeId) {
            $bookingsQuery->whereHas('court', function ($q) use ($courtTypeId) {
                $q->where('court_type_id', $courtTypeId);
            });
        }
        if ($courtId) {
            $bookingsQuery->where('court_id', $courtId);
        }

        $filteredBookings = $bookingsQuery->with(['court.courtType', 'user'])->get();

        // 1. Total KPI
        $totalReservations = $filteredBookings->count();
        $totalHoursBooked = $filteredBookings->sum('duration_hours');
        $totalRevenue = $filteredBookings->sum('total_amount');

        // Lapangan paling favorit
        $courtStats = Court::withCount(['bookings' => function ($q) use ($startDate, $endDate) {
            $q->whereBetween('booking_date', [$startDate, $endDate])
              ->whereIn('status', ['paid', 'dp_paid', 'completed']);
        }])->get();

        $mostPopularCourt = $courtStats->sortByDesc('bookings_count')->first();

        // 2. Data Grafik Okupansi Mingguan / Bulanan
        $labels = [];
        $bookingsPerDay = [];
        $revenuePerDay = [];

        $period = Carbon::parse($startDate)->daysUntil(Carbon::parse($endDate));
        foreach ($period as $date) {
            $dStr = $date->toDateString();
            $labels[] = $date->translatedFormat('d M');

            $dayBookings = $filteredBookings->where('booking_date', $dStr);
            $bookingsPerDay[] = $dayBookings->count();
            $revenuePerDay[] = (float) $dayBookings->sum('total_amount');
        }

        // 3. Okupansi per Lapangan (Persentase dari kapasitas operasional harian 16 jam per hari)
        $totalDays = Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1;
        $maxCapacityHoursPerCourt = $totalDays * 16; // 16 jam per hari (07:00 - 23:00)

        $courtOccupancy = [];
        foreach ($courtStats as $c) {
            $bookedHours = Booking::where('court_id', $c->id)
                ->whereBetween('booking_date', [$startDate, $endDate])
                ->whereIn('status', ['paid', 'dp_paid', 'completed'])
                ->sum('duration_hours');

            $percentage = $maxCapacityHoursPerCourt > 0 ? round(($bookedHours / $maxCapacityHoursPerCourt) * 100, 1) : 0;

            $courtOccupancy[] = [
                'name' => $c->name,
                'code' => $c->code,
                'type' => $c->courtType?->name,
                'booked_hours' => $bookedHours,
                'percentage' => min(100, $percentage),
            ];
        }

        $courtTypes = CourtType::all();
        $courts = Court::all();

        return view('admin.reports.index', compact(
            'startDate',
            'endDate',
            'courtTypeId',
            'courtId',
            'courtTypes',
            'courts',
            'totalReservations',
            'totalHoursBooked',
            'totalRevenue',
            'mostPopularCourt',
            'labels',
            'bookingsPerDay',
            'revenuePerDay',
            'courtOccupancy',
            'filteredBookings'
        ));
    }
}
