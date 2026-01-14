<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseLecturerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'staff' => [
                'id' => $this->staff_id,
                'name' => $this->staff?->surname . ' ' . $this->staff?->first_name,
                'department' => $this->staff?->department?->department_name,
                'status' => $this->staff?->status?->status_name,
                'courses' => [
                    'id' => $this->course_id,
                    'title' => $this->course?->course_title,
                ],
            ],
            'createdBy' => $this->created_by,
            'updatedBy' => $this->updated_by,
            'createdAt' => optional($this->created_at)->format('Y-m-d H:i:s'),
            'updatedAt' => optional($this->updated_at)->format('Y-m-d H:i:s'),
        ];
    }
}
