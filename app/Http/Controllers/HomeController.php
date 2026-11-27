<?php

namespace App\Http\Controllers;

use App\Models\Court;
use App\Models\CourtType;
use App\Models\Discount;
use App\Models\Tournament;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct(protected BookingService $bookingService)
    {
    }

    public function index()
    {
        $courtTypes = CourtType::where('is_active', true)->with('courts')->get();
        $featuredCourts = Court::where('is_active', true)->with('courtType')->take(4)->get();
        $tournaments = Tournament::where('status', 'open')->latest()->take(3)->get();
        $activePromos = Discount::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', now()->toDateString());
            })->take(3)->get();

        return view('public.home', compact('courtTypes', 'featuredCourts', 'tournaments', 'activePromos'));
    }

    public function courts(Request $request)
    {
        $typeSlug = $request->get('type');
        $query = Court::where('is_active', true)->with('courtType');

        if ($typeSlug) {
            $query->whereHas('courtType', function ($q) use ($typeSlug) {
                $q->where('slug', $typeSlug);
            });
        }

        $courts = $query->paginate(9);
        $courtTypes = CourtType::where('is_active', true)->get();

        return view('public.courts', compact('courts', 'courtTypes', 'typeSlug'));
    }

    public function courtDetail(Court $court, Request $request)
    {
        $court->load(['courtType', 'operatingHours']);
        $selectedDate = $request->get('date', Carbon::today()->toDateString());

        // Ambil slot interaktif
        $slots = $this->bookingService->getAvailabilitySlots($court, $selectedDate);

        // Ambil diskon aktif untuk info
        $availablePromos = Discount::where('is_active', true)->get();

        return view('public.court-detail', compact('court', 'selectedDate', 'slots', 'availablePromos'));
    }

    public function checkAvailability(Request $request)
    {
        $request->validate([
            'court_id' => 'required|exists:courts,id',
            'date' => 'required|date',
            'start_time' => 'nullable|string',
            'duration' => 'nullable|integer|min:1|max:6',
            'promo_code' => 'nullable|string',
        ]);

        $court = Court::with('courtType')->findOrFail($request->court_id);
        $date = $request->date;
        $slots = $this->bookingService->getAvailabilitySlots($court, $date);

        $pricing = null;
        if ($request->filled('start_time') && $request->filled('duration')) {
            $user = auth()->user();
            $pricing = $this->bookingService->calculatePricing(
                $court,
                $date,
                $request->start_time,
                (int) $request->duration,
                $user,
                $request->promo_code
            );
        }

        return response()->json([
            'success' => true,
            'date' => $date,
            'court' => [
                'id' => $court->id,
                'name' => $court->name,
                'code' => $court->code,
                'floor_type' => $court->floor_type,
                'type_name' => $court->courtType?->name ?? 'Arena',
                'image_url' => $court->image_url,
                'price_per_hour' => $court->getEffectivePriceForDate($date),
                'normal_price' => (float) $court->price_per_hour,
                'weekend_price' => (float) ($court->weekend_price_per_hour ?? 0),
            ],
            'slots' => $slots,
            'pricing' => $pricing,
        ]);
    }

    public function tournaments(Request $request)
    {
        $category = $request->get('category');
        $query = Tournament::with('courtType');

        if ($category) {
            $query->where('category', $category);
        }

        $tournaments = $query->orderBy('start_date', 'asc')->paginate(9);

        return view('public.tournaments', compact('tournaments', 'category'));
    }

    public function tournamentDetail(Tournament $tournament)
    {
        $tournament->load(['courtType', 'approvedRegistrations.team.members']);

        return view('public.tournament-detail', compact('tournament'));
    }
}
