@extends('layout')
@section("title","Categories")
@section("content")
<h2>List of categories</h2>

@if (session('success'))
<div class="alert alert-success">
    {{session('success')}}
</div>
@endif

<a href="{{route('categories.create')}}" class="btn btn-primary">
    Create new Category</a>
    @if( count($categories) > 0)
        @foreach($categories as $category)
        <div class="card bg-light p-3 my-3">
            <h2>{{$category->name}}</h2>
            <a href="{{route('categories.edit', $category->id)}}" 
            class="btn btn-secondary mb-3">Edit</a>
            <a href="{{route('categories.show', $category->id)}}" 
            class="btn btn-success mb-3">View</a>
            <form action="{{route('categories.destroy',$category->id)}}" 
            method="POST">
                @csrf
                @method("DELETE")
                <button class="btn btn-danger mb-3 w-100" type="submit">
                    Delete</button>
            </form>
        </div>
        @endforeach
 
    @else
    <p>No category add the moment</p>
    @endif
@endsection