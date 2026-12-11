<?php

use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;
Route::view('/', 'welcome');
Route::get('/students', function () {
     return view('student.list', ['records' => Student::query()->orderBy('id')->get()]);
 })->name('students.index');
 Route::get('/students/create', fn () => view('student.create'))->name('students.create');
 Route::post('/students', function (Request $request) {
     $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('students', 'email')],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'date_of_birth' => ['nullable', 'date'],
        ]);
     Student::query()->create($data);
     return redirect('/students')->with('success', 'Student saved.');
 })->name('students.store');
 Route::get('/students/{id}', function ($id) {
     return view('student.detail', ['record' => Student::findOrFail($id)]);
 })->name('students.show');
 Route::get('/students/{id}/edit', function ($id) {
     return view('student.edit', ['record' => Student::findOrFail($id)]);
 })->name('students.edit');
 Route::put('/students/{id}', function (Request $request, $id) {
     $record = Student::findOrFail($id);
     $record->update($request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('students', 'email')->ignore($record->id)],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'date_of_birth' => ['nullable', 'date'],
        ]));
     return redirect('/students/'.$id)->with('success', 'Student updated.');
 })->name('students.update');
 Route::delete('/students/{id}', function ($id) {
     Student::findOrFail($id)->delete();
     return redirect('/students')->with('success', 'Student removed.');
 })->name('students.destroy');
Route::get('/courses', function () {
     return view('course.list', ['records' => Course::query()->orderBy('id')->get()]);
 })->name('courses.index');
 Route::get('/courses/create', fn () => view('course.create'))->name('courses.create');
 Route::post('/courses', function (Request $request) {
     $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration' => ['required', 'integer', 'min:1'],
            'fee' => ['required', 'numeric', 'min:0'],
            'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active' => ['boolean'],
        ]);
     Course::query()->create($data);
     return redirect('/courses')->with('success', 'Course saved.');
 })->name('courses.store');
 Route::get('/courses/{id}', function ($id) {
     return view('course.detail', ['record' => Course::findOrFail($id)]);
 })->name('courses.show');
 Route::get('/courses/{id}/edit', function ($id) {
     return view('course.edit', ['record' => Course::findOrFail($id)]);
 })->name('courses.edit');
 Route::put('/courses/{id}', function (Request $request, $id) {
     $record = Course::findOrFail($id);
     $record->update($request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration' => ['required', 'integer', 'min:1'],
            'fee' => ['required', 'numeric', 'min:0'],
            'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active' => ['boolean'],
        ]));
     return redirect('/courses/'.$id)->with('success', 'Course updated.');
 })->name('courses.update');
 Route::delete('/courses/{id}', function ($id) {
     Course::findOrFail($id)->delete();
     return redirect('/courses')->with('success', 'Course removed.');
 })->name('courses.destroy');
