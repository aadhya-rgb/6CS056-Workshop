@extends('layouts.app')
@section('content')
<h1>Login</h1>
@include('partials.errors')
<form action="{{ route('login.submit') }}" method="POST">
@csrf
<p><label>Email<br><input name="email" type="email" value="{{ old('email') }}" required></label></p>
<p><label>Password<br><input name="password" type="password" required></label></p>
<button>Login</button>
</form>
@endsection
