<?php

namespace App\Services;

use Jenssegers\Agent\Agent;
use App\Models\setup\SetupLogActivity;

class LogActivities
{
    // Flush all cached cursor pages for staff list.
    public static function activityLog(
        $performed_by,
        $user_type = 'admin',
        $action,
        $description,
    ): void {
        $agent = new Agent();
        SetupLogActivity::create([
            'action' => $action,
            'performed_by' => $performed_by,
            'user_type' => $user_type,
            'ip_address' => request()->ip(),
            'device_model' => $agent->device(),
            'browser_name' => $agent->browser() ?? 'Unknown Device',
            'description' => $description,
        ]);
    }
}