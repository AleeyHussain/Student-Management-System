@extends('layout')
@section('content')
<h2 class="h4">Schools</h2>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('schools.store') }}" class="card card-body mb-3">
    @csrf
    <input name="school" class="form-control mb-2" placeholder="School name (existing or new)" maxlength="100" required>
    <input name="abbreviation" class="form-control mb-2" maxlength="12" placeholder="Abbreviation (required if the name is over 30 characters)">
    <input name="name" class="form-control mb-2" placeholder="Admin name" required>
    <input name="email" type="email" class="form-control mb-2" placeholder="Admin email" required>
    <input name="password" type="password" class="form-control mb-2" placeholder="Password (min 8)" required>
    <button class="btn btn-success">Add school admin</button>
</form>
@foreach($schools as $s)
    <form method="POST" action="{{ route('schools.update', $s) }}" class="input-group mb-2">
        @csrf
        <input name="name" value="{{ $s->name }}" class="form-control" maxlength="100" required>
        <input name="abbreviation" value="{{ $s->abbreviation }}" class="form-control col-3" maxlength="12" placeholder="Abbreviation">
        <div class="input-group-append"><button class="btn btn-outline-success">Save</button></div>
    </form>
@endforeach
@endsection
