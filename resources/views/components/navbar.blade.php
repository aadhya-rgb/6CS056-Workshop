<nav>
 @guest
 <a href="{{ route('login') }}">Sign in</a> | <a href="{{ route('register') }}">Register</a>
 @endguest
 @auth
 <a href="{{ route('students.index') }}">Students</a> | <a href="{{ route('courses.index') }}">Courses</a>
 <form method="POST" action="{{ route('logout') }}" style="display:inline">@csrf <button>Sign out</button></form>
 @endauth
 </nav>
