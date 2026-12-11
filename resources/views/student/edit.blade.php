<!doctype html>
<html><head><title>Edit student</title></head><body>
<nav><a href="/students">Students</a> | <a href="/courses">Courses</a></nav>
@if(session('success')) <p>{{ session('success') }}</p> @endif
<h1>Edit student</h1>
@if($errors->any()) <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul> @endif
<form action="/students/{{ $record->id }}" method="POST">
@csrf
@method('PUT')
<p><label for="name">Name</label><br><input id="name" name="name" type="text" value="{{ old('name', $record->name) }}"></p>
<p><label for="email">Email</label><br><input id="email" name="email" type="email" value="{{ old('email', $record->email) }}"></p>
<p><label for="phone">Phone</label><br><input id="phone" name="phone" type="text" value="{{ old('phone', $record->phone) }}"></p>
<p><label for="address">Address</label><br><textarea name="address" id="address">{{ old('address', $record->address) }}</textarea></p>
<p><label for="date_of_birth">Date Of Birth</label><br><input id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth', $record->date_of_birth) }}"></p>
<button type="submit">Save</button></form>
<a href="/students">Cancel</a>
</body></html>
