<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use App\Models\Course;
use Illuminate\View\View;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $courses = Course::all();
        return view('courses.index')->with('courses', $courses);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('courses.create', ['teachers' => \App\Models\Teacher::orderBy('name')->get()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate(['fee' => 'required|integer|min:1', 'teacher_id' => 'nullable|integer']);
        if ($request->filled('teacher_id')) {
            \App\Models\Teacher::findOrFail($request->teacher_id);
        }
        $input = $request->all();
        Course::create($input);
        return redirect('courses')->with('flash_message', 'Course Added!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        $courses = Course::find($id);
        return view('courses.show')->with('courses', $courses);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        $courses = Course::find($id);
        return view('courses.edit', ['courses' => $courses, 'teachers' => \App\Models\Teacher::orderBy('name')->get()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $courses = Course::findOrFail($id);

        $request->validate(['fee' => 'required|integer|min:1', 'teacher_id' => 'nullable|integer']);
        if ($request->filled('teacher_id')) {
            \App\Models\Teacher::findOrFail($request->teacher_id);
        }
        $input = $request->all();
        $courses->update($input);

        return redirect('courses')->with('flash_message', 'Course Updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        Course::destroy($id);
        return redirect('courses')->with('flash_message', 'Course deleted!');
    }
}
