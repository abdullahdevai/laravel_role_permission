<?php

namespace App\Http\Controllers;

use App\Models\{Permission, Role, User};
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(5);
        $roles = Role::latest()->paginate(5);
        $permissions = Permission::latest()->paginate(5);
        return view('dashboard.index', compact('users', 'roles', 'permissions'));
    }
}
