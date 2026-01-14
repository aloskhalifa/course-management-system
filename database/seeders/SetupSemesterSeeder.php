<?php

namespace Database\Seeders;

use App\Models\Setup\SetupSemester;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SetupSemesterSeeder extends Seeder
{
    //Run the database seeds.
    public function run(): void
    {
        $semesters = [
            ['semester_name' => 'FIRST SEMESTER'],
            ['semester_name' => 'SECOND SEMESTER']
        ];
        foreach ($semesters as $semester) {
            SetupSemester::firstOrCreate($semester);
        }
    }
}
