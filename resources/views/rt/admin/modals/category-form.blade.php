{{--
    Admin Add/Edit category modal body matching admin.js edit() for cats.
    Wrap inside <dialog id="modal" class="editor">.
    Add method="POST", action="...", enctype="multipart/form-data", and @csrf when wiring backend.
    Accepts:
    - $isEdit (bool, optional)
    - $category (array, optional): title, art.
    - $library (array, optional): sprite library choices [['value' => int, 'label' => string], ...].
--}}
@php
    $isEdit = $isEdit ?? !empty($category);
    $category = $category ?? [];
    $art = $category['art'] ?? null;
    $library = $library ?? [];
@endphp
<div class="flex justify-between items-center mb-5">
    <h2>{{ $isEdit ? 'Edit category' : 'Add category' }}</h2>
    <button aria-label="Close" onclick="modal.close()"><i data-lucide="x"></i></button>
</div>

<form id="editor">
    <label>
        Category name
        <input class="field" name="title" value="{{ $category['title'] ?? '' }}" required maxlength="26">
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

    <button class="btn w-full mt-3">Save category</button>
</form>
