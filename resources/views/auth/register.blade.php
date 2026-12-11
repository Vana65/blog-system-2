@extends('layouts.app')

@section('title', 'Register - Blog System')

@section('content')
    <section class="auth-card">
        <h2 class="page-heading">Create an Account</h2>

        <form action="{{ route('register') }}" method="POST" class="auth-form">
            @csrf

            <label for="name">Name</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name">
            @error('name')
                <p class="form-error" role="alert">{{ $message }}</p>
            @enderror

            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username">
            @error('email')
                <p class="form-error" role="alert">{{ $message }}</p>
            @enderror

            <label for="password">Password</label>
            <input id="password" name="password" type="password" required autocomplete="new-password">
            @error('password')
                <p class="form-error" role="alert">{{ $message }}</p>
            @enderror

            <label for="password_confirmation">Confirm Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">

            <button type="submit" class="btn">Register</button>
        </form>

        <p class="auth-switch">
            Already have an account? <a href="{{ route('login') }}">Log in</a>
        </p>
    </section>
@endsection
