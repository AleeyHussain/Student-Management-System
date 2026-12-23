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
</style>

<div class="container mt-5">
    <div class="card glass-card col-md-6 mx-auto p-4">
        <div class="text-center mb-4">
            <h3 class="fw-bold" style="color: #173f3a;">Welcome Back</h3>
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
                <a href="{{ route('demo') }}" class="btn btn-link w-100 mt-2" style="color:#173f3a;">Continue as guest</a>
            </form>
        </div>
    </div>
</div>
@stop
