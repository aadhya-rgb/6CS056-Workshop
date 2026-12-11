<!doctype html>
<html><head><title>Student details</title></head><body>
<nav><a href="/students">Students</a> | <a href="/courses">Courses</a></nav>
@if(session('success')) <p>{{ session('success') }}</p> @endif
<h1>Student details</h1>
<p><strong>Id:</strong> {{ $record->id }}</p>
<p><strong>Name:</strong> {{ $record->name }}</p>
<p><strong>Email:</strong> {{ $record->email }}</p>
<p><strong>Phone:</strong> {{ $record->phone }}</p>
<p><strong>Address:</strong> {{ $record->address }}</p>
<p><strong>Date Of Birth:</strong> {{ $record->date_of_birth }}</p>
<a href="/students/{{ $record->id }}/edit">Edit</a> | <a href="/students">Back to list</a>
</body></html>
