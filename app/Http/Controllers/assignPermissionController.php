<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\assignPermissionRequest;
use App\Http\Requests\UpdatePermissionRequest;
use App\Models\Role;
use App\Models\User;
use App\Models\Permission;


class assignPermissionController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')->get();
        return view('dashboard.role_permission.assignPermission.index', compact('roles'));
    }

    public function create()
    {
        $roles = Role::all();
        $permissions = Permission::all();
        return view('dashboard.role_permission.assignPermission.create', compact('roles', 'permissions'));
    }

    public function store(assignPermissionRequest $request)
    {
        $role = Role::findOrFail($request->role_id);

        $role->permissions()->detach();
        if ($request->permissions) {
            $role->permissions()->attach($request->permissions);
        }
        return redirect()->route('assign-permission.index')->withSuccess('Permissions assigned successfully!');
    }

    public function edit(Role $role)
    {
        $permissions = Permission::all();
        return view('dashboard.role_permission.assignPermission.edit', compact('role', 'permissions'));
    }

    public function update(UpdatePermissionRequest $request, Role $role)
    {
        $role = Role::findOrFail($request->role_id);
        $role->permissions()->detach();
        if ($request->permission) {
            $role->permissions()->attach($request->permission);
        }

        return to_route('assign-permission.index')->withSuccess('Permissions updated successfully!');
    }


    public function destroy(Role $role)
    {
        $role->permissions()->detach();
        return redirect()->route('assign-permission.index')
            ->with('success', 'All permissions removed from the role!');
    }
}
