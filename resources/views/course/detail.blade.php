@extends('layouts.app')
@section('title', 'Course details')
@section('content')
<h1>Course details</h1>
<p><strong>Id:</strong> {{ $record->id }}</p>
<p><strong>Name:</strong> {{ $record->name }}</p>
<p><strong>Description:</strong> {{ $record->description }}</p>
<p><strong>Duration:</strong> {{ $record->duration }}</p>
<p><strong>Fee:</strong> {{ number_format($record->fee, 2) }}</p>
<p><strong>Difficulty:</strong> {{ $record->difficulty }}</p>
<p><strong>Is Active:</strong> {{ $record->is_active ? 'Yes' : 'No' }}</p>
<a href="{{ route('courses.edit', $record) }}">Edit</a> | <a href="{{ route('courses.index') }}">Back to list</a>
@endsection
