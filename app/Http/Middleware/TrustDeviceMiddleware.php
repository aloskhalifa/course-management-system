<?php

namespace App\Http\Middleware;

use Closure;
use App\Jobs\LogSecurityJob;
use Illuminate\Http\Request;
use App\Models\Admin\UserDevice;
use Symfony\Component\HttpFoundation\Response;

class TrustDeviceMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $deviceId = $request->header('X-Device-ID');
        $token = $request->user()->currentAccessToken();

        if (!$deviceId) {
            return response()->json([
                'success' => false,
                'message' => 'Device ID is required.'
            ], 403);
        }

        $device = UserDevice::where('device_id', $deviceId)
            ->whereNotNull('verified_at')
            ->first();

        if (!$device) {
            LogSecurityJob::dispatch(
                event: 'untrusted_device_access',
                status: 'denied',
                metadata: [
                    'method' => $request->method(),
                    'route'  => optional($request->route())->uri(),
                    'status_code' => 403,
                ],
                userId: $request->user()->staff_id
            );

            return response()->json([
                'success' => false,
                'message' => 'Device is not trusted.'
            ], 403);
        }

        if ($token && $token->device_id !== $deviceId) {
            LogSecurityJob::dispatch(
                event: 'invalid_device_token',
                status: 'denied',
                metadata: [
                    'method' => $request->method(),
                    'route'  => optional($request->route())->uri(),
                    'status_code' => 401,
                ],
                userId: $request->user()->staff_id
            );

            return response()->json([
                'success' => false,
                'message' => 'Token not valid for this device'
            ], 401);
        }
        return $next($request);
    }
}
