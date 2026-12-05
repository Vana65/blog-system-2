
@extends('layouts.app')

@section('title', 'Latest Posts - Blog System')

@section('content')

    <h2 class="page-heading">Latest Posts</h2>

    {{-- Search Form --}}
    <form action="{{ route('home') }}" method="GET" class="search-form">

        <input
            type="text"
            name="search"
            placeholder="Search posts..."
            value="{{ request('search') }}"
        >

        <button type="submit" class="btn">Search</button>

        @if(request('search'))
            <a href="{{ route('home') }}">Clear Search</a>
        @endif

    </form>

    @forelse ($posts as $post)

        <article class="card">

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

            @if ($post->categories->isNotEmpty())
                <div class="badges">
                    @foreach ($post->categories as $category)
                        <a href="{{ route('categories.show', $category) }}" class="badge">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            @endif

            <p class="post-excerpt">
                {{ Str::limit($post->body, 150) }}
            </p>

            <a href="{{ route('posts.show', $post) }}" class="btn">
                Read More
            </a>

        </article>

    @empty

        <p class="empty-message">No posts found.</p>

    @endforelse

    <div class="pagination-wrapper">
        {{ $posts->links() }}
    </div>

@endsection
