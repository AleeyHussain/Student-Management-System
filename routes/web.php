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


// --- GUEST DEMO (sample data only, no login) ---
Route::view('/demo', 'demo.index')->name('demo');
Route::view('/demo/teacher', 'demo.show', ['role' => 'teacher'])->name('demo.teacher');
Route::view('/demo/student', 'demo.show', ['role' => 'student'])->name('demo.student');


// --- PROTECTED ROUTES (Must be logged in) ---
Route::middleware(['auth'])->group(function () {

    // 1. ADMIN ONLY: Full access to everything
    Route::middleware(['role:admin'])->group(function () {
        Route::resource("/teachers", TeacherController::class);
        Route::resource("/courses", CourseController::class);
        Route::resource("/batches", BatchController::class);

        Route::get('/registration-requests', function () {
            return view('admin.requests', ['requests' => \App\Models\RegistrationRequest::latest()->get()]);
        })->name('requests');

        Route::post('/registration-requests/{registrationRequest}/approve', function (\App\Models\RegistrationRequest $registrationRequest) {
            \App\Models\User::create($registrationRequest->only('name', 'email', 'role') + ['password' => $registrationRequest->password]);
            $registrationRequest->delete();

            return back()->with('success', 'Account approved.');
        })->name('requests.approve');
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
