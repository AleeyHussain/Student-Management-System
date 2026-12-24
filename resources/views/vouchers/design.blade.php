@extends('layout')
@section('content')
<h2 class="h4">Voucher design</h2>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
@if($schools->isNotEmpty())
    <form method="GET" class="mb-3"><select name="school" class="custom-select" onchange="this.form.submit()">
        <option value="">Default for all schools</option>
        @foreach($schools as $s)<option value="{{ $s->id }}" @if($schoolId === $s->id) selected @endif>{{ $s->name }}</option>@endforeach
    </select></form>
@endif
<form method="POST" action="{{ route('design.save') }}" class="card card-body">
    @csrf
    <input type="hidden" name="school" value="{{ $schoolId }}">
    <div class="form-row">
        @foreach(['color' => 'colors', 'font' => 'fonts', 'size' => 'sizes', 'layout' => 'layouts', 'language' => 'languages'] as $field => $list)
            <div class="col-md-4 mb-3"><label>{{ ucfirst($field) }}</label><select name="{{ $field }}" class="custom-select">
                @foreach(config('voucher.'.$list) as $value => $label)<option value="{{ $value }}" @if((string) $template->$field === (string) $value) selected @endif>{{ $label }}</option>@endforeach
            </select></div>
        @endforeach
    </div>
    <label>Bank details</label><textarea name="bank_details" class="form-control mb-3" rows="3">{{ $template->bank_details }}</textarea>
    <label>Footer note</label><input name="footer" class="form-control mb-3" value="{{ $template->footer }}">
    <div>
        <button class="btn btn-success">Save design</button>
        <button class="btn btn-outline-secondary" formaction="{{ route('design.preview') }}" formtarget="_blank">Preview PDF</button>
    </div>
</form>
@endsection
