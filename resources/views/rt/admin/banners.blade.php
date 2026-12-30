{{--
    Admin home banners management tab matching admin.js rows() for banners.
    Accepts:
    - $banners (array): each with image, label, live (bool), link (string|null).
--}}
<div class="panel">
    <div id="records">
        @forelse ($banners as $index => $banner)
            <div class="row">
                <img class="thumb" src="{{ $banner['image'] }}" alt="">
                <div class="flex-1 min-w-0">
                    <b>{{ $banner['label'] }}</b>
                    <p class="muted">
                        {{ !empty($banner['live']) ? 'Published' : 'Hidden' }}@if (!empty($banner['link'])) · {{ $banner['link'] }}@endif
                    </p>
                </div>

                @if ($index > 0)
                    <button onclick="moveUp({{ $index }})" aria-label="Move up">
                        <i data-lucide="chevron-up"></i>
                    </button>
                @endif

                <button onclick="toggle({{ $index }})">{{ !empty($banner['live']) ? 'Hide' : 'Publish' }}</button>
                <button class="link" onclick="edit({{ $index }})">Edit</button>
                <button aria-label="Delete" onclick="removeItem({{ $index }})">
                    <i data-lucide="trash-2"></i>
                </button>
            </div>
        @empty
            <p class="muted py-5">No items found.</p>
        @endforelse
    </div>
</div>
