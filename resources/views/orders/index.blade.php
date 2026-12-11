@extends('layouts.app')

@section('title', 'My orders')

@section('content')
<div class="container" style="padding-top:1.5rem">
    <div class="section-head"><h2>My orders 📦</h2></div>

    @if(count($orders) === 0)
        <div class="empty">
            <div class="big">🐾</div>
            <h3>No orders yet</h3>
            <p class="muted">When you check out, your orders will show up here.</p>
            <a href="{{ route('home') }}" class="btn btn-primary">Start shopping</a>
        </div>
    @else
        @foreach($orders as $order)
            <section class="order">
                <div class="order-head">
                    <span>Order #{{ $order['id'] }}</span>
                    <span>{{ \Illuminate\Support\Carbon::parse($order['created_at'])->format('M j, Y · g:i A') }}</span>
                    <span>{{ \App\Support\Money::format($order['total']) }}</span>
                </div>
                <ul>
                    @foreach($order['lines'] as $line)
                        <li>
                            <span>{{ $line['quantity'] }} × {{ $line['item_name'] }}</span>
                            <span class="num">{{ \App\Support\Money::format((float) $line['unit_price'] * (int) $line['quantity']) }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    @endif
</div>
@endsection
