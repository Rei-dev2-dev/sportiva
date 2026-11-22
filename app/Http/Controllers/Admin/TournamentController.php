<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TournamentSaveRequest;
use App\Models\CourtType;
use App\Models\Notification;
use App\Models\Tournament;
use App\Models\TournamentRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TournamentController extends Controller
{
    public function index()
    {
        $tournaments = Tournament::with(['courtType', 'registrations'])->latest()->paginate(10);
        return view('admin.tournaments.index', compact('tournaments'));
    }

    public function create()
    {
        $courtTypes = CourtType::where('is_active', true)->get();
        return view('admin.tournaments.create', compact('courtTypes'));
    }

    public function store(TournamentSaveRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($request->title) . '-' . Str::random(5);

        if ($request->hasFile('banner_image')) {
            $file = $request->file('banner_image');
            $fileName = 'tourn_' . time() . '.' . $file->getClientOriginalExtension();
            $data['banner_image'] = $file->storeAs('tournaments', $fileName, 'public');
        }

        Tournament::create($data);

        return redirect()->route('admin.tournaments.index')->with('success', 'Turnamen berhasil dibuat.');
    }

    public function edit(Tournament $tournament)
    {
        $courtTypes = CourtType::where('is_active', true)->get();
        return view('admin.tournaments.edit', compact('tournament', 'courtTypes'));
    }

    public function update(TournamentSaveRequest $request, Tournament $tournament)
    {
        $data = $request->validated();

        if ($request->hasFile('banner_image')) {
            if ($tournament->banner_image) {
                Storage::disk('public')->delete($tournament->banner_image);
            }
            $file = $request->file('banner_image');
            $fileName = 'tourn_' . time() . '.' . $file->getClientOriginalExtension();
            $data['banner_image'] = $file->storeAs('tournaments', $fileName, 'public');
        }

        $tournament->update($data);

        return redirect()->route('admin.tournaments.index')->with('success', 'Turnamen berhasil diperbarui.');
    }

    public function registrations(Tournament $tournament)
    {
        $registrations = $tournament->registrations()->with(['user', 'team.members'])->latest()->paginate(15);
        return view('admin.tournaments.registrations', compact('tournament', 'registrations'));
    }

    public function updateRegistrationStatus(Request $request, TournamentRegistration $registration)
    {
        $request->validate([
            'status' => 'required|in:registered,approved,rejected',
            'payment_status' => 'required|in:pending,paid,rejected',
        ]);

        $registration->update([
            'status' => $request->status,
            'payment_status' => $request->payment_status,
        ]);

        Notification::create([
            'user_id' => $registration->user_id,
            'title' => 'Status Pendaftaran Turnamen: ' . ucfirst($request->status),
            'message' => "Pendaftaran tim '{$registration->team_name}' pada '{$registration->tournament->title}' telah berstatus: {$request->status}.",
            'type' => $request->status === 'approved' ? 'success' : 'warning',
            'link' => route('member.tournaments.show', $registration->id),
        ]);

        return back()->with('success', 'Status pendaftaran turnamen berhasil diperbarui.');
    }
}
