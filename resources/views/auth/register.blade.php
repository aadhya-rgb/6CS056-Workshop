@extends('layouts.app')
@section('content')
<h1>Register</h1>
@include('partials.errors')
<form action="{{ route('register.submit') }}" method="POST">
@csrf
<p><label>Name<br><input name="name" type="text" value="{{ old('name') }}" required></label></p>
<p><label>Email<br><input name="email" type="email" value="{{ old('email') }}" required></label></p>
<p><label>Password<br><input name="password" type="password" required></label></p>
<p><label>Password Confirmation<br><input name="password_confirmation" type="password" required></label></p>
<button>Register</button>
</form>
@endsection
