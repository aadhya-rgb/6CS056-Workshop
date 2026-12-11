@extends('layouts.app')
@section('title', 'Courses')
@section('content')
<h1>Courses</h1>
<a href="{{ route('courses.create') }}">Add course</a>
 <table border="1" cellpadding="8">
 <thead><tr><th>Id</th><th>Name</th><th>Duration</th><th>Fee</th><th>Difficulty</th><th>Is Active</th><th>Actions</th></tr></thead>
 <tbody>
 @forelse($records as $record)
 <tr><td>{{ $record->id }}</td><td>{{ $record->name }}</td><td>{{ $record->duration }}</td><td>{{ number_format($record->fee, 2) }}</td><td>{{ $record->difficulty }}</td><td>{{ $record->is_active ? 'Yes' : 'No' }}</td>
 <td><a href="{{ route('courses.show', $record) }}">Details</a> <a href="{{ route('courses.edit', $record) }}">Edit</a>
 <form action="{{ route('courses.destroy', $record) }}" method="POST" style="display:inline">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
 @empty <tr><td colspan="7">No courses found.</td></tr>
 @endforelse
 </tbody></table>
@endsection
