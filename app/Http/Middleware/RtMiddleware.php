<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RtMiddleware
{
    public function handle($request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role === 'rt') {
            return $next($request);
        }

        return redirect('/'); // kalau bukan RT, kembalikan ke home
    }
}
