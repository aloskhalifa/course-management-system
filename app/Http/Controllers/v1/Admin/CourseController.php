<?php

namespace App\Http\Controllers\v1\Admin;

use App\Models\Admin\Course;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\CourseResource;

class CourseController extends Controller
{
    public function index()
    {
        $course = Course::with('status:status_id,status_name')->cursorPaginate(30);
        if ($course->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No record found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => CourseResource::collection($course),
            'pagination' => [
                'perPage' => $course->perPage(),
                'nextPageUrl' => $course->nextPageUrl(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'courseCode' => [
                'required',
                'string',
                'regex:/^[A-Za-z0-9\s\'\-]+$/',
                'min:2',
                'max:10',
                'unique:courses,course_code',
            ],
            'courseTitle' => [
                'required',
                'string',
                'regex:/^[A-Za-z\s\'-]+$/',
                'min:2',
                'max:100',
                'unique:courses,course_title',
            ],
        ]);

        Course::create([
            'course_code' => strtoupper($request->courseCode),
            'course_title' => strtoupper($request->courseTitle),
            'created_by' => auth('staff')->id() ?? null
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Course created',
        ]);
    }

    public function show(string $id)
    {
        $course = Course::with('status:status_id,status_name')->find($id);
        if (!$course) {
            return response()->json([
                'success' => false,
                'message' => 'No record found'
            ], 404);
        }
        return response()->json([
            'success' => true,
            'data' => new CourseResource($course)
        ]);
    }

    public function update(Request $request, string $id)
    {
        $course = Course::find($id);
        if (!$course) {
            return response()->json([
                'success' => false,
                'message' => 'Course not found'
            ], 404);
        }

        $request->validate([
            'courseCode' => [
                'required',
                'string',
                'regex:/^[A-Za-z0-9\s\'\-]+$/',
                'min:2',
                'max:10',
                'unique:courses,course_code,' . $id . ',course_id',
            ],
            'courseTitle' => [
                'required',
                'string',
                'regex:/^[A-Za-z\s\'-]+$/',
                'min:2',
                'max:100',
                'unique:courses,course_title,' . $id . ',course_id',
            ],
            'statusId' => [
                'required',
                'integer',
                'exists:setup_statuses,status_id',
            ],
        ]);

        $course->update([
            'course_code' => strtoupper($request->courseCode),
            'course_title' => strtoupper($request->courseTitle),
            'status_id' => $request->statusId,
            'updated_by' => auth('staff')->id() ?? null
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Course updated',
        ]);
    }
}
