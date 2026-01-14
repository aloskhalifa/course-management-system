<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class StaffWithCoursesResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'staff' => [
                'id' => $this->staff_id,
                'surname' => $this->surname,
                'firstName' => $this->first_name,
                'email' => $this->email,
                'department' => [
                    'id' => $this->department_id,
                    'name' => $this->department?->department_name,
                ],
                'status' => [
                    'id' => $this->status_id,
                    'name' => $this->status?->status_name,
                ],
                'courses' => $this->courseLecturers->map(function ($courseLecturer) {
                    return [
                        'id' => $courseLecturer->course_id,
                        'code' => $courseLecturer->course?->course_code,
                        'title' => $courseLecturer->course?->course_title,
                        'createdAt' => $courseLecturer->created_at?->format('Y-m-d H:i:s'),
                        'updatedAt' => $courseLecturer->updated_at?->format('Y-m-d H:i:s'),
                    ];
                })
            ],
        ];
    }
}
