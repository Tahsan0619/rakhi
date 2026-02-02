<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class BanMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && auth()->user()->is_banned) {
            auth()->logout();
            return redirect('/login')->with('error', 'Your account has been banned.');
        }

        return $next($request);
    }
}
