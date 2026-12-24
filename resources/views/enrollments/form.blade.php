@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
@php $e = $enrollment ?? null; @endphp

<label>Enroll no</label>
<input name="enroll_no" class="form-control mb-3" value="{{ old('enroll_no', $e?->enroll_no) }}" required>

<label>Batch and course</label>
<select name="batch_id" id="batch" class="custom-select mb-3" required>
    <option value="">Select a batch</option>
    @foreach($batches as $b)
        <option value="{{ $b->id }}" data-fee="{{ (int) $b->course?->fee }}" @if(old('batch_id', $e?->batch_id) == $b->id) selected @endif>
            {{ $b->name }} - {{ $b->course?->name }} (Rs {{ number_format((int) $b->course?->fee) }})
        </option>
    @endforeach
</select>

<label>Student</label>
<select name="student_id" class="custom-select mb-3" required>
    <option value="">Select a student</option>
    @foreach($students as $s)
        <option value="{{ $s->id }}" @if(old('student_id', $e?->student_id) == $s->id) selected @endif>{{ $s->name }} ({{ $s->mobile }})</option>
    @endforeach
</select>

<label>Join date</label>
<input type="date" name="join_date" class="form-control mb-3" value="{{ old('join_date', $e?->join_date) }}" required>

<label>Discount (Rs)</label>
<input type="number" name="discount" id="discount" min="0" class="form-control mb-3" value="{{ old('discount', $e?->discount ?? 0) }}">

<p>Fee to pay: <strong id="net">-</strong></p>

<script>
    (function () {
        const batch = document.getElementById('batch');
        const discount = document.getElementById('discount');
        function show() {
            const fee = Number(batch.selectedOptions[0].dataset.fee || 0);
            document.getElementById('net').textContent = 'Rs ' + Math.max(fee - Number(discount.value), 0).toLocaleString();
        }
        batch.addEventListener('change', show);
        discount.addEventListener('input', show);
        show();
    })();
</script>
