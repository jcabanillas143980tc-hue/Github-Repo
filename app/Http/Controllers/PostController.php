<?php

namespace App\Http\Controllers;



class PostController extends Controller
{
     public function index()
    {
        $posts = \App\Models\Post::all(); 
    
    // This 'posts' must match the $posts in your @foreach
    return view('posts.index', compact('posts'));
}
}
