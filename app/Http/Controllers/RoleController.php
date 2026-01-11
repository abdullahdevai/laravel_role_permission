<?php

namespace App\Http\Controllers;

use App\Http\Requests\roleRequest;
use App\Models\Role;
use Illuminate\Http\Request;
use Pest\Support\View;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::latest()->paginate(5);
        return view('dashboard.role.index', compact('roles'));
    }

    public function create()
    {
        return view('dashboard.role.create');
    }

    public function store(roleRequest $request)
    {
        Role::create([
            'name' => $request->name
        ]);

        return to_route('roles.index')->withSuccess('Role Stored Successfully');
    }
    public function edit(Role $role)
    {
        return view('dashboard.role.edit',compact('role'));
    }
    public function update(roleRequest $request, Role $role)
    {
        $role->update([
            'name' => $request->name
        ]);
        return to_route('roles.index')->withSuccess('Role Updated Successfully');
    }

    public function destroy(Role $role)
    {
        $role->delete();
        return to_route('roles.index')->withSuccess('Role Deleted Successfully');
    }
}
