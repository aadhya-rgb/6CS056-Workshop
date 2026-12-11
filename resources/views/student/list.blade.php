<!doctype html>
<html><head><title>Students</title></head><body>
<nav><a href="/students">Students</a> | <a href="/courses">Courses</a></nav>
@if(session('success')) <p>{{ session('success') }}</p> @endif
<h1>Students</h1>
<a href="/students/create">Add student</a>
 <table border="1" cellpadding="8">
 <thead><tr><th>Id</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr></thead>
 <tbody>
 @forelse($records as $record)
 <tr><td>{{ $record->id }}</td><td>{{ $record->name }}</td><td>{{ $record->email }}</td><td>{{ $record->phone }}</td>
 <td><a href="/students/{{ $record->id }}">Details</a> <a href="/students/{{ $record->id }}/edit">Edit</a>
 <form action="/students/{{ $record->id }}" method="POST" style="display:inline">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
 @empty <tr><td colspan="5">No students found.</td></tr>
 @endforelse
 </tbody></table>
</body></html>
