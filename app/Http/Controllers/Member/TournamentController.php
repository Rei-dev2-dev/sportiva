<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Requests\TournamentRegisterRequest;
use App\Models\Tournament;
use App\Models\TournamentRegistration;
use App\Models\TournamentTeam;
use App\Models\TournamentTeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TournamentController extends Controller
{
    public function index()
    {
        $registrations = TournamentRegistration::where('user_id', auth()->id())
            ->with(['tournament.courtType', 'team.members'])
            ->latest()
            ->paginate(10);

        return view('member.tournaments.index', compact('registrations'));
    }

    public function registerForm(Tournament $tournament)
    {
        if (!$tournament->isRegistrationOpen()) {
            return redirect()->route('tournaments.show', $tournament->slug)
                ->with('error', 'Pendaftaran untuk turnamen ini telah ditutup.');
        }

        return view('member.tournaments.register', compact('tournament'));
    }

    public function storeRegistration(TournamentRegisterRequest $request, Tournament $tournament)
    {
        if (!$tournament->isRegistrationOpen()) {
            return redirect()->route('tournaments.show', $tournament->slug)
                ->with('error', 'Pendaftaran untuk turnamen ini telah ditutup.');
        }

        try {
            DB::transaction(function () use ($request, $tournament) {
                $proofPath = null;
                if ($request->hasFile('proof_image')) {
                    $file = $request->file('proof_image');
                    $fileName = 'tourn_' . time() . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
                    $proofPath = $file->storeAs('tournaments/proofs', $fileName, 'public');
                }

                $regCode = 'REG-' . strtoupper(Str::random(8));

                $registration = TournamentRegistration::create([
                    'registration_code' => $regCode,
                    'tournament_id' => $tournament->id,
                    'user_id' => auth()->id(),
                    'team_name' => $request->team_name,
                    'manager_name' => $request->manager_name,
                    'manager_phone' => $request->manager_phone,
                    'manager_email' => $request->manager_email,
                    'total_fee' => $tournament->registration_fee,
                    'payment_status' => $proofPath ? 'pending' : 'pending',
                    'proof_image' => $proofPath,
                    'status' => 'registered',
                    'notes' => $request->notes,
                ]);

                $team = TournamentTeam::create([
                    'tournament_registration_id' => $registration->id,
                    'team_name' => $request->team_name,
                ]);

                foreach ($request->players as $player) {
                    TournamentTeamMember::create([
                        'tournament_team_id' => $team->id,
                        'player_name' => $player['name'],
                        'jersey_number' => $player['number'] ?? null,
                        'position_or_role' => $player['role'] ?? null,
                    ]);
                }

                $tournament->increment('current_participants');
            });

            return redirect()->route('member.tournaments.index')
                ->with('success', 'Pendaftaran turnamen berhasil dikirim! Menunggu verifikasi admin/panitia.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal mendaftar turnamen: ' . $e->getMessage());
        }
    }

    public function showRegistration(TournamentRegistration $registration)
    {
        if ($registration->user_id !== auth()->id()) {
            abort(403);
        }

        $registration->load(['tournament.courtType', 'team.members']);

        return view('member.tournaments.show', compact('registration'));
    }
}
