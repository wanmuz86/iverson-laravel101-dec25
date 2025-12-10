<?php
// Equivalent folders / package
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class HomeController extends Controller
{
    //Create function index to be linked from routes to view
    public function index(){
        
        // Retrieve from DB using Eloquent all Posts
        // SELECT * FROM posts;
        $posts = Post::all();

        // Pass $posts to view posts.blade.php
        return view('posts',compact('posts'));
    }
}
