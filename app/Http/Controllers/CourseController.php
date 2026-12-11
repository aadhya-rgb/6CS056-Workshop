<?php

namespace App\Http\Controllers;
 use App\Models\Course;
 use App\Http\Requests\StoreCourseRequest;
 use App\Http\Requests\UpdateCourseRequest;
 class CourseController extends Controller {
     public function index() {
         $records = Course::query()->orderBy('id')->get();
         return view('course.list', compact('records'));
     }
     public function create() { return view('course.create'); }
     public function store(StoreCourseRequest $request) {
         Course::query()->create($request->validated());
         return to_route('courses.index')->with('success', 'Course saved.');
     }
     public function show(Course $course) { return view('course.detail', ['record' => $course]); }
     public function edit(Course $course) { return view('course.edit', ['record' => $course]); }
     public function update(UpdateCourseRequest $request, Course $course) {
         $course->update($request->validated());
         return to_route('courses.show', $course)->with('success', 'Course updated.');
     }
     public function destroy(Course $course) {
         $course->delete();
         return to_route('courses.index')->with('success', 'Course removed.');
     }
 }
