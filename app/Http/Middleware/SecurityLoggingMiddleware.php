<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\Logs\SecurityLogger;


class SecurityLoggingMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if ($request->route()) {

            $statusCode = $response->getStatusCode();

            SecurityLogger::log(
                event: 'route_access',
                status: $this->mapStatus($statusCode),
                metadata: [
                    'method' => $request->method(),
                    'route'  => $request->route()->uri(),
                    'status_code' => $statusCode,
                ]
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
