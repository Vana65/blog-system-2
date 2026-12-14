@extends('layouts.app')

@section('title', $post->title . ' - Blog System')

@section('content')

    <article class="card">
        <h1 class="page-heading">{{ $post->title }}</h1>

        @if ($post->image_path)
            <img
                src="{{ Storage::disk('public')->url($post->image_path) }}"
                alt="{{ $post->title }}"
                class="post-image"
            >
        @endif

        <p class="post-meta">
            Written by: <strong>{{ $post->user->name }}</strong>
            &bull;
            Published at: {{ $post->created_at->format('d M Y') }}
        </p>

        @if ($post->categories->isNotEmpty())
            <div class="badges">
                @foreach ($post->categories as $category)
                    <a href="{{ route('categories.show', $category) }}" class="badge">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        @endif

        <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 16px 0;">

        <div class="post-body">
            {{ $post->body }}
        </div>
    </article>

    @can('admin')
        <a href="{{ route('admin.posts.edit', $post) }}" class="btn">Edit Post</a>
        <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="inline-form">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Delete Post</button>
        </form>
    @endcan

    <a href="{{ route('home') }}" class="btn btn-secondary">
        &larr; Back to Home
    </a>

@endsection
