<?php

namespace App\Models\Student;

use App\Models\Admin\Department;
use App\Models\Setup\SetupLevel;
use App\Models\Setup\SetupTitle;
use App\Models\Setup\SetupGender;
use App\Models\Setup\SetupStatus;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Setup\SetupProgram;
use App\Models\Admin\CourseStudent;
use App\Models\Setup\SetupProgramMode;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Student extends Authenticatable
{
    use HasApiTokens;

    protected $primaryKey = 'student_id';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'student_id',
        'title_id',
        'surname',
        'first_name',
        'other_name',
        'gender_id',
        'email',
        'phone_number',
        'address',
        'password',
        'department_id',
        'program_id',
        'program_mode_id',
        'level_id',
        'status_id',
        'last_login',
        'created_by',
        'updated_by',
    ];
    const DEFAULT_PASSPORT = 'default.png';
    protected $hidden = ['password'];
    protected $casts = [
        'password' => 'hashed',
        'last_login' => 'datetime',
    ];

    public function title()
    {
        return $this->belongsTo(SetupTitle::class, 'title_id', 'title_id');
    }

    public function gender()
    {
        return $this->belongsTo(SetupGender::class, 'gender_id', 'gender_id');
    }

    public function status()
    {
        return $this->belongsTo(SetupStatus::class, 'status_id', 'status_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'department_id');
    }

    public function program()
    {
        return $this->belongsTo(SetupProgram::class, 'program_id', 'program_id');
    }

    public function programMode()
    {
        return $this->belongsTo(SetupProgramMode::class, 'program_mode_id', 'program_mode_id');
    }

    public function level()
    {
        return $this->belongsTo(SetupLevel::class, 'level_id', 'level_id');
    }

    public function courseStudents()
    {
        return $this->hasMany(CourseStudent::class, 'student_id', 'student_id');
    }
}
