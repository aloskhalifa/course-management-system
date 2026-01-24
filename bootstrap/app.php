<?php

use App\Http\Middleware\GlobalApiKey;
use Illuminate\Foundation\Application;
use App\Http\Middleware\TrustDeviceMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use App\Http\Middleware\SecurityLoggingMiddleware;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->api(prepend: [
            GlobalApiKey::class,
        ]);

        $middleware->alias([
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
            'trust.device' => TrustDeviceMiddleware::class,
            'security.log' => SecurityLoggingMiddleware::class,
        ]);

        $middleware->priority([
            GlobalApiKey::class,
            SecurityLoggingMiddleware::class,
            TrustDeviceMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Spatie\Permission\Exceptions\UnauthorizedException $e, $request) {
            return response()->json([
                'responseMessage' => 'You do not have the required authorization.',
                'responseStatus'  => 403,
            ]);
        });
    })->create();
