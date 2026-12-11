@if($errors->any())
 <ul role="alert">
 @foreach($errors->all() as $message)
 <li>{{ $message }}</li>
 @endforeach
 </ul>
 @endif
