@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container">
    <div class="dash-head">
        <div>
            <h1>Hello, {{ $user->getName() }} 👋</h1>
            <span class="muted">Manage the items you've posted on PawMart.</span>
        </div>
        <a href="{{ route('items.create') }}" class="btn btn-primary">+ Add Item</a>
    </div>

    <div class="stats">
        <div class="stat"><b>{{ $stats['total'] }}</b><span>Items posted</span></div>
        <div class="stat"><b>{{ $stats['available'] }}</b><span>Available</span></div>
        <div class="stat"><b>{{ $stats['sold'] }}</b><span>Sold out</span></div>
    </div>

    @if(count($items) === 0)
        <div class="empty">
            <div class="big">📦</div>
            <h3>You haven't posted anything yet</h3>
            <p class="muted">Got spare kibble, a barely-used crate or a pile of toys? Post your first item.</p>
            <a href="{{ route('items.create') }}" class="btn btn-primary">Post your first item</a>
        </div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Item</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($items as $item)
                    <tr>
                        <td class="num">#{{ $item->getId() }}</td>
                        <td>
                            <div class="cell-item">
                                <img src="{{ $item->getImageUrl() }}" alt="">
                                <div>
                                    <strong><a href="{{ route('products.show', $item->getId()) }}">{{ $item->getName() }}</a></strong>
                                    <span class="muted">Stock: {{ $item->getStock() }}</span>
                                </div>
                            </div>
                        </td>
                        <td>{{ $item->getCategoryName() }}</td>
                        <td class="muted">{{ \Illuminate\Support\Str::limit($item->getDescription(), 70) }}</td>
                        <td class="num">{{ $item->getPriceFormatted() }}</td>
                        <td>
                            <span class="pill {{ $item->isAvailable() ? 'ok' : 'no' }}">{{ $item->getStatusLabel() }}</span>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('items.edit', $item->getId()) }}" class="btn btn-ghost btn-sm">Edit</a>
                                <form action="{{ route('items.destroy', $item->getId()) }}" method="POST"
                                      onsubmit="return confirm('Remove this item permanently?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
