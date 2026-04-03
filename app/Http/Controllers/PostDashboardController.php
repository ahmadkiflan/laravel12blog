<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostDashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::latest()->where('author_id', Auth::user()->id);

        if (request('keyword')) {
            $posts->where('title', 'like', '%'.request('keyword').'%');
        }

        return view('dashboard.index', ['posts' => $posts->paginate(6)->onEachSide(1)->withQueryString()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255|unique:posts',
            'category_id' => 'required',
            'body' => 'required',
        ]);

        Post::create([
            'title' => $request->title,
            'slug' => str()->slug($request->title),
            'category_id' => $request->category_id,
            'body' => $request->body,
            'author_id' => Auth::user()->id,
        ]);

        return redirect('/dashboard')->with(['success' => 'Post created successfully!']);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view('dashboard.show', ['post' => $post]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('dashboard.edit', ['post' => $post]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required|max:255|unique:posts,title,'.$post->id,
            'category_id' => 'required',
            'body' => 'required',
        ]);

        $post->update([
            'title' => $request->title,
            'slug' => str()->slug($request->title),
            'category_id' => $request->category_id,
            'body' => $request->body,
        ]);

        return redirect('/dashboard')->with(['success' => 'Post updated successfully!']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();

        return redirect('/dashboard')->with(['success' => 'Post deleted successfully!']);
    }
}
