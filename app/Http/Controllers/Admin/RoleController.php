<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    /**
     * Display a listing of the roles.
     */
    public function index()
    {
        // Only fetch web roles for display, as we synchronize api roles behind the scenes
        $roles = Role::where('guard_name', 'web')->withCount('permissions')->get();
        return view('admin.roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new role.
     */
    public function create()
    {
        // Fetch all web permissions
        $permissions = Permission::where('guard_name', 'web')->get();
        return view('admin.roles.create', compact('permissions'));
    }

    /**
     * Store a newly created role in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name,NULL,id,guard_name,web|max:255',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name'
        ]);

        DB::transaction(function () use ($request) {
            // Create role for both guards
            $roleWeb = Role::firstOrCreate(['name' => $request->name, 'guard_name' => 'web']);
            $roleApi = Role::firstOrCreate(['name' => $request->name, 'guard_name' => 'api']);

            // Assign permissions if provided
            if ($request->has('permissions')) {
                // For web guard
                $webPermissions = Permission::whereIn('name', $request->permissions)
                                            ->where('guard_name', 'web')->get();
                $roleWeb->syncPermissions($webPermissions);

                // For api guard
                $apiPermissions = Permission::whereIn('name', $request->permissions)
                                            ->where('guard_name', 'api')->get();
                $roleApi->syncPermissions($apiPermissions);
            }
        });

        return redirect()->route('admin.roles.index')
            ->with('success', 'Đã tạo vai trò thành công.');
    }

    /**
     * Show the form for editing the specified role.
     */
    public function edit(Role $role)
    {
        if ($role->name === 'admin') {
            return redirect()->route('admin.roles.index')->with('error', 'Không thể chỉnh sửa quyền của Admin bằng giao diện này.');
        }

        $permissions = Permission::where('guard_name', 'web')->get();
        $rolePermissions = DB::table("role_has_permissions")->where("role_has_permissions.role_id", $role->id)
            ->pluck('role_has_permissions.permission_id','role_has_permissions.permission_id')
            ->all();

        return view('admin.roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    /**
     * Update the specified role in storage.
     */
    public function update(Request $request, Role $role)
    {
        if ($role->name === 'admin') {
            return redirect()->route('admin.roles.index')->with('error', 'Không thể chỉnh sửa vai trò Admin.');
        }

        $request->validate([
            'name' => 'required|max:255|unique:roles,name,'.$role->id.',id,guard_name,web',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name'
        ]);

        DB::transaction(function () use ($request, $role) {
            $oldName = $role->name;
            
            // Update web role
            $role->name = $request->name;
            $role->save();

            // Find and update the corresponding API role
            $apiRole = Role::where('name', $oldName)->where('guard_name', 'api')->first();
            if ($apiRole) {
                $apiRole->name = $request->name;
                $apiRole->save();
            } else {
                $apiRole = Role::firstOrCreate(['name' => $request->name, 'guard_name' => 'api']);
            }

            // Sync Permissions
            $permissions = $request->permissions ?? [];
            
            $webPermissions = Permission::whereIn('name', $permissions)->where('guard_name', 'web')->get();
            $role->syncPermissions($webPermissions);

            $apiPermissions = Permission::whereIn('name', $permissions)->where('guard_name', 'api')->get();
            $apiRole->syncPermissions($apiPermissions);
        });

        return redirect()->route('admin.roles.index')
            ->with('success', 'Cập nhật vai trò thành công.');
    }

    /**
     * Remove the specified role from storage.
     */
    public function destroy(Role $role)
    {
        if ($role->name === 'admin') {
            return redirect()->route('admin.roles.index')->with('error', 'Không thể xóa vai trò Admin.');
        }

        DB::transaction(function () use ($role) {
            // Delete API role counterpart
            $apiRole = Role::where('name', $role->name)->where('guard_name', 'api')->first();
            if ($apiRole) {
                $apiRole->delete();
            }
            
            // Delete WEB role
            $role->delete();
        });

        return redirect()->route('admin.roles.index')
            ->with('success', 'Đã xóa vai trò thành công.');
    }
}
