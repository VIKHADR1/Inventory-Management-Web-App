@extends('layouts.auth')

@section('title', 'Create account')
@section('topline', 'GET YOUR WORKSPACE')
@section('top-action')
    <span>Already registered? <a href="{{ route('login') }}">Sign in <span aria-hidden="true">↗</span></a></span>
@endsection

@section('content')
    <p class="form-kicker">A BETTER VIEW OF YOUR STOCK</p>
    <h1>Let’s get started.</h1>
    <p class="form-intro">Create your account to organize your inventory.</p>

    <form method="POST" action="{{ route('register.store') }}" class="account-form">
        @csrf

        <div class="field">
            <label for="name">Your name</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required autofocus
                   class="@error('name') input-error @enderror" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
            @error('name')
                <p class="field-error" id="name-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="email">Email address</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required
                   class="@error('email') input-error @enderror" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')
                <p class="field-error" id="email-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="password">Password <span class="label-note">8 characters minimum</span></label>
            <input id="password" name="password" type="password" autocomplete="new-password" required
                   class="@error('password') input-error @enderror" @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
            @error('password')
                <p class="field-error" id="password-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="password_confirmation">Confirm password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
        </div>

        <button class="submit-button" type="submit">Create account <span aria-hidden="true">→</span></button>
    </form>

    <p class="form-legal">By continuing, you agree to use this workspace responsibly.</p>
@endsection
