<!doctype html>
<html><head><title>Edit course</title></head><body>
<nav><a href="/students">Students</a> | <a href="/courses">Courses</a></nav>
@if(session('success')) <p>{{ session('success') }}</p> @endif
<h1>Edit course</h1>
@if($errors->any()) <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul> @endif
<form action="/courses/{{ $record->id }}" method="POST">
@csrf
@method('PUT')
<p><label for="name">Name</label><br><input id="name" name="name" type="text" value="{{ old('name', $record->name) }}"></p>
<p><label for="description">Description</label><br><textarea name="description" id="description">{{ old('description', $record->description) }}</textarea></p>
<p><label for="duration">Duration</label><br><input id="duration" name="duration" type="number" value="{{ old('duration', $record->duration) }}"></p>
<p><label for="fee">Fee</label><br><input id="fee" name="fee" type="number" value="{{ old('fee', $record->fee) }}" step="0.01"></p>
<p><label for="difficulty">Difficulty</label><br><select name="difficulty" id="difficulty">@foreach(['Easy','Medium','Hard'] as $level)<option value="{{ $level }}" @selected(old('difficulty', $record->difficulty) === $level)>{{ $level }}</option>@endforeach</select></p>
<p><label for="is_active">Is Active</label><br><input type="hidden" name="is_active" value="0"><input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $record->is_active))></p>
<button type="submit">Save</button></form>
<a href="/courses">Cancel</a>
</body></html>
