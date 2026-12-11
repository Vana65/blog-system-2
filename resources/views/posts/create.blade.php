@extends('layouts.app')

@section('title', 'Create Post - Blog System')

@section('content')
    <section class="auth-card">
        <h2 class="page-heading">Create a Post</h2>

        <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data" class="auth-form">
            @csrf

            <label for="title">Title</label>
            <input id="title" name="title" type="text" value="{{ old('title') }}" required maxlength="255">
            @error('title')
                <p class="form-error" role="alert">{{ $message }}</p>
            @enderror

            <label for="body">Content</label>
            <textarea id="body" name="body" rows="8" required>{{ old('body') }}</textarea>
            @error('body')
                <p class="form-error" role="alert">{{ $message }}</p>
            @enderror

            <label for="image">Post image (optional, max 5 MB)</label>
            <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/gif,image/webp">
            @error('image')
                <p class="form-error" role="alert">{{ $message }}</p>
            @enderror

            <button type="submit" class="btn">Publish Post</button>
        </form>
    </section>
@endsection
