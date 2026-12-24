@extends('layout')
@section('content')
<style>
    @foreach(['dejavusans' => 'DejaVuSans', 'dejavusanscondensed' => 'DejaVuSansCondensed', 'dejavuserif' => 'DejaVuSerif', 'dejavuserifcondensed' => 'DejaVuSerifCondensed', 'dejavusansmono' => 'DejaVuSansMono'] as $key => $file)
        @@font-face { font-family: {{ $key }}; src: url(https://cdn.jsdelivr.net/npm/dejavu-fonts-ttf@2.37.3/ttf/{{ $file }}.ttf); }
    @endforeach
    .pick { display: inline-block; margin: 0 6px 6px 0; }
    .pick input { position: absolute; opacity: 0; }
    .pick span { display: block; padding: 7px 14px; border: 2px solid #d5e2de; border-radius: 10px; background: #fff; cursor: pointer; }
    .pick input:checked + span { border-color: #173f3a; background: #fff6d6; }
    .pick input:focus-visible + span { outline: 2px solid #ffcc4d; }
    #preview { width: 100%; height: 720px; border: 1px solid #d5e2de; border-radius: 12px; background: #fff; }
</style>

<h2 class="h4">Voucher designer</h2>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

@if($schools->isNotEmpty())
    <form method="GET" class="mb-3"><select name="school" class="custom-select" onchange="this.form.submit()">
        <option value="">Default for all schools</option>
        @foreach($schools as $s)<option value="{{ $s->id }}" @if($schoolId === $s->id) selected @endif>{{ $s->name }}</option>@endforeach
    </select></form>
@endif

<div class="row">
    <form id="design" method="POST" action="{{ route('design.save') }}" enctype="multipart/form-data" class="col-lg-5">
        @csrf
        <input type="hidden" name="school" value="{{ $schoolId }}">

        @foreach(['style' => 'styles', 'font' => 'fonts'] as $field => $list)
            <label class="d-block font-weight-bold mt-2">{{ ucfirst($field) }}</label>
            @foreach(config('voucher.'.$list) as $value => $label)
                <label class="pick"><input type="radio" name="{{ $field }}" value="{{ $value }}" @if($template->$field === $value) checked @endif>
                    <span @if($field === 'font') style="font-family: {{ $value }}" @endif>{{ $label }}</span></label>
            @endforeach
        @endforeach
        <small class="d-block text-muted mb-2">Urdu and Arabic always use their own script font.</small>

        <div class="form-row">
            @foreach(['color' => 'colors', 'size' => 'sizes', 'layout' => 'layouts', 'language' => 'languages', 'logo_position' => 'logo_positions'] as $field => $list)
                <div class="col-6 mb-2"><label>{{ ucfirst(str_replace('_', ' ', $field)) }}</label><select name="{{ $field }}" class="custom-select">
                    @foreach(config('voucher.'.$list) as $value => $label)<option value="{{ $value }}" @if((string) $template->$field === (string) $value) selected @endif>{{ $label }}</option>@endforeach
                </select></div>
            @endforeach
        </div>

        <div class="form-row mb-2">
            @foreach(['sample_name' => 'Preview: student name', 'sample_father' => 'Father name', 'sample_course' => 'Course'] as $field => $label)
                <div class="col-4"><label>{{ $label }}</label><input name="{{ $field }}" class="form-control"></div>
            @endforeach
        </div>

        <label>Logo (PNG or JPG, up to 300 KB)</label>
        <input type="file" name="logo_file" accept="image/png,image/jpeg" class="form-control-file mb-1">
        @if($template->logo)<label><input type="checkbox" name="remove_logo" value="1"> Remove saved logo</label>@endif
        <label class="d-block"><input type="checkbox" name="watermark" value="1" @if($template->watermark) checked @endif> Light watermark (school name and logo)</label>

        <label>Bank details</label><textarea name="bank_details" class="form-control mb-2" rows="3">{{ $template->bank_details }}</textarea>
        <label>Footer note</label><input name="footer" class="form-control mb-3" value="{{ $template->footer }}">

        <button class="btn btn-success">Save design</button>
        <button type="button" id="open" class="btn btn-outline-secondary">Open preview in new tab</button>
    </form>

    <div class="col-lg-7 mt-3 mt-lg-0">
        <iframe id="preview" name="preview" title="Voucher preview"></iframe>
    </div>
</div>

<script>
    (function () {
        const form = document.getElementById('design');
        const save = form.action;
        let timer;

        // form.submit() sends the unsaved choices without triggering the page loader
        function preview(target) {
            form.action = @json(route('design.preview'));
            form.target = target;
            form.submit();
            form.action = save;
            form.target = '';
        }
        const later = () => { clearTimeout(timer); timer = setTimeout(() => preview('preview'), 700); };

        form.addEventListener('change', later);
        form.addEventListener('input', later);
        document.getElementById('open').addEventListener('click', () => preview('_blank'));
        preview('preview');
    })();
</script>
@endsection
