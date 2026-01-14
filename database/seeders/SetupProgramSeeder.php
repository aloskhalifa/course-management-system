<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setup\SetupProgram;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SetupProgramSeeder extends Seeder
{ 
    public function run(): void
    {
        $programModes = [
            ['program_name' => 'ND'],
            ['program_name' => 'HND']
        ];
        foreach ($programModes as $programMode) {
            SetupProgram::firstOrCreate($programMode);
        }
    }
}
