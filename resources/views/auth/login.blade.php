@extends('layouts.app')

@section('title', 'Log in')

@section('content')
<div class="container auth-wrap">
    <div class="form-card">
        <h1>Welcome back 🐕</h1>
        <p class="muted">Log in to manage your listings and orders.</p>

        <form action="{{ route('login') }}" method="POST" novalidate>
            @csrf
            <div class="field @error('email') has-error @enderror">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
                @error('email')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="field @error('password') has-error @enderror">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password">
                @error('password')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%">Log in</button>
        </form>

        <p class="switch-link">New to PawMart? <a href="{{ route('register') }}">Create an account</a></p>
        <p class="muted" style="text-align:center;font-size:.85rem;margin:0">Demo: demo@pawmart.test / Password123</p>
    </div>
</div>
@endsection
