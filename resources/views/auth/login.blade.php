@extends('layouts.auth')

@section('title', 'Sign in')
@section('top-action')
    <span>New here? <a href="{{ route('register') }}">Create an account <span aria-hidden="true">↗</span></a></span>
@endsection

@section('content')
    <p class="form-kicker">YOUR WORKSPACE, READY</p>
    <h1>Welcome back.</h1>
    <p class="form-intro">Sign in to pick up where you left off.</p>

    @if (session('status'))
        <div class="notice" role="status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login.store') }}" class="account-form">
        @csrf

        <div class="field">
            <label for="email">Email address</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus
                   class="@error('email') input-error @enderror" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')
                <p class="field-error" id="email-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <div class="label-row">
                <label for="password">Password</label>
            </div>
            <input id="password" name="password" type="password" autocomplete="current-password" required
                   class="@error('password') input-error @enderror" @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
            @error('password')
                <p class="field-error" id="password-error">{{ $message }}</p>
            @enderror
        </div>

        <label class="remember-option">
            <input type="checkbox" name="remember" value="1">
            <span>Keep me signed in</span>
        </label>

        <button class="submit-button" type="submit">Sign in <span aria-hidden="true">→</span></button>
    </form>

    <p class="form-legal">Your inventory workspace is private to your account.</p>
@endsection
