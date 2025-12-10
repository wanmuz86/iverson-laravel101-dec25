@extends('layout')
@section('title',"Product List")
@section("content")
<h2>Product List</h2>
@if(session('success'))
<div class="alert alert-success">
    {{session('success')}}
</div>
@endif
@if(count($products)> 0)

@foreach($products as $product)

<div class="card mb-3 p-3 bg-light">
    <h3>{{$product->name}}</h3>
    <h5>USD {{$product->price}}</h5>
    <a href="{{route('products.show', $product->id)}}" class="btn btn-primary">
        View</a>
    @can('update',$product)
    <a href="{{route('products.edit', $product->id)}}" class="btn btn-success">
        Edit</a>
    @endcan
    @can('delete',$product)
    <form action="{{route('products.destroy', $product->id)}}" 
    method="POST">
        @csrf
        @method("DELETE")
        <button class="btn btn-danger w-100" type="submit">Delete</button>
    </form>
    @endcan
      

</div>
@endforeach

@else

<p>No product available at the moment</p>

@endif
@endsection