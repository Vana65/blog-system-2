@extends('layouts.app')

@section('title', 'Edit Post - Blog System')

@section('content')
    <section class="auth-card">
        <h2 class="page-heading">Edit Post</h2>

        <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data" class="auth-form">
            @csrf
            @method('PUT')

            <label for="title">Title</label>
            <input id="title" name="title" type="text" value="{{ old('title', $post->title) }}" required maxlength="255">
            @error('title')
                <p class="form-error" role="alert">{{ $message }}</p>
            @enderror

            <label for="body">Content</label>
            <textarea id="body" name="body" rows="8" required>{{ old('body', $post->body) }}</textarea>
            @error('body')
                <p class="form-error" role="alert">{{ $message }}</p>
            @enderror

            <label for="category_ids">Categories</label>
            <select id="category_ids" name="category_ids[]" multiple>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(in_array($category->id, old('category_ids', $post->categories->modelKeys())))>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_ids')
                <p class="form-error" role="alert">{{ $message }}</p>
            @enderror

            @if ($post->image_path)
                <img
                    src="{{ Storage::disk('public')->url($post->image_path) }}"
                    alt="{{ $post->title }}"
                    class="post-image"
                >
                <label class="checkbox-label" for="remove_image">
                    <input id="remove_image" name="remove_image" type="checkbox" value="1">
                    Remove current image
                </label>
            @endif

            <label for="image">Replace image (optional, max 5 MB)</label>
            <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/gif,image/webp">
            @error('image')
                <p class="form-error" role="alert">{{ $message }}</p>
            @enderror

            <button type="submit" class="btn">Save Changes</button>
            <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </section>
@endsection
