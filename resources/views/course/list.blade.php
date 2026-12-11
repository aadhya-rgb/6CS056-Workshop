<!doctype html>
<html><head><title>Courses</title></head><body>
<nav><a href="/students">Students</a> | <a href="/courses">Courses</a></nav>
@if(session('success')) <p>{{ session('success') }}</p> @endif
<h1>Courses</h1>
<a href="/courses/create">Add course</a>
 <table border="1" cellpadding="8">
 <thead><tr><th>Id</th><th>Name</th><th>Duration</th><th>Fee</th><th>Difficulty</th><th>Is Active</th><th>Actions</th></tr></thead>
 <tbody>
 @forelse($records as $record)
 <tr><td>{{ $record->id }}</td><td>{{ $record->name }}</td><td>{{ $record->duration }}</td><td>{{ number_format($record->fee, 2) }}</td><td>{{ $record->difficulty }}</td><td>{{ $record->is_active ? 'Yes' : 'No' }}</td>
 <td><a href="/courses/{{ $record->id }}">Details</a> <a href="/courses/{{ $record->id }}/edit">Edit</a>
 <form action="/courses/{{ $record->id }}" method="POST" style="display:inline">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
 @empty <tr><td colspan="7">No courses found.</td></tr>
 @endforelse
 </tbody></table>
</body></html>
