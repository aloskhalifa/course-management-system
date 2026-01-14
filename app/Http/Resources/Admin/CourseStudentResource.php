<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseStudentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'registrationId' => $this->course_student_id,
            'course' => [
                'courseId' => $this->courseDepartment?->course_id,
                'courseCode' => $this->courseDepartment?->course?->course_code,
                'courseTitle' => $this->courseDepartment?->course?->course_title,
                'courseUnit' => $this->courseDepartment?->course_unit,
            ],
            'academicSemester' => [
                'academicSemesterId' => $this->academic_semester_id,
                'session' => $this->academicSemester?->session?->session_year,
                'semester' => $this->academicSemester?->semester?->semester_name,
            ],
            'student' => [
                'id' => $this->student_id,
                'name' => $this->student?->surname . ' ' . $this->student?->first_name,
                'createdBy' => $this->created_by,
                'updatedBy' => $this->updated_by,
                'createdAt' => $this->created_at->format('Y-m-d H:i:s'),
                'updatedAt' => $this->updated_at->format('Y-m-d H:i:s'),
            ],
        ];
    }
}
