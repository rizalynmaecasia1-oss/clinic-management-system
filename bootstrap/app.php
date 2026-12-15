<?php

use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\LogSuspiciousRequests;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['admin' => EnsureAdmin::class]);
        $middleware->web(append: [SecurityHeaders::class, LogSuspiciousRequests::class]);
        $middleware->trustProxies(at: '*'); // behind Render's proxy (HTTPS)
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Log every denied policy check (possible IDOR attempt)
        $exceptions->render(function (AuthorizationException $e, Request $request) {
            Log::channel('security')->warning('Authorization denied (possible IDOR attempt)', [
                'user_id' => $request->user()?->id, 'ip' => $request->ip(),
                'method' => $request->method(), 'path' => $request->path(),
            ]);

            return null; // fall through to default 403 response
        });
    })->create();
