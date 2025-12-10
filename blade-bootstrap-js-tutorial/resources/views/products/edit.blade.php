@extends('layout')
@section("title","Edit Product")
@section("content")
<div>
    <h2>Edit product</h2>
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
        @foreach($errors->all() as $error)
        <li>{{$error}}</li>
        @endforeach
        </ul>
    </div>
    @endif

    <form action="{{route('products.update',$product->id)}}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name">Name</label>
            <input type="text" name="name" 
            placeholder="Enter product name" 
            value="{{$product->name}}"
            class="form form-control">
        </div>
        <div class="mb-3">
            <label for="price">Price</label>
            <input type="number" name="price" 
            placeholder="Enter product price" 
            value="{{$product->price}}"
            class="form form-control">
        </div>
         <div class="mb-3">
            <label for="image_url">Image URL</label>
            <input type="text" name="image_url" 
            placeholder="Enter Image URL" 
            value="{{$product->image_url}}"
            class="form form-control">
        </div>
        <div class="mb-3">
            <label for="category_id">Category</label>
            <select name="category_id" id="category_id" class="form form-control">
                <option value="0">Select Category</option>
                @foreach ($categories as $category)
                <option value="{{$category->id}}" 
                {{$product->category->id == $category->id ? 'selected' : '' }}>{{$category->name}}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <p for="tags">Select Tags</p>
            @foreach ($tags as $tag)
            <input type="checkbox" name="tags[]" value="{{$tag->id}}" 
            class="form form-check-input" {{ $product->tags->contains($tag->id) ? 'checked' : '' }}>
            <label>{{$tag->name}}</label>
        </input>
            @endforeach
        </div>
        <div class="mb-3">
            <label for="price">Description</label>
            <textarea name="description" 
            class="form form-control">{{$product->description}}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update Product</button>
    </form>
</div>
@endsection