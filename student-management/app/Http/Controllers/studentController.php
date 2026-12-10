<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;

class studentController extends Controller
{
   public function create(){
    return view('student.create');
   }
   public function store(Request $request)
{
    $student = new student();

    $student->Name = $request->Name;
    $student->FatherName = $request->FatherName;
    $student->Email = $request->Email;
    $student->Phone = $request->Phone;
    $student->job = $request->job;
    $student->Address = $request->Address;

    $student->save();

    return "Student Saved Successfully!";
}
}
