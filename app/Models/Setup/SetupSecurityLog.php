<?php

namespace App\Models\Setup;

use Illuminate\Database\Eloquent\Model;

class SetupSecurityLog extends Model
{
    protected $fillable = [
        'user_id',
        'event',
        'ip_address',
        'user_agent',
        'status',
        'metadata',
        'created_at',
    ];
    protected $casts = [
        'metadata' => 'array',
    ];
    public $timestamps = false;

    public function status()
    {
        return $this->belongsTo(SetupStatus::class, 'status_id', 'status_id');
    }
}
