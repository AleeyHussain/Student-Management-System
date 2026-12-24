@extends('layout')
@section('content')
<style>
    .glass-card { background: #fff; border: none; border-top: 5px solid #ffcc4d; border-radius: 20px; box-shadow: 0 12px 32px rgba(23,63,58,.15); }
    .form-control { border-radius: 10px; border: 1px solid #d5e2de; background: #f8faf9; }
    .form-control:focus { border-color: #173f3a; box-shadow: 0 0 0 .2rem rgba(23,63,58,.2); }
    .btn-3d-blue { background: #173f3a; border: none; border-radius: 999px; color: #fff; }
    .btn-3d-blue:hover { background: #22584f; color: #fff; }
    .btn-outline-3d { border-radius: 999px; border: 2px solid #ffcc4d; color: #173f3a; background: #fff; }
    .btn-outline-3d:hover { background: #ffcc4d; color: #173f3a; }
    .text-blue-title { color: #173f3a; font-weight: 700; }
    .form-label { font-weight: 600; color: #4b5563; }
    .role-select { height: 46px; cursor: pointer; font-weight: 500; color: #173f3a; }
    .role-select:focus { border-color: #173f3a; box-shadow: 0 0 0 .2rem rgba(23,63,58,.2); }
    .role-select option { background: #fff; color: #173f3a; }
</style>

<div class="container mt-5">
    <div class="card glass-card col-md-7 mx-auto p-4 mb-5">
        <div class="text-center mb-4">
            <h3 class="text-blue-title">Create New Account</h3>
            <p class="text-muted">Join our learning platform today</p>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Your name" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="name@example.com" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="03xx xxxxxxx" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">School</label>
                        <select name="school" class="custom-select role-select" required>
                            <option value="">Select your school</option>
                            @foreach(\App\Models\School::pluck('name')->sort(SORT_NATURAL) as $school)
                                <option @if(old('school') === $school) selected @endif>{{ $school }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Register As</label>
                    <select name="role" class="custom-select role-select" required>
                        <option value="student">Student</option>
                        <option value="teacher" @if(old('role') === 'teacher') selected @endif>Teacher</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-3d-blue btn-lg w-100">Send details to admin</button>
                
                <div class="text-center mt-4">
                    <a href="{{ route('login') }}" class="text-decoration-none" style="color: #173f3a; font-weight: 500;">
                        Already have an account? Login
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@stop
