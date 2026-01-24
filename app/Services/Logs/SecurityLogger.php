<?php

namespace App\Services\Logs;

use App\Models\Setup\SetupSecurityLog;

class SecurityLogger
{
    public static function log(
        string $event,
        string $status,
        array $metadata = [],
        ?string $userId = null
    ): void {
        $request = request();

        SetupSecurityLog::create([
            'user_id'     => $userId ?? optional($request->user())->user_id ?? null,
            'event'       => $event,
            'ip_address'  => $request->ip(),
            'user_agent'  => $request->userAgent(),
            'status'      => $status,
            'metadata'    => self::sanitizeMetadata($metadata),
            'created_at'  => now(),
        ]);
    }

    // Remove sensitive fields from metadata.
    private static function sanitizeMetadata(array $metadata): array
    {
        $blockedKeys = [
            'password',
            'password_confirmation',
            'token',
            'access_token',
            'authorization',
        ];

        return collect($metadata)
        ->except($blockedKeys)
        ->toArray();
    }
}
