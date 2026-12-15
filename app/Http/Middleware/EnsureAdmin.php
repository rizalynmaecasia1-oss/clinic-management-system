<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->isAdmin()) {
            Log::channel('security')->warning('Forbidden admin route access (RBAC)', [
                'user_id' => $user?->id, 'ip' => $request->ip(), 'path' => $request->path(),
            ]);
            abort(403);
        }

        return $next($request);
    }
}
