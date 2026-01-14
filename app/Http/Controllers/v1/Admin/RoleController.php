<?php

namespace App\Http\Controllers\v1\Admin;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use App\Services\Cache\ClearCacheService;

class RoleController extends Controller
{
    public function index()
    {
        $cacheKey = "role_list";
        $roles = Cache::tags(['role_list'])->flexible($cacheKey,
            [now()->addMonth(), null],
            function () {
                return Role::where('guard_name', 'staff')->orderBy('name', 'asc')->get(['id', 'name']);
            }
        );
        return response()->json([
            'success' => true,
            'data' => $roles
        ], 200);
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'roleName' => [
                'required',
                'string',
                'regex:/^[A-Za-z0-9\s\'\-]+$/',
                'min:2',
                'max:50',
                'unique:roles,name'
            ],
            'permissions' => [
                'required',
                'array',
                'min:1',
            ],
            'permissions.*' => [
                'required',
                'integer',
                'distinct',
                'exists:permissions,id'
            ],
        ]);

        $role = Role::create([
            'name' => $validate['roleName'],
            'guard_name' => 'staff',
        ]);
        $role->syncPermissions($validate['permissions']);

        ClearCacheService::clearAllCaches("role_list");
        
        return response()->json([
            'success' => true,
            'message' => 'Role created successfully',
            'data' => $role,
        ], 201);
    }

    public function update(Request $request, string $id)
    {
        $role = Role::findById($id, 'staff');
        if (!$role) {
            return response()->json([
                'success' => false,
                'message' => 'Role not found'
            ], 404);
        }

        $validate = $request->validate([
            'roleName' => [
                'required',
                'string',
                'regex:/^[A-Za-z0-9\s\'\-]+$/',
                'min:2',
                'max:50',
                'unique:roles,name,' . $id
            ],
            'permissions' => [
                'required',
                'array',
                'min:1',
            ],
            'permissions.*' => [
                'required',
                'integer',
                'distinct',
                'exists:permissions,id'
            ],
        ]);

        $role->update([
            'name' => $validate['roleName'],
        ]);

        $role->syncPermissions($validate['permissions']);

        ClearCacheService::clearAllCaches("role_list");
        
        return response()->json([
            'success' => true,
            'message' => 'Role updated successfully',
            'data' => $role,
        ], 200);
    }
}
