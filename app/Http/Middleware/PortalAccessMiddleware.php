<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PortalAccessMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $role_id = Auth::user()->role_id;

        // Super Admin (1), Member (2), and Client/Mitra (3) can access the portal
        if (in_array($role_id, [1, 2, 3])) {
            return $next($request);
        }

        // If regular member tries to access portal, redirect to main dashboard
        return redirect()->route('dashboard')->with('error', 'Anda tidak memiliki akses ke Portal Client.');
    }
}
