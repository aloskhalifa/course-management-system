<?php

namespace App\Http\Controllers\v1\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\DepartmentLevelCourse;
use App\Http\Resources\Admin\DLCLevelGroupResource;
use App\Http\Resources\Admin\DepartmentLevelCourseResource;

class DepartmentLevelCourseController extends Controller
{
    public function index()
    {
        $courses = DepartmentLevelCourse::with([
            'course',
            'department',
            'level',
            'academicSemester.session',
            'academicSemester.semester',
        ])->cursorPaginate(30);

        if ($courses->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No department level courses found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => DepartmentLevelCourseResource::collection($courses),
            'pagination' => [
                'perPage' => $courses->perPage(),
                'nextPageUrl' => $courses->nextPageUrl(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'departmentId' => ['required', 'integer', 'exists:departments,department_id'],
            'levelId' => ['required', 'integer', 'exists:setup_levels,level_id'],
            'courseId' => ['required', 'integer', 'exists:courses,course_id'],
            'courseUnit' => ['required', 'integer', 'min:2', 'max:10'],
            'academicSemesterId' => ['required', 'integer', 'exists:academic_semesters,academic_semester_id']
        ]);

        $alreadyExists = DepartmentLevelCourse::where('department_id', $request->departmentId)
            ->where('level_id', $request->levelId)
            ->where('course_id', $request->courseId)
            ->where('academic_semester_id', $request->academicSemesterId)
            ->exists();

        if ($alreadyExists) {
            return response()->json([
                'success' => false,
                'message' => 'Department level course already exists',
            ], 422);
        }

        DepartmentLevelCourse::firstOrCreate([
            'department_id' => $request->departmentId,
            'level_id' => $request->levelId,
            'course_id' => $request->courseId,
            'course_unit' => $request->courseUnit,
            'academic_semester_id' => $request->academicSemesterId,
            'created_by' => auth('staff')->id() ?? null
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Department level course created',
        ], 201);
    }

    public function show(string $id)
    {
        $course = DepartmentLevelCourse::with([
            'course',
            'department',
            'level',
            'academicSemester.session',
            'academicSemester.semester',
        ])->find($id);

        if (!$course) {
            return response()->json([
                'success' => false,
                'message' => 'Department level course not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new DepartmentLevelCourseResource($course),
        ]);
    }

    public function findByLevelId(string $levelId)
    {
        $courses = DepartmentLevelCourse::with([
            'course',
            'department',
            'level',
            'academicSemester.session',
            'academicSemester.semester',
        ])
            ->where('level_id', $levelId)
            ->get()
            ->groupBy('level_id');

        if ($courses->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Department level course not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => DLCLevelGroupResource::collection($courses),
        ]);
    }


    public function update(Request $request, string $id)
    {
        $course = DepartmentLevelCourse::find($id);
        if (!$course) {
            return response()->json([
                'success' => false,
                'message' => 'No record found'
            ], 404);
        }

        $request->validate([
            'departmentId' => ['required', 'integer', 'exists:departments,department_id'],
            'levelId' => ['required', 'integer', 'exists:setup_levels,level_id'],
            'courseId' => ['required', 'integer', 'exists:courses,course_id'],
            'courseUnit' => ['required', 'integer', 'min:2', 'max:10'],
            'academicSemesterId' => ['required', 'integer', 'exists:academic_semesters,academic_semester_id']
        ]);

        $alreadyExists = DepartmentLevelCourse::where('department_id', $request->departmentId)
            ->where('level_id', $request->levelId)
            ->where('course_id', $request->courseId)
            ->where('academic_semester_id', $request->academicSemesterId)
            ->where('dlc_id', '!=', $id)
            ->exists();

        if ($alreadyExists) {
            return response()->json([
                'success' => false,
                'message' => 'Department level course already exists',
            ], 422);
        }

        $course->update([
            'department_id' => $request->departmentId,
            'level_id' => $request->levelId,
            'course_id' => $request->courseId,
            'course_unit' => $request->courseUnit,
            'academic_semester_id' => $request->academicSemesterId,
            'updated_by' => auth('staff')->id() ?? null
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Department level course updated',
        ]);
    }
}
