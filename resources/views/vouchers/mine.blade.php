@extends('layout')
@section('content')
<h2 class="h4">My vouchers</h2>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
@if($courses->isNotEmpty())
    <form method="POST" action="{{ route('vouchers.choose') }}" class="input-group mb-3">
        @csrf
        <select name="course_id" class="custom-select" required>
            <option value="">Choose a course</option>
            @foreach($courses as $c)<option value="{{ $c->id }}">{{ $c->name }} - Rs {{ number_format($c->fee) }}</option>@endforeach
        </select>
        <div class="input-group-append"><button class="btn btn-success">Get voucher</button></div>
    </form>
@endif
<div class="row">
    @forelse($vouchers as $v)
        <div class="col-md-4 mb-3"><div class="card card-body shadow-sm">
            <h5>{{ $v->month }}</h5><p class="mb-1">{{ $v->course }}</p>
            <p>Rs {{ number_format($v->amount) }}<br>Due {{ $v->due_date->format('d M Y') }}<br>{{ ucfirst($v->status) }}</p>
            <a href="{{ route('vouchers.pdf', $v) }}" target="_blank" class="btn btn-success">Download PDF</a>
        </div></div>
    @empty
        <p class="col-12">No vouchers yet.</p>
    @endforelse
</div>
@endsection
