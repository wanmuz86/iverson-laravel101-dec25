<!-- This file will be based on layout.blade.php -->
@extends('layout')

<!-- Variable title in layout will be replaced with 'Dashboard page' -->
@section('title','Dashboard Page')

<!-- The content variable/part will be replaced with whatever defined here -->
@section('content')
<div class="card p-4 bg-light mt-3">
    <h1 class="display-4">{{$pageTitle}}</h1>
    <p class="lead">This is a sample blade page with Bootstrap</p>
    @if($user)
    <p>Hello {{$user}}</p>
    @else 
    <p>Hello Guest</p>
    @endif
    <hr>
    <h2>For loop example</h2>
    <ul>
    @foreach ($items as $item)
    <li>{{$item}}</li>
    @endforeach
    </ul>

    <hr class="my-4"/>
    <button class="btn btn-primary" onclick="toggleMessage()">Toggle Message </button>
    <p id="message">This is a dynamically toggled message</p>
</div>

<script>
    function toggleMessage(){
    const message = document.getElementById("message");
    // if it is hidden (none) -> show it (block) else hide it (none) 
    message.style.display = (message.style.display === 'none') 
    ? 'block' : 'none';
}
</script>
@endsection