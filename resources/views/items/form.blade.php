@extends('layouts.app')

@php $editing = $item !== null; @endphp

@section('title', $editing ? 'Edit item' : 'Add item')

@section('content')
<div class="container" style="max-width:760px; padding: 2rem 0;">
    <div class="crumbs"><a href="{{ route('dashboard') }}">‹ Back to dashboard</a></div>

    <div class="form-card">
        <h1>{{ $editing ? 'Edit item #'.$item->getId() : 'Post a new item' }}</h1>

        <form action="{{ $editing ? route('items.update', $item->getId()) : route('items.store') }}"
              method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @if($editing) @method('PUT') @endif

            <div class="field @error('name') has-error @enderror">
                <label for="name">Item name</label>
                <input id="name" type="text" name="name" maxlength="120" required
                       value="{{ old('name', $editing ? $item->getName() : '') }}">
                @error('name')<div class="error-text">{{ $message }}</div>@enderror
            </div>

            <div class="field @error('category_id') has-error @enderror">
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Choose a category…</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->getId() }}"
                            @selected((int) old('category_id', $editing ? $item->getCategoryId() : 0) === $category->getId())>
                            {{ $category->getName() }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')<div class="error-text">{{ $message }}</div>@enderror
            </div>

            <div class="field @error('description') has-error @enderror">
                <label for="description">Description</label>
                <textarea id="description" name="description" maxlength="2000" required>{{ old('description', $editing ? $item->getDescription() : '') }}</textarea>
                @error('description')<div class="error-text">{{ $message }}</div>@enderror
            </div>

            <div class="row2">
                <div class="field @error('price') has-error @enderror">
                    <label for="price">Price (₱)</label>
                    <input id="price" type="number" name="price" step="0.01" min="0.01" required
                           value="{{ old('price', $editing ? number_format($item->getPrice(), 2, '.', '') : '') }}">
                    @error('price')<div class="error-text">{{ $message }}</div>@enderror
                </div>
                <div class="field @error('stock') has-error @enderror">
                    <label for="stock">Stock</label>
                    <input id="stock" type="number" name="stock" step="1" min="0" required
                           value="{{ old('stock', $editing ? $item->getStock() : 1) }}">
                    @error('stock')<div class="error-text">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="field @error('status') has-error @enderror">
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    @php $currentStatus = old('status', $editing ? $item->getStatus() : 'available'); @endphp
                    <option value="available" @selected($currentStatus === 'available')>Available</option>
                    <option value="sold" @selected($currentStatus === 'sold')>Sold out</option>
                </select>
                <div class="hint">Stock of 0 is always shown as sold out.</div>
                @error('status')<div class="error-text">{{ $message }}</div>@enderror
            </div>

            <div class="field @error('image') has-error @enderror">
                <label for="image">Photo (optional)</label>
                @if($editing && $item->getImage())
                    <img class="current-img" src="{{ $item->getImageUrl() }}" alt="Current photo">
                    <label class="check"><input type="checkbox" name="remove_image" value="1"> Remove current photo</label>
                @endif
                <input id="image" type="file" name="image" accept="image/png,image/jpeg,image/webp">
                <div class="hint">JPG, PNG or WebP, up to 2 MB. Without a photo we'll show a category illustration.</div>
                @error('image')<div class="error-text">{{ $message }}</div>@enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">{{ $editing ? 'Save changes' : 'Post item' }}</button>
                <a href="{{ route('dashboard') }}" class="btn btn-ghost">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
