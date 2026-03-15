<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sudah login
        if (Auth::check()) {
            // Gunakan strtolower agar 'Admin', 'ADMIN', atau 'admin' semuanya dianggap benar
            if (strtolower(Auth::user()->role) === 'admin') {
                return $next($request);
            }
        }

        return redirect()->route('home')->with('error', 'Akses Ditolak! Anda tidak memiliki izin Admin.');
    }
}