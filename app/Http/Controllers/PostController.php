<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{

public function index(Request $request)
{
    $posts = Post::with(['user', 'categories'])
        ->when($request->search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('body', 'like', "%{$search}%");
            });
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('posts.index', compact('posts'));
}


    public function show(Post $post)
    {
        $post->load(['user', 'categories']);

        return view('posts.show', compact('post'));
    }
}
