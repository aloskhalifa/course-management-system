<?php

namespace App\Models\Admin;

use App\Models\Setup\SetupStatus;
use App\Models\Admin\CourseLecturer;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $primaryKey = 'course_id';
    protected $fillable = [
        'course_code',
        'course_title',
        'status_id',
        'created_by',
        'updated_by',
    ];

    public function status()
    {
        return $this->belongsTo(SetupStatus::class, 'status_id', 'status_id');
    }

    public function courseLecturer()
    {
        return $this->hasMany(CourseLecturer::class, 'course_id', 'course_id');
    }
}
