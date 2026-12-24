@extends('layout')
@section('content')
<h2 class="h4">My vouchers</h2>
<div class="row">
    @forelse($vouchers as $v)
        <div class="col-md-4 mb-3"><div class="card card-body shadow-sm">
            <h5>{{ $v->month }}</h5>
            <p>Rs {{ number_format($v->amount) }}<br>Due {{ $v->due_date->format('d M Y') }}<br>{{ ucfirst($v->status) }}</p>
            <a href="{{ route('vouchers.pdf', $v) }}" target="_blank" class="btn btn-success">Download PDF</a>
        </div></div>
    @empty
        <p class="col-12">No vouchers yet.</p>
    @endforelse
</div>
@endsection
