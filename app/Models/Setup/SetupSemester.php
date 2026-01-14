<?php

namespace App\Models\Setup;

use App\Models\Admin\AcademicSemester;
use Illuminate\Database\Eloquent\Model;

class SetupSemester extends Model
{
    protected $fillable = ['semester_name'] ;

    public function academicSemesters()
    {
        return $this->hasMany(AcademicSemester::class, 'semester_id', 'semester_id');
    }
}
