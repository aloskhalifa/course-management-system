<?php

namespace App\Http\Controllers\v1\Admin;

use Illuminate\Http\Request;
use App\Models\Setup\SetupCounter;
use App\Http\Controllers\Controller;
use App\Models\Admin\ProgramModeLevel;
use App\Http\Resources\Admin\ProgramModeLevelResource;

class ProgramModeLevelController extends Controller
{
    public function index()
    {
        $programModeLevel = ProgramModeLevel::with([
            'programMode:program_mode_id,program_mode_name',
            'level:level_id,level_name',
        ])->cursorPaginate(30);
        if ($programModeLevel->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No record found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => ProgramModeLevelResource::collection($programModeLevel),
            'pagination' => [
                'perPage' => $programModeLevel->perPage(),
                'nextPageUrl' => $programModeLevel->nextPageUrl(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'programModeId' => ['required', 'string', 'exists:setup_program_modes,program_mode_id'],
            'levelId' => ['required', 'string', 'exists:setup_levels,level_id'],
        ]);

        $programModeLevelId = SetupCounter::generateCustomId('PROGMODELVL');
        ProgramModeLevel::updateOrCreate([
            'program_mode_level_id' => $programModeLevelId,
            'program_mode_id' => $request->programModeId,
            'level_id' => $request->levelId,
            'created_by' => auth('staff')->id() ?? null
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Program mode level registered',
        ]);
    }

    public function update(Request $request, string $id)
    {
        $programModeLevel = ProgramModeLevel::find($id);
        if (!$programModeLevel) {
            return response()->json([
                'success' => false,
                'message' => 'No record found'
            ], 404);
        }

        $programModeLevel->validate([
            'programModeId' => ['required', 'string', 'exists:setup_program_modes,program_mode_id'],
            'levelId' => ['required', 'string', 'exists:setup_levels,level_id'],
        ]);

        ProgramModeLevel::update([
            'program_mode_id' => $request->programModeId,
            'level_id' => $request->levelId,
            'updated_by' => auth('staff')->id() ?? null
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Program mode level updated',
        ]);
    }
}
