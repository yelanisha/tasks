<?php

namespace App\Http\Controllers;
use App\Models\Post;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $posts=Post::all();
        return view('admin', compact('posts'));
    }
    public function search(Request $request)
    {
        if($request->button == "up"){
            $posts = Post::all()->sortBy('date_publication');
        }

        if($request->button == "down"){
            $posts = Post::all()->sortByDesc('date_publication');
        }

        if($request->date != NULL){
            $posts = Post::all()->where('date_publication', '=', $request->date);
        }

        if($request->limit != NULL){
            $posts = Post::all()->take($request->limit);
        }

        return view('admin', compact('posts'));
    }
}
