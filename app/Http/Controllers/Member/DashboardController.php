<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Notification;
use App\Models\TournamentRegistration;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $recentBookings = Booking::where('user_id', $user->id)
            ->with(['court.courtType'])
            ->latest()
            ->take(5)
            ->get();

        $activeBookingsCount = Booking::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'dp_paid', 'paid'])
            ->count();

        $completedBookingsCount = Booking::where('user_id', $user->id)
            ->where('status', 'completed')
            ->count();

        $tournamentsCount = TournamentRegistration::where('user_id', $user->id)->count();

        $notifications = Notification::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('member.dashboard', compact(
            'user',
            'recentBookings',
            'activeBookingsCount',
            'completedBookingsCount',
            'tournamentsCount',
            'notifications'
        ));
    }

    public function markNotificationAsRead(Notification $notification)
    {
        if ($notification->user_id === auth()->id()) {
            $notification->update(['is_read' => true]);
        }
        return back();
    }
}
