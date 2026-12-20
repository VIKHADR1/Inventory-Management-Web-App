@extends('layouts.auth')

@section('title', 'Your workspace')
@section('topline', 'YOUR WORKSPACE')
@section('top-action')
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="text-button" type="submit">Sign out <span aria-hidden="true">↗</span></button>
    </form>
@endsection

@section('content')
    <p class="form-kicker">SIGNED IN AS {{ strtoupper(auth()->user()->name) }}</p>
    <h1>You’re all set.</h1>
    <p class="form-intro">Your account is ready. Inventory tools can be added to this workspace as the application grows.</p>

    <div class="workspace-card">
        <span class="workspace-icon" aria-hidden="true">✓</span>
        <div>
            <h2>Account active</h2>
            <p>{{ auth()->user()->email }}</p>
        </div>
    </div>

    <p class="form-legal">Your inventory workspace is private to your account.</p>
@endsection
