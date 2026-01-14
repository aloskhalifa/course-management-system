<?php

namespace App\Http\Controllers\v1\Admin;

use Illuminate\Http\Request;
use App\Models\Admin\Faculty;
use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\FacultyResource;

class FacultyController extends Controller
{
    public function index()
    {
        $faculty = Faculty::select('*')->cursorPaginate(30);
        if ($faculty->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No faculty found'
            ], 404);
        }
        return response()->json([
            'success' => true,
            'data' => FacultyResource::collection($faculty),
            'pagination' => [
                'perPage' => $faculty->perPage(),
                'nextPageUrl' => $faculty->nextPageUrl(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'facultyName' => ['required', 'string', 'regex:/^[A-Za-z\s\'-]+$/', 'min:2', 'max:100', 'unique:faculties,faculty_name'],
        ]);

        Faculty::create([
            'faculty_name' => strtoupper($request->facultyName),
            'created_by' => auth('staff')->id() ?? null
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Faculty created successfully',
        ]);
    }

    public function show(string $id)
    {
        $faculty = Faculty::find($id);
        if (!$faculty) {
            return response()->json([
                'success' => false,
                'message' => 'Faculty not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new FacultyResource($faculty)
        ]);
    }

    public function update(Request $request, string $id)
    {
        $faculty = Faculty::find($id);
        if (!$faculty) {
            return response()->json([
                'success' => false,
                'message' => 'Faculty not found'
            ], 404);
        }

        $request->validate([
            'facultyName' => ['required', 'string', 'regex:/^[A-Za-z\s\'-]+$/', 'min:2', 'max:50', 'unique:faculties,faculty_name,' . $id . ',faculty_id'],
        ]);

        $faculty->update([
            'faculty_name' => strtoupper($request->facultyName),
            'updated_by' => auth('staff')->id() ?? null
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Faculty updated successfully',
        ]);
    }
}
