<div class="card card-body mb-3">
    <strong>Upload from Excel</strong>
    <small class="text-muted mb-2">.xlsx (first sheet) or .csv. <a href="{{ route('import.template', $type) }}" data-no-loader download>Download the column template</a></small>
    @if($errors->has('file') || $errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    @if($result = session('import'))
        <div class="alert alert-info">
            {{ $result['added'] }} row(s) added, {{ count($result['skipped']) }} skipped.
            @foreach(array_slice($result['skipped'], 0, 20) as $line)<div>{{ $line }}</div>@endforeach
        </div>
    @endif
    <form method="POST" action="{{ route('import.store', $type) }}" enctype="multipart/form-data" class="form-inline">
        @csrf
        <input type="file" name="file" accept=".xlsx,.csv" class="form-control-file w-auto mr-2" required>
        <button class="btn btn-success btn-sm">Upload</button>
    </form>
</div>
