<?php

namespace App\Http\Controllers;

use App\Models\student;

use Illuminate\Http\Request;

class studentController extends Controller
{
    public function index()
{
    $students = student::all();

    return view('student.index', compact('students'));
}
   public function create(){
    return view('student.create');
   }
   public function store(Request $request)
{
    $validated = $request->validate([
        'Name' => ['required', 'string', 'max:255'],
        'FatherName' => ['required', 'string', 'max:255'],
        'Email' => ['required', 'email', 'max:255', 'unique:student,Email'],
        'Phone' => ['required', 'string', 'max:255'],
        'job' => ['required', 'string', 'max:255'],
        'Address' => ['required', 'string'],
    ]);

    student::create($validated);

    return redirect()
        ->route('student.create')
        ->with('success', 'Student saved successfully.');
}
}
