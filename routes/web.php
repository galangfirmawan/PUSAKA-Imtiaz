
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RoleAssignmentController;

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
        ->middleware([
            'application:PUSAKA',
            'permission:dashboard.view',
        ])
        ->name('dashboard');

    // User Management
    Route::resource('users', UserController::class)
        ->middleware([
            'application:PUSAKA',
            'permission:users.manage',
        ]);

    // Hak Akses
    Route::get('/permissions', [PermissionController::class, 'index'])
        ->middleware([
            'application:PUSAKA',
            'permission:access.manage',
        ])
        ->name('permissions.index');

    // Daftar Permission
    Route::get('/permissions/items', [PermissionController::class, 'items'])
        ->middleware([
            'application:PUSAKA',
            'permission:access.manage',
        ])
        ->name('permissions.items.index');

    // Form Tambah Permission
    Route::get('/permissions/items/create', [PermissionController::class, 'create'])
        ->middleware([
            'application:PUSAKA',
            'permission:access.manage',
        ])
        ->name('permissions.items.create');

    // Proses Simpan Permission
    Route::post('/permissions/items', [PermissionController::class, 'store'])
        ->middleware([
            'application:PUSAKA',
            'permission:access.manage',
        ])
        ->name('permissions.items.store');

    // Form Edit Permission
    Route::get('/permissions/items/{permission}/edit', [PermissionController::class, 'edit'])
        ->middleware([
            'application:PUSAKA',
            'permission:access.manage',
        ])
        ->name('permissions.items.edit');

    // Proses Update Permission
    Route::put('/permissions/items/{permission}', [PermissionController::class, 'update'])
        ->middleware([
            'application:PUSAKA',
            'permission:access.manage',
        ])
        ->name('permissions.items.update');

    // Proses Hapus Permission
    Route::delete('/permissions/items/{permission}', [PermissionController::class, 'destroy'])
        ->middleware([
            'application:PUSAKA',
            'permission:access.manage',
        ])
        ->name('permissions.items.destroy');

    // Pengelolaan Role
    Route::get('/permissions/roles', [RoleController::class, 'index'])
        ->middleware([
            'application:PUSAKA',
            'permission:access.manage',
        ])
        ->name('permissions.roles.index');

    // Form Tambah Role
    Route::get('/permissions/roles/create', [RoleController::class, 'create'])
        ->middleware([
            'application:PUSAKA',
            'permission:access.manage',
        ])
        ->name('permissions.roles.create');

    // Proses Simpan Role
    Route::post('/permissions/roles', [RoleController::class, 'store'])
        ->middleware([
            'application:PUSAKA',
            'permission:access.manage',
        ])
        ->name('permissions.roles.store');

    // Form Edit Role
    Route::get('/permissions/roles/{role}/edit', [RoleController::class, 'edit'])
        ->middleware([
            'application:PUSAKA',
            'permission:access.manage',
        ])
        ->name('permissions.roles.edit');

    // Proses Update Role
    Route::put('/permissions/roles/{role}', [RoleController::class, 'update'])
        ->middleware([
            'application:PUSAKA',
            'permission:access.manage',
        ])
        ->name('permissions.roles.update');

    // Proses Hapus Role
    Route::delete('/permissions/roles/{role}', [RoleController::class, 'destroy'])
        ->middleware([
            'application:PUSAKA',
            'permission:access.manage',
        ])
        ->name('permissions.roles.destroy');

    // Penugasan Role
    Route::get('/permissions/assignments', [RoleAssignmentController::class, 'index'])
        ->middleware([
            'application:PUSAKA',
            'permission:access.manage',
        ])
        ->name('permissions.assignments.index');

    // Form Pengaturan Permission pada Role
    Route::get('/permissions/assignments/{role}/permissions', [RoleAssignmentController::class, 'editPermissions'])
        ->middleware([
            'application:PUSAKA',
            'permission:access.manage',
        ])
        ->name('permissions.assignments.permissions.edit');

    // Proses Update Permission pada Role
    Route::put('/permissions/assignments/{role}/permissions', [RoleAssignmentController::class, 'updatePermissions'])
        ->middleware([
            'application:PUSAKA',
            'permission:access.manage',
        ])
        ->name('permissions.assignments.permissions.update');

    // Form Penugasan Role kepada Pengguna
    Route::get('/permissions/assignments/{role}/users', [RoleAssignmentController::class, 'editUsers'])
        ->middleware([
            'application:PUSAKA',
            'permission:access.manage',
        ])
        ->name('permissions.assignments.users.edit');

    // Proses Update Penugasan Role kepada Pengguna
    Route::put('/permissions/assignments/{role}/users', [RoleAssignmentController::class, 'updateUsers'])
        ->middleware([
            'application:PUSAKA',
            'permission:access.manage',
        ])
        ->name('permissions.assignments.users.update');
});

// Template Preview
Route::get('/template', function () {
    return view('template');
})->name('template');
