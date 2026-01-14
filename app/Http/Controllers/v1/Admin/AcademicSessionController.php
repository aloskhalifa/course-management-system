<?php

namespace App\Http\Controllers\v1\Admin;

use Illuminate\Http\Request;
use App\Models\Setup\SetupSemester;
use App\Http\Controllers\Controller;
use App\Models\Admin\AcademicSession;
use App\Models\Admin\AcademicSemester;
use App\Http\Resources\Admin\AcademicSessionResource;
use App\Http\Resources\Admin\AcademicSemesterResource;

class AcademicSessionController extends Controller
{
    public function index()
    {
        $academicSession = AcademicSession::with([
            'status:status_id,status_name',
        ])->cursorPaginate(30);

        if ($academicSession->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No academic session found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => AcademicSessionResource::collection($academicSession),
            'pagination' => [
                'perPage' => $academicSession->perPage(),
                'nextPageUrl' => $academicSession->nextPageUrl(),
            ],
        ]);
    }

    public function show(string $id)
    {
        $academicSemesters = AcademicSemester::with([
            'session:session_id,session_year',
            'semester:semester_id,semester_name'
        ])->where('session_id', $id)->get();

        if ($academicSemesters->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Academic semesters not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => AcademicSemesterResource::collection($academicSemesters),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'sessionYear' => [
                'required',
                'string',
                'regex:/^\d{4}\/\d{4}$/',
                'unique:academic_sessions,session_year',
            ],
        ]);

        $activeSessionExists = AcademicSession::where('status_id', 1)->exists();
        if ($activeSessionExists) {
            return response()->json([
                'success' => false,
                'message' => 'Active academic session still in progress!',
            ], 422);
        }

        $session = AcademicSession::create([
            'session_year' => $request->sessionYear,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addYear()->toDateString(),
            'created_by' => auth('staff')->id() ?? null,
        ]);

        $semesters = SetupSemester::all();
        foreach ($semesters as $sem) {
            AcademicSemester::create([
                'session_id'  => $session->session_id,
                'semester_id' => $sem->semester_id,
                'created_by'  => auth('staff')->id(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Academic session created',
        ], 201);
    }

    public function update(Request $request, string $id)
    {
        $academicSession = AcademicSession::find($id);
        if (!$academicSession) {
            return response()->json([
                'success' => false,
                'message' => 'Academic session not found'
            ], 404);
        }

        $request->validate([
            'statusId' => [
                'required',
                'integer',
                'exists:setup_statuses,status_id',
            ],
        ]);

        if ($request->statusId == 1) {
            $activeSessionExists = AcademicSession::where('status_id', 1)
                ->where('session_id', '!=', $id)
                ->exists();
            if ($activeSessionExists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Active academic session still in progress!',
                ], 422);
            }
        }

        $academicSession->update([
            'status_id' => $request->statusId,
            'updated_by' => auth('staff')->id() ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Academic session updated',
        ]);
    }
}
