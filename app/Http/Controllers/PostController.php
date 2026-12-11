<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $posts = Post::with(['user', 'categories'])
            ->when($request->input('search'), function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('body', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('posts.index', compact('posts'));
    }

    public function create(): View
    {
        return view('posts.create');
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $imagePath = $request->file('image')?->store('posts', 'public');

        if ($imagePath === false) {
            throw new RuntimeException('Unable to store the uploaded post image.');
        }

        $post = Post::create([
            'user_id' => $request->user()->getAuthIdentifier(),
            'title' => $request->validated('title'),
            'body' => $request->validated('body'),
            'image_path' => $imagePath,
        ]);

        return redirect()->route('posts.show', $post);
    }

    public function show(Post $post): View
    {
        $post->load(['user', 'categories']);

        return view('posts.show', compact('post'));
    }
}
