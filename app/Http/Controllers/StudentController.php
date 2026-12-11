<?php

namespace App\Http\Controllers;
 use App\Models\Student;
 use App\Http\Requests\StoreStudentRequest;
 use App\Http\Requests\UpdateStudentRequest;
 class StudentController extends Controller {
     public function index() {
         $records = Student::query()->orderBy('id')->get();
         return view('student.list', compact('records'));
     }
     public function create() { return view('student.create'); }
     public function store(StoreStudentRequest $request) {
         Student::query()->create($request->validated());
         return to_route('students.index')->with('success', 'Student saved.');
     }
     public function show(Student $student) { return view('student.detail', ['record' => $student]); }
     public function edit(Student $student) { return view('student.edit', ['record' => $student]); }
     public function update(UpdateStudentRequest $request, Student $student) {
         $student->update($request->validated());
         return to_route('students.show', $student)->with('success', 'Student updated.');
     }
     public function destroy(Student $student) {
         $student->delete();
         return to_route('students.index')->with('success', 'Student removed.');
     }
 }
