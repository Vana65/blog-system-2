@extends('layouts.app')

@section('title', $category->name . ' - Blog System')

@section('content')

    <h1 class="page-heading">{{ $category->name }}</h1>

    @if ($category->description)
        <p class="page-description">{{ $category->description }}</p>
    @endif

    <h2 class="page-heading" style="font-size: 1.2rem;">Posts in this Category</h2>

    @forelse ($category->posts as $post)
        <article class="card">
            @if ($post->image_path)
                <img
                    src="{{ Storage::disk('public')->url($post->image_path) }}"
                    alt="{{ $post->title }}"
                    class="post-image"
                >
            @endif

            <h3 class="post-title">
                <a href="{{ route('posts.show', $post) }}">
                    {{ $post->title }}
                </a>
            </h3>

            <p class="post-meta">
                By: <strong>{{ $post->user->name }}</strong>
                &bull;
                {{ $post->created_at->format('d M Y') }}
            </p>

            <p class="post-excerpt">
                {{ Str::limit($post->body, 150) }}
            </p>

            <a href="{{ route('posts.show', $post) }}" class="btn">
                Read More
            </a>
        </article>
    @empty
        <p class="empty-message">No posts in this category.</p>
    @endforelse

    <a href="{{ route('home') }}" class="btn btn-secondary">
        &larr; Back to Home
    </a>

@endsection
