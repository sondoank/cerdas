<?php

use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class,
            HandleInertiaRequests::class,
            \Illuminate\Http\Middleware\HandleCors::class, // Middleware CORS bawaan Laravel
            \App\Http\Middleware\SetUserTimezone::class,
        ]);
        
        $middleware->alias([
            'domain.access' => \App\Http\Middleware\DomainAccessMiddleware::class,
            'portal.access' => \App\Http\Middleware\PortalAccessMiddleware::class,
            'main_site.access' => \App\Http\Middleware\MainSiteAccessMiddleware::class,
            'profile.completed' => \Modules\Core\Http\Middleware\EnsureProfileCompleted::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'login',
            'login/*',
            'logout',
            'authenticate',
            'topup/process',
            'api/midtrans/callback',
            'webhook/facebook',
            'meta/webhook',
            'p/*/submit'
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (\Illuminate\Auth\AuthenticationException $e, \Illuminate\Http\Request $request) {
            if ($request->header('X-Inertia')) {
                return response('', 409)->header('X-Inertia-Location', route('login'));
            }
        });

        $exceptions->respond(function (\Symfony\Component\HttpFoundation\Response $response, \Throwable $exception, \Illuminate\Http\Request $request) {
            if ($response->getStatusCode() === 419 && $request->header('X-Inertia')) {
                return response('', 409)->header('X-Inertia-Location', route('login'));
            }
            return $response;
        });
    })

    ->create();
