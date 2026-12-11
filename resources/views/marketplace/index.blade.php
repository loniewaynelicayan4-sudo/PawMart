@extends('layouts.app')

@section('title', 'Pet supplies for every tail, whisker & wing')

@section('content')
    @if($q === '' && !$categoryId && $page === 1)
        <section class="hero">
            <div class="container hero-inner">
                <div>
                    <h1>Everything their <em>tails, whiskers &amp; wings</em> could wish for.</h1>
                    <p>Food, toys, beds and grooming essentials from pet lovers in your community. Browse, add to cart, or post your own pet supplies for sale.</p>
                    <div class="hero-actions">
                        <a href="#shop" class="btn btn-primary">Start shopping</a>
                        <a href="{{ route('register') }}" class="btn btn-ghost">Sell your supplies</a>
                    </div>
                    <div class="perks">
                        <span>Community sellers</span>
                        <span>Dogs, cats &amp; more</span>
                        <span>Easy checkout</span>
                    </div>
                </div>
                <div class="hero-art" aria-hidden="true">
                    <img src="{{ asset('images/categories/dogs.svg') }}" alt="">
                    <img src="{{ asset('images/categories/cats.svg') }}" alt="">
                    <img src="{{ asset('images/categories/birds.svg') }}" alt="">
                    <img src="{{ asset('images/categories/fish-aquatics.svg') }}" alt="">
                </div>
            </div>
        </section>
    @endif

    <div class="container" id="shop">
        <nav class="chips" aria-label="Categories">
            <a href="{{ route('home', array_filter(['q' => $q])) }}" class="chip all {{ !$categoryId ? 'active' : '' }}">All pets</a>
            @foreach($categories as $category)
                <a href="{{ route('home', array_filter(['category' => $category->getId(), 'q' => $q])) }}"
                   class="chip {{ $categoryId === $category->getId() ? 'active' : '' }}">
                    <img src="{{ asset('images/categories/'.$category->getSlug().'.svg') }}" alt="">
                    {{ $category->getName() }}
                </a>
            @endforeach
        </nav>

        <div class="section-head">
            <h2>
                @if($q !== '') Results for “{{ $q }}” @else Fresh on the shelves @endif
            </h2>
            <span class="muted">{{ $total }} {{ \Illuminate\Support\Str::plural('product', $total) }}</span>
        </div>

        @if(count($items) === 0)
            <div class="empty">
                <div class="big">🐾</div>
                <h3>Nothing here yet</h3>
                <p class="muted">Try a different search or category, or be the first to post something.</p>
                <a href="{{ route('home') }}" class="btn btn-ghost">Clear filters</a>
            </div>
        @else
            <div class="grid">
                @foreach($items as $item)
                    @include('partials.product-card', ['item' => $item])
                @endforeach
            </div>

            @if($pages > 1)
                <nav class="pager" aria-label="Pages">
                    @if($page > 1)<a href="{{ request()->fullUrlWithQuery(['page' => $page - 1]) }}#shop">‹ Prev</a>@endif
                    @for($p = 1; $p <= $pages; $p++)
                        @if($p === $page)
                            <span class="current">{{ $p }}</span>
                        @elseif($p === 1 || $p === $pages || abs($p - $page) <= 1)
                            <a href="{{ request()->fullUrlWithQuery(['page' => $p]) }}#shop">{{ $p }}</a>
                        @elseif(abs($p - $page) === 2)
                            <span class="gap">…</span>
                        @endif
                    @endfor
                    @if($page < $pages)<a href="{{ request()->fullUrlWithQuery(['page' => $page + 1]) }}#shop">Next ›</a>@endif
                </nav>
            @endif
        @endif
    </div>
@endsection
