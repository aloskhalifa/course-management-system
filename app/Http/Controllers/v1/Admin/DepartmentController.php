<?php

namespace App\Http\Controllers\v1\Admin;

use Illuminate\Http\Request;
use App\Models\Admin\Department;
use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\DepartmentResource;

class DepartmentController extends Controller
{
    public function index()
    {
        $department = Department::select('*')->with(['faculty:faculty_id,faculty_name'])->cursorPaginate(30);
        if ($department->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No department found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => DepartmentResource::collection($department),
            'pagination' => [
                'perPage' => $department->perPage(),
                'nextPageUrl' => $department->nextPageUrl(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'departmentName' => ['required', 'string', 'regex:/^[A-Za-z\s\'-]+$/', 'min:2', 'max:100', 'unique:departments,department_name'],
            'facultyId' => 'required|string|exists:faculties,faculty_id',
        ]);

        Department::create([
            'department_name' => strtoupper($request->departmentName),
            'faculty_id' => $request->facultyId,
            'created_by' => auth('staff')->id() ?? null
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Department created successfully',
        ]);
    }

    public function show(string $id)
    {
        $department = Department::find($id)->with(['faculty:faculty_id,faculty_name']);
        if (!$department) {
            return response()->json([
                'success' => false,
                'message' => 'Department not found'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => new DepartmentResource($department)
        ]);
    }

    public function update(Request $request, string $id)
    {
        $department = Department::find($id);
        if (!$department) {
            return response()->json([
                'success' => false,
                'message' => 'Department not found'
            ], 404);
        }

        $request->validate([
            'departmentName' => ['required', 'string', 'regex:/^[A-Za-z\s\'-]+$/', 'min:2', 'max:100', 'unique:departments,department_name,' . $id . ',department_id'],
            'facultyId' => 'required|string|exists:faculties,faculty_id',
        ]);

        $department->update([
            'department_name' => strtoupper($request->departmentName),
            'faculty_id' => $request->facultyId,
            'updated_by' => auth('staff')->id() ?? null
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Department updated successfully',
        ]);
    }
}
