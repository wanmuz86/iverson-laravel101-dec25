<header class="bg-danger text-warning p-3 text-center">
    <h1>Layout demo page</h1>
</header>  

@if (Auth::user())
<nav class="nav navbar bg-light container">
<h4>Hello {{Auth::user()->name}}</h4>
<form method="POST" action="{{route('logout')}}">
    @csrf
    <button class="btn" type="submit">Log Out</button>
</form>
</nav>
@else
<nav class="nav navbar bg-light container navbar-expand-lg">
<ul class="navbar-nav ms-auto">
    <li class="nav-item"><a class="nav-link" 
    href="{{route('login')}}">Log In</a></li>
    <li class="nav-item"><a class="nav-link" 
    href="{{route('register')}}">Register</a></li>
</ul>
</nav>
@endif