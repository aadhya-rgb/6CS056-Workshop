<?php

namespace App\Http\Controllers\Api;
 use App\Http\Controllers\Controller;
 use App\Models\Student;
 use App\Http\Requests\Student\StoreStudentRequest;
 use App\Http\Requests\Student\UpdateStudentRequest;
 use App\Http\Resources\StudentResource;
 class StudentController extends Controller {
     public function index() { return StudentResource::collection(Student::query()->orderBy('id')->get()); }
     public function store(StoreStudentRequest $request) {
         $record = Student::query()->create($request->validated());
         return StudentResource::make($record)->response()->setStatusCode(201);
     }
     public function show(Student $student) { return StudentResource::make($student); }
     public function update(UpdateStudentRequest $request, Student $student) {
         $student->update($request->validated());
         return StudentResource::make($student->refresh());
     }
     public function destroy(Student $student) { $student->delete(); return response()->noContent(); }
 }
