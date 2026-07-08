<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DataJelajahDomainCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        if ($host !== 'aiwhat.in' && $host !== 'www.aiwhat.in' && $host !== 'dev.aiwhat.in' && $host !== 'localhost' && $host !== '127.0.0.1') {
            abort(403, 'Domain ini tidak diizinkan untuk mengakses fitur Data Jelajah.');
        }

        return $next($request);
    }
}
