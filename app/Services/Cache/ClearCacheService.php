<?php

namespace App\Services\Cache;

use Illuminate\Support\Facades\Cache;

class ClearCacheService
{
    public static function clearAllCaches($key): void
    {
        Cache::tags($key)->flush();
    }
}

