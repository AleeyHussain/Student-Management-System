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
        <div class="col-md-2"><label>Amount</label><input type="number" name="amount" class="form-control" placeholder="From enrolment"></div>
        <div class="col-md-2"><label>Due date</label><input type="date" name="due_date" class="form-control" required></div>
        <div class="col-md-2"><label>Late fine</label><input type="number" name="late_fine" value="0" class="form-control" required></div>
    </div>
    <div class="form-row mt-2">
        <div class="col-md-3"><label>Course</label><select name="course" class="custom-select">
            <option value="">None</option>
            @foreach($courses as $c)<option>{{ $c->name }}</option>@endforeach
        </select></div>
        @foreach(['student_name' => 'Name on voucher (optional)', 'father_name' => 'Father name', 'roll_no' => 'Roll no.'] as $field => $label)
            <div class="col-md-3"><label>{{ $label }}</label><input name="{{ $field }}" class="form-control"></div>
        @endforeach
        <div class="col-md-3"><label>Other charges</label><input type="number" name="other_charges" min="0" class="form-control"></div>
        <div class="col-md-3"><label>Discount</label><input type="number" name="discount" min="0" class="form-control"></div>
        <div class="col-md-6"><label>Note</label><input name="note" class="form-control" maxlength="150"></div>
    </div>
    <button class="btn btn-success mt-3 align-self-start">Create voucher</button>
</form>
@endif
@if(Auth::user()->role !== 'teacher' && $courses->isNotEmpty())
<form method="POST" action="{{ route('course.fee') }}" class="input-group mb-3">
    @csrf
    <select name="course_id" class="custom-select">@foreach($courses as $c)<option value="{{ $c->id }}">{{ $c->name }} (Rs {{ number_format($c->fee) }})</option>@endforeach</select>
    <input type="number" name="fee" min="0" class="form-control" placeholder="Fee students will pay" required>
    <div class="input-group-append"><button class="btn btn-outline-success">Set course fee</button></div>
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
