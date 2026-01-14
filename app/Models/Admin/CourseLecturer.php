<?php

namespace App\Models\Admin;

use App\Models\Admin\Staff;
use Illuminate\Database\Eloquent\Model;

class CourseLecturer extends Model
{
    protected $primaryKey = 'course_lecturer_id';
    protected $fillable = [
        'staff_id',
        'course_id',
        'created_by',
        'updated_by',
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id', 'staff_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id', 'course_id');
    }
}
