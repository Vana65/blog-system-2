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

    <a href="{{ route('home') }}" class="btn btn-secondary">
        &larr; Back to Home
    </a>

@endsection
