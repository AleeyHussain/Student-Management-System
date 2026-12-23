@extends('layout')
@section('content')
<div class="text-center">
    <h2 class="font-weight-bold">Explore our Student Management System</h2>
    <p class="text-muted">A guest preview with sample data.</p>
    <div class="row my-4">
        @foreach(config('demo.stats') as $label => $value)
            <div class="col-md-4 mb-3">
                <div class="card p-4 shadow-sm"><strong class="h2">{{ $value }}</strong>{{ $label }}</div>
            </div>
        @endforeach
    </div>
    <a href="{{ route('demo.teacher') }}" class="btn btn-success btn-lg m-2">What you would see as a teacher</a>
    <a href="{{ route('demo.student') }}" class="btn btn-warning btn-lg m-2">What you would see as a student</a>
</div>
@endsection
