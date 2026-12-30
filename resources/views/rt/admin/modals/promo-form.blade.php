{{--
    Admin Edit popup ad modal body matching admin.js edit() for promo.
    Wrap inside <dialog id="modal" class="editor">.
    Add method="POST", action="...", enctype="multipart/form-data", and @csrf when wiring backend.
    Accepts:
    - $promo (array): seconds, link, image, live (bool).
--}}
@php
    $promo = $promo ?? [];
    $art = $promo['image'] ?? null;
    $artworkOptions = [
        'hero.png' => 'Laptop',
        'desktop.png' => 'Gaming PC',
        'audio.png' => 'Headphones',
        'deal.png' => 'Gaming deals',
    ];
@endphp
<div class="flex justify-between items-center mb-5">
    <h2>Edit popup</h2>
    <button aria-label="Close" onclick="modal.close()"><i data-lucide="x"></i></button>
</div>

<form id="editor">
    <label>
        Delay in seconds
        <input class="field" name="seconds" value="{{ $promo['seconds'] ?? 25 }}" type="number" min="2" max="600" required>
    </label>

    <label>
        Destination URL or store link
        <input class="field" name="link" value="{{ $promo['link'] ?? '#deals' }}" required maxlength="2048">
    </label>
    <p class="muted">Use https://, #deals, #shop, #cat/0 or #product/0.</p>

    <label>
        Image library
        <select name="art">
            @if ($art)
                <option value="">Keep current image</option>
            @endif
            @foreach ($artworkOptions as $file => $label)
                <option value="{{ $file }}" @selected($art === $file)>{{ $label }}</option>
            @endforeach
        </select>
    </label>

    <label>
        Or upload an image (up to 2 MB)
        <input type="file" accept="image/png,image/jpeg,image/webp" class="field" name="file">
    </label>

    <div id="artPreview">
        @if ($art)
            <img class="previewArt" src="{{ str_starts_with($art, 'data:') || str_starts_with($art, 'http') || str_starts_with($art, '/') ? $art : asset('assets/' . $art) }}" alt="">
        @endif
    </div>

    <label class="flex gap-2 my-4">
        <input type="checkbox" name="live" @checked(($promo['live'] ?? true) !== false)>Published
    </label>

    <button class="btn w-full mt-3">Save popup</button>
</form>
