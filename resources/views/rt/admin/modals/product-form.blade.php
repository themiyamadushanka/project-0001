{{--
    Admin Add/Edit product modal body matching admin.js edit() for products.
    Wrap inside <dialog id="modal" class="editor">.
    Add method="POST", action="...", enctype="multipart/form-data", and @csrf when wiring backend.
    Accepts:
    - $isEdit (bool, optional)
    - $product (array, optional): title, cat, price, old, summary, body, spec, months, art.
    - $categories (array): list of category names (or ['id' => ..., 'name' => ...]).
    - $library (array, optional): sprite library choices [['value' => int, 'label' => string], ...].
--}}
@php
    $isEdit = $isEdit ?? !empty($product);
    $product = $product ?? [];
    $art = $product['art'] ?? null;
    $library = $library ?? [];
@endphp
<div class="flex justify-between items-center mb-5">
    <h2>{{ $isEdit ? 'Edit product' : 'Add product' }}</h2>
    <button aria-label="Close" onclick="modal.close()"><i data-lucide="x"></i></button>
</div>

<form id="editor">
    <label>
        Product name
        <input class="field" name="title" value="{{ $product['title'] ?? '' }}" required maxlength="90">
    </label>

    <label>
        Category
        <select name="cat">
            @foreach ($categories as $index => $category)
                @php
                    $catId = is_array($category) ? ($category['id'] ?? $index) : $index;
                    $catName = is_array($category) ? $category['name'] : $category;
                @endphp
                <option value="{{ $catId }}" @selected((string) ($product['cat'] ?? 0) === (string) $catId)>{{ $catName }}</option>
            @endforeach
        </select>
    </label>

    <div class="grid grid-cols-2 gap-3">
        <label>
            Price (Rs.)
            <input class="field" name="price" value="{{ $product['price'] ?? '' }}" type="number" min="1" max="99999999" required>
        </label>
        <label>
            Previous price
            <input class="field" name="old" value="{{ $product['old'] ?? 0 }}" type="number" min="0" max="99999999">
        </label>
    </div>

    <label>
        Short description
        <input class="field" name="summary" value="{{ $product['summary'] ?? '' }}" required maxlength="160">
    </label>

    <label>
        Overview
        <textarea class="field" rows="4" name="body" required>{{ $product['body'] ?? ($product['summary'] ?? '') }}</textarea>
    </label>

    <label>
        Specifications · one per line, e.g. RAM:16GB
        <textarea class="field" rows="4" name="spec" required>{{ $product['spec'] ?? '' }}</textarea>
    </label>

    <label>
        Warranty in months
        <input class="field" name="months" value="{{ $product['months'] ?? 12 }}" type="number" min="0" max="120" required>
    </label>

    <label>
        Image library
        <select name="art">
            @if (is_string($art))
                <option value="">Keep uploaded image</option>
            @endif
            @foreach ($library as $choice)
                <option value="{{ $choice['value'] }}" @selected($art === $choice['value'])>{{ $choice['label'] }}</option>
            @endforeach
        </select>
    </label>

    <label>
        Or upload an image (up to 2 MB)
        <input type="file" accept="image/png,image/jpeg,image/webp" class="field" name="file">
    </label>

    <div id="artPreview">
        @if ($art !== null)
            @include('rt.components.product-photo', ['image' => $art])
        @endif
    </div>

    <button class="btn w-full mt-3">Save product</button>
</form>
