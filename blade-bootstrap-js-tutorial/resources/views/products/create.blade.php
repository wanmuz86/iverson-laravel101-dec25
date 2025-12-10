@extends('layout')
@section("title","Create new Product")
@section("content")
<div>
    <h2>Add new product</h2>
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
        @foreach($errors->all() as $error)
        <li>{{$error}}</li>
        @endforeach
        </ul>
    </div>
    @endif

    <form action="{{route('products.store')}}" method="POST"
    enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="name">Name</label>
            <input type="text" name="name" 
            placeholder="Enter product name" 
            class="form form-control">
        </div>
        <div class="mb-3">
            <label for="price">Price</label>
            <input type="number" name="price" 
            placeholder="Enter product price" 
            class="form form-control">
        </div>
         <div class="mb-3">
            <label for="image_url">Image</label>
            <!-- <input type="text" name="image_url" 
            placeholder="Enter Image URL" 
            class="form form-control"> -->
            <input type="file" name="file" accept="image/*">
            @error('file')
            <div class="text-danger">
                <p>{{$message}}</p>
            </div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="category_id">Category</label>
            <select name="category_id" id="category_id" class="form form-control">
                <option value="0">Select Category</option>
                @foreach ($categories as $category)
                <option value="{{$category->id}}">{{$category->name}}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <p for="tags">Select Tags</p>
            @foreach ($tags as $tag)
            <input type="checkbox" name="tags[]" value="{{$tag->id}}" 
            class="form form-check-input">
            <label>{{$tag->name}}</label>
        </input>
            @endforeach
        </div>
        <div class="mb-3">
            <label for="price">Description</label>
            <textarea name="description" 
            class="form form-control"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Add new Product</button>
    </form>
</div>
@endsection