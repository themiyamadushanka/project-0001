@if (count($categories))
    <div class="bar heading"><h2>Shop by category</h2><a href="#shop">View all</a></div>
    <div class="categories">
        @foreach ($categories as $index => $category)
            <a href="#cat/{{ $index }}">
                @if ($index < 8)
                    @include('rt.components.product-photo', ['image' => $index])
                @else
                    <i data-lucide="package"></i>
                @endif
                {{ $category }}
            </a>
        @endforeach
    </div>
@endif
