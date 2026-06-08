<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Eager load categories to avoid N+1 queries
        $posts = Post::with('category')->get();
        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('posts.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate: title max 64 chars, category must exist, content max 255 chars
        $request->validate([
            'title' => 'required|max:64',
            'category_id' => 'required|exists:categories,id',
            'content' => 'required|max:255',
        ]);

        Post::create([
            "title" => $request->title,
            "category_id" => $request->category_id,
            "content" => $request->content
        ]);

        return redirect('/posts');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        $post->load(['category', 'comments' => fn ($query) => $query->latest()]);
        return view('posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        $categories = Category::all();
        return view('posts.edit', compact('post', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        // Validate: title max 64 chars, category must exist, content max 255 chars
        $request->validate([
            'title' => 'required|max:64',
            'category_id' => 'required|exists:categories,id',
            'content' => 'required|max:255',
        ]);

        $post->update([
            "title" => $request->title,
            "category_id" => $request->category_id,
            "content" => $request->content
        ]);

        return redirect('/posts');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();
        return redirect('/posts');
    }
}
