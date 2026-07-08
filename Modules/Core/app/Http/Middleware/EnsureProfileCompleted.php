<?php

namespace Modules\Core\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureProfileCompleted
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();

        // Check required fields
        if (
            empty($user->sapaan) ||
            empty($user->panggilan) ||
            empty($user->phone) ||
            empty($user->jenis_kelamin) ||
            empty($user->alamat)
        ) {
            if ($request->routeIs('complete-profile.*') || $request->routeIs('logout')) {
                return $next($request);
            }

            return redirect()->route('complete-profile.show');
        }

        return $next($request);
    }
}
