<?php

namespace App\Models\Admin;

use App\Models\Setup\SetupLevel;
use App\Models\Setup\SetupProgramMode;
use Illuminate\Database\Eloquent\Model;

class ProgramModeLevel extends Model
{
    protected $fillable = [
        'program_mode_id',
        'level_id',
        'created_by',
        'updated_by',
    ];

    public function programMode()
    {
        return $this->belongsTo(SetupProgramMode::class, 'program_mode_id', 'program_mode_id');
    }

    public function level()
    {
        return $this->belongsTo(SetupLevel::class, 'level_id', 'level_id');
    }
}
