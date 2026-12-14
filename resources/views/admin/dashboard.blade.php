@extends('layouts.app')

@section('title', 'Admin Dashboard - Blog System')

@section('content')
    <h2 class="page-heading">Admin Dashboard</h2>

    <section class="dashboard-stats" aria-label="Content statistics">
        <article class="card">
            <h3 class="post-title">Total Posts</h3>
            <span class="dashboard-stat">{{ $postCount }}</span>
            <a href="{{ route('admin.posts.index') }}" class="btn">Manage Posts</a>
        </article>

        <article class="card">
            <h3 class="post-title">Total Categories</h3>
            <span class="dashboard-stat">{{ $categoryCount }}</span>
            <a href="{{ route('admin.categories.index') }}" class="btn">Manage Categories</a>
        </article>
    </section>
@endsection
