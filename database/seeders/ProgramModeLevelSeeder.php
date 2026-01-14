<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin\ProgramModeLevel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProgramModeLevelSeeder extends Seeder
{
    public function run(): void
    {
        $programModeLevels = [
            ['program_mode_id' => '1', 'level_id' => '1'],
            ['program_mode_id' => '1', 'level_id' => '2'],
            ['program_mode_id' => '1', 'level_id' => '4'],
            ['program_mode_id' => '1', 'level_id' => '5'],
            ['program_mode_id' => '2', 'level_id' => '1'],
            ['program_mode_id' => '2', 'level_id' => '2'],
            ['program_mode_id' => '2', 'level_id' => '3'],
        ];
        foreach ($programModeLevels as $programModeLevel) {
            ProgramModeLevel::firstOrCreate($programModeLevel);
        }
    }
}
