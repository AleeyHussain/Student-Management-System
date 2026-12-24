@extends('layout')
@section('content')
<h2 class="h4">Schools</h2>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('schools.store') }}" class="card card-body mb-3">
    @csrf
    <input name="school" class="form-control mb-2" placeholder="School name (existing or new)" required>
    <input name="name" class="form-control mb-2" placeholder="Admin name" required>
    <input name="email" type="email" class="form-control mb-2" placeholder="Admin email" required>
    <input name="password" type="password" class="form-control mb-2" placeholder="Password (min 8)" required>
    <button class="btn btn-success">Add school admin</button>
</form>
<ul class="list-group">@foreach($schools as $s)<li class="list-group-item">{{ $s->name }}</li>@endforeach</ul>
@endsection
