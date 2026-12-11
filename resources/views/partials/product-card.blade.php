{{-- Expects: $item (App\Models\Item) --}}
<article class="card">
    <a href="{{ route('products.show', $item->getId()) }}" class="card-img">
        <img src="{{ $item->getImageUrl() }}" alt="{{ $item->getName() }}" loading="lazy">
        <span class="tag">{{ $item->getCategoryName() }}</span>
    </a>
    <div class="card-body">
        <a href="{{ route('products.show', $item->getId()) }}" class="card-title">{{ $item->getName() }}</a>
        <span class="card-seller">Sold by {{ $item->getSellerName() }}</span>
        @if($item->isAvailable() && $item->getStock() <= 5)
            <span class="low-stock">Only {{ $item->getStock() }} left!</span>
        @endif
        <div class="card-foot">
            <span class="price">{{ $item->getPriceFormatted() }}</span>
            @if($item->isAvailable())
                <form action="{{ route('cart.add', $item->getId()) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-green btn-sm">Add to cart</button>
                </form>
            @else
                <span class="pill no">Sold out</span>
            @endif
        </div>
    </div>
</article>
