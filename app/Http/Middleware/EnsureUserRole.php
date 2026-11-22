<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!$request->user()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (!in_array($request->user()->role, $roles)) {
            // Redirect sesuai role masing-masing jika salah alamat
            if ($request->user()->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('error', 'Akses dialihkan ke dashboard admin.');
            } elseif ($request->user()->role === 'cashier') {
                return redirect()->route('cashier.dashboard')->with('error', 'Akses dialihkan ke dashboard kasir.');
            } else {
                return redirect()->route('member.dashboard')->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.');
            }
        }

        return $next($request);
    }
}
