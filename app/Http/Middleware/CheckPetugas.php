<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckPetugas
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('pengguna')->check()) {
            return redirect()->route('login');
        }

        $user = Auth::guard('pengguna')->user();
        
        if ($user->role !== 'petugas') {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak. Hanya petugas yang dapat mengakses halaman ini.');
        }

        return $next($request);
    }
}
