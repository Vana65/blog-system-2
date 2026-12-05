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
            </nav>
        </div>
    </header>

    <main class="container">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            &copy; {{ date('Y') }} My Blog
        </div>
    </footer>

</body>
</html>
