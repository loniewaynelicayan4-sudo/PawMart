@extends('layouts.app')

@section('title', 'Sign up')

@section('content')
<div class="container auth-wrap">
    <div class="form-card">
        <h1>Join the pack 🐾</h1>
        <p class="muted">Create an account to buy and sell pet supplies.</p>

        <form action="{{ route('register') }}" method="POST" novalidate>
            @csrf
            <div class="field @error('name') has-error @enderror">
                <label for="name">Full name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
                @error('name')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="field @error('email') has-error @enderror">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
                @error('email')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="field @error('password') has-error @enderror">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required autocomplete="new-password">
                <div class="hint">At least 8 characters with letters and numbers.</div>
                @error('password')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="password_confirmation">Confirm password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%">Create account</button>
        </form>

        <p class="switch-link">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
    </div>
</div>
@endsection
