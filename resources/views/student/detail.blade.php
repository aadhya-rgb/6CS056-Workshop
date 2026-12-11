@extends('layouts.app')
@section('title', 'Student details')
@section('content')
<h1>Student details</h1>
<p><strong>Id:</strong> {{ $record->id }}</p>
<p><strong>Name:</strong> {{ $record->name }}</p>
<p><strong>Email:</strong> {{ $record->email }}</p>
<p><strong>Phone:</strong> {{ $record->phone }}</p>
<p><strong>Address:</strong> {{ $record->address }}</p>
<p><strong>Date Of Birth:</strong> {{ $record->date_of_birth?->format('d M Y') }}</p>
<p><strong>Age:</strong> {{ $record->age }}</p>
<a href="{{ route('students.edit', $record) }}">Edit</a> | <a href="{{ route('students.index') }}">Back to list</a>
@endsection
