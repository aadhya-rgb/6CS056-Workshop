<?php

namespace App\Http\Controllers;
 use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
 use App\Http\Requests\StoreCourseRequest;
 use App\Http\Requests\UpdateCourseRequest;
 class CourseController extends Controller {
     public function index(Request $request) {
         $account = $request->user();
         $query = $account->role === 'admin' ? Course::query() : $account->courses();
         $records = $query->orderBy('id')->get();
         return view('course.list', compact('records'));
     }
     public function create() { return view('course.create'); }
     public function store(StoreCourseRequest $request) {
         $request->user()->courses()->create($request->validated());
         return to_route('courses.index')->with('success', 'Course saved.');
     }
     public function show(Course $course) {
         Gate::authorize('manage-course', $course); return view('course.detail', ['record' => $course]); }
     public function edit(Course $course) {
         Gate::authorize('manage-course', $course); return view('course.edit', ['record' => $course]); }
     public function update(UpdateCourseRequest $request, Course $course) {
         Gate::authorize('manage-course', $course);
         $course->update($request->validated());
         return to_route('courses.show', $course)->with('success', 'Course updated.');
     }
     public function destroy(Course $course) {
         Gate::authorize('manage-course', $course);
         $course->delete();
         return to_route('courses.index')->with('success', 'Course removed.');
     }
 }
