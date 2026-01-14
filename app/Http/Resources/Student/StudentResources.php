<?php

namespace App\Http\Resources\Student;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentResources extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        return [
            'student' => [
                'id' => $this->student_id,
                'surname' => $this->surname,
                'firstName' => $this->first_name,
                'otherName' => $this?->other_name,
                'passport' => [
                'passportUrl' => $this->passport ? Storage::url("passports/studentPictures/{$this->passport}") : null],
                'email' => $this->email,
                'phoneNumber' => $this->phone_number,
                'address' => $this->address,
                'title' => [
                    'titleId' => $this->title_id,
                    'titleName' => $this->title?->title_name,
                ],
                'gender' => [
                    'genderId' => $this->gender_id,
                    'genderName' => $this->gender?->gender_name,
                ],
                'department' => [
                    'departmentId' => $this->department_id,
                    'departmentName' => $this->department?->department_name,
                ],
                'program' => [
                    'programId' => $this->program_id,
                    'programName' => $this->program?->program_name,
                ],
                'programMode' => [
                    'programModeId' => $this->program_mode_id,
                    'programModeName' => $this->programMode?->program_mode_name,
                ],
                'level' => [
                    'levelId' => $this->level_id,
                    'levelName' => $this->level?->level_name,
                ],
                'status' => [
                    'statusId' => $this->status_id,
                    'statusName' => $this->status?->status_name,
                ],
            ],
            'createdBy' => $this->created_by,
            'lastLogin' => $this->last_login?->diffForHumans(),
            'createdAt' => $this->created_at->format('Y-m-d H:i:s'),
            'updatedAt' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}
