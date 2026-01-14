<?php

namespace App\Jobs;

use App\Models\Admin\Staff;
use App\Services\LogActivities;
use App\Models\Setup\SetupCounter;
use Spatie\Permission\Models\Role;
use App\Services\Cache\ClearCacheService;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class StaffRegistrationJob implements ShouldQueue
{
    use Queueable;

    //  Create a new job instance.
    public function __construct(
        protected array $data,
        protected string $createdBy
    ) {}

    // Execute the job.
    public function handle(): void
    {
        $staffId = SetupCounter::generateCustomId('STAFF');
        
        $staff = Staff::create([
            'staff_id' => $staffId,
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
            'created_by' => $this->createdBy,
        ]);

        $role = Role::findById($this->data['roleId'], 'staff');
        $staff->assignRole($role);

        LogActivities::activityLog(
            $this->createdBy ?? null,
            'staff',
            'staff_registration',
            'A new staff with STAFFID: ' . $staffId . 'has been registered to the system with ' . $role->name . ' role by STAFFID: ' . $this->createdBy . '.'
        );

        ClearCacheService::clearAllCaches("staff_list");
    }
}
