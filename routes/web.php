<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\User\AppointmentController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Laravel 12 – Hospital Management System
|--------------------------------------------------------------------------
*/

// Home Page
Route::get('/', function () {
    return view('welcome');
});

// Routes that require authentication
Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD ROUTE (ROLE BASED)
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', function () {
        $user = auth()->user();

        // Admin → Admin Dashboard
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // Normal User → User Dashboard
        return view('dashboard');

    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | USER PROFILE ROUTES
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password.update');

    /*
    |--------------------------------------------------------------------------
    | USER (PATIENT) ROUTES
    |--------------------------------------------------------------------------
    */
    Route::get('/appointments', [AppointmentController::class, 'index'])
        ->name('appointments.index');

    Route::post('/appointments', [AppointmentController::class, 'store'])
        ->name('appointments.store');

    /*
    |--------------------------------------------------------------------------
    | ADMIN ROUTES (PROTECTED)
    |--------------------------------------------------------------------------
    */
    Route::middleware(['admin'])->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
            ->name('admin.dashboard');

        Route::get('/admin/doctors', [DoctorController::class, 'index'])
            ->name('admin.doctors');

        Route::post('/admin/doctors', [DoctorController::class, 'store'])
            ->name('admin.doctors.store');
    });
});

// Auth routes (login, register, password reset)
require __DIR__.'/auth.php';
