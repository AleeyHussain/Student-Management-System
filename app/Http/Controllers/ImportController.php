<?php

namespace App\Http\Controllers;

use App\Models\{Batch, Enrollment, Student};
use App\Support\SheetReader;
use Illuminate\Http\Request;

class ImportController extends Controller
{
    private const COLUMNS = [
        'students' => ['name', 'mobile', 'address'],
        'enrollments' => ['enroll_no', 'name', 'mobile', 'batch', 'course', 'join_date', 'discount'],
    ];

    public function template(string $type)
    {
        abort_unless(isset(self::COLUMNS[$type]), 404);

        return response(implode(',', self::COLUMNS[$type]) . "\n", 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$type-template.csv\"",
        ]);
    }

    public function store(Request $request, string $type)
    {
        abort_unless(isset(self::COLUMNS[$type]), 404);
        $request->validate(['file' => 'required|file|extensions:xlsx,csv|max:2048']);

        $file = $request->file('file');
        $rows = SheetReader::read($file->getRealPath(), $file->getClientOriginalExtension());
        if (!$rows || count($rows) > 1000) {
            return back()->withErrors('The file must have a header row and between 1 and 1000 data rows.');
        }

        $added = 0;
        $skipped = [];
        foreach ($rows as $i => $row) {
            $problem = $type === 'students' ? $this->addStudent($row) : $this->addEnrollment($row);
            $problem ? $skipped[] = 'Row ' . ($i + 2) . ": $problem" : $added++;
        }

        return back()->with('import', ['added' => $added, 'skipped' => $skipped]);
    }

    // Same name and mobile means the same student (siblings share a number)
    private function findStudent(string $name, string $mobile): ?Student
    {
        return Student::where('mobile', $mobile)->get()->first(fn ($s) => strcasecmp($s->name, $name) === 0);
    }

    private function addStudent(array $row): ?string
    {
        $name = $row['name'] ?? '';
        $mobile = SheetReader::mobile($row['mobile'] ?? '');
        if ($name === '' || $mobile === '') {
            return 'name and mobile are required';
        }
        if ($this->findStudent($name, $mobile)) {
            return "$name is already in the list";
        }
        Student::create(['name' => $name, 'mobile' => $mobile, 'address' => ($row['address'] ?? '') ?: '-']);

        return null;
    }

    private function addEnrollment(array $row): ?string
    {
        $name = $row['name'] ?? '';
        $mobile = SheetReader::mobile($row['mobile'] ?? '');
        $date = SheetReader::date($row['join_date'] ?? '');
        if ($name === '' || $mobile === '' || ($row['enroll_no'] ?? '') === '' || !$date) {
            return 'enroll_no, name, mobile and a valid join_date are required';
        }

        $batches = Batch::with('course')->where('name', $row['batch'] ?? '')->get();
        if (!empty($row['course'])) {
            $batches = $batches->filter(fn ($b) => strcasecmp((string) $b->course?->name, $row['course']) === 0);
        }
        if ($batches->count() !== 1) {
            return $batches->isEmpty() ? 'batch not found' : 'several batches have this name, so fill in the course';
        }
        $batch = $batches->first();
        $fee = (int) $batch->course?->fee;
        $discount = (int) str_replace(',', '', $row['discount'] ?? '');
        if ($fee === 0 || $discount < 0 || $discount > $fee) {
            return 'check the course fee and discount';
        }

        $student = $this->findStudent($name, $mobile)
            ?? Student::create(['name' => $name, 'mobile' => $mobile, 'address' => '-']);

        if (Enrollment::where('student_id', $student->id)->where('batch_id', $batch->id)->exists()) {
            return "$name is already in this batch";
        }
        Enrollment::create(['enroll_no' => $row['enroll_no'], 'batch_id' => $batch->id, 'student_id' => $student->id,
            'join_date' => $date, 'discount' => $discount, 'fee' => $fee - $discount]);

        return null;
    }
}
