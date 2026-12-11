@extends('layouts.app')
@section('title', 'Edit course')
@section('content')
<h1>Edit course</h1>
@include('partials.errors')
<form action="{{ route('courses.update', $record) }}" method="POST">
@csrf
@method('PUT')
<p><label for="name">Name</label><br><input id="name" name="name" type="text" value="{{ old('name', $record->name) }}"></p>
<p><label for="description">Description</label><br><textarea name="description" id="description">{{ old('description', $record->description) }}</textarea></p>
<p><label for="duration">Duration</label><br><input id="duration" name="duration" type="number" value="{{ old('duration', $record->duration) }}"></p>
<p><label for="fee">Fee</label><br><input id="fee" name="fee" type="number" value="{{ old('fee', $record->fee) }}" step="0.01"></p>
<p><label for="difficulty">Difficulty</label><br><select name="difficulty" id="difficulty">@foreach(['Easy','Medium','Hard'] as $level)<option value="{{ $level }}" @selected(old('difficulty', $record->difficulty) === $level)>{{ $level }}</option>@endforeach</select></p>
<p><label for="is_active">Is Active</label><br><input type="hidden" name="is_active" value="0"><input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $record->is_active))></p>
<button type="submit">Save</button></form>
<a href="{{ route('courses.index') }}">Cancel</a>
@endsection
