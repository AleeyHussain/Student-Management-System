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
            'courses' => \App\Models\Course::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required',
            'month' => 'required|date_format:Y-m',
            'amount' => 'nullable|integer|min:1',
            'due_date' => 'required|date',
            'late_fine' => 'required|integer|min:0',
            'student_name' => 'nullable|string|max:100', 'father_name' => 'nullable|string|max:100',
            'roll_no' => 'nullable|string|max:30', 'course' => 'nullable|string|max:100', 'note' => 'nullable|string|max:150',
            'other_charges' => 'nullable|integer|min:0', 'discount' => 'nullable|integer|min:0',
        ]);
        $data['other_charges'] ??= 0;
        $data['discount'] ??= 0;

        if (!empty($data['amount']) && $data['discount'] > $data['amount']) {
            return back()->withErrors('Discount cannot be more than the amount.');
        }

        // Personal details make no sense when generating for everyone
        if ($data['student_id'] === 'all') {
            unset($data['student_name'], $data['father_name'], $data['roll_no']);
        }

        // Both queries are limited to this school by the global scope
        $students = $data['student_id'] === 'all' ? Student::all() : collect([Student::findOrFail($data['student_id'])]);

        $created = 0;
        foreach ($students as $student) {
            $values = $data;

            if (empty($data['amount'])) {
                $enrolment = \App\Models\Enrollment::with('batch.course')->where('student_id', $student->id)->latest()->first();
                if (!$enrolment) {
                    continue;
                }
                $values['discount'] = (int) $enrolment->discount;
                $values['amount'] = (int) $enrolment->fee + $values['discount'];
                $values['course'] = $enrolment->batch?->course?->name;
            }

            $voucher = Voucher::firstOrCreate(['student_id' => $student->id, 'month' => $data['month'], 'course' => $values['course'] ?? null], $values);
            $created += (int) $voucher->wasRecentlyCreated;
        }

        return back()->with('success', "$created voucher(s) created.");
    }

    public function courseFee(Request $request)
    {
        $data = $request->validate(['course_id' => 'required', 'fee' => 'required|integer|min:0']);
        \App\Models\Course::findOrFail($data['course_id'])->update(['fee' => $data['fee']]);

        return back()->with('success', 'Course fee saved.');
    }

    // A student picks a course and gets a voucher in their own name
    public function choose(Request $request)
    {
        $student = Student::where('user_id', auth()->id())->first();
        if (!$student) {
            return back()->withErrors('Your login is not linked to a student record. Ask your school admin.');
        }
        $course = \App\Models\Course::where('fee', '>', 0)->findOrFail($request->integer('course_id'));

        Voucher::firstOrCreate(
            ['student_id' => $student->id, 'month' => now()->format('Y-m'), 'course' => $course->name],
            ['amount' => $course->fee, 'due_date' => now()->addDays(10), 'late_fine' => 0, 'status' => 'unpaid'],
        );

        return back()->with('success', 'Your voucher is ready below.');
    }

    // Guest trial: sample PDF only, nothing is saved
    public function trial(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:60', 'course' => ['required', Rule::in(array_keys(config('demo.courses')))]]);

        $voucher = new Voucher(['month' => now()->format('Y-m'), 'amount' => config('demo.courses')[$data['course']],
            'due_date' => now()->addDays(10), 'late_fine' => 200, 'status' => 'unpaid', 'course' => $data['course'], 'note' => 'SAMPLE - not payable']);
        $voucher->setRelation('student', new Student(['name' => $data['name']]));

        return $this->pdf($voucher, new VoucherTemplate(config('voucher.defaults')), new School(['name' => 'Demo School']));
    }

    public function paid(Voucher $voucher)
    {
        $voucher->update(['status' => 'paid']);
        return back()->with('success', 'Marked as paid.');
    }

    public function mine()
    {
        $vouchers = Voucher::whereHas('student', fn ($q) => $q->where('user_id', auth()->id()))->latest('month')->get();
        $courses = \App\Models\Course::where('fee', '>', 0)->orderBy('name')->get();
        return view('vouchers.mine', compact('vouchers', 'courses'));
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
        $sample->fill([
            'student_name' => $request->input('sample_name') ?: 'Sample Student', 'father_name' => $request->input('sample_father'),
            'course' => $request->input('sample_course'),
        ]);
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
            'short' => $school?->abbreviation,
            'student' => $voucher->student_name ?: $voucher->student?->name,
            'father' => $voucher->father_name,
            'roll' => $voucher->roll_no,
            'course' => $voucher->course,
            'other' => (int) $voucher->other_charges,
            'discount' => (int) $voucher->discount,
            'note' => $voucher->note,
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
