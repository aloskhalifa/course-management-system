<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DepartmentLevelCourseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->dlc_id,
            'department' => [
                'id' => $this->department_id,
                'name' => $this->department?->department_name,
            ],
            'level' => [
                'id' => $this->level_id,
                'name' => $this->level?->level_name,
            ],
            'course' => [
                'id' => $this->course_id,
                'code' => $this->course?->course_code,
                'title' => $this->course?->course_title,
                'unit' => $this->course_unit
            ],
            'academicSemester' => [
                'id' => $this->academic_semester_id,
                'session' => $this->academicSemester?->session?->session_year,
                'semester' => $this->academicSemester?->semester?->semester_name,
            ],
            'createdBy' => $this->created_by,
            'updatedBy' => $this->updated_by,
            'createdAt' => $this->created_at?->format('Y-m-d H:i:s'),
            'updatedAt' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
