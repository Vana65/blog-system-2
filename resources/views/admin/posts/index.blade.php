@extends('layouts.app')

@section('title', 'Manage Posts - Blog System')

@section('content')
    <h2 class="page-heading">Manage Posts</h2>
    <p><a href="{{ route('posts.create') }}" class="btn">Create Post</a></p>

    @forelse ($posts as $post)
        <article class="card">
            <h3 class="post-title">
                <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
            </h3>
            <p class="post-meta">
                By: <strong>{{ $post->user->name }}</strong>
                &bull;
                {{ $post->created_at->format('d M Y') }}
            </p>
            @if ($post->categories->isNotEmpty())
                <div class="badges">
                    @foreach ($post->categories as $category)
                        <span class="badge">{{ $category->name }}</span>
                    @endforeach
                </div>
            @endif
            <a href="{{ route('admin.posts.edit', $post) }}" class="btn">Edit</a>
            <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="inline-form">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </article>
    @empty
        <p class="empty-message">No posts found.</p>
    @endforelse

    <div class="pagination-wrapper">{{ $posts->links() }}</div>
@endsection
