@php
    $ur = $template->language === 'ur';
    $t = $ur
        ? ['title' => 'فیس واؤچر', 'student' => 'طالب علم', 'month' => 'مہینہ', 'amount' => 'رقم', 'due' => 'آخری تاریخ', 'late' => 'لیٹ فیس', 'copies' => ['بینک کاپی', 'اسکول کاپی', 'طالب علم کاپی']]
        : ['title' => 'Fee Voucher', 'student' => 'Student', 'month' => 'Month', 'amount' => 'Amount (Rs)', 'due' => 'Due date', 'late' => 'Late fine (Rs)', 'copies' => ['Bank copy', 'School copy', 'Student copy']];
    $copies = $template->layout == '3' ? $t['copies'] : [$t['copies'][2]];
    $rows = [
        'student' => $voucher->student?->name,
        'month' => $voucher->month,
        'amount' => number_format($voucher->amount),
        'due' => $voucher->due_date->format('d-m-Y'),
        'late' => number_format($voucher->late_fine),
    ];
@endphp
<html dir="{{ $ur ? 'rtl' : 'ltr' }}" lang="{{ $template->language }}">
<body style="font-family: {{ $ur ? 'xbriyaz' : $template->font }}; font-size: {{ $template->size }}pt;">
    @foreach($copies as $copy)
        <div style="border: 2px solid {{ $template->color }}; padding: 8px; margin-bottom: 10px;">
            <div style="background: {{ $template->color }}; color: #ffffff; padding: 6px;">
                <b>{{ $school?->name }}</b> - {{ $t['title'] }} ({{ $copy }})
            </div>
            <table width="100%" cellpadding="3">
                @foreach($rows as $key => $value)
                    <tr><td width="40%">{{ $t[$key] }}</td><td><b>{{ $value }}</b></td></tr>
                @endforeach
            </table>
            <div>{!! nl2br(e($template->bank_details)) !!}</div>
            <div style="color: {{ $template->color }};">{{ $template->footer }}</div>
        </div>
    @endforeach
</body>
</html>
