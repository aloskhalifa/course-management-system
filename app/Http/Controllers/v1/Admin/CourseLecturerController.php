<?php

namespace App\Http\Controllers\v1\Admin;

use App\Models\Admin\Staff;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\CourseLecturer;
use App\Http\Resources\Admin\CourseLecturerResource;
use App\Http\Resources\Admin\StaffWithCoursesResource;

class CourseLecturerController extends Controller
{
    public function index()
{
    $lecturers = Staff::with(['courseLecturers.course'])
        ->whereHas('courseLecturers')
        ->cursorPaginate(30);

    if ($lecturers->isEmpty()) {
        return response()->json([
            'success' => false,
            'message' => 'No lecturer found',
        ], 404);
    }

    return response()->json([
        'success' => true,
        'data' => StaffWithCoursesResource::collection($lecturers),
        'pagination' => [
            'perPage' => $lecturers->perPage(),
            'nextPageUrl' => $lecturers->nextPageUrl(),
        ],
    ]);
}

    public function store(Request $request)
    {
        $request->validate([
            'courseId' => ['required', 'integer', 'exists:courses,course_id'],
            'staffId' => ['required', 'string', 'exists:staff,staff_id']
        ]);

        $alreadyExists = CourseLecturer::where('course_id', $request->courseId)
            ->where('staff_id', $request->staffId)
            ->exists();

        if ($alreadyExists) {
            return response()->json([
                'success' => false,
                'message' => 'Course lecturer already exists',
            ], 422);
        }

        CourseLecturer::firstOrCreate([
            'course_id' => $request->courseId,
            'staff_id' => $request->staffId,
            'created_by' => auth('staff')->id() ?? null
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Course lecturer created',
        ], 201);
    }

    public function show(string $id)
    {
        $lecturer = CourseLecturer::with([
            'course',
            'staff',
        ])->find($id);

        if (!$lecturer) {
            return response()->json([
                'success' => false,
                'message' => 'Course lecturer not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new CourseLecturerResource($lecturer),
        ]);
    }

    public function update(Request $request, string $id)
    {
        $course = CourseLecturer::find($id);
        if (!$course) {
            return response()->json([
                'success' => false,
                'message' => 'Course lecturer not found'
            ], 404);
        }

        $request->validate([
            'courseId' => ['required', 'integer', 'exists:courses,course_id'],
            'staffId' => ['required', 'string', 'exists:staff,staff_id']
        ]);

        $alreadyExists = CourseLecturer::where('course_id', $request->courseId)
            ->where('staff_id', $request->staffId)
            ->where('course_lecturer_id', '!=', $id)
            ->exists();

        if ($alreadyExists) {
            return response()->json([
                'success' => false,
                'message' => 'Course lecturer already exists',
            ], 422);
        }

        $course->update([
            'course_id' => $request->courseId,
            'staff_id' => $request->staffId,
            'updated_by' => auth('staff')->id() ?? null
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Course lecturer updated',
        ]);
    }
}
