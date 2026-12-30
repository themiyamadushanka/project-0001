{{--
    "All Categories" modal menu matching store.js menu().
    Accepts:
    - $categories (array): list of category names (or arrays with id, name, url?).
--}}
<div class="flex justify-between items-center mb-5">
    <h2>All Categories</h2>
    <button aria-label="Close" onclick="modal.close()"><i data-lucide="x"></i></button>
</div>

<a href="#shop">All products</a>
@foreach ($categories as $index => $category)
    @if (is_array($category))
        <a href="{{ $category['url'] ?? '#cat/' . ($category['id'] ?? $index) }}">{{ $category['name'] }}</a>
    @else
        <a href="#cat/{{ $index }}">{{ $category }}</a>
    @endif
@endforeach
<a href="#deals">Hot Deals</a>
<a href="#support">Delivery &amp; support</a>
