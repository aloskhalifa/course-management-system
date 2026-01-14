<?php

namespace Database\Seeders;

use App\Models\Setup\SetupProgramMode;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SetupProgramModeSeeder extends Seeder
{
    //Run the database seeds.
    public function run(): void
    {
        $programModes = [
            ['program_mode_name' => 'FULL TIME'],
            ['program_mode_name' => 'PART TIME']
        ];
        foreach ($programModes as $programMode) {
            SetupProgramMode::firstOrCreate($programMode);
        }
    }
}
