<?php

namespace Database\Seeders;

use App\Models\Setup\SetupLevel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SetupLevelSeeder extends Seeder
{
    //Run the database seeds.
    public function run(): void
    {
        $levels = [
            ['level_name' => 'ND1'],
            ['level_name' => 'ND2'],
            ['level_name' => 'ND3'],
            ['level_name' => 'HND1'],
            ['level_name' => 'HND2']
        ];
        foreach ($levels as $level) {
            SetupLevel::firstOrCreate($level);
        }
    }
}
