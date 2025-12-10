@extends('layout')
@section('title', 'Show Product')
@section('content')

<div class="card p-3 my-3 text-center">
<h3>{{$product->name}}</h3>
<h4>USD {{$product->price}}</h4>
<h6>{{$product->category->name}}</h6>
<p>Sold by : {{$product->user->name}}</p>
@can('update', $product)
<a href="{{route('products.edit',$product->id)}}" class="btn">Edit</a>
@endcan
@can('delete', $product)
<form action="{{route('products.destroy', $product->id)}}" method="POST">
    @csrf
    @method("DELETE")
    <button type="submit">Delete</button>
</form>
@endcan
<p>
@foreach($product->tags as $tag)
<span class="badge bg-secondary mb-3">{{$tag->name}}</span>
@endforeach
</p>
@if ($product->image_url)
<img src="{{Storage::url($product->image_url)}}" 
alt="{{$product->name}}" width="800px">
@endif
<p>{{$product->description}}</p>

</div>
@endsection