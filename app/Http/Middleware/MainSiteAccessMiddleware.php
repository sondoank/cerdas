<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class MainSiteAccessMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->role_id === 3) {
            // Client/Mitra dilarang masuk ke web utama, paksa ke portal
            return redirect()->away('https://portal.aiwhat.in');
        }

        return $next($request);
    }
}
