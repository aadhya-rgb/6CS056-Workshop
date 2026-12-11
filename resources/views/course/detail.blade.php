<!doctype html>
<html><head><title>Course details</title></head><body>
<nav><a href="/students">Students</a> | <a href="/courses">Courses</a></nav>
@if(session('success')) <p>{{ session('success') }}</p> @endif
<h1>Course details</h1>
<p><strong>Id:</strong> {{ $record->id }}</p>
<p><strong>Name:</strong> {{ $record->name }}</p>
<p><strong>Description:</strong> {{ $record->description }}</p>
<p><strong>Duration:</strong> {{ $record->duration }}</p>
<p><strong>Fee:</strong> {{ number_format($record->fee, 2) }}</p>
<p><strong>Difficulty:</strong> {{ $record->difficulty }}</p>
<p><strong>Is Active:</strong> {{ $record->is_active ? 'Yes' : 'No' }}</p>
<a href="/courses/{{ $record->id }}/edit">Edit</a> | <a href="/courses">Back to list</a>
</body></html>
