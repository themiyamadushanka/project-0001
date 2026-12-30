{{--
    Admin products management tab matching admin.js render() & rows().
    Accepts:
    - $products (array): each with id, name, category, price, image.
    - $categories (array): list of category names (or ['id' => ..., 'name' => ...]).
    - $search (string, optional), $selectedCategory (int|string, optional)
--}}
@php
    $selectedCategory = $selectedCategory ?? '';
@endphp
<div class="panel">
    <div class="flex gap-3">
        <input id="lookup" class="field" value="{{ $search ?? '' }}" oninput="updateRows()" placeholder="Search products">
        <select id="group" aria-label="Filter categories" onchange="updateRows()">
            <option value="">All categories</option>
            @foreach ($categories as $index => $category)
                @php
                    $catId = is_array($category) ? ($category['id'] ?? $index) : $index;
                    $catName = is_array($category) ? $category['name'] : $category;
                @endphp
                <option value="{{ $catId }}" @selected((string) $selectedCategory === (string) $catId)>{{ $catName }}</option>
            @endforeach
        </select>
    </div>

    <div id="records">
        @forelse ($products as $item)
            <div class="row">
                @include('rt.components.product-photo', ['image' => $item['image']])
                <div class="flex-1 min-w-0">
                    <b>{{ $item['name'] }}</b>
                    <p class="muted">{{ $item['category'] }} · Rs. {{ number_format($item['price']) }}</p>
                </div>
                <button class="link" onclick="edit({{ $item['id'] }})">Edit</button>
                <button aria-label="Delete" onclick="removeItem({{ $item['id'] }})">
                    <i data-lucide="trash-2"></i>
                </button>
            </div>
        @empty
            <p class="muted py-5">No items found.</p>
        @endforelse
    </div>
</div>
