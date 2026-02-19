<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use App\Models\Teacher;
use Illuminate\View\View;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
         $teachers = Teacher::all();
        return view ('teachers.index')->with('teachers', $teachers);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
         return view('teachers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request): RedirectResponse
{
    $input = $request->all();
    Teacher::create($input);
    
    // Redirect to the plural URL you defined in web.php
    return redirect('teachers')->with('flash_message', 'Teacher Added!');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
         $teachers = Teacher::find($id);
        return view('teachers.show')->with('teachers', $teachers);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
         $teachers = Teacher::find($id);
        return view('teachers.edit')->with('teachers', $teachers);
    }

    /**
     * Update the specified resource in storage.
     */
 public function update(Request $request, string $id): RedirectResponse
{
    // findOrFail throws a 404 error if the Teacher isn't found
    $teachers = Teacher::findOrFail($id); 
    
    $input = $request->all();
    $teachers->update($input);
    
    // Fix the plural redirect here too!
    return redirect('teachers')->with('flash_message', 'Teacher Updated!'); 
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        Teacher::destroy($id);
        return redirect('teachers')->with('flash_message', 'Teacher deleted!');
    }
}





