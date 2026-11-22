<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->get('role', 'member');
        $search = $request->get('search');

        $query = User::query();

        if ($role) {
            $query->where('role', $role);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(15);

        return view('admin.users.index', compact('users', 'role', 'search'));
    }

    public function createCashier()
    {
        return view('admin.users.create-cashier');
    }

    public function storeCashier(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => 'cashier',
            'is_member_tetap' => false,
            'password' => Hash::make($request->password),
            'email_verified_at' => now(),
        ]);

        return redirect()->route('admin.users.index', ['role' => 'cashier'])->with('success', 'Akun Kasir berhasil ditambahkan.');
    }

    public function toggleMemberTetap(User $user)
    {
        $user->is_member_tetap = !$user->is_member_tetap;
        $user->save();

        $statusStr = $user->is_member_tetap ? 'Member Tetap (VIP)' : 'Member Regular';
        return back()->with('success', "Status pengguna {$user->name} berhasil diubah menjadi {$statusStr}.");
    }
}
