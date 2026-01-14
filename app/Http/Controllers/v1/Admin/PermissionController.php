<?php

namespace App\Http\Controllers\v1\Admin;

use App\Models\Admin\Staff;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    public function assignDirectPermissions(Request $request, $staffId)
    {
        $request->validate([
            'permissions' => 'required|array|min:1',
            'permissions.*' => 'integer|exists:permissions,id',
        ]);

        $staff = Staff::findOrFail($staffId);

        $permissions = Permission::whereIn('id', $request->permissions)
            ->where('guard_name', 'staff')
            ->get();

        $staff->syncPermissions($permissions);

        return response()->json([
            'success' => true,
            'message' => 'Direct permissions assigned successfully.',
        ]);
    }

    public function revokeDirectPermissions(Request $request, $staffId)
    {
        $request->validate([
            'permissions' => 'required|array|min:1',
            'permissions.*' => 'integer|exists:permissions,id',
        ]);

        $staff = Staff::findOrFail($staffId);

        $permissions = Permission::whereIn('id', $request->permissions)
            ->where('guard_name', 'staff')
            ->get();

        $staff->revokePermissionTo($permissions);

        return response()->json([
            'success' => true,
            'message' => 'Direct permissions revoked successfully.',
        ]);
    }
}
