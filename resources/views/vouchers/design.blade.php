@extends('layout')
@section('content')
<style>
    @foreach(['dejavusans' => 'DejaVuSans', 'dejavusanscondensed' => 'DejaVuSansCondensed', 'dejavuserif' => 'DejaVuSerif', 'dejavuserifcondensed' => 'DejaVuSerifCondensed', 'dejavusansmono' => 'DejaVuSansMono'] as $key => $file)
        @@font-face { font-family: {{ $key }}; src: url(https://cdn.jsdelivr.net/npm/dejavu-fonts-ttf@2.37.3/ttf/{{ $file }}.ttf); }
    @endforeach
    .designer { display: grid; grid-template-columns: minmax(0, 5fr) minmax(0, 7fr); gap: 16px; align-items: start; margin-bottom: 24px; }
    .block { background: #fff; border: 1px solid #e3ebe8; border-radius: 14px; padding: 16px; margin-bottom: 16px; }
    .block h3 { font-size: 1rem; font-weight: 700; color: #173f3a; margin-bottom: 12px; }
    .picks { display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 8px; }
    .fields { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px; }
    .fields label, .picks label { margin: 0; min-width: 0; }
    .fields .form-control, .fields .custom-select { margin-top: 4px; }
    .full { display: block; }
    .full > * { display: block; margin-top: 4px; max-width: 100%; }
    .check { display: block; margin: 4px 0 0; }
    .actions { display: flex; flex-wrap: wrap; gap: 8px; }
    .preview-block { position: sticky; top: 84px; }
    .pick { position: relative; }
    .pick input { position: absolute; opacity: 0; }
    .pick span { display: flex; align-items: center; justify-content: center; height: 100%; min-height: 44px; text-align: center; padding: 6px 10px; border: 2px solid #d5e2de; border-radius: 10px; background: #fff; cursor: pointer; }
    .pick input:checked + span { border-color: #173f3a; background: #fff6d6; }
    .pick input:focus-visible + span { outline: 2px solid #ffcc4d; }
    #preview { width: 100%; height: 720px; border: 1px solid #d5e2de; border-radius: 12px; background: #fff; }
    @@media (max-width: 991px) { .designer { grid-template-columns: minmax(0, 1fr); } .preview-block { position: static; } }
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

<div class="designer">
    <form id="design" method="POST" action="{{ route('design.save') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="school" value="{{ $schoolId }}">

        @foreach(['style' => 'styles', 'font' => 'fonts'] as $field => $list)
            <section class="block">
                <h3>{{ ucfirst($field) }}</h3>
                <div class="picks">
                    @foreach(config('voucher.'.$list) as $value => $label)
                        <label class="pick"><input type="radio" name="{{ $field }}" value="{{ $value }}" @if($template->$field === $value) checked @endif>
                            <span @if($field === 'font') style="font-family: {{ $value }}" @endif>{{ $label }}</span></label>
                    @endforeach
                </div>
                @if($field === 'font')<small class="text-muted">Urdu and Arabic use their own script font.</small>@endif
            </section>
        @endforeach

        <section class="block">
            <h3>Page and language</h3>
            <div class="fields">
                @foreach(['color' => 'colors', 'size' => 'sizes', 'layout' => 'layouts', 'language' => 'languages'] as $field => $list)
                    <label>{{ ucfirst($field) }}<select name="{{ $field }}" class="custom-select">
                        @foreach(config('voucher.'.$list) as $value => $label)<option value="{{ $value }}" @if((string) $template->$field === (string) $value) selected @endif>{{ $label }}</option>@endforeach
                    </select></label>
                @endforeach
            </div>
        </section>

        <section class="block">
            <h3>Logo and watermark</h3>
            <label class="full">Logo (PNG or JPG, up to 300 KB)<input type="file" name="logo_file" accept="image/png,image/jpeg" class="form-control-file"></label>
            <label class="full">Logo position<select name="logo_position" class="custom-select">
                @foreach(config('voucher.logo_positions') as $value => $label)<option value="{{ $value }}" @if($template->logo_position === $value) selected @endif>{{ $label }}</option>@endforeach
            </select></label>
            @if($template->logo)<label class="check"><input type="checkbox" name="remove_logo" value="1"> Remove saved logo</label>@endif
            <label class="check"><input type="checkbox" name="watermark" value="1" @if($template->watermark) checked @endif> Light watermark</label>
        </section>

        <section class="block">
            <h3>Preview details (not saved)</h3>
            <div class="fields">
                @foreach(['sample_name' => 'Student name', 'sample_father' => 'Father name', 'sample_course' => 'Course'] as $field => $label)
                    <label>{{ $label }}<input name="{{ $field }}" class="form-control"></label>
                @endforeach
            </div>
        </section>

        <section class="block">
            <h3>Bank details and footer</h3>
            <label class="full">Bank details<textarea name="bank_details" class="form-control" rows="3">{{ $template->bank_details }}</textarea></label>
            <label class="full">Footer note<input name="footer" class="form-control" value="{{ $template->footer }}"></label>
        </section>

        <section class="block actions">
            <button class="btn btn-success">Save design</button>
            <button type="button" id="open" class="btn btn-outline-secondary">Open preview in new tab</button>
        </section>
    </form>

    <section class="block preview-block">
        <h3>Live preview</h3>
        <iframe id="preview" name="preview" title="Voucher preview"></iframe>
    </section>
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
