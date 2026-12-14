@extends('layouts.app')

@section('title', 'Manage Categories - Blog System')

@section('content')
    <h2 class="page-heading">Manage Categories</h2>
    <p><a href="{{ route('admin.categories.create') }}" class="btn">Create Category</a></p>

    @forelse ($categories as $category)
        <article class="card">
            <h3 class="post-title">{{ $category->name }}</h3>
            @if ($category->description)
                <p class="post-excerpt">{{ $category->description }}</p>
            @endif
            <p class="post-meta">{{ $category->posts_count }} posts</p>
            <a href="{{ route('admin.categories.edit', $category) }}" class="btn">Edit</a>
            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline-form">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </article>
    @empty
        <p class="empty-message">No categories found.</p>
    @endforelse

    <div class="pagination-wrapper">{{ $categories->links() }}</div>
@endsection
