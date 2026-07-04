<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        if (auth()->user()?->role !== 'user') {
            return redirect()->route('home')->with('error', 'Akses pengguna hanya untuk akun user.');
        }

        return $next($request);
    }
}
