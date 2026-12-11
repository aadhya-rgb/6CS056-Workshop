@extends('layouts.app')
@section('title', 'Students')
@section('content')
<h1>Students</h1>
<a href="{{ route('students.create') }}">Add student</a>
 <table border="1" cellpadding="8">
 <thead><tr><th>Id</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr></thead>
 <tbody>
 @forelse($records as $record)
 <tr><td>{{ $record->id }}</td><td>{{ $record->name }}</td><td>{{ $record->email }}</td><td>{{ $record->phone }}</td>
 <td><a href="{{ route('students.show', $record) }}">Details</a> <a href="{{ route('students.edit', $record) }}">Edit</a>
 <form action="{{ route('students.destroy', $record) }}" method="POST" style="display:inline">@csrf @method('DELETE') <button>Delete</button></form></td></tr>
 @empty <tr><td colspan="5">No students found.</td></tr>
 @endforelse
 </tbody></table>
@endsection
