@extends('layouts.app')

@section('title', $item->getName())

@section('content')
<div class="container">
    <div class="crumbs">
        <a href="{{ route('home') }}">Shop</a> ›
        <a href="{{ route('home', ['category' => $item->getCategoryId()]) }}">{{ $item->getCategoryName() }}</a> ›
        {{ $item->getName() }}
    </div>

    <div class="product">
        <div class="product-img"><img src="{{ $item->getImageUrl() }}" alt="{{ $item->getName() }}"></div>

        <div>
            <span class="pill cat">{{ $item->getCategoryName() }}</span>
            <h1>{{ $item->getName() }}</h1>
            <span class="price">{{ $item->getPriceFormatted() }}</span>

            @if($item->isAvailable())
                <span class="pill ok">In stock · {{ $item->getStock() }} available</span>
            @else
                <span class="pill no">Sold out</span>
            @endif

            <p style="margin-top:1.1rem; white-space: pre-line;">{{ $item->getDescription() }}</p>
            <p class="muted">Sold by <strong>{{ $item->getSellerName() }}</strong> · Item #{{ $item->getId() }}</p>

            <div class="buy-box">
                @if($isOwner)
                    <p style="margin:0">This is your listing.</p>
                    <div class="form-actions" style="margin-top:.8rem">
                        <a class="btn btn-ghost btn-sm" href="{{ route('items.edit', $item->getId()) }}">Edit item</a>
                    </div>
                @elseif($item->isAvailable())
                    <form action="{{ route('cart.add', $item->getId()) }}" method="POST" class="buy-row">
                        @csrf
                        <input class="qty" type="number" name="quantity" value="1" min="1" max="{{ $item->getStock() }}" aria-label="Quantity"
                               style="padding:.6rem;border:2px solid var(--line);border-radius:14px;font:inherit;">
                        <button type="submit" class="btn btn-primary">Add to cart</button>
                        @if($inCartQty > 0)<span class="muted">{{ $inCartQty }} already in your cart</span>@endif
                    </form>
                @else
                    <p style="margin:0">This item is currently sold out. Check back soon! 🐾</p>
                @endif
            </div>
        </div>
    </div>

    @if(count($related) > 0)
        <section class="related">
            <div class="section-head"><h2>More in {{ $item->getCategoryName() }}</h2></div>
            <div class="grid">
                @foreach($related as $rel)
                    @include('partials.product-card', ['item' => $rel])
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
