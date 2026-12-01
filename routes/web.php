
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ApplicationController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.process');
});

// Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Template Preview
Route::get('/template', function () {
    return view('template');
})->name('template');

// Authenticated Routes
Route::middleware('auth')->group(function () {

    // Application Selection
    Route::get('/applications', [ApplicationController::class, 'index'])
        ->name('applications.index');

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Test Permission
    Route::get('/test-permission', function () {
        return 'Akses berhasil! Kamu memiliki permission employees.view.';
    })->middleware('permission:employees.view');
});
