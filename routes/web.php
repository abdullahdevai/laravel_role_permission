<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    assignPermissionController,
    assignUserController,
    AuthenticationController,
    RoleController,
    PermissionController,
    DashboardController,
    UserController,
};


Route::controller(AuthenticationController::class)->group(function () {
    Route::get('/login', 'loginPage')->name('login');
    Route::post('/login', 'login')->name('login.post');
    Route::get('/register', 'registerPage')->name('register');
    Route::post('/register', 'register')->name('register.post');
    Route::post('/logout', 'logout')->name('logout');
});


Route::middleware(['auth', 'permission:assign-user'])->group(function () {
    Route::controller(assignUserController::class)->prefix('dashboard')->group(function () {
        Route::get('/assign-user', 'index')->name('assign-user.index');
        Route::get('/assign-user/create', 'create')->name('assign-user.create');
        Route::post('/assign-user/store', 'store')->name('assign-user.store');
        Route::get('/assign-user/{user}/edit', 'edit')->name('assign-user.edit');
        Route::put('/assign-user/{user}', 'update')->name('assign-user.update');
        Route::delete('/assign-user/{user}/role/{role}', 'destroy')->name('assign-user.destroy');
    });
});

Route::middleware(['auth','permission:create-role'])->group(function () {
    Route::controller(RoleController::class)->prefix('dashboard')->group(function () {
        Route::get('/role', 'index')->name('roles.index');
        Route::get('/role/create', 'create')->name('roles.create');
        Route::post('/role/store', 'store')->name('roles.store');
        Route::get('/role/{role}/edit', 'edit')->name('roles.edit');
        Route::put('/role/{role}/update', 'update')->name('roles.update');
        Route::post('/role/{role}/delete', 'destroy')->name('roles.destroy');
    });
});

Route::middleware(['auth','permission:create-permission'])->group(function () {
    Route::controller(PermissionController::class)->prefix('dashboard')->group(function () {
        Route::get('/permission', 'index')->name('permissions.index');
        Route::get('/permission/create', 'create')->name('permissions.create');
        Route::post('/permission/store', 'store')->name('permissions.store');
        Route::get('/permission/{permission}/edit', 'edit')->name('permissions.edit');
        Route::put('/permission/{permission}/update', 'update')->name('permissions.update');
        Route::post('/permission/{permission}/delete', 'destroy')->name('permissions.destroy');
    });
});

Route::middleware(['auth'])->group(function () {

    Route::controller(DashboardController::class)->group(function () {
        Route::get('/', 'index')->name('dashboard.index');
    });
});


Route::middleware(['auth', 'permission:assign-permission'])->group(function () {
    Route::controller(assignPermissionController::class)->prefix('dashboard')->group(function () {
        Route::get('/assign-permission', 'index')->name('assign-permission.index');
        Route::get('/assign-permission/create', 'create')->name('assign-permission.create');
        Route::post('/assign-permission/store', 'store')->name('assign-permission.store');
        Route::get('/assign-permission/{role}/edit', 'edit')->name('assign-permission.edit');
        Route::put('/assign-permission/{role}', 'update')->name('assign-permission.update');
        Route::delete('/assign-permission/{role}', 'destroy')->name('assign-permission.destroy');
    });
});

Route::middleware(['auth', 'permission:create-user'])->group(function () {
    Route::controller(UserController::class)->prefix('dashboard')->group(function () {
        Route::get('/user', 'index')->name('users.index');
        Route::get('/user/create', 'create')->name('users.create');
        Route::post('/user/store', 'store')->name('users.store');
        Route::get('/user/{user}/edit', 'edit')->name('users.edit');
        Route::put('/user/{user}', 'update')->name('users.update');
        Route::post('/user/{user}', 'destroy')->name('users.destroy');

        Route::get('/users/profile', 'profile')->name('users.profile');
    });
});
