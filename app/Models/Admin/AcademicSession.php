<?php

namespace App\Models\Admin;

use App\Models\Setup\SetupStatus;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\DepartmentLevelCourse;

class AcademicSession extends Model
{
    protected $primaryKey = 'session_id';
    protected $fillable = [
        'session_year',
        'start_date',
        'end_date',
        'status_id',
        'created_by',
        'updated_by',
    ];

    public function status()
    {
        return $this->belongsTo(SetupStatus::class, 'status_id', 'status_id');
    }

    // public function departmentLevelCourses()
    // {
    //     return $this->hasMany(DepartmentLevelCourse::class, 'academic_semester_id', 'academic_semester_id');
    // }
}
