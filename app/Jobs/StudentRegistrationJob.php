<?php

namespace App\Jobs;

use App\Models\Student\Student;
use App\Services\Cache\ClearCacheService;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class StudentRegistrationJob implements ShouldQueue
{
    use Queueable;

    //  Create a new job instance.
    public function __construct(protected string $studentId, protected array $data, protected string $admin)
    {}
    
    // Execute the job.
    public function handle(): void
    {
        Student::create([
            'student_id' => $this->studentId,
            'title_id' => $this->data['titleId'],
            'surname' => strtoupper($this->data['surname']),
            'first_name' => strtoupper($this->data['firstName']),
            'other_name' => strtoupper($this->data['otherName']),
            'gender_id' => $this->data['genderId'],
            'email' => strtolower($this->data['email']),
            'phone_number' => $this->data['phoneNumber'],
            'address' => strtoupper($this->data['address']),
            'password' => strtoupper($this->data['surname']),
            'department_id' => $this->data['departmentId'],
            'program_id' => $this->data['programId'],
            'program_mode_id' => $this->data['programModeId'],
            'level_id' => $this->data['levelId'],
            'created_by' => $this->admin ?? null
        ]);

        ClearCacheService::clearAllCaches("student_list");
    }
}
