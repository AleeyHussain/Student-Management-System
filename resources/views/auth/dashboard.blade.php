@extends('layout')

@section('content')
<style>
    .card-board { background: #173f3a; color: #fff; }
    .card-pencil { background: #ffcc4d; color: #173f3a; }
</style>
<div class="container-fluid p-0">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h3 class="m-0 font-weight-bold text-dark">User Dashboard</h3>
        </div>
        <div class="card-body">
            <div class="jumbotron bg-light border-0 rounded-lg p-5">
                <h1 class="display-4">Welcome back, {{ Auth::user()->name }}!</h1>
                <p class="lead">You are currently logged in as a <strong>{{ ucfirst(Auth::user()->role) }}</strong>.</p>
                <hr class="my-4">
                
                <div class="row mt-4">
                    <div class="col-md-4">
                        <div class="card card-board mb-3 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title">Your Profile</h5>
                                <p class="card-text">Email: {{ Auth::user()->email }}</p>
                            </div>
                        </div>
                    </div>
                    
                    @if(Auth::user()->role == 'student')
                    <div class="col-md-4">
                        <div class="card card-pencil mb-3 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title">My Enrolments</h5>
                                <p class="card-text">Check your current batch status.</p>
                                <a href="{{ url('/enrollments') }}" class="btn btn-light border btn-sm mt-2">View Details</a>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <p class="mt-4">Use the menu at the top to navigate through the Student Management System.</p>
            </div>
        </div>
    </div>
</div>
@endsection
