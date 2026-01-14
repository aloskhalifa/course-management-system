<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setup\SetupCounter;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SetupCounterSeeder extends Seeder
{
    public function run(): void
    {
        $counters = [
            ['counter_id' => 'STAFF', 'counter_description' => 'COUNT NUMBER OF STAFF'],
            ['counter_id' => 'STUD', 'counter_description' => 'COUNT NUMBER OF STUDENTS'],
        ];
        foreach ($counters as $counter) {
            SetupCounter::firstOrCreate($counter);
        }
    }
}
