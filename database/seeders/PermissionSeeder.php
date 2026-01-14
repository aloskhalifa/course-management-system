<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['name' => 'manage roles', 'guard_name' => 'staff'],
            ['name' => 'manage staff', 'guard_name' => 'staff'],
            ['name' => 'manage students', 'guard_name' => 'staff'],
            ['name' => 'manage courses', 'guard_name' => 'staff'],
            ['name' => 'manage departments', 'guard_name' => 'staff'],
            ['name' => 'manage faculties', 'guard_name' => 'staff'],
            ['name' => 'manage academic sessions', 'guard_name' => 'staff'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate($permission);
        }
    }
}
 