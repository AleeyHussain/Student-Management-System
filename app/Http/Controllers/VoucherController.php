<?php

namespace App\Http\Controllers;

use App\Models\{School, Student, Voucher, VoucherTemplate};
use App\Support\VoucherPdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VoucherController extends Controller
{
    public function index()
    {
        return view('vouchers.index', [
            'vouchers' => Voucher::with('student')->latest()->paginate(20),
            'students' => Student::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required',
            'month' => 'required|date_format:Y-m',
            'amount' => 'required|integer|min:1',
            'due_date' => 'required|date',
            'late_fine' => 'required|integer|min:0',
        ]);

        // Both queries are limited to this school by the global scope
        $students = $data['student_id'] === 'all' ? Student::all() : collect([Student::findOrFail($data['student_id'])]);

        foreach ($students as $student) {
            Voucher::firstOrCreate(['student_id' => $student->id, 'month' => $data['month']], $data);
        }

        return back()->with('success', 'Vouchers generated.');
    }

    public function paid(Voucher $voucher)
    {
        $voucher->update(['status' => 'paid']);
        return back()->with('success', 'Marked as paid.');
    }

    public function mine()
    {
        $vouchers = Voucher::whereHas('student', fn ($q) => $q->where('user_id', auth()->id()))->latest('month')->get();
        return view('vouchers.mine', compact('vouchers'));
    }

    public function download(Voucher $voucher)
    {
        $user = auth()->user();
        abort_unless(in_array($user->role, ['admin', 'teacher', 'super_admin']) || $voucher->student?->user_id === $user->id, 403);

        return $this->pdf($voucher, VoucherTemplate::for($voucher->school_id), School::find($voucher->school_id));
    }

    public function design(Request $request)
    {
        $schoolId = $this->schoolId($request);
        return view('vouchers.design', [
            'template' => VoucherTemplate::for($schoolId),
            'schoolId' => $schoolId,
            'schools' => auth()->user()->role === 'super_admin' ? School::all()->sortBy('name', SORT_NATURAL) : collect(),
        ]);
    }

    public function save(Request $request)
    {
        $schoolId = $this->schoolId($request);
        VoucherTemplate::updateOrCreate(['school_id' => $schoolId], $this->design_data($request, $schoolId));

        return back()->with('success', 'Design saved.');
    }

    public function preview(Request $request)
    {
        $schoolId = $this->schoolId($request);
        $sample = new Voucher(['month' => now()->format('Y-m'), 'amount' => 5000, 'due_date' => now()->addDays(10), 'late_fine' => 200, 'status' => 'unpaid']);
        $sample->setRelation('student', new Student(['name' => 'Sample Student']));

        return $this->pdf($sample, new VoucherTemplate($this->design_data($request, $schoolId)), School::find($schoolId));
    }

    // School admins can only touch their own design; null means the default
    private function schoolId(Request $request): ?int
    {
        $user = auth()->user();
        return $user->role === 'super_admin' ? ($request->integer('school') ?: null) : $user->school_id;
    }

    private function design_data(Request $request, ?int $schoolId): array
    {
        $rules = [
            'bank_details' => 'nullable|string|max:500', 'footer' => 'nullable|string|max:200',
            'logo_file' => 'nullable|image|mimes:png,jpg,jpeg|max:300',
        ];
        foreach (['color' => 'colors', 'font' => 'fonts', 'size' => 'sizes', 'layout' => 'layouts',
                  'language' => 'languages', 'style' => 'styles', 'logo_position' => 'logo_positions'] as $field => $list) {
            $rules[$field] = ['required', Rule::in(array_keys(config("voucher.$list")))];
        }
        $data = $request->validate($rules);
        unset($data['logo_file']);
        $data['watermark'] = $request->boolean('watermark');

        // New upload, removed, or keep the current one
        $data['logo'] = match (true) {
            $request->hasFile('logo_file') => base64_encode($request->file('logo_file')->getContent()),
            $request->boolean('remove_logo') => null,
            default => VoucherTemplate::for($schoolId)->logo,
        };

        return $data;
    }

    private function pdf(Voucher $voucher, VoucherTemplate $template, ?School $school)
    {
        $pdf = VoucherPdf::render($template->toArray(), [
            'school' => $school?->name ?? 'Your School',
            'student' => $voucher->student?->name,
            'number' => $voucher->id ? 'V-' . str_pad($voucher->id, 5, '0', STR_PAD_LEFT) : 'PREVIEW',
            'month' => $voucher->month,
            'issued' => ($voucher->created_at ?? now())->format('d-m-Y'),
            'due' => $voucher->due_date->format('d-m-Y'),
            'amount' => $voucher->amount,
            'late' => $voucher->late_fine,
            'status' => $voucher->status,
        ], storage_path('app/mpdf'));

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="voucher-' . $voucher->month . '.pdf"',
        ]);
    }
}
