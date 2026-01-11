<?php

namespace App\Http\Controllers;

use App\Http\Requests\permissionRequest;
use App\Models\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function index(){
        $permissions=Permission::latest()->paginate(5);
        return view('dashboard.permission.index',compact('permissions'));
    }

    public function create(){
        return view('dashboard.permission.create');
    }

    public function store(permissionRequest $request){
        Permission::create([
            'name'=> $request->name
        ]);
        return to_route('permissions.index')->withSuccess('Permission Created Successfully');
    }

    public function edit(Permission $permission){
        return view('dashboard.permission.edit', compact('permission'));
    }

    public function update(permissionRequest $request,Permission $permission){
        $permission->update([
            'name'=>$request->name
        ]);
        return to_route('permissions.index')->withSuccess('Permission Updated Successfully');
    }

    public function destroy(Permission $permission){
        $permission->delete();
        return to_route('permissions.index')->withSuccess('Permission Deleted Successfully');
    }
}
