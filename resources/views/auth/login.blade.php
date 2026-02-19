@extends('layout')
@section('content')
<style>
    /* Custom 3D & Blue Styling */
    .glass-card {
        background: #f0f4f8;
        border: none;
        border-radius: 20px;
        /* Neumorphic 3D shadow effect */
        box-shadow: 10px 10px 20px #d1d9e6, -10px -10px 20px #ffffff;
    }
    .form-control {
        border-radius: 10px;
        border: 1px solid #e0e6ed;
        background: #f8fafc;
        /* Inset shadow for 3D input feel */
        box-shadow: inset 2px 2px 5px #d1d9e6, inset -2px -2px 5px #ffffff;
    }
    .btn-3d-blue {
        background: linear-gradient(145deg, #3b82f6, #2563eb);
        border: none;
        border-radius: 10px;
        color: white;
        transition: all 0.2s ease;
        box-shadow: 4px 4px 8px #c1ccd9, -2px -2px 6px #ffffff;
    }
    .btn-3d-blue:active {
        box-shadow: inset 2px 2px 5px rgba(0,0,0,0.2);
        transform: translateY(2px);
    }
    .btn-outline-3d {
        border-radius: 10px;
        border: 2px solid #3b82f6;
        color: #3b82f6;
        background: #ffffff;
        box-shadow: 3px 3px 6px #d1d9e6;
    }
</style>

<div class="container mt-5">
    <div class="card glass-card col-md-6 mx-auto p-4">
        <div class="text-center mb-4">
            <h3 class="fw-bold" style="color: #1e40af;">Welcome Back</h3>
            <p class="text-muted">Login to manage your classes</p>
        </div>

        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger shadow-sm">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-3d-blue btn-lg w-100 mt-3">Login Now</button>
                
                <div class="text-center my-4">
                    <span class="text-muted px-2 bg-white" style="position: relative; z-index: 1;">OR</span>
                    <hr style="margin-top: -12px;">
                </div>

                <a href="{{ route('register') }}" class="btn btn-outline-3d w-100">Create New Account</a>
            </form>
        </div>
    </div>
</div>
@stop
