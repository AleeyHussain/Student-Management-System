<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\CustomAuthController;

// --- PUBLIC ROUTES ---
Route::get('/', function () { return view('layout'); });
Route::get('/register', [CustomAuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [CustomAuthController::class, 'register']);
Route::get('/login', [CustomAuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [CustomAuthController::class, 'login']);
Route::post('/logout', [CustomAuthController::class, 'logout'])->name('logout');


// --- PROTECTED ROUTES (Must be logged in) ---
Route::middleware(['auth'])->group(function () {

    // 1. ADMIN ONLY: Full access to everything
    Route::middleware(['role:admin'])->group(function () {
        Route::resource("/teachers", TeacherController::class);
        Route::resource("/courses", CourseController::class);
        Route::resource("/batches", BatchController::class);
    });

    // 2. TEACHER & STUDENT ACCESS (Fixes your 403 error)
    // We remove the specific 'role:teacher' check here so students can also enter.
    // Your Middleware already lets Admins in automatically.
    Route::resource("/students", StudentController::class);
    Route::resource("/enrollments", EnrollmentController::class);
    Route::resource("/courses", CourseController::class);


    // 3. DASHBOARD (Optional fallback)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
