<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/** Detects common SQLi / XSS / traversal payloads and records them in storage/logs/security.log (detect-only). */
class LogSuspiciousRequests
{
    private const PATTERN = '/(\bunion\b.{0,20}\bselect\b|\bor\b\s+[\'"]?\d+[\'"]?\s*=\s*[\'"]?\d+|;\s*drop\s+table|sleep\s*\(|benchmark\s*\(|<\s*script|onerror\s*=|onload\s*=|javascript:|\.\.[\/\\\\]|\/etc\/passwd|--\s|\/\*)/i';

    public function handle(Request $request, Closure $next): Response
    {
        $input = Arr::except($request->all(), ['password', 'password_confirmation', '_token', 'attachment']);
        $values = array_filter(Arr::flatten($input), 'is_string');
        $values[] = $request->getRequestUri();

        foreach ($values as $value) {
            if (preg_match(self::PATTERN, urldecode($value))) {
                Log::channel('security')->warning('Suspicious request detected', [
                    'ip' => $request->ip(),
                    'user_id' => $request->user()?->id,
                    'method' => $request->method(),
                    'path' => $request->path(),
                    'payload' => Str::limit($value, 150),
                ]);
                break;
            }
        }

        return $next($request);
    }
}
