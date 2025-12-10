@extends('layout')
@section('title', 'Category Detail')
@section("content")
<div class="card bg-light p-3 mt-3">
    <p>Id: {{$category->id}}</p>
    <p>Name: {{$category->name}}</p>
</div>

<h3>Products</h3>
<div class="row">
@foreach ($category->products as $product)

<div class="col-4">
    <div class="card p-3">
        
        @if ($product->image_url)
        <img src="{{Storage::url($product->image_url)}}"  alt="{{$product->name}}"
        class="img-fluid">
        @endif
        <h4>{{$product->name}}</h4>
        <h5>USD {{$product->price}}</h5>
        <p>Posted by: {{$product->user->name}}</p>
        <p>
        @foreach($product->tags as $tag)
        <span class="badge bg-primary">{{$tag->name}}</span>
        @endforeach
        </p>
    </div>

</div>
@endforeach
</div>
@endsection