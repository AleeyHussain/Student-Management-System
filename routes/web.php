<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\CustomAuthController;
use App\Http\Controllers\VoucherController;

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


Route::post('/demo/voucher', [VoucherController::class, 'trial'])->middleware('throttle:10,1')->name('demo.voucher');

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
            $user = (new \App\Models\User)->forceFill($registrationRequest->only('name', 'email', 'role', 'school_id') + ['password' => $registrationRequest->password]);
            $user->save();

            if ($user->role === 'teacher') {
                $exists = \App\Models\Teacher::where('school_id', $user->school_id)->where('mobile', $registrationRequest->phone)->where('name', $user->name)->exists();
                if (!$exists) {
                    (new \App\Models\Teacher)->forceFill(['name' => $user->name, 'mobile' => $registrationRequest->phone, 'address' => '-', 'school_id' => $user->school_id])->save();
                }
            }

            if ($user->role === 'student') {
                // Link an existing record with the same mobile, else create one
                $student = \App\Models\Student::where('school_id', $user->school_id)->whereNull('user_id')->where('mobile', $registrationRequest->phone)->first()
                    ?? (new \App\Models\Student)->forceFill(['name' => $user->name, 'mobile' => $registrationRequest->phone, 'address' => '-', 'school_id' => $user->school_id]);
                $student->forceFill(['user_id' => $user->id])->save();
            }

            $registrationRequest->delete();

            return back()->with('success', 'Account approved.');
        })->name('requests.approve');
    });

    // 2. TEACHERS (admins pass automatically)
    Route::middleware(['role:teacher'])->group(function () {
        Route::get('/import/{type}/template', [\App\Http\Controllers\ImportController::class, 'template'])->name('import.template');
        Route::post('/import/{type}', [\App\Http\Controllers\ImportController::class, 'store'])->name('import.store');
        Route::resource("/students", StudentController::class);
        Route::resource("/enrollments", EnrollmentController::class);
        Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
        Route::get('/vouchers', [VoucherController::class, 'index']);
    });

    // FEES
    Route::get('/vouchers/{voucher}/pdf', [VoucherController::class, 'download'])->name('vouchers.pdf');
    Route::get('/my-vouchers', [VoucherController::class, 'mine'])->middleware('role:student');
    Route::post('/my-vouchers', [VoucherController::class, 'choose'])->middleware('role:student')->name('vouchers.choose');
    Route::middleware(['role:admin'])->group(function () {
        Route::post('/vouchers', [VoucherController::class, 'store'])->name('vouchers.store');
        Route::post('/vouchers/{voucher}/paid', [VoucherController::class, 'paid'])->name('vouchers.paid');
        Route::post('/course-fee', [VoucherController::class, 'courseFee'])->name('course.fee');
        Route::get('/voucher-design', [VoucherController::class, 'design']);
        Route::post('/voucher-design', [VoucherController::class, 'save'])->name('design.save');
        Route::post('/voucher-design/preview', [VoucherController::class, 'preview'])->name('design.preview');
    });

    // SUPER ADMIN
    Route::middleware(['role:super_admin'])->group(function () {
        Route::get('/schools', function () {
            return view('admin.schools', ['schools' => \App\Models\School::all()->sortBy('name', SORT_NATURAL)]);
        });
        Route::post('/schools', function (\Illuminate\Http\Request $request) {
            $data = $request->validate([
                'school' => 'required|string|max:100', 'abbreviation' => [\Illuminate\Validation\Rule::requiredIf(mb_strlen((string) $request->school) > 30), 'nullable', 'string', 'max:12'], 'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users', 'password' => 'required|min:8',
            ]);
            $school = \App\Models\School::firstOrCreate(['name' => $data['school']]);
            if (!empty($data['abbreviation'])) {
                $school->update(['abbreviation' => $data['abbreviation']]);
            }
            (new \App\Models\User)->forceFill([
                'name' => $data['name'], 'email' => $data['email'], 'password' => $data['password'],
                'role' => 'admin', 'school_id' => $school->id,
            ])->save();
            return back()->with('success', 'School admin added.');
        })->name('schools.store');
        Route::post('/schools/{school}', function (\Illuminate\Http\Request $request, \App\Models\School $school) {
            $school->update($request->validate([
                'name' => 'required|string|max:100|unique:schools,name,' . $school->id,
                'abbreviation' => [\Illuminate\Validation\Rule::requiredIf(mb_strlen((string) $request->name) > 30), 'nullable', 'string', 'max:12'],
            ]));
            return back()->with('success', 'School updated.');
        })->name('schools.update');
    });

    // 3. DASHBOARD (Optional fallback)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
