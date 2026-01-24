<?php

namespace App\Http\Middleware;

use Closure;
use App\Jobs\LogSecurityJob;
use Illuminate\Http\Request;


class SecurityLoggingMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if (!$request->user()) {

            $statusCode = $response->getStatusCode();

            LogSecurityJob::dispatch(
                event: 'unauthenticated_access_attempt',
                status: $this->mapStatus($statusCode),
                metadata: [
                    'method' => $request->method(),
                    'route'  => optional($request->route())->uri(),
                    'status_code' => $statusCode,
                ],
            );
        }

        return $response;
    }

    private function mapStatus(int $statusCode): string
    {
        if ($statusCode === 401 || $statusCode === 403) {
            return 'denied';
        }

        if ($statusCode >= 400) {
            return 'failed';
        }

        return 'success';
    }
}
