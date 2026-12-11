@extends('layouts.app')

@section('title', 'Log In - Blog System')

@section('content')
    <section class="auth-card">
        <h2 class="page-heading">Log In</h2>

        <form action="{{ route('login') }}" method="POST" class="auth-form">
            @csrf

            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            @error('email')
                <p class="form-error" role="alert">{{ $message }}</p>
            @enderror

            <label for="password">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password">
            @error('password')
                <p class="form-error" role="alert">{{ $message }}</p>
            @enderror

            <label class="checkbox-label" for="remember">
                <input id="remember" name="remember" type="checkbox" value="1">
                Remember me
            </label>

            <button type="submit" class="btn">Log In</button>
        </form>

        <p class="auth-switch">
            Don't have an account? <a href="{{ route('register') }}">Register</a>
        </p>
    </section>
@endsection
