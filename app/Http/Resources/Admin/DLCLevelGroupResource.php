<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DLCLevelGroupResource extends JsonResource 
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array 
    {
        return [
            'level' => [
                'id' => $this->first()->level_id,
                'name' => $this->first()->level->level_name,
            ],
            'departments' => $this->groupBy('department_id')->map(function ($departmentCourses) {
                return [
                    'id' => $departmentCourses->first()->department_id,
                    'name' => $departmentCourses->first()->department->department_name,
                    'courses' => $departmentCourses->map(function ($course) {
                        return [
                            'id' => $course->dlc_id,
                            'course' => [
                                'id' => $course->course_id,
                                'code' => $course->course->course_code,
                                'title' => $course->course->course_title,
                                'unit' => $course->course_unit,
                                'session' => $course->academicSemester->session->session_year,
                                'semester' => $course->academicSemester->semester->semester_name,
                            ],
                            'createdBy' => $course->created_by,
                            'updatedBy' => $course->updated_by,
                            'createdAt' => $course->created_at->format('Y-m-d H:i:s'),
                            'updatedAt' => $course->updated_at->format('Y-m-d H:i:s'),
                        ];
                    }),
                ];
            }),
        ];
    }
}

