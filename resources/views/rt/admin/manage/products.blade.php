@extends('rt.layouts.manage')

@section('title', 'Products')
@section('content')
    <div class="panel mb-6">
        <h3 class="mb-4">Add Product</h3>
        <form method="POST" action="{{ route('admin.manage.products.store') }}">
            @csrf
            <div class="grid md:grid-cols-2 gap-3">
                <label>Product name<input class="field" name="name" maxlength="90" required></label>
                <label>
                    Category
                    <select name="category_id" required>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Price (Rs.)<input class="field" name="price" type="number" min="1" required></label>
                <label>Previous price (Rs.)<input class="field" name="old_price" type="number" min="0" value="0"></label>
                <label>Stock<input class="field" name="stock" type="number" min="0" value="10"></label>
                <label>Sprite index (0–15)<input class="field" name="image" type="number" min="0" max="15" value="0"></label>
            </div>
            <label>Short description<input class="field" name="summary" maxlength="200" required></label>
            <button type="submit" class="btn">Add Product</button>
        </form>
    </div>

    <div class="panel">
        <form method="GET" action="{{ route('admin.manage.products') }}" class="flex flex-wrap gap-3 mb-4">
            <input class="field" name="q" value="{{ $search }}" placeholder="Search products" style="flex:1;min-width:180px;margin:0">
            <select name="category_id" style="width:auto;margin:0">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) $selectedCategory === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn soft">Filter</button>
        </form>

        @forelse ($products as $product)
            <div class="row">
                @include('rt.components.product-photo', ['image' => $product->image])

                <div class="flex-1 min-w-0">
                    <b>{{ $product->name }}</b>
                    <p class="muted">{{ $product->category?->name }} · Rs. {{ number_format($product->price) }} · Stock: {{ $product->stock }}</p>
                </div>

                <form method="POST" action="{{ route('admin.manage.products.destroy', $product) }}" onsubmit="return confirm('Delete this product?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" aria-label="Delete"><i data-lucide="trash-2"></i></button>
                </form>
            </div>
        @empty
            <p class="muted py-5">No products found.</p>
        @endforelse
    </div>
@endsection
