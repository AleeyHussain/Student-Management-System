<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use App\Models\Enrollment;
use App\Models\Batch;
use App\Models\Student;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $enrollments = Enrollment::all();
        return view('enrollments.index')->with('enrollments', $enrollments);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('enrollments.create', $this->options());
    }

    public function store(Request $request): RedirectResponse
    {
        Enrollment::create($this->data($request));

        return redirect('enrollments')->with('flash_message', 'Enrollment Added!');
    }

    public function show(string $id): View
    {
        $enrollments = Enrollment::find($id);
        return view('enrollments.show')->with('enrollments', $enrollments);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        return view('enrollments.edit', ['enrollment' => Enrollment::findOrFail($id)] + $this->options());
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        Enrollment::findOrFail($id)->update($this->data($request));

        return redirect('enrollments')->with('flash_message', 'Enrollment Updated!');
    }

    private function options(): array
    {
        return ['batches' => Batch::with('course')->get(), 'students' => Student::orderBy('name')->get()];
    }

    // The fee is worked out here from the course, never trusted from the form
    private function data(Request $request): array
    {
        $data = $request->validate([
            'enroll_no' => 'required|string|max:50',
            'batch_id' => 'required|integer',
            'student_id' => 'required|integer',
            'join_date' => 'required|date',
            'discount' => 'nullable|integer|min:0',
        ]);

        Student::findOrFail($data['student_id']); // only this school's records
        $fee = (int) Batch::with('course')->findOrFail($data['batch_id'])->course?->fee;
        $discount = (int) ($data['discount'] ?? 0);

        if ($fee === 0 || $discount > $fee) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'discount' => $fee === 0 ? 'Set a fee on this course first.' : 'Discount cannot be more than the course fee.',
            ]);
        }

        return ['discount' => $discount, 'fee' => $fee - $discount] + $data;
    }

    public function destroy(string $id): RedirectResponse
    {
        Enrollment::destroy($id);
        return redirect('enrollments')->with('flash_message', 'Enrollment deleted!');
    }
}
