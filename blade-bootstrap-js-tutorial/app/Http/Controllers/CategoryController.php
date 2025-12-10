<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Get all categories
        // Eloquent method all
    
        $categories = Category::all();
      //  dd($categories);
        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //

        // perform validation
        // if failed will not go next to next line, 
        // will remain in create page

        $request->validate([
            'name' => 'required|string|max:255'
        ]);
        // use create method to create Category
        // $category = new Category()
        // $category->save()
        
        // mass assignable - create atau update, insertMany
        // NEED protected fillable
        Category::create([
            'name'=> $request->name
        ]);

        // redirect to /categories
         // 'success' -> 'Category successfully added'
        return redirect()->route('categories.index')
        ->with('success','Category successfully added');
        // add session success
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        // id is the id passed through the paremeter
        // category/1 , category
        // Example of eager load
        $category = Category::with('products')->with('products.user')->with('products.tags')->find($id);
        return view('categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $category = Category::find($id);
        return view('categories.edit',compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request->validate([
            'name'=> 'required|string|max:255'
        ]
        );
        $category = Category::find($id);
        $category->update([
            'name'=>$request->name
        ]);
        // 'success' -> 'Category updated successfully'
        return redirect()->route('categories.index')->with('success',
        'Category updated successfully');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $category = Category::find($id);
        $category->delete();
        return redirect()->route('categories.index')->with('success',
        'Category deleted successfully');
    }
}
