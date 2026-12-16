<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsMember
{
    public function handle(Request $request, Closure $next): Response
    {
        // Tamu (belum login) dan adopter boleh lewat
        if (!Auth::check() || Auth::user()->role_id == 2) {
            return $next($request);
        }

        // Admin diarahkan ke halaman admin
        return redirect('/admin/dashboard');
    }
}