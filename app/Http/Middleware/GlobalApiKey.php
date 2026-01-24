<?php

namespace App\Http\Middleware;

use Closure;
use App\Jobs\LogSecurityJob;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GlobalApiKey
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->header('X-API-KEY');
        if ($apiKey !== config('app.key')) {
            LogSecurityJob::dispatch(
                event: 'invalid_api_key',
                status: 'denied',
                metadata: [
                    'provided_api_key' => $apiKey,
                    'status_code' => 401,
                ]
            );
            return response()->json(['message' => 'Unauthorized! Invalid API Key.'], 401);
        }
        return $next($request);
    }
}
