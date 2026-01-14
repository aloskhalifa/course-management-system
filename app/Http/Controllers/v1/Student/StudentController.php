<?php

namespace App\Http\Controllers\v1\Student;

use Illuminate\Http\Request;
use App\Models\Student\Student;
use App\Models\Setup\SetupCounter;
use App\Http\Controllers\Controller;
use App\Jobs\StudentRegistrationJob;
use Illuminate\Support\Facades\Cache;
use App\Services\Cache\ClearCacheService;
use App\Http\Resources\Student\StudentResources;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $cursor = $request->get('cursor', 'first_page');
        $cacheKey = "student_list_{$cursor}";

        $students = Cache::tags(['student_list'])->flexible(
            $cacheKey,
            [now()->addMonths(1), null],
            function () {
                return Student::with([
                    'title:title_id,title_name',
                    'gender:gender_id,gender_name',
                    'department:department_id,department_name',
                    'program:program_id,program_name',
                    'programMode:program_mode_id,program_mode_name',
                    'level:level_id,level_name',
                    'status:status_id,status_name'
                ])
                    ->orderBy('surname', 'asc')
                    ->cursorPaginate(30);
            }
        );

        if ($students->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No record found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => StudentResources::collection($students),
            'pagination' => [
                'nextCursor' => $students->nextCursor()?->encode(),
                'previousCursor' => $students->previousCursor()?->encode(),
            ],
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titleId' => 'required|int|exists:setup_titles,title_id',
            'surname' => ['required', 'string', 'regex:/^[A-Za-z\s\'-]+$/', 'min:2', 'max:50'],
            'firstName' => ['required', 'string', 'regex:/^[A-Za-z\s\'-]+$/', 'min:2', 'max:50'],
            'otherName' => ['nullable', 'string', 'regex:/^[A-Za-z\s\'-]+$/', 'min:2', 'max:50'],
            'genderId' => 'required|int|exists:setup_genders,gender_id',
            'email' => 'required|string|email|unique:students,email',
            'phoneNumber' => ['required', 'string', 'unique:students,phone_number'],
            'address' => 'required|string',
            'departmentId' => 'required|string|exists:departments,department_id',
            'programId' => 'required|string|exists:setup_programs,program_id',
            'programModeId' => 'required|string|exists:setup_program_modes,program_mode_id',
            'levelId' => 'required|string|exists:setup_levels,level_id'
        ]);

        $studentId = SetupCounter::generateCustomId('STUD');
        StudentRegistrationJob::dispatch($studentId, $validated, auth('staff')->id());

        return response()->json([
            'success' => true,
            'message' => 'Student registered',
        ], 201);
    }

    public function show(string $id)
    {
        $student = Cache::remember("student_profile_{$id}", now()->addMonths(1), function () use ($id) {
            return Student::with([
                'title:title_id,title_name',
                'gender:gender_id,gender_name',
                'department:department_id,department_name',
                'program:program_id,program_name',
                'programMode:program_mode_id,program_mode_name',
                'level:level_id,level_name',
                'status:status_id,status_name'
            ])->findorFail($id);
        });

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new StudentResources($student)
        ], 200);
    }

    public function update(Request $request, string $id)
    {
        $student = Student::findorFail($id);
        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student not found'
            ], 404);
        }

         $validated = $request->validate([
            'titleId' => 'required|integer|exists:setup_titles,title_id',
            'surname' => ['required', 'string', 'regex:/^[A-Za-z\s\'-]+$/', 'min:2', 'max:50'],
            'firstName' => ['required', 'string', 'regex:/^[A-Za-z\s\'-]+$/', 'min:2', 'max:50'],
            'otherName' => ['nullable', 'string', 'regex:/^[A-Za-z\s\'-]+$/', 'min:2', 'max:50'],
            'genderId' => 'required|int|exists:setup_genders,gender_id',
            'email' => 'required|string|email|unique:students,email,' . $id . ',student_id',
            'phoneNumber' => ['required', 'string', 'unique:students,phone_number,' . $id . ',student_id', 'regex:/^\+?[1-9]\d{1,14}$/'],
            'address' => 'required|string',
            'departmentId' => 'required|integer|exists:departments,department_id',
            'programId' => 'required|integer|exists:setup_programs,program_id',
            'programModeId' => 'required|integer|exists:setup_program_modes,program_mode_id',
            'levelId' => 'required|integer|exists:setup_levels,level_id',
            'statusId' => 'required|integer|exists:setup_statuses,status_id'
        ]);

        $student->update([
            'title_id' => $validated['titleId'],
            'surname' => strtoupper($validated['surname']),
            'first_name' => strtoupper($validated['firstName']),
            'other_name' => strtoupper($validated['otherName']),
            'gender_id' => $validated['genderId'],
            'email' => strtolower($validated['email']),
            'phone_number' => $validated['phoneNumber'],
            'address' => $validated['address'],
            'department_id' => $validated['departmentId'],
            'program_id' => $validated['programId'],
            'program_mode_id' => $validated['programModeId'],
            'level_id' => $validated['levelId'],
            'status_id' => $validated['statusId'],
            'updated_by' => auth('staff')->id() ?? null
        ]);

        ClearCacheService::clearAllCaches("student_list");
        Cache::forget("student_profile_{$id}");

        return response()->json([
            'success' => true,
            'message' => 'Student updated',
        ]);
    }
}
