<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CourtSaveRequest;
use App\Models\Court;
use App\Models\CourtType;
use App\Models\OperatingHour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CourtController extends Controller
{
    public function index()
    {
        $courts = Court::with('courtType')->latest()->paginate(10);
        $courtTypes = CourtType::all();

        return view('admin.courts.index', compact('courts', 'courtTypes'));
    }

    public function create()
    {
        $courtTypes = CourtType::where('is_active', true)->get();
        return view('admin.courts.create', compact('courtTypes'));
    }

    public function store(CourtSaveRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = 'court_' . Str::slug($request->code) . '_' . time() . '.' . $file->getClientOriginalExtension();
            $data['image'] = $file->storeAs('courts', $fileName, 'public');
        }

        $court = Court::create($data);

        // Buat default jam operasional 7 hari
        for ($day = 0; $day <= 6; $day++) {
            OperatingHour::create([
                'court_id' => $court->id,
                'day_of_week' => $day,
                'open_time' => '07:00:00',
                'close_time' => '23:00:00',
                'is_closed' => false,
            ]);
        }

        return redirect()->route('admin.courts.index')->with('success', "Lapangan {$court->name} berhasil ditambahkan.");
    }

    public function edit(Court $court)
    {
        $courtTypes = CourtType::where('is_active', true)->get();
        $operatingHours = $court->operatingHours()->orderBy('day_of_week')->get();

        return view('admin.courts.edit', compact('court', 'courtTypes', 'operatingHours'));
    }

    public function update(CourtSaveRequest $request, Court $court)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($court->image) {
                Storage::disk('public')->delete($court->image);
            }
            $file = $request->file('image');
            $fileName = 'court_' . Str::slug($request->code) . '_' . time() . '.' . $file->getClientOriginalExtension();
            $data['image'] = $file->storeAs('courts', $fileName, 'public');
        }

        $court->update($data);

        return redirect()->route('admin.courts.index')->with('success', "Data lapangan {$court->name} berhasil diperbarui.");
    }

    public function destroy(Court $court)
    {
        if ($court->bookings()->whereIn('status', ['pending', 'dp_paid', 'paid'])->exists()) {
            return back()->with('error', 'Lapangan tidak dapat dihapus karena masih memiliki riwayat pemesanan aktif.');
        }

        if ($court->image) {
            Storage::disk('public')->delete($court->image);
        }

        $court->delete();

        return redirect()->route('admin.courts.index')->with('success', 'Lapangan berhasil dihapus.');
    }

    public function updateOperatingHours(Request $request, Court $court)
    {
        $hoursData = $request->input('hours', []);

        foreach ($hoursData as $day => $val) {
            OperatingHour::updateOrCreate(
                [
                    'court_id' => $court->id,
                    'day_of_week' => (int) $day,
                ],
                [
                    'open_time' => $val['open_time'] ?? '07:00:00',
                    'close_time' => $val['close_time'] ?? '23:00:00',
                    'is_closed' => isset($val['is_closed']),
                ]
            );
        }

        return back()->with('success', 'Jadwal operasional lapangan berhasil diperbarui.');
    }
}
