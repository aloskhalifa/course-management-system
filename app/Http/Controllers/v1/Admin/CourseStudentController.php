<?php

namespace App\Http\Controllers\v1\Admin;

use App\Models\Student\Student;
use Illuminate\Http\Request;
use App\Models\Admin\CourseStudent;
use App\Http\Controllers\Controller;
use App\Models\Admin\DepartmentLevelCourse;
use App\Http\Resources\Admin\CourseStudentResource;
use App\Http\Resources\Admin\StudentCourseGroupResource;

class CourseStudentController extends Controller
{
    public function index()
    {
        $courses = Student::with([
            'courseStudents.courseDepartment',
            'courseStudents.academicSemester.session',
            'courseStudents.academicSemester.semester',
        ])
            ->whereHas('courseStudents')
            ->cursorPaginate(30);
        if ($courses->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No record found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => StudentCourseGroupResource::collection($courses),
            'pagination' => [
                'perPage' => $courses->perPage(),
                'nextPageUrl' => $courses->nextPageUrl(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'courseIds'            => ['required', 'array', 'min:1'],
            'courseIds.*'          => ['required', 'integer', 'distinct', 'exists:department_level_courses,course_id'],
            'academicSemesterId'   => ['required', 'integer', 'exists:academic_semesters,academic_semester_id'],
        ]);

        $student = auth('student')->user();
        $invalidCourses = DepartmentLevelCourse::whereIn('course_id', $validated['courseIds'])
            ->where(function ($query) use ($student) {
                $query->where('department_id', '!=', $student->department_id)
                    ->orWhere('level_id', '!=', $student->level_id);
            })
            ->exists();
        if ($invalidCourses) {
            return response()->json([
                'success' => false,
                'message' => 'Please select only courses assigned to your level',
            ], 422);
        }

        $alreadyRegistered = CourseStudent::where('student_id', $student->student_id)
            ->where('academic_semester_id', $validated['academicSemesterId'])
            ->whereIn('course_id', $validated['courseIds'])
            ->pluck('course_id')
            ->toArray();

        $newCourseIds = array_diff($validated['courseIds'], $alreadyRegistered);

        if (empty($newCourseIds)) {
            return response()->json([
                'success' => false,
                'message' => 'All selected courses are already registered',
            ], 422);
        }

        $registrations = array_map(function ($courseId) use ($validated, $student) {
            return [
                'student_id' => $student->student_id,
                'course_id' => $courseId,
                'academic_semester_id' => $validated['academicSemesterId'],
                'created_by' => $student->student_id,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }, $newCourseIds);

        CourseStudent::insert($registrations);

        return response()->json([
            'success' => true,
            'message' => "Course registration sucessfull",
        ], 201);
    }

    public function show(string $id)
    {
        $course = CourseStudent::with([
            'student',
            'courseDepartment.course',
            'academicSemester.session',
            'academicSemester.semester',
        ])->find($id);

        if (!$course) {
            return response()->json([
                'success' => false,
                'message' => 'Course registration not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new CourseStudentResource($course),
        ]);
    }

    public function fetchAllByStudent(string $studentId)
    {
        $courses = Student::with([
            'courseStudents.courseDepartment',
            'courseStudents.academicSemester.session',
            'courseStudents.academicSemester.semester',
        ])
            ->whereHas('courseStudents')
            ->where('student_id', $studentId)
            ->cursorPaginate(30);
        if (empty($courses->items())) {
            return response()->json([
                'success' => false,
                'message' => 'No record found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => StudentCourseGroupResource::collection($courses),
            'pagination' => [
                'perPage' => $courses->perPage(),
                'nextPageUrl' => $courses->nextPageUrl(),
            ],
        ]);
    }
}
