<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // SELECT * FROM products ; 
        //$products = Product::all();

        // SELECT id, name, price FROM products;
        $products = Product::select('id', 'name', 'price','user_id')->get();
        return view('products.index', compact('products'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        // Show tags in checkbox
        // Show categories in drop down menu

        $tags = Tag::all();
        $categories = Category::all();
        return view('products.create',compact('tags','categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    // Perform validation on the product entry
        $request->validate([
            'name' => 'required|max:255',
            'price' => 'required|min:0',
            // Verify that category_id cannot be 0 = "Please select category"
            'category_id'=>'required|not_in:0',
            // Specify the file type and size
            'file'=> 'nullable|mimes:jpg,jpeg,png|max:2048'
        ],[
            // Custom validation message    
            'category_id.not_in' => 'The category is required'
        ]);

        // 'file' => name property in blade.php
        $filePath = null;
        if ($request->hasFile('file')){
            // Save inside uploads folder in /public
            $filePath = $request->file('file')->store('uploads','public');
        }

        $product = Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            // Save the filePath inside DB / image_url column
            'image_url'=>$filePath,
            'category_id'=>$request->category_id,
            // Auth::user() -> The user that is currently log in
            'user_id'=> Auth::user()->id
        ]);

        // Many to many 
        // attach -> link many to many relation
        // detach -> remove a link from many-to-many relation
        // sync -> refresh / remove all then attach
        
        // Link many-to many tags
        $product->tags()->attach($request->tags);

        return redirect()->route('products.index')
        ->with('success','Product successfully added');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        // the with here refer to the relation name in Model
        // many to many - plural
        // belongsTo -> singular
        // configuration by convention -> the term determine the configuration
        $product = Product::with('tags')->with('category')
        ->with('user')->find($id);
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //

        $tags = Tag::all();
        $categories = Category::all();
        $product= Product::with('category')->with('tags')->find($id);
        return view('products.edit',compact('tags','categories','product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //validation
        $request->validate([
            'name' => 'required|max:255',
            'price' => 'required|min:0',
            // Verify that category_id cannot be 0 = "Please select category"
            'category_id'=>'required|not_in:0'
        ],[
            // Custom validation message    
            'category_id.not_in' => 'The category is required'
        ]);
        
        // find product by id
        $product = Product::find($id);

        // update product
        $product->update([
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'image_url'=>$request->image_url,
            'category_id'=>$request->category_id,
            'user_id'=> Auth::user()->id
        ]);

        // detach old tags and reattach to new tag
        $product->tags()->sync($request->tags);
        return redirect()->route('products.index')->with('success',
        'Product successfully updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $product = Product::find($id);

        // Check kalau ada gambar
        // dalam folder ada gambar tersebut
        if ( $product->image_url && Storage::disk('public')->exists($product->image_url)){
            // delete gambar tersebut
            Storage::disk('public')->delete($product->image_url);
        }
        $product->delete();
        return redirect()->route('products.index')->with('success',
        'Product successfully deleted');
    }
}
