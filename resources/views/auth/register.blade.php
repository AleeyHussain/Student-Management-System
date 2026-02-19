@extends('layout')
@section('content')
<style>
    /* Consistent 3D & Blue Styling */
    .glass-card {
        background: #f0f4f8;
        border: none;
        border-radius: 20px;
        box-shadow: 10px 10px 20px #d1d9e6, -10px -10px 20px #ffffff;
    }
    .form-control, .form-select {
        border-radius: 10px;
        border: 1px solid #e0e6ed;
        background: #f8fafc;
        /* Inset shadow for 3D depth */
        box-shadow: inset 2px 2px 5px #d1d9e6, inset -2px -2px 5px #ffffff;
    }
    .btn-3d-blue {
        background: linear-gradient(145deg, #3b82f6, #2563eb);
        border: none;
        border-radius: 10px;
        color: white;
        transition: all 0.2s ease;
        box-shadow: 4px 4px 8px #c1ccd9, -2px -2px 6px #ffffff;
        font-weight: 600;
    }
    .btn-3d-blue:active {
        box-shadow: inset 2px 2px 5px rgba(0,0,0,0.2);
        transform: translateY(2px);
    }
    .text-blue-title {
        color: #1e40af;
        font-weight: 700;
    }
    .form-label {
        font-weight: 600;
        color: #4b5563;
        margin-bottom: 0.4rem;
    }
</style>

<div class="container mt-5">
    <div class="card glass-card col-md-7 mx-auto p-4 mb-5">
        <div class="text-center mb-4">
            <h3 class="text-blue-title">Create New Account</h3>
            <p class="text-muted">Join our learning platform today</p>
        </div>

        <div class="card-body">
            <form action="{{ route('register') }}" method="POST">
                @csrf
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Your name" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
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

                <div class="mb-4">
                    <label class="form-label">Register As</label>
                    <select name="role" class="form-select" required>
                        <option value="student">Student</option>
                        <option value="teacher">Teacher</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-3d-blue btn-lg w-100">Create Account</button>
                
                <div class="text-center mt-4">
                    <a href="{{ route('login') }}" class="text-decoration-none" style="color: #3b82f6; font-weight: 500;">
                        Already have an account? Login
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@stop
