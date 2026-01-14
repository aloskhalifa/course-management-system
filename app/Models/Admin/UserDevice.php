<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class UserDevice extends Model
{
    protected $primaryKey = 'user_id';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'user_id',
        'device_id',
        'device_type',
        'verified_at'
    ];
}
