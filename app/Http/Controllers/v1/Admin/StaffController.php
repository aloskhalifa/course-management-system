<?php

namespace App\Http\Controllers\v1\Admin;

use App\Models\Admin\Staff;
use Illuminate\Http\Request;
use App\Jobs\StaffRegistrationJob;
use App\Models\Setup\SetupCounter;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use App\Services\Cache\ClearCacheService;
use App\Http\Resources\Staff\StaffResources;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $cursor = $request->get('cursor', 'first_page');
        $cacheKey = "staff_list_{$cursor}";

        $staffData = Cache::tags(['staff_list'])->flexible(
            $cacheKey,
            [now()->addMonths(1), null],
            function () {
                return Staff::with([
                    'title:title_id,title_name',
                    'gender:gender_id,gender_name',
                    'status:status_id,status_name',
                    'department:department_id,department_name',
                ])
                ->where('staff_id', '!=', auth('staff')->id())
                ->orderBy('surname', 'asc')
                ->cursorPaginate(30);
            }
        );

        if ($staffData->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No staff found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => StaffResources::collection($staffData),
            'pagination' => [
                'nextCursor' => $staffData->nextCursor()?->encode(),
                'previousCursor' => $staffData->previousCursor()?->encode(),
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
            'email' => 'required|string|email|unique:staff,email',
            'phoneNumber' => ['required', 'string', 'unique:staff,phone_number', 'regex:/^\+?[1-9]\d{1,14}$/',],
            'address' => 'required|string',
            'departmentId' => 'nullable|integer|exists:departments,department_id',
            'roleId' => 'required|integer|exists:roles,id',
        ]);

        $createdBy = auth('staff')->id() ?? 'SYSTEM';
        StaffRegistrationJob::dispatch($validated, $createdBy);

        return response()->json([
            'success' => true,
            'message' => 'Staff registration successful',
        ], 201);
    }

    public function show(string $id)
    {
        $staffData = Cache::remember("staff_profile_{$id}", now()->addMonths(1), function () use ($id) {
            return Staff::with([
                'title:title_id,title_name',
                'gender:gender_id,gender_name',
                'status:status_id,status_name',
                'department:department_id,department_name',
            ])->findorFail($id);
        });

        return response()->json([
            'success' => true,
            'data' => new StaffResources($staffData)
        ]);
    }

    public function update(Request $request, string $id)
    {
        $staff = Staff::findorFail($id);
        if (!$staff) {
            return response()->json([
                'success' => false,
                'message' => 'Staff not found'
            ], 404);
        }

        $validated = $request->validate([
            'titleId' => 'required|int|exists:setup_titles,title_id',
            'surname' => ['required', 'string', 'regex:/^[A-Za-z\s\'-]+$/', 'min:2', 'max:50'],
            'firstName' => ['required', 'string', 'regex:/^[A-Za-z\s\'-]+$/', 'min:2', 'max:50'],
            'otherName' => ['nullable', 'string', 'regex:/^[A-Za-z\s\'-]+$/', 'min:2', 'max:50'],
            'genderId' => 'required|int|exists:setup_genders,gender_id',
            'email' => 'required|string|email|unique:staff,email,' . $id . ',staff_id',
            'phoneNumber' => ['required', 'string', 'unique:staff,phone_number,' . $id . ',staff_id', 'regex:/^\+?[1-9]\d{1,14}$/',],
            'address' => 'required|string',
            'departmentId' => 'nullable|string|exists:departments,department_id',
            'roleId' => 'required|integer|exists:roles,id',
            'statusId' => 'required|integer|exists:setup_statuses,status_id'
        ]);

        $staff->update([
            'title_id' => $validated['titleId'],
            'surname' => strtoupper($validated['surname']),
            'first_name' => strtoupper($validated['firstName']),
            'other_name' => strtoupper($validated['otherName']),
            'gender_id' => $validated['genderId'],
            'email' => strtolower($validated['email']),
            'phone_number' => $validated['phoneNumber'],
            'address' => $validated['address'],
            'department_id' => $validated['departmentId'],
            'status_id' => $validated['statusId'],
            'updated_by' => auth('staff')->id() ?? 'SYSTEM'
        ]);

        $role = Role::findById($validated['roleId'], 'staff');
        $staff->syncRoles($role);

        ClearCacheService::clearAllCaches("staff_list");
        Cache::forget("staff_profile_{$id}");

        return response()->json([
            'success' => true,
            'message' => 'Staff updated successfully',
        ]);
    }
}
