@extends('layout')
@section("title","Edit Category")
@section("content")
<div>
    <h3>Edit a category</h3>
    @if ($errors->any())

    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
            <li>{{$error}}</li>
            @endforeach
        </ul>
    </div>
    
    @endif

<form class="mt-3" action="{{route('categories.update',  $category->id)}}" 
 method="POST">
    @csrf
    @method("PUT")
    <div class="card bg-light p-3">
    <label for="name" class="mb-3">Name:</label>
    <input type="text" name="name" placeholder="Enter category name" 
    class="form form-control mb-3" value={{$category->name}}>
    <button type="submit" class="btn btn-primary">
     Update category
    </button>
    </div>
</form>
</div>
@endsection
