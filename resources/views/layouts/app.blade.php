<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Blog System')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <header class="site-header">
        <div class="container">
            <h1 class="site-title">
                <a href="{{ route('home') }}">My Blog</a>
            </h1>

            <nav class="nav-bar">
                <a href="{{ route('home') }}" class="nav-link">Home</a>

                <span class="nav-label">Categories:</span>

                @foreach (\App\Models\Category::all() as $category)
                    <a href="{{ route('categories.show', $category) }}" class="nav-link">
                        {{ $category->name }}
                    </a>
                @endforeach

                @guest
                    <a href="{{ route('login') }}" class="nav-link">Log In</a>
                    <a href="{{ route('register') }}" class="nav-link">Register</a>
                @else
                    <a href="{{ route('posts.create') }}" class="nav-link">Create Post</a>
                    @can('admin')
                        <a href="{{ route('admin.dashboard') }}" class="nav-link">Admin Dashboard</a>
                        <a href="{{ route('admin.posts.index') }}" class="nav-link">Manage Posts</a>
                        <a href="{{ route('admin.categories.index') }}" class="nav-link">Manage Categories</a>
                    @endcan
                    <span class="nav-label">{{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="logout-form">
                        @csrf
                        <button type="submit" class="nav-link logout-button">Log Out</button>
                    </form>
                @endguest
            </nav>
        </div>
    </header>

    <main class="container">
        @if (session('success'))
            <p class="success-message" role="status">{{ session('success') }}</p>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            &copy; {{ date('Y') }} My Blog
        </div>
    </footer>

</body>
</html>
