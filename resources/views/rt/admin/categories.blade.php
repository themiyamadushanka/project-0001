{{--
    Admin categories management tab matching admin.js rows() for cats.
    Accepts:
    - $categories (array): each with id, name, image, productCount.
--}}
<div class="panel">
    <div id="records">
        @forelse ($categories as $category)
            <div class="row">
                @include('rt.components.product-photo', ['image' => $category['image']])
                <div class="flex-1 min-w-0">
                    <b>{{ $category['name'] }}</b>
                    <p class="muted">{{ $category['productCount'] ?? 0 }} products</p>
                </div>
                <button class="link" onclick="edit({{ $category['id'] }})">Edit</button>
                <button aria-label="Delete" onclick="removeItem({{ $category['id'] }})">
                    <i data-lucide="trash-2"></i>
                </button>
            </div>
        @empty
            <p class="muted py-5">No items found.</p>
        @endforelse
    </div>
</div>
