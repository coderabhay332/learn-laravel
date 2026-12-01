<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogRequest
{
    public function handle(Request $request, Closure $next): Response
    {
        // --- BEFORE the request hits the controller ---
        $start = microtime(true);
        Log::info('Incoming request', [
            'method' => $request->method(),
            'url'    => $request->fullUrl(),
            'ip'     => $request->ip(),
        ]);

        // Pass the request to the next middleware / controller
        $response = $next($request);

        // --- AFTER the controller has responded ---
        $duration = round((microtime(true) - $start) * 1000, 2);
        Log::info('Response sent', [
            'status'   => $response->getStatusCode(),
            'duration' => $duration . 'ms',
        ]);

        return $response;
    }
}
