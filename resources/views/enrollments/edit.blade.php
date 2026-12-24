@extends('layout')
@section('content')
<div class="card">
  <div class="card-header">Edit enrolment</div>
  <div class="card-body">
    <form action="{{ url('enrollments/' . $enrollment->id) }}" method="POST">
    @csrf
    @method('PATCH')
    @include('enrollments.form')
    <button class="btn btn-success">Update</button>
    </form>
  </div>
</div>
@endsection
