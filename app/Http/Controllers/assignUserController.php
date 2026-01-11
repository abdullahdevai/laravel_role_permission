<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use App\Http\Requests\assignUserRequest;

class AssignUserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->get();
        return view('dashboard.role_permission.assignUser.index', compact('users'));
    }


    public function create()
    {
        $users = User::all();
        $roles = Role::all();
        return view('dashboard.role_permission.assignUser.create', compact('users', 'roles'));
    }


    public function store(assignUserRequest $request)
    {

        $user = User::findOrFail($request->user_id);
        $user->roles()->attach($request->role_id);
        //syncWithoutDetaching
        return to_route('assign-user.index')
            ->with('success', 'Role assigned successfully.');
    }

   public function edit($id)
    {
        $roles = Role::all();
        $user = User::with('roles')->findOrFail($id); // singular variable
        return view('dashboard.role_permission.assignUser.edit', compact('user', 'roles'));
    }

    public function update(assignUserRequest $request, User $user)
    {

        $user->roles()->detach();
        $user ->roles()->attach($request->role_id);

        return to_route('assign-user.index')
            ->withSuccess('Role updated successfully.');
    }

    public function destroy(User $user,$roleId)
    {
        $user->roles()->detach($roleId);
        return to_route('assign-user.index')
            ->withSuccess('Role Itme deleted successfully.');
    }
}
