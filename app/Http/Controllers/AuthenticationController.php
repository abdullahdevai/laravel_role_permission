<?php

namespace App\Http\Controllers;

use App\Http\Requests\loginRequest;
use App\Http\Requests\registerRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthenticationController extends Controller
{
    public function registerPage()
    {
        return view('auth.register');
    }

    public function loginPage()
    {
        return view('auth.login');
    }

    public function register(registerRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        Auth::login($user);
        return to_route('dashboard.index');
    }


    public function login(loginRequest $request)
    {

        if (Auth::attempt($request->validated())) {
            $request->session()->regenerate();
        }
        return to_route('dashboard.index');
    }

    public function logout()
    {
        Auth::logout();
        return to_route('login');
    }
}
