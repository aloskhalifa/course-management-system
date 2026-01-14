<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class StudentCourseGroupResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'studentId' => $this->student_id,
            'name'      => $this->surname . " " . $this->first_name,
            'email' => $this->email,
            'program' => [
                'id' => $this->program_id,
                'name' => $this->program?->program_name,
            ],
            'department' => [
                'id' => $this->department_id,
                'name' => $this->department?->department_name,
            ],
            'level' => [
                'id' => $this->level_id,
                'name' => $this->level?->level_name,
            ],
            'status' => [
                'id' => $this->status_id,
                'name' => $this->status?->status_name,
            ],

            'courses' => $this->courseStudents->map(function ($cs) {
                return [
                    'courseId' => $cs->course_id,
                    'courseCode' => $cs->courseDepartment?->course?->course_code,
                    'courseTitle' => $cs->courseDepartment?->course?->course_title,
                    'courseUnit' => $cs->courseDepartment?->course_unit,
                    'session' => $cs->academicSemester?->session?->session_year,
                    'semester' => $cs->academicSemester?->semester?->semester_name,
                    'createdAt' => $cs->created_at?->format('Y-m-d H:i:s'),
                    'updatedAt' => $cs->updated_at?->format('Y-m-d H:i:s'),
                ];
            }),
        ];
    }
}
