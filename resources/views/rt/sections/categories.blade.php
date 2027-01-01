@if (count($categories))
    <div class="bar heading"><h2>Shop by category</h2><a href="#shop">View all</a></div>
    <div class="categories">
        @foreach ($categories as $category)
            <a href="#categories/{{ $category->id }}">
                @if ($category->image !== null && $category->image !== '')
                    @include('rt.components.product-photo', ['image' => $category->image])
                @else
                    <i data-lucide="package"></i>
                @endif
                {{ $category->name }}
            </a>
        @endforeach
    </div>
@endif
