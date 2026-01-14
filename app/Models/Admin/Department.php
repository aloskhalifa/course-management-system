<?php

namespace App\Models\Admin;

use App\Models\Admin\Faculty;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $primaryKey = 'department_id';
    protected $fillable = [
        'department_name',
        'faculty_id',
        'created_by',
        'updated_by',
    ];

    public function faculty()
    {
        return $this->belongsTo(Faculty::class, 'faculty_id', 'faculty_id');
    }
}
