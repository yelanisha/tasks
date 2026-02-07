<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::with('comments')->get();
        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Post::create([
            'title' => $request->title,
            'label' => $request->label,
            'user_id' => $request->user_id,
            'text' => $request->text,
            'date_publication' => $request->date_publication,
            'status_id' => $request->status_id,
            'image' => $request->file('image')->store('upload', 'public')
        ]);
        return redirect()->route('posts.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //dd($post->comments);
        //$comments=$post->comments;
        return view('posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        //dd($post);
        return view('posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $post->update([
            'title' => $request->title,
            'label' => $request->label,
            'user_id' => $request->user_id,
            'text' => $request->text,
            'date_publication' => $request->date_publication,
            'status_id' => $request->status_id,
            'image' => $request->file('image')->store('upload', 'public')
        ]);
        return redirect()->route('posts.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        //$post=Post::find($post);
        $post->delete();
        return redirect()->route('admin');
    }
    public function search(Request $request)
    {
        if ($request->button == "up") {
            $posts = Post::all()->sortBy('date_publication');
        }

        if ($request->button == "down") {
            $posts = Post::all()->sortByDesc('date_publication');
        }

        if ($request->date != NULL) {
            $posts = Post::all()->where('date_publication', '=', $request->date);
        }

        if ($request->limit != NULL) {
            $posts = Post::all()->take($request->limit);
        }

        return view('posts.index', compact('posts'));
    }
}
