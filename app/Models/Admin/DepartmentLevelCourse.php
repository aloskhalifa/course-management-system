<?php

namespace App\Models\Admin;

use App\Models\Admin\Course;
use App\Models\Admin\Department;
use App\Models\Setup\SetupLevel;
use App\Models\Admin\AcademicSemester;
use Illuminate\Database\Eloquent\Model;

class DepartmentLevelCourse extends Model
{
    protected $primaryKey = 'dlc_id';
    protected $fillable = [
        'department_id',
        'level_id',
        'course_id',
        'course_unit',
        'academic_semester_id',
        'created_by',
        'updated_by',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'department_id');
    }

    public function level()
    {
        return $this->belongsTo(SetupLevel::class, 'level_id', 'level_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id', 'course_id');
    }

    public function academicSemester()
    {
        return $this->belongsTo(AcademicSemester::class, 'academic_semester_id', 'academic_semester_id');
    }
}
