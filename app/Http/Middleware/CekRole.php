<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // kalau role user tidak sesuai, tolak (403)
        if (Auth::user()->role != $role) {
            abort(403, 'Halaman ini hanya untuk ' . $role);
        }
        return $next($request);
    }
}