@extends('layouts.app')

@section('title', 'Your cart')

@section('content')
<div class="container" style="padding-top:1.5rem">
    <div class="section-head"><h2>Your cart 🛒</h2></div>

    @if(count($lines) === 0)
        <div class="empty">
            <div class="big">🛍️</div>
            <h3>Your cart is empty</h3>
            <p class="muted">Your pets are waiting. Let's find them something nice.</p>
            <a href="{{ route('home') }}" class="btn btn-primary">Browse products</a>
        </div>
    @else
        <div class="cart-layout">
            <div class="table-wrap">
                <table style="min-width:560px">
                    <thead><tr><th>Item</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr></thead>
                    <tbody>
                    @foreach($lines as $line)
                        @php $item = $line->getItem(); @endphp
                        <tr>
                            <td>
                                <div class="cell-item">
                                    <img src="{{ $item->getImageUrl() }}" alt="">
                                    <div>
                                        <strong><a href="{{ route('products.show', $item->getId()) }}">{{ $item->getName() }}</a></strong>
                                        <span class="muted">{{ $item->getSellerName() }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="num">{{ $item->getPriceFormatted() }}</td>
                            <td>
                                <form class="inline-form" action="{{ route('cart.update', $item->getId()) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $line->getQuantity() }}" min="0" max="{{ $item->getStock() }}" aria-label="Quantity">
                                    <button class="btn btn-ghost btn-sm" type="submit">Update</button>
                                </form>
                            </td>
                            <td class="num">{{ \App\Support\Money::format($line->getSubtotal()) }}</td>
                            <td>
                                <form action="{{ route('cart.remove', $item->getId()) }}" method="POST" style="margin:0">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <aside class="summary">
                <h3>Order summary</h3>
                <div class="summary-row"><span>Items</span><span>{{ array_sum(array_map(fn ($l) => $l->getQuantity(), $lines)) }}</span></div>
                <div class="summary-row summary-total"><span>Total</span><span>{{ \App\Support\Money::format($total) }}</span></div>
                <p class="muted" style="font-size:.88rem;margin-top:.8rem">Payment is arranged directly with each seller (cash on delivery / meet-up).</p>

                @if($loggedIn)
                    <form action="{{ route('cart.checkout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary" style="width:100%">Place order</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary" style="width:100%">Log in to check out</a>
                    <p class="switch-link" style="margin-top:.8rem">No account? <a href="{{ route('register') }}">Sign up</a></p>
                @endif
            </aside>
        </div>
    @endif
</div>
@endsection
