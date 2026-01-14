<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setup\SetupStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SetupStatusSeeder extends Seeder
{
    //Run the database seeds.
    public function run(): void
    {
        $statuses = [
            ['status_name' => 'ACTIVE'],
            ['status_name' => 'SUSPENDED'],
            ['status_name' => 'INACTIVE'],
            ['status_name' => 'REGISTERED'],
            ['status_name' => 'COMPLETED']
        ];
        foreach ($statuses as $status) {
            SetupStatus::firstOrCreate($status);
        }
    }
}
