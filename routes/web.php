
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;

// Halaman Utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication
Route::middleware('guest')->group(function () {

    // Halaman Login
    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('login');

    // Proses Login
    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.process');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

    // Application Selection
    Route::get('/applications', [ApplicationController::class, 'index'])
        ->name('applications.index');

    // PUSAKA Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })
        ->middleware('permission:dashboard.view')
        ->name('dashboard');

    // User Management
    Route::resource('users', UserController::class)
        ->middleware('permission:users.manage');

    // Hak Akses
    Route::get('/permissions', [PermissionController::class, 'index'])
        ->middleware('permission:access.manage')
        ->name('permissions.index');

    // Pengelolaan Role
    Route::get('/permissions/roles', [RoleController::class, 'index'])
        ->middleware('permission:access.manage')
        ->name('permissions.roles.index');

    // Form Tambah Role
    Route::get('/permissions/roles/create', [RoleController::class, 'create'])
        ->middleware('permission:access.manage')
        ->name('permissions.roles.create');

    // Proses Simpan Role
    Route::post('/permissions/roles', [RoleController::class, 'store'])
        ->middleware('permission:access.manage')
        ->name('permissions.roles.store');

    // Form Edit Role
    Route::get('/permissions/roles/{role}/edit', [RoleController::class, 'edit'])
        ->middleware('permission:access.manage')
        ->name('permissions.roles.edit');

    // Proses Update Role
    Route::put('/permissions/roles/{role}', [RoleController::class, 'update'])
        ->middleware('permission:access.manage')
        ->name('permissions.roles.update');

    // Proses Delete
    Route::delete('/permissions/roles/{role}', [RoleController::class, 'destroy'])
        ->middleware('permission:access.manage')
        ->name('permissions.roles.destroy');
});

// Template Preview
Route::get('/template', function () {
    return view('template');
})->name('template');
