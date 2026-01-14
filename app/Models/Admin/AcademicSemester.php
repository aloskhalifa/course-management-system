<?php

namespace App\Models\Admin;

use App\Models\Setup\SetupSemester;
use App\Models\Admin\AcademicSession;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\DepartmentLevelCourse;

class AcademicSemester extends Model
{
    protected $primaryKey = 'academic_semester_id';
    protected $fillable = [
        'session_id',
        'semester_id',
    ];

    public function session()
    {
        return $this->belongsTo(AcademicSession::class, 'session_id', 'session_id');
    }

    public function semester()
    {
        return $this->belongsTo(SetupSemester::class, 'semester_id', 'semester_id');
    }

    // public function departmentLevelCourses()
    // {
    //     return $this->hasMany(DepartmentLevelCourse::class, 'dlc_id', 'dlc_id');
    // }
}
