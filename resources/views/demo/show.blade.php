@extends('layout')
@section('content')
<a href="{{ route('demo') }}">&larr; Back to demo</a>
<div class="alert alert-warning mt-3">Demo preview: all names below are sample data.</div>

@if($role === 'teacher')
    <h2 class="h4">Teacher view: student list</h2>
    <table class="table bg-white shadow-sm">
        <thead><tr><th>Student</th><th>Course</th><th>Batch</th></tr></thead>
        <tbody>
            <tr><td>Sample Student A</td><td>Web Development</td><td>Morning</td></tr>
            <tr><td>Sample Student B</td><td>Graphic Design</td><td>Evening</td></tr>
            <tr><td>Sample Student C</td><td>Web Development</td><td>Morning</td></tr>
        </tbody>
    </table>
    <button class="btn btn-success" disabled>Add student (disabled in demo)</button>
@else
    <form method="POST" action="{{ route('demo.voucher') }}" target="_blank" class="card card-body mb-3" onsubmit="event.stopPropagation()">
        @csrf
        <h5>Try it: get a voucher in your name</h5>
        <input name="name" class="form-control mb-2" placeholder="Your name" maxlength="60" required>
        <select name="course" class="custom-select mb-2">@foreach(config('demo.courses') as $course => $fee)<option value="{{ $course }}">{{ $course }} - Rs {{ number_format($fee) }}</option>@endforeach</select>
        <button class="btn btn-success">Download sample voucher</button>
    </form>
    <h2 class="h4">Student view: my courses</h2>
    <div class="row">
        @foreach(['Web Development' => 'Morning batch', 'Graphic Design' => 'Evening batch'] as $course => $batch)
            <div class="col-md-6 mb-3">
                <div class="card p-4 shadow-sm"><h5>{{ $course }}</h5>{{ $batch }}</div>
            </div>
        @endforeach
    </div>
@endif
@endsection
