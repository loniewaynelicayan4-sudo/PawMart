<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PawMart') · PawMart</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700;9..144,800&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a href="{{ route('home') }}" class="brand">
            @include('partials.paw')
            <span>Paw<em>Mart</em></span>
        </a>

        <form class="search" action="{{ route('home') }}" method="GET" role="search">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search food, toys, beds…" aria-label="Search products">
            <button type="submit">Search</button>
        </form>

        <nav class="nav" aria-label="Main">
            <a href="{{ route('home') }}">Shop</a>
            <a href="{{ route('cart.index') }}" class="cart-link">🛒 Cart @if($cartCount > 0)<span class="badge">{{ $cartCount }}</span>@endif</a>

            @if($authUser)
                <a href="{{ route('dashboard') }}">{{ $authUser->getFirstName() }}'s Dashboard</a>
                <a href="{{ route('orders.index') }}">My Orders</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="link">Log out</button>
                </form>
            @else
                <a href="{{ route('login') }}">Log in</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Sign up</a>
            @endif
        </nav>
    </div>
</header>

<main>
    @if(session('success') || session('error'))
        <div class="container">
            @if(session('success'))<div class="flash success" role="status">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="flash error" role="alert">{{ session('error') }}</div>@endif
        </div>
    @endif

    @yield('content')
</main>

<footer class="site-footer">
    <div class="container footer-inner">
        <a href="{{ route('home') }}" class="brand">@include('partials.paw')<span>PawMart</span></a>
        <div>Everything for happy pets, from people who love them. 🐾</div>
        <div><a href="{{ route('register') }}">Sell your pet supplies</a></div>
    </div>
</footer>
</body>
</html>
