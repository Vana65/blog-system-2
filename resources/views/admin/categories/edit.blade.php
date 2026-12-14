@extends('layouts.app')

@section('title', 'Edit Category - Blog System')

@section('content')
    <section class="auth-card">
        <h2 class="page-heading">Edit Category</h2>

        <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="auth-form">
            @csrf
            @method('PUT')

            <label for="name">Name</label>
            <input id="name" name="name" type="text" value="{{ old('name', $category->name) }}" required maxlength="255">
            @error('name')
                <p class="form-error" role="alert">{{ $message }}</p>
            @enderror

            <label for="description">Description</label>
            <textarea id="description" name="description" rows="5">{{ old('description', $category->description) }}</textarea>
            @error('description')
                <p class="form-error" role="alert">{{ $message }}</p>
            @enderror

            <button type="submit" class="btn">Save Changes</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </section>
@endsection
