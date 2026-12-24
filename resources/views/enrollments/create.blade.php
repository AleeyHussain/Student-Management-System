@extends('layout')
@section('content')
<div class="card">
  <div class="card-header">New enrolment</div>
  <div class="card-body">
    <form action="{{ url('enrollments') }}" method="POST">
    @csrf
    @include('enrollments.form')
    <button class="btn btn-success">Save</button>
    </form>
  </div>
</div>
@endsection
