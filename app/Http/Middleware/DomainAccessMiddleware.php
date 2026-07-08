<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class DomainAccessMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        $host = $request->getHost();

        if ($user) {
            // Jika user adalah Client (role_id != 1) tapi akses domain UTAMA
            if ($user->role_id != 1 && in_array($host, ['aiwhat.in', 'www.aiwhat.in'])) {
                return redirect('https://portal.aiwhat.in');
            }

            // Jika user adalah Admin (role_id == 1) tapi akses domain PORTAL
            // Kita arahkan balik ke Admin Dashboard jika perlu, 
            // tapi biasanya Admin boleh akses portal untuk testing.
            // Kita biarkan saja dulu agar Anda bisa tes portalnya.
        }

        return $next($request);
    }
}
