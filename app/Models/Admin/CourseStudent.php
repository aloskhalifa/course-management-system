<?php

namespace App\Models\Admin;

use App\Models\Student\Student;
use App\Models\Admin\AcademicSemester;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\DepartmentLevelCourse;

class CourseStudent extends Model
{
    protected $primaryKey = 'course_student_id';
    protected $fillable = [
        'student_id',
        'course_id',
        'academic_semester_id',
        'created_by',
        'updated_by',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id', 'student_id');
    }

    public function courseDepartment()
    {
        return $this->belongsTo(DepartmentLevelCourse::class, 'course_id', 'course_id');
    }

    public function academicSemester()
    {
        return $this->belongsTo(AcademicSemester::class, 'academic_semester_id', 'academic_semester_id');
    }
} 