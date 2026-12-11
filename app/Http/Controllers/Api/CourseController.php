<?php

namespace App\Http\Controllers\Api;
 use App\Http\Controllers\Controller;
 use App\Models\Course;
 use App\Http\Requests\Course\StoreCourseRequest;
 use App\Http\Requests\Course\UpdateCourseRequest;
 use App\Http\Resources\CourseResource;
 class CourseController extends Controller {
     public function index() { return CourseResource::collection(Course::query()->orderBy('id')->get()); }
     public function store(StoreCourseRequest $request) {
         $record = Course::query()->create($request->validated());
         return CourseResource::make($record->refresh())->response()->setStatusCode(201);
     }
     public function show(Course $course) { return CourseResource::make($course); }
     public function update(UpdateCourseRequest $request, Course $course) {
         $course->update($request->validated());
         return CourseResource::make($course->refresh());
     }
     public function destroy(Course $course) { $course->delete(); return response()->noContent(); }
 }
