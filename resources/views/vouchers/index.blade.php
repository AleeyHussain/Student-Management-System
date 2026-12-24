@extends('layout')
@section('content')
<h2 class="h4">Fee vouchers</h2>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
@if(Auth::user()->role !== 'teacher')
<form method="POST" action="{{ route('vouchers.store') }}" class="card card-body mb-3">
    @csrf
    <div class="form-row">
        <div class="col-md-3"><label>Student</label><select name="student_id" class="custom-select">
            <option value="all">All students</option>
            @foreach($students as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
        </select></div>
        <div class="col-md-2"><label>Month</label><input type="month" name="month" class="form-control" required></div>
        <div class="col-md-2"><label>Amount</label><input type="number" name="amount" class="form-control" required></div>
        <div class="col-md-2"><label>Due date</label><input type="date" name="due_date" class="form-control" required></div>
        <div class="col-md-2"><label>Late fine</label><input type="number" name="late_fine" value="0" class="form-control" required></div>
        <div class="col-md-1 d-flex align-items-end"><button class="btn btn-success">Create</button></div>
    </div>
</form>
@endif
<div class="table-responsive bg-white">
<table class="table">
    <tr><th>Student</th><th>Month</th><th>Amount</th><th>Status</th><th></th></tr>
    @forelse($vouchers as $v)
        <tr>
            <td>{{ $v->student?->name }}</td><td>{{ $v->month }}</td><td>{{ number_format($v->amount) }}</td><td>{{ ucfirst($v->status) }}</td>
            <td class="d-flex">
                <a href="{{ route('vouchers.pdf', $v) }}" target="_blank" class="btn btn-sm btn-outline-secondary mr-2">PDF</a>
                @if($v->status === 'unpaid' && Auth::user()->role !== 'teacher')
                    <form method="POST" action="{{ route('vouchers.paid', $v) }}">@csrf<button class="btn btn-sm btn-success">Mark paid</button></form>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="5">No vouchers yet.</td></tr>
    @endforelse
</table>
</div>
{{ $vouchers->links('pagination::bootstrap-4') }}
@endsection
