<?php

namespace App\Models\Admin;

use App\Models\Admin\Course;
use App\Models\Admin\Department;
use App\Models\Setup\SetupTitle;
use App\Models\Setup\SetupGender;
use App\Models\Setup\SetupStatus;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Admin\CourseLecturer;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Staff extends Authenticatable
{
    use HasApiTokens, HasRoles, Notifiable;

    protected $primaryKey = 'staff_id';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'staff_id',
        'title_id',
        'surname',
        'first_name',
        'other_name',
        'gender_id',
        'email',
        'phone_number',
        'address',
        'password',
        'status_id',
        'department_id',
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

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }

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

    public function courseLecturers()
    {
        return $this->hasMany(CourseLecturer::class, 'staff_id', 'staff_id');
    }

    public function courses()
    {
        return $this->belongsToMany(
            Course::class,
            'course_lecturers',
            'staff_id',
            'course_id',
            'staff_id',
            'course_id'
        )->withTimestamps();
    }
}
