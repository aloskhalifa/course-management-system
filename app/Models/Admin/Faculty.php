<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    protected $primaryKey = 'faculty_id';
    protected $fillable = [
        'faculty_name',
        'created_by',
        'updated_by',
    ];
}
